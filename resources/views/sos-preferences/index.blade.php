
@extends('layouts.app')

@section('title', 'SOS Preferences | SafeRoute')

@push('styles')
<style>
    .sos-page {
        max-width: 950px;
        margin: 0 auto;
        color: #29464b;
    }

    .sos-card {
        background: white;
        border: 1px solid #e8eeee;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(32,63,68,.04);
    }

    .sos-page h1 {
        color: #203f44;
        font-size: 27px;
        margin: 0 0 8px;
    }

    .sos-page h2 {
        color: #29464b;
        font-size: 18px;
        margin: 0 0 8px;
    }

    .sos-description {
        color: #819295;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .sos-back {
        display: inline-block;
        margin-bottom: 22px;
        color: #087f83;
        text-decoration: none;
        font-weight: 600;
    }

    .sos-page textarea {
        width: 100%;
        min-height: 120px;
        padding: 13px;
        border: 1px solid #dfe8e8;
        border-radius: 9px;
        resize: vertical;
        color: #29464b;
    }

    .sos-contact {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 15px 0;
        border-bottom: 1px solid #edf1f1;
        cursor: pointer;
    }

    .sos-contact:last-child {
        border-bottom: none;
    }

    .sos-contact input {
        accent-color: #087f83;
        width: 17px;
        height: 17px;
    }

    .sos-contact strong {
        display: block;
        color: #29464b;
    }

    .sos-contact small {
        display: block;
        color: #819295;
        margin-top: 4px;
    }

    .sos-save {
        background: #087f83;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 12px 20px;
        font-weight: 600;
        cursor: pointer;
    }

    .sos-error {
        color: #bd4545;
        font-size: 12px;
        margin-top: 8px;
    }

    .sos-success {
        color: #367b53;
        background: #e9f6ee;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 18px;
    }
</style>
@endpush

@section('content')
<div class="sos-page">

    <a href="{{ route('trusted-contacts.index') }}" class="sos-back">
        ← Back to Trusted Contacts
    </a>

    <h1>SOS Preferences</h1>
    <p class="sos-description">
        Customize your emergency message and choose who receives your SOS alerts.
    </p>

    @if(session('success'))
        <div class="sos-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="sos-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('sos-preferences.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="sos-card">
            <h2>Emergency Message</h2>
            <p class="sos-description">
                Set the message used for your emergency alerts.
            </p>

            <textarea
                name="preset_message"
                maxlength="2000"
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

            @php
                $selectedIds = old(
                    'selected_contact_ids',
                    $contacts->where('is_selected_for_sos', true)->pluck('id')->all()
                );
            @endphp

            @forelse($contacts as $contact)
                <label class="sos-contact">
                    <input
                        type="checkbox"
                        name="selected_contact_ids[]"
                        value="{{ $contact->id }}"
                        @checked(in_array($contact->id, $selectedIds))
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
                <p>You have not added any trusted contacts yet.</p>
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
