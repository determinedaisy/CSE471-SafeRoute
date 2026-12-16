<?php

namespace App\Http\Controllers;

use App\Models\TrustedContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\TrustedContactDevice;
use Illuminate\Support\Str;
use App\Services\TelegramService;

class TrustedContactWebController extends Controller
{
    /**
     * Display trusted contacts.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $contacts = $user->trustedContacts()
            ->with('latestVerification')
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        $preference = $user->sosPreference;

        return view('trusted-contacts.index', compact(
            'contacts',
            'preference'
        ));
    }

    /**
     * Display SOS preferences.
     */
    public function sosPreferences(Request $request)
    {
        $user = $request->user();

        $contacts = $user->trustedContacts()
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        $preference = $user->sosPreference;

        return view('sos-preferences.index', compact(
            'contacts',
            'preference'
        ));
    }

    /**
     * Add a trusted contact.
     *
     * New contacts cannot be selected for SOS until verified.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['phone'] = $this->normalizePhoneNumber(
            $validated['phone']
        );

        $user = $request->user();

        DB::transaction(function () use ($user, $validated) {
            $nextPriority = ($user->trustedContacts()
                ->lockForUpdate()
                ->max('priority_order') ?? 0) + 1;

            $user->trustedContacts()->create([
                ...$validated,
                'priority_order' => $nextPriority,
                'is_selected_for_sos' => false,
            ]);
        });

        return back()->with(
            'success',
            'Trusted contact added. Verify the phone number before selecting this contact for SOS.'
        );
    }

    /**
     * Update a trusted contact and its priority.
     */
    public function update(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
            'priority_order' => ['required', 'integer', 'min:1'],
        ]);

        $validated['phone'] = $this->normalizePhoneNumber(
            $validated['phone']
        );

        $newPriority = (int) $validated['priority_order'];
        unset($validated['priority_order']);

        $existingPhone = $this->normalizePhoneNumber($contact->phone);
        $phoneChanged = $validated['phone'] !== $existingPhone;

        DB::transaction(function () use (
            $request,
            $contact,
            $validated,
            $newPriority,
            $phoneChanged
        ) {
            $contact->update([
                ...$validated,
                'phone_verified_at' => $phoneChanged
                    ? null
                    : $contact->phone_verified_at,
                'is_selected_for_sos' => $phoneChanged
                    ? false
                    : (
                        $contact->phone_verified_at
                            ? $request->boolean('is_selected_for_sos')
                            : false
                    ),
            ]);

            // A changed phone number requires a completely new OTP.
            if ($phoneChanged) {
                $contact->verifications()
                    ->whereNull('verified_at')
                    ->delete();
            }

            $this->reorderContact(
                $request->user(),
                $contact,
                $newPriority
            );
        });

        return back()->with(
            'success',
            $phoneChanged
                ? 'Contact updated. The new phone number must be verified again.'
                : 'Trusted contact updated successfully.'
        );
    }

    /**
     * Delete a trusted contact and close the priority-order gap.
     */
    public function destroy(Request $request, $id)
    {
        $user = $request->user();

        DB::transaction(function () use ($user, $id) {
            $contact = $user->trustedContacts()
                ->lockForUpdate()
                ->findOrFail($id);

            $contact->delete();

            $remainingContacts = $user->trustedContacts()
                ->orderBy('priority_order')
                ->orderBy('id')
                ->get();

            foreach ($remainingContacts as $index => $remainingContact) {
                $remainingContact->updateQuietly([
                    'priority_order' => $index + 1,
                ]);
            }
        });

        return back()->with(
            'success',
            'Trusted contact deleted successfully.'
        );
    }

    /**
     * Generate a six-digit development OTP.
     *
     * This version logs the OTP locally. It does not send an SMS.
     */
    public function sendCode(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        if ($contact->phone_verified_at) {
            return back()->with(
                'success',
                'This phone number is already verified.'
            );
        }

        // Do not expose a development OTP outside local development.
        if (!app()->environment('local')) {
            return back()->withErrors([
                'otp' => 'SMS delivery has not been configured. OTP generation is available only in local development.',
            ]);
        }

        // Prevent repeated requests for the same contact.
        $cooldownKey = 'trusted-contact-otp:' .
            $request->user()->id . ':' . $contact->id;

        if (!Cache::add($cooldownKey, true, now()->addSeconds(60))) {
            return back()->withErrors([
                'otp' => 'Please wait 60 seconds before requesting another code.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        DB::transaction(function () use ($contact, $otp) {
            // Invalidate previous unused codes.
            $contact->verifications()
                ->whereNull('verified_at')
                ->delete();

            $contact->verifications()->create([
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(2),
                'attempts' => 0,
            ]);
        });

        Log::info('SafeRoute development OTP generated', [
            'user_id' => $request->user()->id,
            'trusted_contact_id' => $contact->id,
            'otp' => $otp,
        ]);

        return back()->with(
            'success',
            'A development OTP has been generated. Check storage/logs/laravel.log. It has not been sent by SMS.'
        );
    }

    /**
     * Verify a development OTP.
     *
     * Maximum five attempts. A successful local test marks the
     * contact as verified in the application for feature testing.
     */
    public function verifyCode(Request $request, $id)
    {
        $request->validate([
            'otp' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ]);

        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        if ($contact->phone_verified_at) {
            return back()->with(
                'success',
                'This phone number is already verified.'
            );
        }

        $result = DB::transaction(function () use ($contact, $request) {
            $verification = $contact->verifications()
                ->whereNull('verified_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$verification) {
                return 'missing';
            }

            if ($verification->attempts >= 5) {
                return 'locked';
            }

            if ($verification->expires_at->isPast()) {
                return 'expired';
            }

            if (!Hash::check($request->input('otp'), $verification->otp_hash)) {
                $verification->increment('attempts');

                return $verification->fresh()->attempts >= 5
                    ? 'locked'
                    : 'incorrect';
            }

            $verification->update([
                'verified_at' => now(),
            ]);

            $contact->update([
                'phone_verified_at' => now(),
                'is_selected_for_sos' => false,
            ]);

            // Remove any other unused verification records.
            $contact->verifications()
                ->whereNull('verified_at')
                ->delete();

            return 'verified';
        });

        return match ($result) {
            'verified' => back()->with(
                'success',
                'Development verification successful. You can now select this contact for SOS.'
            ),

            'incorrect' => back()->withErrors([
                'otp' => 'The code is incorrect. Please check it and try again.',
            ]),

            'locked' => back()->withErrors([
                'otp' => 'The maximum number of attempts has been reached. Generate a new code after the resend cooldown.',
            ]),

            'expired' => back()->withErrors([
                'otp' => 'This code has expired. Generate a new code.',
            ]),

            default => back()->withErrors([
                'otp' => 'No active verification code was found. Generate a new code first.',
            ]),
        };
    }

    /**
     * Save the SOS message and verified recipients.
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'preset_message' => ['nullable', 'string', 'max:2000'],
            'selected_contact_ids' => ['nullable', 'array'],
            'selected_contact_ids.*' => [
                'integer',
                'distinct',
            ],
        ]);

        $user = $request->user();

        $selectedIds = $validated['selected_contact_ids'] ?? [];

        $selectedContacts = $user->trustedContacts()
            ->whereIn('id', $selectedIds)
            ->get();

        // Ensure every submitted ID belongs to this user.
        if ($selectedContacts->count() !== count($selectedIds)) {
            throw ValidationException::withMessages([
                'selected_contact_ids' => 'One or more selected contacts are invalid.',
            ]);
        }

        // Only verified contacts may be SOS recipients.
        if ($selectedContacts->contains(
            fn ($contact) => !$contact->phone_verified_at
        )) {
            throw ValidationException::withMessages([
                'selected_contact_ids' => 'Verify every selected phone number before adding it to your SOS recipient list.',
            ]);
        }

        DB::transaction(function () use ($user, $selectedIds, $validated) {
            $user->trustedContacts()->get()->each(
                function ($contact) use ($selectedIds) {
                    $contact->update([
                        'is_selected_for_sos' =>
                            $contact->phone_verified_at &&
                            in_array($contact->id, $selectedIds)
                    ]);
                }
            );

            $user->sosPreference()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'preset_message' =>
                        $validated['preset_message'] ?? null,
                ]
            );
        });

        return back()->with(
            'success',
            'SOS preferences saved successfully.'
        );
    }

    /**
     * Move a contact to the requested priority position.
     */
    private function reorderContact(
        $user,
        TrustedContact $contact,
        int $newPriority
    ): void {
        $contacts = $user->trustedContacts()
            ->lockForUpdate()
            ->orderBy('priority_order')
            ->orderBy('id')
            ->get();

        $remaining = $contacts
            ->reject(fn ($item) => $item->id === $contact->id)
            ->values();

        $insertAt = min(
            max($newPriority - 1, 0),
            $remaining->count()
        );

        $remaining->splice($insertAt, 0, [$contact]);

        foreach ($remaining as $index => $item) {
            $item->updateQuietly([
                'priority_order' => $index + 1,
            ]);
        }
    }

    /**
     * Normalize phone numbers into international format.
     *
     * 01712345678    -> +8801712345678
     * 8801712345678  -> +8801712345678
     * +8801712345678 -> +8801712345678
     */
    private function normalizePhoneNumber(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        }

        if (str_starts_with($digits, '0') && strlen($digits) === 11) {
            $digits = '880' . substr($digits, 1);
        }

        $normalized = '+' . $digits;

        if (!preg_match('/^\+[1-9][0-9]{7,14}$/', $normalized)) {
            throw ValidationException::withMessages([
                'phone' => 'Enter a valid phone number with its country code.',
            ]);
        }

        return $normalized;
    }

