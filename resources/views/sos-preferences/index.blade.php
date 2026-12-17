
@extends('layouts.app')

@section('content')
<style>
    .sos-page {
        max-width: 950px;
        margin: 0 auto;
        padding: 25px;
    }

    .sos-header {
        margin-bottom: 25px;
    }

    .sos-header h1 {
        font-size: 27px;
        font-weight: 700;
        color: #173b42;
        margin-bottom: 8px;
    }

    .sos-header p {
        color: #71848a;
    }

    .sos-card {
        background: white;
        border-radius: 14px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 3px 15px rgba(0,0,0,.05);
    }

    .sos-card h2 {
        font-size: 19px;
        font-weight: 700;
        color: #173b42;
        margin-bottom: 8px;
    }

    .sos-description {
        color: #71848a;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .sos-message {
        width: 100%;
        min-height: 120px;
        padding: 13px;
        border: 1px solid #dce6e8;
        border-radius: 9px;
        resize: vertical;
    }

    .sos-contact {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 0;
        border-bottom: 1px solid #edf1f2;
    }

    .sos-contact:last-child {
        border-bottom: none;
    }

    .sos-contact input {
        width: 18px;
        height: 18px;
        accent-color: #087f83;
    }

    .sos-contact strong {
        color: #173b42;
    }

    .sos-contact small {
        display: block;
        color: #71848a;
        margin-top: 4px;
    }

    .sos-save {
        background: #087f83;
        color: white;
        border: none;
        padding: 13px 24px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
    }

    .sos-save:hover {
        background: #06696d;
    }

    .sos-back {
        display: inline-block;
        margin-bottom: 20px;
        color: #087f83;
        text-decoration: none;
        font-weight: 600;
    }

    .sos-error {
        color: #c0392b;
        font-size: 13px;
        margin-top: 5px;
    }
</style>

<div class="sos-page">

    <a href="{{ route('trusted-contacts.index') }}" class="sos-back">
        ← Back to Trusted Contacts
    </a>

    <div class="sos-header">
        <h1>SOS Preferences</h1>
        <p>Customize your emergency message and choose who receives your SOS alerts.</p>
    </div>

    <form action="{{ route('sos-preferences.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="sos-card">
            <h2>Emergency Message</h2>
            <p class="sos-description">
                This message will be used when you send an SOS alert.
            </p>

            <textarea
                name="preset_message"
                class="sos-message"
                placeholder="Enter your emergency message..."
            >{{ old('preset_message', $preference?->preset_message ?? 'SOS! I need help. Please check on me immediately.') }}</textarea>

            @error('preset_message')
                <div class="sos-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="sos-card">
            <h2>Alert Recipients</h2>
            <p class="sos-description">
                Select the trusted contacts who should receive your SOS alerts.
            </p>

            @forelse($contacts as $contact)
                <label class="sos-contact">
                    <input
                        type="checkbox"
                        name="selected_contact_ids[]"
                        value="{{ $contact->id }}"
                        @checked(
                            in_array(
                                $contact->id,
                                old(
                                    'selected_contact_ids',
                                    $contacts->where('is_selected_for_sos', true)->pluck('id')->all()
                                )
                            )
                        )
                    >

                    <span>
                        <strong>{{ $contact->name }}</strong>
                        <small>
                            {{ $contact->relationship ?? 'Trusted Contact' }}
                            · {{ $contact->phone }}
                        </small>
                    </span>
                </label>
            @empty
                <p>You haven't added any trusted contacts yet.</p>
                <a href="{{ route('trusted-contacts.index') }}">
                    Add a trusted contact
                </a>
            @endforelse

            @error('selected_contact_ids')
                <div class="sos-error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="sos-save">
            Save SOS Preferences
        </button>
    </form>

</div>
@endsection
