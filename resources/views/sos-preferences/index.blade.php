@extends('layouts.app')

@section('title', 'SOS Preferences | SafeRoute')

@php
    $suggestedMessage = 'I need help. I am in an emergency. Please contact me and check on me as soon as possible.';

    $sosMessage = old(
        'preset_message',
        $preference?->preset_message ?? $suggestedMessage
    );

    $selectedIds = old(
        'selected_contact_ids',
        $contacts->where('is_selected_for_sos', true)->pluck('id')->all()
    );

    $selectedIds = array_map('strval', (array) $selectedIds);
@endphp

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
        line-height: 1.7;
    }

    .sos-back {
        display: inline-block;
        margin-bottom: 22px;
        color: #087f83;
        text-decoration: none;
        font-weight: 600;
    }

    .sos-suggestion {
        background: #f0f8f7;
        border: 1px solid #dcefed;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 17px;
    }

    .sos-suggestion-label {
        color: #087f83;
        font-size: 11px;
        font-weight: 700;
        margin-bottom: 9px;
        display: block;
    }

    .sos-suggestion-bubble {
        background: white;
        border: 1px solid #e2eeee;
        border-radius: 12px 12px 12px 3px;
        padding: 13px;
        color: #526d70;
        font-size: 13px;
        line-height: 1.7;
    }

    .sos-use-suggestion {
        margin-top: 11px;
        background: white;
        border: 1px solid #b9ddda;
        color: #087f83;
        border-radius: 7px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
    }

    .sos-use-suggestion:hover {
        background: #e8f5f4;
    }

    .sos-composer {
        border: 1px solid #dfe8e8;
        border-radius: 13px;
        overflow: hidden;
        background: white;
    }

    .sos-composer:focus-within {
        border-color: #087f83;
        box-shadow: 0 0 0 3px rgba(8,127,131,.08);
    }

    .sos-composer textarea {
        width: 100%;
        min-height: 145px;
        padding: 16px;
        border: none;
        outline: none;
        resize: vertical;
        color: #29464b;
        font: inherit;
        font-size: 13px;
        line-height: 1.7;
        background: transparent;
    }

    .sos-composer-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        background: #f8fbfb;
        border-top: 1px solid #edf1f1;
    }

    .sos-char-count {
        color: #94a1a3;
        font-size: 11px;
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
        flex-shrink: 0;
    }

    .sos-contact strong,
    .sos-recipient strong {
        display: block;
        color: #29464b;
    }

    .sos-contact small,
    .sos-recipient small {
        display: block;
        color: #819295;
        margin-top: 4px;
    }

    .sos-status {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 5px 8px;
        border-radius: 20px;
        margin-top: 6px;
    }

    .sos-status.verified {
        background: #e4f4f2;
        color: #087f83;
    }

    .sos-status.unverified {
        background: #fff3df;
        color: #946c24;
    }

    .sos-save,
    .sos-send-main {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        background: #087f83;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 13px 20px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background .2s;
    }

    .sos-save:hover,
    .sos-send-main:hover {
        background: #06696d;
    }

    .sos-send-main {
        width: 100%;
        margin-top: 20px;
        font-size: 14px;
    }

    .sos-send-main:disabled {
        background: #9aadae;
        cursor: not-allowed;
    }

    .sos-warning {
        color: #765d24;
        background: #fff8e8;
        border: 1px solid #f1e3bd;
        padding: 13px;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.7;
        margin: 17px 0;
    }

    .sos-error {
        color: #bd4545;
        background: #fff0f0;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 18px;
        font-size: 12px;
    }

    .sos-success {
        color: #367b53;
        background: #e9f6ee;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 18px;
    }

    .sos-empty {
        padding: 20px;
        background: #f7fafa;
        border-radius: 9px;
        color: #819295;
        font-size: 13px;
        text-align: center;
    }

    .sos-alternatives {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 13px;
    }

    .sos-platform {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 13px 10px;
        border: 1px solid #e1eaea;
        border-radius: 9px;
        background: white;
        color: #29464b;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .sos-platform:hover {
        background: #f0f8f7;
        border-color: #b9ddda;
    }

    .sos-recipient {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 15px 0;
        border-bottom: 1px solid #edf1f1;
    }

    .sos-recipient.visible {
        display: flex;
    }

    .sos-recipient:last-child {
        border-bottom: none;
    }

    .sos-recipient-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .sos-small-link {
        display: inline-block;
        background: #e8f5f4;
        color: #087f83;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .sos-small-link:hover {
        background: #d8eeeb;
    }

    /* ===== One-tap SOS + live responses ===== */
    .sos-hero { text-align: center; border-color: #f3d6d6; }
    .sos-big {
        width: 170px; height: 170px; border-radius: 50%; border: none; cursor: pointer;
        background: radial-gradient(circle at 35% 30%, #ff6b6b, #c62828); color: #fff;
        font-size: 36px; font-weight: 800; letter-spacing: 2px;
        box-shadow: 0 0 0 12px rgba(198,40,40,.12), 0 12px 30px rgba(198,40,40,.35);
        transition: transform .15s; margin: 6px 0 14px;
    }
    .sos-big:hover { transform: scale(1.03); }
    .sos-big:disabled { opacity: .6; cursor: wait; transform: none; }
    .sos-live-banner { background: #fff0f0; border: 1px solid #f3cccc; color: #a12f2f; border-radius: 12px; padding: 13px 15px; font-weight: 700; margin-bottom: 15px; text-align: left; }
    .sos-live-banner small { display: block; font-weight: 400; color: #8a4b4b; margin-top: 3px; }
    .sos-live-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 12px; }
    .sos-live-stat { background: #f7fafa; border: 1px solid #e6eeee; border-radius: 10px; padding: 10px; }
    .sos-live-stat strong { display: block; font-size: 20px; }
    .sos-live-stat span { font-size: 11px; color: #819295; }
    .sos-live-contact { display: flex; justify-content: space-between; align-items: center; gap: 10px; border: 1px solid #e9eeee; border-radius: 10px; padding: 11px 13px; margin-bottom: 8px; text-align: left; }
    .sos-live-contact h4 { margin: 0 0 3px; font-size: 13px; }
    .sos-live-contact small { color: #819295; font-size: 11px; }
    .sos-pill { font-size: 11px; font-weight: 700; padding: 6px 10px; border-radius: 20px; white-space: nowrap; }
    .sos-pill.wait { background: #fff6e5; color: #946c24; }
    .sos-pill.ok { background: #e7f5ee; color: #2f7a50; }
    .sos-pill.no { background: #fff0f0; color: #a94444; }
    .sos-live-actions { display: flex; gap: 8px; flex-wrap: wrap; margin-top: 12px; }
    .sos-live-msg { font-size: 12px; color: #557477; margin-top: 10px; min-height: 16px; }

    @media (max-width: 600px) {
        .sos-live-stats { grid-template-columns: 1fr; }

        .sos-card {
            padding: 18px;
        }

        .sos-composer-footer {
            align-items: flex-start;
            flex-direction: column;
        }

        .sos-alternatives {
            grid-template-columns: 1fr;
        }

        .sos-recipient.visible {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<div class="sos-page">

    <a href="{{ route('trusted-contacts.index') }}" class="sos-back">
        &larr; Back to Trusted Contacts
    </a>

    <h1>SOS Preferences</h1>

    <p class="sos-description">
        Customize your emergency message and choose which trusted contacts
        should receive your SOS alerts.
    </p>

    @if(session('success'))
        <div class="sos-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="sos-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- LIVE SOS STATUS: appears after any SOS is sent (reads /api/sos/*) --}}

    <div class="sos-card sos-hero" id="sos-one-tap" style="display:none;">

        <div id="sos-active">
            <div class="sos-live-banner">
                🚨 SOS is active
                <small id="sos-active-since"></small>
            </div>

            <div class="sos-live-stats">
                <div class="sos-live-stat"><strong id="stat-notified">0</strong><span>Contacts notified</span></div>
                <div class="sos-live-stat"><strong id="stat-responded">0</strong><span>Responded</span></div>
                <div class="sos-live-stat"><strong id="stat-escalations">0</strong><span>Re-sends</span></div>
            </div>

            <p id="sos-next-escalation" style="font-size:12px;color:#946c24;margin:0 0 10px;text-align:left;"></p>

            <div id="sos-live-contacts"></div>

            <div class="sos-live-actions">
                <a href="#" target="_blank" rel="noopener" class="sos-small-link" id="sos-tracking-link" style="display:none;">Open my live tracking page</a>
                <button type="button" class="sos-small-link" style="border:none;cursor:pointer;" id="sos-escalate">Re-send now</button>
                <button type="button" class="sos-save" id="sos-resolve">I'm safe – end SOS</button>
            </div>

            <div class="sos-live-msg" id="sos-active-msg"></div>
            <p style="font-size:11px;color:#819295;margin:8px 0 0;text-align:left;" id="sos-live-location"></p>
        </div>

    </div>

    {{-- MESSAGE AND RECIPIENT PREFERENCES --}}

    <form action="{{ route('sos-preferences.update') }}" method="POST"
          id="sos-preferences-form">

        @csrf
        @method('PUT')

        {{-- EMERGENCY MESSAGE --}}

        <div class="sos-card">

            <h2>Your Emergency Message</h2>

            <p class="sos-description">
                Choose a suggested message or write your own.
                You can edit it whenever you need.
            </p>

            <div class="sos-suggestion">

                <span class="sos-suggestion-label">
                    ✦ Suggested emergency message
                </span>

                <div class="sos-suggestion-bubble">
                    {{ $suggestedMessage }}
                </div>

                <button
                    type="button"
                    class="sos-use-suggestion"
                    id="use-sos-suggestion"
                    data-suggestion="{{ $suggestedMessage }}"
                >
                    Use this suggestion
                </button>

            </div>

            <label for="sos-message"
                   style="display:block;font-size:12px;font-weight:700;color:#526d70;margin-bottom:9px;">
                Your message
            </label>

            <div class="sos-composer">

                <textarea
                    id="sos-message"
                    name="preset_message"
                    maxlength="2000"
                    placeholder="Type your emergency message here..."
                >{{ $sosMessage }}</textarea>

                <div class="sos-composer-footer">

                    <span class="sos-char-count">
                        <span id="sos-character-count">{{ mb_strlen($sosMessage) }}</span>/2000 characters
                    </span>

                    <span style="font-size:11px;color:#087f83;">
                        ✎ Editable message
                    </span>

                </div>

            </div>

            <div class="sos-warning" style="background:#f0f8f7;color:#29464b;">
                <label><input type="checkbox" id="include-sos-location" checked>
                    Include my current location in SOS messages and the admin alert log
                </label>
                <p id="sos-location-status" role="status" aria-live="polite" style="margin:8px 0 0;">Location will be requested when you prepare a message.</p>
            </div>

            {{-- MAIN SEND BUTTON --}}

            <button
                type="button"
                class="sos-send-main"
                id="send-telegram-push"
                style="margin-bottom:10px;"
            >
                <span>🚨</span>
                Send SOS Push (Telegram)
            </button>

            <button
                type="button"
                class="sos-send-main"
                id="send-emergency-message"
            >
                <span>➤</span>
                Prepare SMS Messages
            </button>

            <div class="sos-warning">
    SafeRoute prepares a separate SMS message for each selected contact.
    Choose SMS for each contact to open your messaging application.
    You must press Send yourself. Opening the application does not confirm delivery.
</div>

            {{-- ALTERNATIVE PLATFORMS --}}

            <h2 style="font-size:15px;margin-top:23px;">
                Or send through another platform
            </h2>

            <p class="sos-description" style="margin-bottom:12px;">
                Choose an alternative way to share your emergency message.
            </p>

            <div class="sos-alternatives">

                <button type="button" class="sos-platform" id="share-whatsapp">
                    <span>🟢</span> WhatsApp
                </button>

                <button type="button" class="sos-platform" id="share-messenger">
                    <span>💬</span> Messenger
                </button>

                <button type="button" class="sos-platform" id="share-other">
                    <span>↗</span> Other
                </button>

            </div>
            <div id="sos-message-results" style="display:none; margin-top:20px;">

    <h2 style="font-size:15px;">Personalized Emergency Messages</h2>

    <p class="sos-description">
        Each contact has a unique acknowledgement link.
        Choose an action for each contact individually.
    </p>

    <div id="sos-message-results-list"></div>

</div>

        </div>

        {{-- SELECT RECIPIENTS --}}

        <div class="sos-card">

            <h2>Select SOS Recipients</h2>

            <p class="sos-description">
                Choose the trusted contacts you want to include in your
                emergency alert list.
            </p>

            @forelse($contacts as $contact)

               <label class="sos-contact">

    <input
        type="checkbox"
        class="sos-contact-checkbox"
        name="selected_contact_ids[]"
        value="{{ $contact->id }}"
        {{ !$contact->phone_verified_at ? 'disabled' : '' }}
        {{ $contact->phone_verified_at && in_array((string) $contact->id, $selectedIds, true) ? 'checked' : '' }}
    >

    <span>
        <strong>{{ $contact->name }}</strong>

        <small>
            {{ $contact->phone }}

            @if($contact->relationship)
                &middot; {{ $contact->relationship }}
            @endif
        </small>

        @if($contact->phone_verified_at)
            <span class="sos-status verified">
                Phone verified
            </span>
        @else
            <span class="sos-status unverified">
                Verify phone to enable SOS selection
            </span>
        @endif
    </span>

</label>

            @empty

                <div class="sos-empty">
                    You haven't added any trusted contacts yet.
                    Add contacts before configuring SOS recipients.
                </div>

            @endforelse

            <button type="submit" class="sos-save" style="margin-top:20px;">
                Save SOS Preferences
            </button>

        </div>

    </form>

    {{-- SELECTED CONTACTS AND ALTERNATIVE SENDING LINKS --}}

    <div class="sos-card">

        <h2>Selected Emergency Contacts</h2>

        <p class="sos-description">
            You can also open an individual contact's SMS or WhatsApp
            conversation below.
        </p>

        @forelse($contacts as $contact)

            @php
                $cleanPhone = preg_replace('/\D+/', '', $contact->phone);
            @endphp

            <div
                class="sos-recipient {{ in_array((string) $contact->id, $selectedIds, true) ? 'visible' : '' }}"
                data-recipient-id="{{ $contact->id }}"
            >

                <div>
                    <strong>{{ $contact->name }}</strong>

                    <small>{{ $contact->phone }}</small>

                    @if($contact->phone_verified_at)
                        <span class="sos-status verified">Phone verified</span>
                    @else
                        <span class="sos-status unverified">Phone not verified</span>
                    @endif
                </div>

                <div class="sos-recipient-actions">

                    <a
                        class="sos-small-link individual-sms"
                        data-phone="{{ $cleanPhone }}"
                        href="#sos-message-results"
                    >
                        SMS
                    </a>

                    <a
                        class="sos-small-link individual-whatsapp"
                        data-phone="{{ $cleanPhone }}"
                        href="#sos-message-results"
                    >
                        WhatsApp
                    </a>

                </div>

            </div>

        @empty

            <div class="sos-empty">
                No trusted contacts have been added yet.
            </div>

        @endforelse

        @if($contacts->isNotEmpty())
            <div class="sos-empty" id="no-selected-contacts" style="display:none;">
                No contacts are currently selected. Select recipients above.
            </div>
        @endif

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const messageBox = document.getElementById('sos-message');
    const characterCount = document.getElementById('sos-character-count');
    const suggestionButton = document.getElementById('use-sos-suggestion');

    const sendButton = document.getElementById('send-emergency-message');
    const whatsappButton = document.getElementById('share-whatsapp');
    const messengerButton = document.getElementById('share-messenger');
    const otherButton = document.getElementById('share-other');
    const telegramButton = document.getElementById('send-telegram-push');

    const checkboxes = document.querySelectorAll('.sos-contact-checkbox');
    const emptyMessage = document.getElementById('no-selected-contacts');

    const resultsContainer = document.getElementById('sos-message-results');
    const resultsList = document.getElementById('sos-message-results-list');

    if (!messageBox) return;

    const includeLocation = document.getElementById('include-sos-location');
    const locationStatus = document.getElementById('sos-location-status');
    let preparing = false;

    function captureLocation() {
        if (!includeLocation.checked) {
            locationStatus.textContent = 'Location sharing is off.';
            return Promise.resolve({latitude: null, longitude: null});
        }
        locationStatus.textContent = 'Requesting your current location...';
        return new Promise(resolve => {
            const unavailable = () => {
                locationStatus.textContent = 'Location unavailable. You can still send your SOS.';
                resolve({latitude: null, longitude: null});
            };
            if (!navigator.geolocation) return unavailable();
            navigator.geolocation.getCurrentPosition(position => {
                if (!includeLocation.checked) {
                    locationStatus.textContent = 'Location sharing is off.';
                    resolve({latitude: null, longitude: null});
                    return;
                }
                locationStatus.textContent = 'Location captured (approximate accuracy: ' +
                    Math.round(position.coords.accuracy) + ' m).';
                resolve({latitude: position.coords.latitude, longitude: position.coords.longitude});
            }, unavailable, {enableHighAccuracy: true, timeout: 8000, maximumAge: 0});
        });
    }

    const endpoints = {
        telegram: @json(route('sos-preferences.send-telegram')),
        sms: @json(route('sos-preferences.record-sms')),
        whatsapp: @json(route('sos-preferences.record-whatsapp')),
        messenger: @json(route('sos-preferences.record-messenger'))
    };

    function getSelectedContacts() {
        return Array.from(checkboxes)
            .filter(checkbox => checkbox.checked)
            .map(checkbox => document.querySelector(
                '.sos-recipient[data-recipient-id="' + checkbox.value + '"]'
            ))
            .filter(Boolean);
    }

    function getSelectedContactIds() {
        return getSelectedContacts().map(row => row.dataset.recipientId);
    }

    function updateMessage() {
        const message = messageBox.value;

        if (characterCount) {
            characterCount.textContent = message.length;
        }


    }

    function updateRecipients() {
        let selectedCount = 0;

        checkboxes.forEach(checkbox => {
            const row = document.querySelector(
                '.sos-recipient[data-recipient-id="' + checkbox.value + '"]'
            );

            if (row) {
                row.classList.toggle('visible', checkbox.checked);
            }

            if (checkbox.checked) {
                selectedCount++;
            }
        });

        if (sendButton) {
            sendButton.disabled = selectedCount === 0;
        }

        if (telegramButton) {
            telegramButton.disabled = selectedCount === 0;
        }

        if (emptyMessage) {
            emptyMessage.style.display =
                selectedCount === 0 ? 'block' : 'none';
        }
    }

    function getCsrfToken() {
        const token = document.querySelector('meta[name="csrf-token"]');

        if (!token) {
            throw new Error('CSRF token not found. Please refresh the page.');
        }

        return token.getAttribute('content');
    }

    async function recordSosAlert(platform, contactIds, message, location) {
        const response = await fetch(endpoints[platform], {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken()
            },
            credentials: 'same-origin',
            body: JSON.stringify({
                contact_ids: contactIds,
                message: message,
                latitude: location.latitude,
                longitude: location.longitude
            })
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(
                result.message || 'Could not record the SOS alert.'
            );
        }

        return result;
    }

    function createActionButton(label, callback) {
        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = label;
        button.className = 'sos-small-link';
        button.style.border = 'none';
        button.style.cursor = 'pointer';

        button.addEventListener('click', callback);

        return button;
    }

    function renderPersonalizedMessages(links, platform) {
        resultsList.replaceChildren();

        links.forEach(contact => {
            const card = document.createElement('div');

            card.style.padding = '15px 0';
            card.style.borderBottom = '1px solid #edf1f1';

            const name = document.createElement('strong');
            name.textContent = contact.contact_name;

            const phone = document.createElement('small');
            phone.textContent = contact.recipient;
            phone.style.display = 'block';
            phone.style.marginTop = '5px';
            phone.style.color = '#819295';

            const status = document.createElement('small');
            status.textContent = platform === 'telegram'
                ? (contact.delivered ? 'Push delivered via Telegram. Waiting for a response.' : 'Telegram delivery failed.')
                : 'SOS notification recorded; delivery not confirmed.';
            status.style.display = 'block';
            status.style.marginTop = '6px';
            status.style.color = platform === 'telegram'
                ? (contact.delivered ? '#087f83' : '#dc2626')
                : '#946c24';

            const actions = document.createElement('div');
            actions.style.display = 'flex';
            actions.style.flexWrap = 'wrap';
            actions.style.gap = '8px';
            actions.style.marginTop = '12px';

            const encodedMessage = encodeURIComponent(contact.message);
            const cleanPhone = String(contact.recipient).replace(/\D/g, '');

            if (platform === 'sms') {
                const smsLink = document.createElement('a');

                smsLink.className = 'sos-small-link';
                smsLink.textContent = 'Open SMS';
                smsLink.href = 'sms:' + cleanPhone +
                    '?body=' + encodedMessage;

                actions.appendChild(smsLink);
            }

            if (platform === 'whatsapp') {
                const whatsappLink = document.createElement('a');

                whatsappLink.className = 'sos-small-link';
                whatsappLink.textContent = 'Open WhatsApp';
                whatsappLink.href = 'https://wa.me/' + cleanPhone +
                    '?text=' + encodedMessage;
                whatsappLink.target = '_blank';
                whatsappLink.rel = 'noopener noreferrer';

                actions.appendChild(whatsappLink);
            }

            if (platform === 'messenger') {
                actions.appendChild(createActionButton(
                    'Share message',
                    async function () {
                        if (!navigator.share) {
                            alert('Sharing is not supported on this device. Use Copy message instead.');
                            return;
                        }

                        try {
                            await navigator.share({
                                title: 'SafeRoute SOS Alert',
                                text: contact.message
                            });

                            alert(
                                'The sharing process completed. ' +
                                'The recipient and message delivery are not confirmed.'
                            );
                        } catch (error) {
                            if (error.name !== 'AbortError') {
                                alert('Could not open the sharing interface.');
                            }
                        }
                    }
                ));
            }

            actions.appendChild(createActionButton(
                'Copy message',
                async function () {
                    try {
                        await navigator.clipboard.writeText(contact.message);
                        alert('Personalized message copied.');
                    } catch (error) {
                        alert('Clipboard access is unavailable. Use the messaging action instead.');
                    }
                }
            ));

            const acknowledgement = document.createElement('small');
            acknowledgement.textContent = platform === 'telegram'
                ? 'The contact answers with a button in Telegram. It is logged with their response time.'
                : 'A unique acknowledgement link is included in this message.';

            acknowledgement.style.display = 'block';
            acknowledgement.style.marginTop = '10px';
            acknowledgement.style.color = '#087f83';

            card.appendChild(name);
            card.appendChild(phone);
            card.appendChild(status);
            card.appendChild(actions);
            card.appendChild(acknowledgement);

            resultsList.appendChild(card);
        });

        resultsContainer.style.display = 'block';
        resultsContainer.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    async function prepareMessages(platform, button, whatsappWindow = null, individualIds = null) {
        if (preparing) { if (whatsappWindow) whatsappWindow.close(); return; }
        const contactIds = individualIds ?? getSelectedContactIds();
        const message = messageBox.value.trim();

        if (contactIds.length === 0) {
            alert('Please select at least one verified trusted contact.');
            return;
        }

        if (!message) {
            alert('Please enter your emergency message.');
            return;
        }

        preparing = true;
        button.disabled = true;

        const originalText = button.textContent;
        button.textContent = 'Preparing messages...';

        try {
            const location = await captureLocation();
            const result = await recordSosAlert(
                platform,
                contactIds,
                message,
                location
            );

            if (
                !Array.isArray(result.acknowledgement_links) ||
                result.acknowledgement_links.length === 0
            ) {
                throw new Error('No personalized acknowledgement messages were returned.');
            }

            renderPersonalizedMessages(
                result.acknowledgement_links,
                platform
            );

            // Show the live "who responded" panel for this SOS
            if (window.SafeRouteSos && result.alert_id) {
                window.SafeRouteSos.show(result.alert_id, new Date().toISOString(), result.tracking_url, result.trip_id);
            }

            if (platform === 'whatsapp' && whatsappWindow) {
                const firstContact = result.acknowledgement_links[0];
                const cleanPhone = String(firstContact.recipient).replace(/\D/g, '');

                const whatsappUrl = 'https://wa.me/' + cleanPhone +
                    '?text=' + encodeURIComponent(firstContact.message);

                whatsappWindow.location.href = whatsappUrl;
            }

            alert(platform === 'telegram'
                ? result.message
                : 'SOS alert recorded. Personalized messages are ready for ' +
                  result.acknowledgement_links.length +
                  ' contact(s). No message delivery has been confirmed.' +
                  (result.telegram_pushed ? '\n\nTelegram push also sent to ' + result.telegram_pushed + ' contact(s).' : ''));

        } catch (error) {
            if (whatsappWindow && !whatsappWindow.closed) {
                whatsappWindow.close();
            }

            alert(error.message || 'Could not prepare the messages.');
        } finally {
            preparing = false;
            button.disabled = false;
            button.textContent = originalText;
            updateRecipients();
        }
    }

    if (suggestionButton) {
        suggestionButton.addEventListener('click', function () {
            messageBox.value = suggestionButton.dataset.suggestion;
            updateMessage();
            messageBox.focus();
        });
    }

    messageBox.addEventListener('input', updateMessage);

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateRecipients);
    });

    if (sendButton) {
        sendButton.addEventListener('click', function () {
            prepareMessages('sms', sendButton);
        });
    }

    if (whatsappButton) {
    whatsappButton.addEventListener('click', function () {
        if (preparing) return;
        const contactIds = getSelectedContactIds();
        const message = messageBox.value.trim();

        if (contactIds.length === 0) {
            alert('Please select at least one verified trusted contact.');
            return;
        }

        if (!message) {
            alert('Please enter your emergency message.');
            return;
        }

        // Reserve the WhatsApp tab before the asynchronous request.
        const whatsappWindow = window.open('about:blank', '_blank');

        prepareMessages('whatsapp', whatsappButton, whatsappWindow);
    });
}

    if (messengerButton) {
        messengerButton.addEventListener('click', function () {
            prepareMessages('messenger', messengerButton);
        });
    }


if (otherButton) {
    otherButton.addEventListener('click', async function () {
        if (preparing) return;
        const message = messageBox.value.trim();
        if (!message) { alert('Please enter your emergency message.'); return; }
        preparing = true;
        otherButton.disabled = true;
        try {
            const location = await captureLocation();
            const text = location.latitude !== null && location.longitude !== null
                ? message + '\n\nMy location at the time of the SOS alert:\nhttps://www.google.com/maps?q=' + location.latitude + ',' + location.longitude
                : message;
            resultsList.replaceChildren();
            const note = document.createElement('p');
            note.textContent = 'Generic sharing is not recorded in the alert log. Use SMS, WhatsApp or Messenger for recorded alerts.';
            resultsList.appendChild(note);
            if (navigator.share) resultsList.appendChild(createActionButton('Open sharing menu', async () => {
                try { await navigator.share({title: 'SafeRoute SOS Alert', text}); }
                catch (error) { if (error.name !== 'AbortError') alert('Unable to open the sharing menu.'); }
            }));
            resultsList.appendChild(createActionButton('Copy message', async () => {
                try { await navigator.clipboard.writeText(text); alert('Message copied.'); }
                catch (error) { alert('Clipboard access is unavailable.'); }
            }));
            resultsContainer.style.display = 'block';
        } finally { preparing = false; otherButton.disabled = false; }
    });
}


    document.querySelectorAll('.individual-sms, .individual-whatsapp').forEach(link => {
        link.addEventListener('click', event => {
            event.preventDefault();
            const id = link.closest('.sos-recipient').dataset.recipientId;
            if (!getSelectedContactIds().includes(id)) return;
            const platform = link.classList.contains('individual-sms') ? 'sms' : 'whatsapp';
            prepareMessages(platform, link, null, [id]);
        });
    });

    if (telegramButton) {
        telegramButton.addEventListener('click', () => prepareMessages('telegram', telegramButton));
    }

    updateMessage();
    updateRecipients();

});
</script>

{{-- One-tap SOS: talks to the same JSON API used in Postman --}}
<script>
(function () {
    const API = @json(url('/api'));
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    const $ = id => document.getElementById(id);
    let alertId = null, tripId = null, pollTimer = null, locTimer = null;

    // All requests go to the same JSON API used in Postman (session-authenticated via Sanctum).
    async function api(method, path, body) {
        const res = await fetch(API + path, {
            method,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrf
            },
            body: body ? JSON.stringify(body) : undefined
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw Object.assign(new Error(data.message || ('Request failed (' + res.status + ')')), { status: res.status, data });
        return data;
    }

    function getPosition() {
        if (!(document.getElementById('include-sos-location')?.checked ?? true) || !navigator.geolocation) return Promise.resolve(null);
        return new Promise(resolve => navigator.geolocation.getCurrentPosition(
            p => resolve({ latitude: p.coords.latitude, longitude: p.coords.longitude }),
            () => resolve(null),
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 0 }
        ));
    }

    function fmtTime(iso) { return iso ? new Date(iso).toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' }) : ''; }

    function showActive(id, since, trackingUrl, trip) {
        alertId = id; tripId = trip || null;
        $('sos-one-tap').style.display = 'block';
        $('sos-active-since').textContent = since ? 'Triggered at ' + fmtTime(since) : '';
        if (trackingUrl) { $('sos-tracking-link').href = trackingUrl; $('sos-tracking-link').style.display = 'inline-flex'; }
        refresh();
        clearInterval(pollTimer); pollTimer = setInterval(refresh, 5000);
        startLiveLocation();
    }

    function showIdle(msg) {
        clearInterval(pollTimer); clearInterval(locTimer);
        alertId = null; tripId = null;
        $('sos-one-tap').style.display = 'none';
        if (msg) alert(msg);
    }

    // Who has responded and when
    async function refresh() {
        if (!alertId) return;
        try {
            const d = await api('GET', '/sos/' + alertId + '/acknowledgements');
            if (d.alert_status !== 'active') return showIdle('This SOS has ended.');

            $('stat-notified').textContent = d.summary.notified;
            $('stat-responded').textContent = d.summary.responded;
            $('stat-escalations').textContent = d.summary.escalation_count;
            $('sos-next-escalation').textContent = d.summary.next_escalation_at
                ? 'No response yet. The alert will be re-sent and the next contact notified at ' + fmtTime(d.summary.next_escalation_at) + '.'
                : '';
            $('sos-escalate').style.display = d.summary.responded > 0 ? 'none' : 'inline-flex';

            const list = $('sos-live-contacts');
            list.replaceChildren();
            d.contacts.forEach(c => {
                const row = document.createElement('div'); row.className = 'sos-contact';
                const left = document.createElement('div');
                const h = document.createElement('h4'); h.textContent = (c.priority_order ? '#' + c.priority_order + ' ' : '') + (c.name || 'Contact');
                const s = document.createElement('small');
                s.textContent = 'Notified ' + fmtTime(c.notified_at) + (c.resend_count ? ' · re-sent ' + c.resend_count + '×' : '');
                left.append(h, s);
                const pill = document.createElement('span');
                if (c.has_responded) {
                    pill.className = 'sos-pill ' + (c.response === 'unable_to_help' ? 'no' : 'ok');
                    pill.textContent = (c.response_label || 'Responded') + ' · ' + fmtTime(c.responded_at) + ' (' + c.response_time_seconds + 's)';
                } else {
                    pill.className = 'sos-pill wait';
                    pill.textContent = c.telegram_connected ? 'Waiting…' : 'Waiting (not on Telegram)';
                }
                row.append(left, pill);
                list.appendChild(row);
            });
        } catch (e) {
            $('sos-active-msg').textContent = e.message;
        }
    }

    // Live tracking: keep sending the commuter's location to the trip while SOS is active
    function startLiveLocation() {
        clearInterval(locTimer);
        if (!tripId) { $('sos-live-location').textContent = 'No active trip, so live tracking is off.'; return; }
        const send = async () => {
            const pos = await getPosition();
            if (!pos) { $('sos-live-location').textContent = 'Location unavailable.'; return; }
            try {
                await api('POST', '/trips/' + tripId + '/location', pos);
                $('sos-live-location').textContent = 'Live location shared at ' + fmtTime(new Date().toISOString()) + '.';
            } catch (e) { $('sos-live-location').textContent = e.message; }
        };
        send(); locTimer = setInterval(send, 30000);
    }

    $('sos-escalate').addEventListener('click', async () => {
        try {
            const d = await api('POST', '/sos/' + alertId + '/escalate', { force: true });
            $('sos-active-msg').textContent = d.message + (d.next_contact_notified ? ' Added: ' + d.next_contact_notified.name + '.' : '');
            refresh();
        } catch (e) { $('sos-active-msg').textContent = e.message; }
    });

    $('sos-resolve').addEventListener('click', async () => {
        if (!await srConfirm('End the SOS and tell SafeRoute you are safe?')) return;
        try {
            await api('PATCH', '/sos/' + alertId + '/resolve');
            showIdle('SOS ended. Glad you are safe.');
        } catch (e) { $('sos-active-msg').textContent = e.message; }
    });

    // The SMS / WhatsApp / Messenger / Telegram buttons call this after an SOS is sent
    window.SafeRouteSos = { show: (id, since, trackingUrl, trip) => showActive(id, since, trackingUrl, trip) };

    // On page load, resume an SOS that is still active
    api('GET', '/sos/active').then(d => {
        if (d.active) {
            showActive(d.alert.id, d.alert.triggered_at, d.alert.tracking_url, d.alert.trip_id);
            $('sos-active-msg').textContent = 'This SOS was started earlier (#' + d.alert.id + ') and is still open. Nothing new was sent. Press "I\'m safe – end SOS" to close it.';
        }
    }).catch(e => { if (e.status === 401) console.warn('SafeRoute: /api session not recognised. Check statefulApi() and SANCTUM_STATEFUL_DOMAINS.'); });
})();
</script>

@endsection
