
@extends('layouts.app')

@section('title', 'Enable SafeRoute Notifications')

@section('content')
<div
    class="push-register-page"
    data-push-register
    data-register-url="{{ route('trusted-contacts.push-register.store', ['token' => $token]) }}"
>
    <div class="push-register-card">

        <div class="push-icon">🔔</div>

        <h1>Enable SafeRoute Notifications</h1>

        <p class="push-intro">
            <strong>{{ $contact->name }}</strong> has invited you to
            receive emergency notifications through SafeRoute.
        </p>

        <p class="push-description">
            When {{ $contact->user->name }} sends an SOS alert,
            you can receive a notification on this device.
        </p>

        <button type="button" id="enablePushButton">
            Enable Notifications
        </button>

        <p id="pushRegistrationStatus" role="status">
            Click the button to enable notifications on this device.
        </p>

    </div>
</div>

<style>
    .push-register-page {
        min-height: 70vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .push-register-card {
        width: 100%;
        max-width: 480px;
        background: white;
        padding: 35px;
        border-radius: 14px;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    }

    .push-icon {
        font-size: 42px;
        margin-bottom: 15px;
    }

    .push-register-card h1 {
        color: #075e68;
        font-size: 24px;
        margin-bottom: 18px;
    }

    .push-intro,
    .push-description {
        color: #607579;
        line-height: 1.7;
        margin-bottom: 15px;
    }

    #enablePushButton {
        width: 100%;
        padding: 13px;
        margin-top: 15px;
        border: none;
        border-radius: 8px;
        background: #087f83;
        color: white;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
    }

    #enablePushButton:hover {
        background: #075e68;
    }

    #enablePushButton:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    #pushRegistrationStatus {
        margin-top: 18px;
        color: #607579;
        font-size: 14px;
        line-height: 1.5;
    }
</style>
@endsection

