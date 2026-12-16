@extends('layouts.app')

@section('title', 'Trusted Contacts | SafeRoute')

@push('styles')
<style>
    .tc-page {
        max-width: 1400px;
        margin: 0 auto;
        color: #29464b;
    }

    .tc-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .tc-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 7px;
        color: #203f44;
        letter-spacing: -.7px;
    }

    .tc-header p {
        margin: 0;
        color: #819295;
        font-size: 14px;
    }

    .tc-header-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        background: #e2f3f2;
        color: #087f83;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
    }

    .tc-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 25px;
    }

    .tc-stat {
        background: white;
        border: 1px solid #e9eeee;
        border-radius: 13px;
        padding: 19px 21px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .tc-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .tc-stat-icon.teal {
        background: #e5f5f3;
        color: #087f83;
    }

    .tc-stat-icon.blue {
        background: #edf2ff;
        color: #5575bd;
    }

    .tc-stat-icon.green {
        background: #eaf6ee;
        color: #39845a;
    }

    .tc-stat strong {
        display: block;
        font-size: 22px;
        color: #29464b;
    }

    .tc-stat span {
        display: block;
        color: #8a999b;
        font-size: 12px;
        margin-top: 3px;
    }

    .tc-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(300px, .85fr);
        gap: 22px;
        align-items: start;
    }

    .tc-card {
        background: #fff;
        border: 1px solid #e8eeee;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 21px;
        box-shadow: 0 4px 15px rgba(32,63,68,.035);
    }

    .tc-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .tc-card-heading h2 {
        font-size: 17px;
        color: #29464b;
        margin: 0 0 5px;
    }

    .tc-card-heading p {
        font-size: 12px;
        color: #94a1a3;
        margin: 0;
    }

    .tc-heading-icon {
        width: 39px;
        height: 39px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #e8f5f4;
        color: #087f83;
        font-size: 19px;
        flex-shrink: 0;
    }

    .tc-contact-list {
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .tc-contact {
        border: 1px solid #e9eeee;
        border-radius: 12px;
        padding: 16px;
        transition: border-color .2s, box-shadow .2s;
    }

    .tc-contact:hover {
        border-color: #b9ddda;
        box-shadow: 0 4px 13px rgba(8,127,131,.05);
    }

    .tc-contact-top {
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .tc-avatar {
        width: 45px;
        height: 45px;
        border-radius: 13px;
        background: #e5f4f3;
        color: #087f83;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .tc-contact-main {
        flex: 1;
        min-width: 0;
    }

    .tc-contact-main h3 {
        font-size: 14px;
        margin: 2px 0 6px;
        color: #29464b;
    }

    .tc-contact-detail {
        color: #849396;
        font-size: 12px;
        line-height: 1.8;
        overflow-wrap: anywhere;
    }

    .tc-priority {
        font-size: 11px;
        background: #f0f4f4;
        color: #61777a;
        padding: 5px 9px;
        border-radius: 20px;
        white-space: nowrap;
    }

    .tc-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 10px;
    }

    .tc-badge {
        font-size: 10px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f0f3f3;
        color: #748487;
        font-weight: 600;
    }

    .tc-badge.active {
        background: #e7f5ee;
        color: #39845a;
    }

    .tc-badge.verified {
        background: #e4f4f2;
        color: #087f83;
    }

    .tc-contact-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 14px;
        padding-top: 12px;
        border-top: 1px solid #f0f3f3;
    }

    .tc-btn {
        border: none;
        border-radius: 7px;
        padding: 8px 12px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .tc-btn-edit {
        background: #eaf5f4;
        color: #087f83;
    }

    .tc-btn-delete {
        background: #fff0f0;
        color: #c05a5a;
    }

    .tc-btn-primary {
        background: #087f83;
        color: white;
        padding: 11px 17px;
        font-size: 12px;
    }

    .tc-btn-primary:hover {
        background: #06696d;
    }

    .tc-edit-panel {
        display: none;
        margin-top: 15px;
        padding: 16px;
        background: #f7fafa;
        border: 1px solid #e6eeee;
        border-radius: 10px;
    }

    .tc-edit-panel.open {
        display: block;
    }

    .tc-form-group {
        margin-bottom: 14px;
    }

    .tc-form-group label {
        display: block;
        font-size: 11px;
        font-weight: 700;
        color: #61777a;
        margin-bottom: 7px;
    }

    .tc-form-group input,
    .tc-form-group textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #dfe8e8;
        border-radius: 8px;
        background: #fff;
        color: #29464b;
        font-size: 12px;
        outline: none;
    }

    .tc-form-group input:focus {
        border-color: #087f83;
        box-shadow: 0 0 0 3px rgba(8,127,131,.08);
    }

    .tc-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0 12px;
    }

    .tc-checkbox {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 11px;
        color: #657b7e;
        margin: 12px 0;
    }

    .tc-checkbox input {
        accent-color: #087f83;
    }

    .tc-otp-box {
        margin-top: 15px;
        padding: 16px;
        background: #f5f9f9;
        border: 1px solid #e4eeee;
        border-radius: 10px;
    }

    .tc-otp-box h4 {
        font-size: 14px;
        font-weight: 700;
        color: #087f83;
        margin: 0 0 7px;
    }

    .tc-otp-box p {
        font-size: 11px;
        color: #819295;
        line-height: 1.6;
        margin: 0 0 12px;
    }

    .tc-otp-input {
        width: 165px;
        max-width: 100%;
        padding: 10px 12px;
        border: 1px solid #dfe8e8;
        border-radius: 7px;
        font-size: 13px;
        letter-spacing: 3px;
        margin-right: 7px;
    }

    .tc-otp-row {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
        align-items: center;
    }

    .tc-otp-note {
        display: block;
        margin-top: 13px;
        color: #819295;
        font-size: 11px;
        line-height: 1.7;
    }

    .tc-otp-timer {
        margin-top: 10px;
        font-size: 11px;
        color: #946c24;
    }

    .tc-empty {
        text-align: center;
        padding: 35px 15px;
        background: #f8fbfb;
        border-radius: 11px;
        color: #819295;
        font-size: 13px;
    }

    .tc-empty-icon {
        font-size: 27px;
        margin-bottom: 10px;
        color: #087f83;
    }

    .tc-alert {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .tc-alert-success {
        background: #e9f6ee;
        color: #367b53;
        border: 1px solid #d1eadb;
    }

    .tc-alert-error {
        background: #fff0f0;
        color: #a94444;
        border: 1px solid #f0d4d4;
    }

    @media (max-width: 950px) {
        .tc-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .tc-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .tc-header h1 {
            font-size: 23px;
        }

        .tc-card {
            padding: 17px;
        }

        .tc-form-grid {
            grid-template-columns: 1fr;
        }

        .tc-contact-top {
            flex-wrap: wrap;
        }
    }
</style>
@endpush

@section('content')

@php
    $selectedCount = $contacts->filter(
        fn ($contact) => $contact->is_selected_for_sos && $contact->phone_verified_at
    )->count();

    $verifiedCount = $contacts->whereNotNull('phone_verified_at')->count();
@endphp

<div class="tc-page">

    <div class="tc-header">
        <div>
            <h1>Trusted Contacts</h1>
            <p>Your emergency network, organized in one place.</p>
        </div>
        <div class="tc-header-icon">♡</div>
    </div>

    @if(session('success'))
        <div class="tc-alert tc-alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('telegram_link'))
        @php
            $tgLink = session('telegram_link');
            $tgText = 'Hi! Please tap this link and press START so you get my SafeRoute SOS alerts on Telegram: ' . $tgLink;
        @endphp
        <div class="tc-alert tc-alert-success">
            <strong>Telegram link for {{ session('telegram_link_contact') }} created!</strong>

            <p style="margin: 8px 0;">
                Send this link to your trusted contact. They tap it and press
                <b>Start</b> in Telegram to receive your SOS alerts. Valid for 24 hours.
            </p>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <input
                    type="text"
                    id="telegramLink"
                    value="{{ $tgLink }}"
                    readonly
                    onclick="this.select()"
                    style="flex:1; min-width:200px; padding:10px; border:1px solid #cbdada; border-radius:6px;"
                >

                <button
                    type="button"
                    class="tc-btn tc-btn-edit"
                    onclick="copyTelegramLink()">
                    Copy Link
                </button>

                <a
                    class="tc-btn tc-btn-edit"
                    target="_blank"
                    rel="noopener"
                    href="https://wa.me/{{ session('telegram_link_phone') }}?text={{ rawurlencode($tgText) }}">
                    Send via WhatsApp
                </a>

                <a
                    class="tc-btn tc-btn-edit"
                    href="sms:+{{ session('telegram_link_phone') }}?body={{ rawurlencode($tgText) }}">
                    Send via SMS
                </a>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="tc-alert tc-alert-error">
            Please check the following:
            <ul style="margin:8px 0 0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}

    <div class="tc-stats">

        <div class="tc-stat">
            <div class="tc-stat-icon teal">♡</div>
            <div>
                <strong>{{ $contacts->count() }}</strong>
                <span>Total contacts</span>
            </div>
        </div>

        <div class="tc-stat">
            <div class="tc-stat-icon green">✓</div>
            <div>
                <strong>{{ $selectedCount }}</strong>
                <span>Selected for SOS</span>
            </div>
        </div>

        <div class="tc-stat">
            <div class="tc-stat-icon blue">⌕</div>
            <div>
                <strong>{{ $verifiedCount }}</strong>
                <span>Verified phone numbers</span>
            </div>
        </div>

    </div>

    <div class="tc-layout">

        {{-- LEFT COLUMN: CONTACT LIST --}}

        <div>
            <div class="tc-card">

                <div class="tc-card-heading">
                    <div>
                        <h2>Your Emergency Network</h2>
                        <p>Manage the people you trust.</p>
                    </div>
                    <div class="tc-heading-icon">♧</div>
                </div>

                @if($contacts->count())

                    <div class="tc-contact-list">

                        @foreach($contacts as $contact)

                            <div class="tc-contact">

                                <div class="tc-contact-top">

                                    <div class="tc-avatar">
                                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                                    </div>

                                    <div class="tc-contact-main">

                                        <h3>{{ $contact->name }}</h3>

                                        <div class="tc-contact-detail">
                                            ☎ {{ $contact->phone }}<br>

                                            @if($contact->email)
                                                ✉ {{ $contact->email }}<br>
                                            @endif

                                            @if($contact->relationship)
                                                {{ $contact->relationship }}
                                            @endif
                                        </div>

                                        <div class="tc-badges">

                                            <span class="tc-priority">
                                                Priority {{ $contact->priority_order }}
                                            </span>

                                            @if($contact->is_selected_for_sos && $contact->phone_verified_at)
                                                <span class="tc-badge active">
                                                    SOS recipient
                                                </span>
                                            @else
                                                <span class="tc-badge">
                                                    Not selected
                                                </span>
                                            @endif

                                            @if($contact->phone_verified_at)
                                                <span class="tc-badge verified">
                                                    ✓ Development verified
                                                </span>
                                            @else
                                                <span class="tc-badge">
                                                    Not verified
                                                </span>
                                            @endif

                                        </div>

                                    </div>
                                </div>

                                {{-- CONTACT ACTIONS --}}

                                <div class="tc-contact-actions">

                                    <button
                                        type="button"
                                        class="tc-btn tc-btn-edit"
                                        onclick="toggleContactEdit({{ $contact->id }})">
                                        Edit contact
                                    </button>
                                    @if($contact->phone_verified_at)
                                        @if($contact->telegram_chat_id)
                                            <span class="tc-btn" style="background:#e6f6f6;color:#087f83;cursor:default;">✅ Telegram connected</span>
                                        @endif
                                        <form
                                            action="{{ route('trusted-contacts.telegram-link', $contact->id) }}"
                                            method="POST">
                                            @csrf
                                            <button type="submit" class="tc-btn tc-btn-primary">
                                                {{ $contact->telegram_chat_id ? 'Re-link Telegram' : 'Connect Telegram' }}
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        action="{{ route('trusted-contacts.destroy', $contact->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Remove this trusted contact?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="tc-btn tc-btn-delete">
                                            Remove
                                        </button>
                                    </form>

                                </div>

                                {{-- EDIT CONTACT PANEL --}}

                                <div class="tc-edit-panel" id="edit-{{ $contact->id }}">

                                    <form
                                        action="{{ route('trusted-contacts.update', $contact->id) }}"
                                        method="POST">

                                        @csrf
                                        @method('PUT')

                                        <div class="tc-form-grid">

                                            <div class="tc-form-group">
                                                <label>Full name</label>
                                                <input
                                                    type="text"
                                                    name="name"
                                                    value="{{ $contact->name }}"
                                                    required>
                                            </div>

                                            <div class="tc-form-group">
                                                <label>Phone number</label>
                                                <input
                                                    type="text"
                                                    name="phone"
                                                    value="{{ $contact->phone }}"
                                                    required>
                                            </div>

                                            <div class="tc-form-group">
                                                <label>Email address</label>
                                                <input
                                                    type="email"
                                                    name="email"
                                                    value="{{ $contact->email }}">
                                            </div>

                                            <div class="tc-form-group">
                                                <label>Relationship</label>
                                                <input
                                                    type="text"
                                                    name="relationship"
                                                    value="{{ $contact->relationship }}">
                                            </div>

                                            <div class="tc-form-group">
                                                <label>Priority order</label>
                                                <input
                                                    type="number"
                                                    name="priority_order"
                                                    min="1"
                                                    value="{{ $contact->priority_order }}"
                                                    required>
                                            </div>

                                        </div>

                                        <label class="tc-checkbox">
                                            <input
                                                type="checkbox"
                                                name="is_selected_for_sos"
                                                value="1"
                                                {{ $contact->is_selected_for_sos && $contact->phone_verified_at ? 'checked' : '' }}
                                                {{ !$contact->phone_verified_at ? 'disabled' : '' }}>

                                            Include this person in SOS alerts
                                        </label>

                                        @if(!$contact->phone_verified_at)
                                            <small style="display:block;color:#946c24;margin-bottom:12px;">
                                                Verify this phone number before selecting this contact for SOS.
                                            </small>
                                        @endif

                                        <button type="submit" class="tc-btn tc-btn-primary">
                                            Save changes
                                        </button>

                                    </form>

                                </div>

                                {{-- PHONE VERIFICATION --}}

                                @if(!$contact->phone_verified_at)

                                    <div class="tc-otp-box">

                                        <h4>Verify Phone Number</h4>

                                        <p>
                                            Verify this contact's phone number before including
                                            them in your emergency recipient list.
                                        </p>

                                        {{-- GENERATE OTP FORM --}}

                                        <form
                                            action="{{ route('trusted-contacts.send-code', $contact->id) }}"
                                            method="POST"
                                            style="margin-bottom:13px;">

                                            @csrf

                                            <button type="submit" class="tc-btn tc-btn-primary">
                                                Generate test OTP
                                            </button>

                                        </form>

                                        {{-- VERIFY OTP FORM --}}

                                        <form
                                            action="{{ route('trusted-contacts.verify-code', $contact->id) }}"
                                            method="POST">

                                            @csrf

                                            <div class="tc-otp-row">

                                                <input
                                                    type="text"
                                                    name="otp"
                                                    class="tc-otp-input"
                                                    maxlength="6"
                                                    minlength="6"
                                                    pattern="[0-9]{6}"
                                                    inputmode="numeric"
                                                    autocomplete="one-time-code"
                                                    placeholder="6-digit code"
                                                    required>

                                                <button type="submit" class="tc-btn tc-btn-primary">
                                                    Verify test code
                                                </button>

                                            </div>

                                        </form>

                                        {{-- OTP EXPIRY COUNTDOWN --}}

                                        @if(
                                            $contact->latestVerification &&
                                            !$contact->latestVerification->verified_at &&
                                            $contact->latestVerification->expires_at->isFuture()
                                        )
                                            <div
                                                class="tc-otp-timer"
                                                data-expiry="{{ $contact->latestVerification->expires_at->timestamp }}">

                                                Code expires in:
                                                <strong class="otp-countdown">--:--</strong>

                                            </div>
                                        @endif

                                        {{-- DEVELOPMENT NOTICE --}}

                                        <small class="tc-otp-note">
                                            <strong>Development testing only:</strong>
                                            The OTP is recorded in
                                            storage/logs/laravel.log, not sent by SMS.
                                            Successful entry simulates verification and does
                                            not prove that the contact owns this phone number.
                                        </small>

                                    </div>

                                @endif

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="tc-empty">
                        <div class="tc-empty-icon">♡</div>
                        <strong>No trusted contacts yet</strong>
                        <p>Add your first contact using the form on this page.</p>
                    </div>

                @endif

            </div>
        </div>

        {{-- RIGHT COLUMN: ADD CONTACT AND SOS SETTINGS --}}

        <div>

            {{-- ADD CONTACT CARD --}}

            <div class="tc-card">

                <div class="tc-card-heading">
                    <div>
                        <h2>Add a Contact</h2>
                        <p>Grow your emergency network.</p>
                    </div>
                    <div class="tc-heading-icon">＋</div>
                </div>

                <form
                    action="{{ route('trusted-contacts.store') }}"
                    method="POST">

                    @csrf

                    <div class="tc-form-group">
                        <label>Full name *</label>
                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="e.g. Rahim Ahmed"
                            required>
                    </div>

                    <div class="tc-form-group">
                        <label>Phone number *</label>
                        <input
                            type="text"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="e.g. 01712345678"
                            required>
                    </div>

                    <div class="tc-form-group">
                        <label>Email address</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter email address">
                    </div>

                    <div class="tc-form-group">
                        <label>Relationship</label>
                        <input
                            type="text"
                            name="relationship"
                            value="{{ old('relationship') }}"
                            placeholder="Family, friend, etc.">
                    </div>

                    <p style="font-size:11px;color:#819295;line-height:1.7;margin:12px 0;">
                        After adding this contact, verify their phone number
                        before selecting them as an SOS recipient.
                    </p>

                    <button
                        type="submit"
                        class="tc-btn tc-btn-primary"
                        style="width:100%;margin-top:10px;">

                        + Add trusted contact

                    </button>

                </form>

            </div>

            {{-- SOS PREFERENCES LINK --}}

            <div class="tc-card">

                <div class="tc-card-heading">
                    <div>
                        <h2>Emergency Alert Settings</h2>
                        <p>Customize your SOS message and recipients.</p>
                    </div>

                    <div class="tc-heading-icon">⚙</div>
                </div>

                <div style="
                    background:#f0f8f7;
                    border:1px solid #dcefed;
                    padding:13px;
                    border-radius:9px;
                    color:#557477;
                    font-size:12px;
                    line-height:1.7;
                    margin-bottom:17px;">

                    Manage your emergency message and select which
                    verified trusted contacts should receive your
                    SOS alerts.

                </div>

                <a
                    href="{{ route('sos-preferences.index') }}"
                    class="tc-btn tc-btn-primary"
                    style="width:100%;">

                    Manage SOS Preferences →

                </a>

            </div>

        </div>

    </div>

</div>

{{-- PAGE JAVASCRIPT --}}

<script>
    function copyTelegramLink() {
        const input = document.getElementById('telegramLink');

        if (!input) {
            return;
        }

        navigator.clipboard.writeText(input.value)
            .then(() => {
                alert('Telegram link copied!');
            })
            .catch(() => {
                input.select();
                document.execCommand('copy');
                alert('Telegram link copied!');
            });
    }

    function toggleContactEdit(id) {
        const panel = document.getElementById('edit-' + id);

        if (panel) {
            panel.classList.toggle('open');
        }
    }

    // OTP expiry countdown
    document.querySelectorAll('.tc-otp-timer').forEach(function (timer) {

        const expiry = parseInt(timer.dataset.expiry, 10);
        const display = timer.querySelector('.otp-countdown');

        function updateCountdown() {

            const now = Math.floor(Date.now() / 1000);
            const remaining = expiry - now;

            if (remaining <= 0) {
                display.textContent = 'Expired';
                return;
            }

            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;

            display.textContent =
                String(minutes).padStart(2, '0') +
                ':' +
                String(seconds).padStart(2, '0');
        }

        updateCountdown();

        const interval = setInterval(function () {
            updateCountdown();

            if (expiry <= Math.floor(Date.now() / 1000)) {
                clearInterval(interval);
            }
        }, 1000);

    });
</script>

@endsection