/**
 * Generate a one-time push registration link for a trusted contact.
 */
public function createPushRegistrationLink(Request $request, $id)
{
    $contact = $request->user()
        ->trustedContacts()
        ->findOrFail($id);

    $token = Str::random(64);

    $contact->update([
        'push_registration_token_hash' => hash('sha256', $token),
        'push_registration_expires_at' => now()->addMinutes(30),
    ]);

    $registrationUrl = route(
        'trusted-contacts.push-register.show',
        ['token' => $token]
    );

    return back()->with(
        'push_registration_url',
        $registrationUrl
    );
}

/**
 * Display the notification permission page.
 */
public function showPushRegistration(string $token)
{
    $contact = TrustedContact::where(
        'push_registration_token_hash',
        hash('sha256', $token)
    )
        ->where('push_registration_expires_at', '>', now())
        ->firstOrFail();

    return view('trusted-contacts.push-register', compact(
        'contact',
        'token'
    ));
}

/**
 * Save the trusted contact's FCM device token.
 */
public function registerPushDevice(Request $request, string $token)
{
    $validated = $request->validate([
        'fcm_token' => ['required', 'string', 'max:4096'],
        'device_name' => ['nullable', 'string', 'max:255'],
    ]);

    $contact = TrustedContact::where(
        'push_registration_token_hash',
        hash('sha256', $token)
    )
        ->where('push_registration_expires_at', '>', now())
        ->first();

    if (!$contact) {
        return response()->json([
            'message' => 'This registration link is invalid or expired.',
        ], 410);
    }

    $existingDevice = TrustedContactDevice::where(
        'fcm_token',
        $validated['fcm_token']
    )->first();

    if (
        $existingDevice &&
        $existingDevice->trusted_contact_id !== $contact->id
    ) {
        return response()->json([
            'message' => 'This device is already registered to another contact.',
        ], 409);
    }

    $contact->devices()->updateOrCreate(
        ['fcm_token' => $validated['fcm_token']],
        [
            'device_name' => $validated['device_name'] ?? null,
            'last_used_at' => now(),
        ]
    );

    $contact->update([
        'push_registration_token_hash' => null,
        'push_registration_expires_at' => null,
    ]);

    return response()->json([
        'message' => 'Push notifications enabled successfully.',
    ]);
}


    public function createTelegramLink(Request $request, $id, TelegramService $telegram)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        if (!$contact->phone_verified_at) {
            return back()->withErrors([
                'telegram' => 'Verify this phone number with the OTP before connecting Telegram.',
            ]);
        }

        // Telegram allows A-Z a-z 0-9 _ - in start payloads, max 64 chars
        $token = Str::random(40);

        $contact->forceFill([
            'telegram_link_token_hash' => hash('sha256', $token),
            'telegram_link_expires_at' => now()->addHours(24),
        ])->save();

        return back()->with([
            'telegram_link' => $telegram->deepLink($token),
            'telegram_link_contact' => $contact->name,
            'telegram_link_phone' => preg_replace('/\D+/', '', $contact->phone),
        ]);
    }
}
