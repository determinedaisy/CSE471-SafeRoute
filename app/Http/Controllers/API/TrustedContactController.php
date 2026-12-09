<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\SosPreference;
use App\Services\FirebaseTokenService;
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

    // Firebase phone verification
    public function verifyCode(
        Request $request,
        $id,
        FirebaseTokenService $firebase
    ) {
        $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $claims = $firebase->verify($request->id_token);

        if (!$claims) {
            return response()->json([
                'message' => 'Firebase phone verification failed.',
            ], 422);
        }

        if ($claims['phone_number'] !== $contact->phone) {
            return response()->json([
                'message' => 'Verified phone number does not match this contact.',
            ], 422);
        }

        $contact->update([
            'phone_verified_at' => now(),
        ]);

        return response()->json([
            'message' => 'Phone number verified successfully.',
            'contact' => $contact->fresh(),
        ]);
    }
}
