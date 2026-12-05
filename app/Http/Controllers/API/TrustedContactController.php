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
    // API 1: Add a trusted contact
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
            'priority_order' => ['required', 'integer', 'min:1'],
            'is_selected_for_sos' => ['required', 'boolean'],
        ]);

        $contact = $request->user()
            ->trustedContacts()
            ->create($validated);

        return response()->json([
            'message' => 'Trusted contact added successfully',
            'contact' => $contact,
        ], 201);
    }

    // API 2: Retrieve all trusted contacts
    public function index(Request $request)
    {
        $contacts = $request->user()
            ->trustedContacts()
            ->orderBy('priority_order')
            ->get();

        return response()->json([
            'message' => 'Trusted contacts retrieved successfully',
            'contacts' => $contacts,
        ], 200);
    }

    // API 3: Retrieve one trusted contact
    public function show(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Trusted contact not found',
            ], 404);
        }

        return response()->json([
            'message' => 'Trusted contact retrieved successfully',
            'contact' => $contact,
        ], 200);
    }

    // API 4: Update a trusted contact
    public function update(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Trusted contact not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'phone' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'relationship' => ['sometimes', 'nullable', 'string', 'max:255'],
            'priority_order' => ['sometimes', 'required', 'integer', 'min:1'],
            'is_selected_for_sos' => ['sometimes', 'required', 'boolean'],
        ]);

        if (
            isset($validated['phone']) &&
            $validated['phone'] !== $contact->phone
        ) {
            $validated['phone_verified_at'] = null;
        }

        $contact->update($validated);

        return response()->json([
            'message' => 'Trusted contact updated successfully',
            'contact' => $contact,
        ], 200);
    }

    // API 5: Delete a trusted contact
    public function destroy(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Trusted contact not found',
            ], 404);
        }

        $contact->delete();

        return response()->json([
            'message' => 'Trusted contact deleted successfully',
        ], 200);
    }

    // API 6: Save SOS preferences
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
            'message' => 'SOS preferences saved successfully',
            'preferences' => $preference,
        ], 200);
    }

    // API 7: Generate a phone verification code
    public function sendCode(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Trusted contact not found',
            ], 404);
        }

        // Remove previous unverified codes
        TrustedContactVerification::where('trusted_contact_id', $contact->id)
            ->whereNull('verified_at')
            ->delete();

        // Generate a six-digit OTP
        $code = (string) random_int(100000, 999999);

        TrustedContactVerification::create([
            'trusted_contact_id' => $contact->id,
            'otp_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'attempts' => 0,
        ]);

        // Local testing only. This does not send an SMS.
        Log::info('Trusted contact verification code generated', [
            'trusted_contact_id' => $contact->id,
            'code' => $code,
        ]);

        $response = [
            'message' => 'Verification code generated. SMS delivery is not configured.',
        ];

        // Expose the code only in the local development environment
        if (app()->environment('local')) {
            $response['verification_code'] = $code;
        }

        return response()->json($response, 200);
    }

    // API 8: Verify a trusted contact's phone number
    public function verifyCode(Request $request, $id)
    {
        $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $contact = $request->user()
            ->trustedContacts()
            ->find($id);

        if (!$contact) {
            return response()->json([
                'message' => 'Trusted contact not found',
            ], 404);
        }

        $verification = TrustedContactVerification::where(
            'trusted_contact_id',
            $contact->id
        )
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$verification) {
            return response()->json([
                'message' => 'No pending verification code found',
            ], 404);
        }

        if ($verification->expires_at->isPast()) {
            return response()->json([
                'message' => 'Verification code has expired',
            ], 410);
        }

        if ($verification->attempts >= 5) {
            return response()->json([
                'message' => 'Maximum verification attempts exceeded',
            ], 429);
        }

        $verification->increment('attempts');

        if (!Hash::check($request->code, $verification->otp_hash)) {
            return response()->json([
                'message' => 'Invalid verification code',
            ], 422);
        }

        $verification->update([
            'verified_at' => now(),
        ]);

        $contact->update([
            'phone_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'Phone number verified successfully',
            'contact' => $contact,
        ], 200);
    }
}
