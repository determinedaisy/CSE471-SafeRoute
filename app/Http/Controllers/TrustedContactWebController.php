<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrustedContactWebController extends Controller
{
    /**
     * Display all trusted contacts.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $contacts = $user->trustedContacts()
            ->orderBy('priority_order')
            ->get();

        $preference = $user->sosPreference;

        return view('trusted-contacts.index', compact(
            'contacts',
            'preference'
        ));
    }

    /**
     * Display the separate SOS preferences page.
     */
    public function sosPreferences(Request $request)
    {
        $user = $request->user();

        $contacts = $user->trustedContacts()
            ->orderBy('priority_order')
            ->get();

        $preference = $user->sosPreference;

        return view('sos-preferences.index', compact(
            'contacts',
            'preference'
        ));
    }

    /**
     * Add a trusted contact.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        $nextPriority = ($user->trustedContacts()
            ->max('priority_order') ?? 0) + 1;

        $user->trustedContacts()->create([
            ...$validated,
            'priority_order' => $nextPriority,
            'is_selected_for_sos' => $request->boolean('is_selected_for_sos'),
        ]);

        return back()->with(
            'success',
            'Trusted contact added successfully.'
        );
    }

    /**
     * Update a trusted contact.
     */
    public function update(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'relationship' => ['nullable', 'string', 'max:255'],
            'priority_order' => ['required', 'integer', 'min:1'],
        ]);

        // A changed phone number must be verified again.
        if ($validated['phone'] !== $contact->phone) {
            $validated['phone_verified_at'] = null;
        }

        $validated['is_selected_for_sos'] =
            $request->boolean('is_selected_for_sos');

        $contact->update($validated);

        return back()->with(
            'success',
            'Trusted contact updated successfully.'
        );
    }

    /**
     * Delete a trusted contact.
     */
    public function destroy(Request $request, $id)
    {
        $contact = $request->user()
            ->trustedContacts()
            ->findOrFail($id);

        $contact->delete();

        return back()->with(
            'success',
            'Trusted contact deleted successfully.'
        );
    }

    /**
     * Save SOS message and selected recipients.
     */
    public function updatePreferences(Request $request)
    {
        $validated = $request->validate([
            'preset_message' => ['nullable', 'string', 'max:2000'],
            'selected_contact_ids' => ['nullable', 'array'],
            'selected_contact_ids.*' => ['integer'],
        ]);

        $user = $request->user();

        $selectedIds = $validated['selected_contact_ids'] ?? [];

        // Update only contacts belonging to this logged-in user.
        $user->trustedContacts()->get()->each(function ($contact) use ($selectedIds) {
            $contact->update([
                'is_selected_for_sos' => in_array(
                    $contact->id,
                    $selectedIds
                ),
            ]);
        });

        // Save or update the user's SOS message.
        $user->sosPreference()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'preset_message' =>
                    $validated['preset_message'] ?? null,
            ]
        );

        return back()->with(
            'success',
            'SOS preferences saved successfully.'
        );
    }
}
