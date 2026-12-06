<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SosPreference;
use App\Models\TrustedContactVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class TrustedContactController extends Controller
{
    // Add a trusted contact
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
            'priority_order' => ['nullable', 'integer', 'min:1'],
            'is_selected_for_sos' => ['nullable', 'boolean'],
        ]);

        $user = $request->user();

        $nextPriority = ($user->trustedContacts()->max('priority_order') ?? 0) + 1;

        $contact = $user->trustedContacts()->create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'relationship' => $validated['relationship'] ?? null,
            'priority_order' => $validated['priority_order'] ?? $nextPriority,
            'is_selected_for_sos' => $validated['is_selected_for_sos'] ?? true,
        ]);

        return response()->json([
            'message' => 'Trusted contact added successfully.',
            'contact' => $contact,
        ], 201);
    }

    // Get all trusted contacts
    public function index(Request $request)
    {
        $contacts = $request->user()
            ->trustedContacts()
            ->orderBy('priority_order')
            ->get();

        return response()->json([
            'contacts' => $contacts,
        ]);
    }

    // Get one trusted contact
    public function show(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        return response()->json([
            'contact' => $contact,
        ]);
    }

    // Update a trusted contact
    public function update(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
            'priority_order' => ['sometimes', 'required', 'integer', 'min:1'],
            'is_selected_for_sos' => ['sometimes', 'boolean'],
        ]);

        if (
            isset($validated['phone']) &&
            $validated['phone'] !== $contact->phone
        ) {
            $validated['phone_verified_at'] = null;
        }

        $contact->update($validated);

        return response()->json([
            'message' => 'Trusted contact updated successfully.',
            'contact' => $contact->fresh(),
        ]);
    }

    // Delete a trusted contact
    public function destroy(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $contact->delete();

        return response()->json([
            'message' => 'Trusted contact deleted successfully.',
        ]);
    }

    // Update SOS preferences
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'preset_message' => ['nullable', 'string', 'max:2000'],
        ]);

        $preference = SosPreference::updateOrCreate(
            ['user_id' => $request->user()->id],
            ['preset_message' => $validated['preset_message'] ?? null]
        );

        return response()->json([
            'message' => 'SOS preferences updated successfully.',
            'preferences' => $preference,
        ]);
    }

    // Generate a phone verification code
    public function sendCode(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $code = (string) random_int(100000, 999999);

        // Remove previous pending verification codes
        $contact->verifications()
            ->whereNull('verified_at')
            ->delete();

        $verification = $contact->verifications()->create([
            'otp_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        // Log the code for local development only
        if (app()->environment('local')) {
            Log::info('Trusted contact verification code', [
                'contact_id' => $contact->id,
                'code' => $code,
            ]);
        }

        $response = [
            'message' => 'Verification code generated. It expires in 10 minutes.',
            'verification_id' => $verification->id,
        ];

        // Expose the code only in local development for testing
        if (app()->environment('local')) {
            $response['test_code'] = $code;
        }

        return response()->json($response);
    }

    // Verify a trusted contact's phone number
    public function verifyCode(Request $request, $id)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $verification = $contact->verifications()
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (!$verification) {
            return response()->json([
                'message' => 'No pending verification code found.',
            ], 422);
        }

        if ($verification->expires_at->isPast()) {
            return response()->json([
                'message' => 'The verification code has expired. Request a new one.',
            ], 422);
        }

        if ($verification->attempts >= 5) {
            return response()->json([
                'message' => 'Too many incorrect attempts. Request a new code.',
            ], 429);
        }

        $verification->increment('attempts');

        if (!Hash::check($request->code, $verification->otp_hash)) {
            return response()->json([
                'message' => 'The verification code is incorrect.',
            ], 422);
        }

        $verification->update([
            'verified_at' => now(),
        ]);

        $contact->update([
            'phone_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'Phone number verified successfully.',
            'contact' => $contact->fresh(),
        ]);
    }
}

