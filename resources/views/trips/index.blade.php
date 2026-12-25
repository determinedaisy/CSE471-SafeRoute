@extends('layouts.app')

@section('title', 'Trip Planner | SafeRoute')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
/* Scoped to Trip Planner: no changes to the shared application layout. */
.trip-page {
    --sr-ink: #19303b;
    --sr-muted: #64757d;
    --sr-line: #dce5e8;
    --sr-teal: #236d69;
    --sr-teal-dark: #195953;
    --sr-teal-soft: #e7f4f0;
    --sr-blue: #4b8ca6;
    --sr-blue-dark: #3b758e;
    width: min(1440px, 100%);
    margin: 0 auto;
    color: var(--sr-ink);
    font-size: 14px;
    line-height: 1.45;
}
.trip-page *, .trip-page *::before, .trip-page *::after { box-sizing: border-box; }
.trip-page [hidden] { display: none !important; }
.trip-main { width: 100%; min-width: 0; padding: 24px 12px 36px; }
.trip-header { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 20px; }
.trip-header > .sr-icon { width: 30px; height: 30px; color: var(--sr-teal); margin-top: 3px; }
.trip-header h1 { color: var(--sr-teal-dark); font-size: 30px; line-height: 1.2; font-weight: 750; margin: 0 0 4px; }
.trip-header p { color: var(--sr-muted); font-size: 14px; margin: 0; }
.sr-icon { width: 19px; height: 19px; flex: 0 0 auto; stroke: currentColor; fill: none; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; vertical-align: middle; }
.trip-message { display: none; padding: 11px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; overflow-wrap: anywhere; }
.trip-error { background: #fff1f1; color: #922b2b; }
.trip-success { background: #e8f7ee; color: #236b44; }

/* Two equal-width, independently sized columns. */
.trip-workspace { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; align-items: start; }
.trip-column { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
.trip-panel { background: #fff; border: 1px solid var(--sr-line); border-radius: 12px; padding: 18px; margin: 0; min-width: 0; height: auto; }
.trip-panel h2, .settings-heading { display: flex; align-items: center; gap: 8px; color: var(--sr-teal-dark); font-size: 18px; line-height: 1.25; font-weight: 750; margin: 0 0 16px; }
.trip-panel h2 .sr-icon, .settings-heading .sr-icon { width: 21px; height: 21px; color: var(--sr-teal); }
.trip-form { display: flex; flex-direction: column; gap: 12px; margin: 0; }
.trip-field { display: grid; grid-template-columns: 100px minmax(0, 1fr); gap: 5px 10px; align-items: center; min-width: 0; }
.trip-field > label { color: var(--sr-ink); font-size: 13px; font-weight: 650; }
.autocomplete-host { position: relative; width: 100%; min-width: 0; padding: 0; border: 0; background: transparent; box-shadow: none; }
.autocomplete-host input { display: block; width: 100%; min-width: 0; min-height: 41px; padding: 9px 11px; border: 1px solid #cbd8dc; border-radius: 7px; background: #fff; color: var(--sr-ink); font: inherit; font-size: 13px; }
.autocomplete-host input:focus { border-color: #438b83; outline: 2px solid rgba(35,109,105,.12); }
.autocomplete-suggestions { position: absolute; z-index: 1200; top: calc(100% + 4px); left: 0; right: 0; max-height: 240px; overflow-y: auto; border: 1px solid #d3dfe2; border-radius: 8px; background: #fff; box-shadow: 0 8px 24px rgba(20,45,55,.14); }
.autocomplete-suggestion { display: block; width: 100%; padding: 10px 12px; border: 0; border-bottom: 1px solid #edf1f2; background: #fff; color: var(--sr-ink); text-align: left; font: inherit; font-size: 12px; line-height: 1.4; cursor: pointer; }
.autocomplete-suggestion:last-child { border-bottom: 0; }
.autocomplete-suggestion:hover, .autocomplete-suggestion:focus { background: #edf6f4; outline: none; }
.autocomplete-suggestion small { display: block; margin-top: 2px; color: var(--sr-muted); font-size: 11px; }
.autocomplete-empty { padding: 10px 12px; color: var(--sr-muted); font-size: 12px; }
#startSelected, #destinationSelected { grid-column: 2; color: var(--sr-muted); font-size: 11px; line-height: 1.35; overflow-wrap: anywhere; }
#startSelected:empty, #destinationSelected:empty { display: none; }
.trip-mode-select { display: none !important; }
.trip-mode-buttons { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 7px; }
.trip-mode-button { min-width: 0; min-height: 41px; display: flex; align-items: center; justify-content: center; gap: 6px; padding: 8px 4px; border: 1px solid var(--sr-line); border-radius: 8px; background: #f7f9fa; color: var(--sr-ink); font-size: 12px; font-weight: 650; cursor: pointer; white-space: nowrap; }
.trip-mode-button .sr-icon { width: 16px; height: 16px; }
.trip-mode-button:hover { border-color: #82b5ac; }
.trip-mode-button.active { background: #dcefeb; border-color: #a5cec5; color: var(--sr-teal-dark); }
.trip-btn { display: inline-flex; justify-content: center; align-items: center; gap: 7px; min-height: 41px; border: 1px solid transparent; border-radius: 8px; padding: 9px 14px; background: var(--sr-blue); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; transition: background .15s ease; }
.trip-btn:hover:not(:disabled) { background: var(--sr-blue-dark); }
.trip-btn:disabled { background: #e0e5e9; border-color: #e0e5e9; color: #687b89; opacity: 1; cursor: not-allowed; }
.trip-secondary { background: #fff; color: var(--sr-teal-dark); border-color: #a6c3c8; }
.trip-secondary:hover:not(:disabled) { background: #eaf4f4; }
.trip-find-button { width: 100%; margin-top: 4px; }
.trip-page button:focus-visible, .trip-page input:focus-visible, .trip-page summary:focus-visible { outline: 2px solid #36857f; outline-offset: 2px; }
.trip-page input[type=checkbox], .trip-page input[type=radio] { accent-color: var(--sr-teal); cursor: pointer; width: 17px; height: 17px; flex: 0 0 auto; margin: 0; }

/* Check-in and contacts, without nested boxes or long paragraphs. */
.trip-settings { border-top: 1px solid var(--sr-line); padding-top: 14px; margin-top: 2px; min-width: 0; }
.settings-heading { font-size: 16px; margin-bottom: 11px; }
.checkin-settings-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 14px; align-items: start; }
.deadline-input-row { display: flex; flex-wrap: wrap; gap: 6px 8px; align-items: center; }
.deadline-input-row label { font-size: 12px; font-weight: 650; width: 100%; }
#checkinMinutes { width: 76px; min-height: 34px; padding: 6px 8px; border: 1px solid #bdccd0; border-radius: 6px; background: #fff; color: var(--sr-ink); font: inherit; }
#checkinMinutes:disabled { background: #edf1f2; color: var(--sr-muted); }
.deadline-unit { color: var(--sr-muted); font-size: 12px; }
.checkin-demo-row { display: flex; align-items: center; gap: 8px; cursor: pointer; margin-top: 10px; font-size: 12px; }
.checkin-demo-row small { color: var(--sr-muted); }
.checkin-summary { display: flex; flex-direction: column; gap: 7px; border-left: 1px solid var(--sr-line); padding-left: 12px; min-width: 0; font-size: 12px; }
.checkin-summary-line { display: flex; align-items: flex-start; gap: 7px; }
.checkin-summary-line .sr-icon { width: 16px; height: 16px; color: var(--sr-teal); margin-top: 1px; }
.checkin-summary-line strong { color: var(--sr-teal-dark); font-weight: 700; }
.reset-checkin { padding: 0; border: none; background: none; color: var(--sr-teal); font-size: 11px; text-decoration: underline; cursor: pointer; }
.contact-list { display: grid; gap: 7px; }
.contact-card { display: flex; align-items: center; gap: 11px; padding: 9px 12px; border: 1px solid var(--sr-line); background: #fafbfc; border-radius: 8px; min-width: 0; cursor: pointer; }
.contact-card.is-selected { background: var(--sr-teal-soft); border-color: #b8dcd1; }
.contact-avatar { display: grid; place-items: center; flex: 0 0 34px; height: 34px; border-radius: 50%; background: #d3e9e3; color: var(--sr-teal-dark); font-weight: 750; }
.contact-text { min-width: 0; flex: 1; }
.contact-text strong { display: block; font-size: 13px; overflow-wrap: anywhere; }
.contact-text small { display: flex; align-items: center; gap: 5px; font-size: 11px; color: var(--sr-muted); }
.contact-text small .sr-icon { color: #378ab1; width: 13px; height: 13px; }
.contact-warning, .trip-note { display: flex; gap: 7px; align-items: flex-start; color: var(--sr-muted); font-size: 11px; margin: 8px 0 0; line-height: 1.45; }
.contact-warning { color: #8b520e; }
.trip-note .sr-icon { width: 15px; height: 15px; color: var(--sr-teal); margin-top: 1px; }

/* Map and compact route choice rows. */
#tripMap { width: 100%; height: clamp(220px, 22vw, 300px); border-radius: 8px; background: #eaf2f1; overflow: hidden; margin-bottom: 8px; }
.map-status { color: var(--sr-muted); font-size: 11px; margin: 0 0 8px; line-height: 1.4; }
.route-list { display: grid; gap: 7px; }
.route-card { border: 1px solid var(--sr-line); border-radius: 8px; padding: 9px 11px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 5px 10px; background: #fff; cursor: pointer; }
.route-card:hover { background: #f3f8f7; }
.route-card.selected { border-color: #b7d9d2; background: var(--sr-teal-soft); }
.route-card-main { display: flex; align-items: center; gap: 9px; min-width: 0; font-weight: 700; }
.route-card .route-metrics { color: #3f5966; font-size: 13px; font-variant-numeric: tabular-nums; }
.route-actions { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 9px; margin-top: 12px; }
.route-actions:empty { display: none; }
.empty-state { color: var(--sr-muted); font-size: 13px; padding: 4px 0; margin: 0; line-height: 1.45; }

/* Saved routes use their own compact non-clickable cards. */
.saved-route-card { background: #f9fbfb; border: 1px solid var(--sr-line); border-radius: 9px; min-width: 0; padding: 11px 12px; display: grid; gap: 9px; }
.saved-route-name { display: flex; align-items: center; gap: 7px; margin: 0; color: var(--sr-teal-dark); font-size: 14px; font-weight: 750; overflow-wrap: anywhere; }
.saved-route-path { display: grid; gap: 6px; min-width: 0; }
.saved-route-point { display: flex; align-items: flex-start; gap: 7px; color: #40545e; font-size: 12px; overflow-wrap: anywhere; }
.saved-route-point .sr-icon { color: var(--sr-teal); width: 15px; height: 15px; margin-top: 1px; }
.saved-route-point span { min-width: 0; }
.saved-route-point b { font-weight: 650; color: var(--sr-ink); }
.saved-route-meta, .active-trip-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 15px; color: #324b57; font-size: 12px; }
.saved-route-meta { border-top: 1px solid var(--sr-line); padding-top: 8px; }
.saved-route-meta > span, .active-trip-meta > span { display: inline-flex; align-items: center; gap: 5px; }
.saved-route-meta .sr-icon, .active-trip-meta .sr-icon { width: 16px; height: 16px; color: #58747c; }

/* Active trip. The scheduler still owns all check-in decisions. */
.active-heading { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 14px; }
.active-heading h2 { margin: 0; }
.trip-status { display: inline-flex; align-items: center; gap: 5px; padding: 4px 9px; border-radius: 999px; background: #e3f4ea; color: #24673d; font-size: 11px; font-weight: 700; white-space: nowrap; }
.trip-status::before { content: ''; width: 7px; height: 7px; border-radius: 50%; background: currentColor; }
.trip-status.is-emergency { background: #fce7e7; color: #a83232; }
.active-trip-address { display: grid; gap: 5px; margin-bottom: 12px; }
.active-trip-address .saved-route-point { font-size: 13px; }
.active-trip-meta { margin-bottom: 12px; }
#checkinPanel { padding: 13px; border-radius: 9px; border: 1px solid #d0e8de; background: #eaf6ef; margin: 12px 0; color: var(--sr-teal-dark); }
.checkin-timer-layout { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: 13px; align-items: center; }
.checkin-clock { display: flex; align-items: center; gap: 9px; }
.checkin-clock > .sr-icon { width: 25px; height: 25px; }
#checkinCountdown { font-weight: 800; font-size: clamp(23px, 2.7vw, 34px); font-variant-numeric: tabular-nums; letter-spacing: -.02em; line-height: 1.1; margin-bottom: 3px; overflow-wrap: anywhere; }
#checkinTimerLabel { font-size: 11px; line-height: 1.3; }
.checkin-progress-wrap { min-width: 0; border-left: 1px solid #c9ded7; padding-left: 12px; }
#checkinArrival { font-size: 12px; font-weight: 650; margin: 0 0 8px; overflow-wrap: anywhere; }
.checkin-progress-line { display: flex; align-items: center; gap: 8px; }
.checkin-progress { flex: 1; height: 8px; background: rgba(38, 103, 91, .15); border-radius: 8px; overflow: hidden; }
#checkinProgressFill { height: 100%; width: 0; border-radius: 8px; background: currentColor; transition: width .3s linear; }
#checkinPercent { font-size: 11px; font-variant-numeric: tabular-nums; min-width: 30px; text-align: right; }
#checkinStatus, #checkinDelivery, #checkinRefreshStatus { font-size: 11px; margin: 8px 0 0; overflow-wrap: anywhere; }
#checkinDelivery:empty, #checkinRefreshStatus:empty { display: none; }
#checkinPanel.checkin-warning { background: #fff6e4; border-color: #f0d39c; color: #89580e; }
#checkinPanel.checkin-alert { background: #fdf0f0; border-color: #f0c2c2; color: #9a3636; }
#checkinPanel.checkin-sos { background: #fdf0f0; border-color: #f0c2c2; color: #9a3636; }
.sharing-panel { display: grid; gap: 8px; margin: 12px 0; }
.sharing-title { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px; }
.sharing-title h3 { color: var(--sr-teal-dark); font-size: 14px; margin: 0; display: flex; align-items: center; gap: 7px; }
.sharing-title .trip-btn { padding: 6px 10px; min-height: 32px; font-size: 12px; }
#liveLocationStatus { margin: 0; color: var(--sr-muted); font-size: 12px; overflow-wrap: anywhere; }
.share-delivery { display: grid; gap: 5px; }
.share-delivery:empty { display: none; }
.share-delivery-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 12px; }
.share-delivery-row > span:first-child { min-width: 0; overflow-wrap: anywhere; }
.delivery-pill { color: #53636c; font-size: 11px; padding: 3px 7px; border-radius: 6px; background: #edf1f3; font-weight: 650; text-align: right; }
.delivery-pill.accepted { color: #24673d; background: #e4f3e9; }
.delivery-pill.failed { color: #a83232; background: #fce7e7; }
.share-link-details { margin: 0; color: var(--sr-muted); font-size: 11px; }
.share-link-details summary { cursor: pointer; }
#shareTripLink { width: 100%; padding: 7px; margin-top: 6px; border: 1px solid var(--sr-line); border-radius: 6px; font-size: 12px; color: var(--sr-ink); background: #f9fbfb; }
#completeTripButton { width: 100%; background: #2b8174; min-height: 43px; margin-top: 2px; }
#completeTripButton:hover:not(:disabled) { background: #236d64; }
#completeTripButton:disabled { background: #e0e5e9; color: #687b89; }
@media (max-width: 1000px) {
    .trip-field { grid-template-columns: 1fr; }
    #startSelected, #destinationSelected { grid-column: 1; }
    .trip-mode-button .sr-icon { display: none; }
}
@media (max-width: 780px) {
    .trip-workspace { grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .trip-column { display: contents; }
    .plan-panel { order: 1; }
    .route-options-panel { order: 2; }
    .active-trip-panel { order: 3; }
    .saved-routes-panel { order: 4; }
    .trip-main { padding: 18px 6px 24px; }
    .trip-mode-button .sr-icon { display: block; }
    #tripMap { height: 250px; }
}
@media (max-width: 420px) {
    .trip-panel { padding: 13px; }
    .trip-mode-button .sr-icon { display: none; }
    .checkin-settings-grid, .checkin-timer-layout { grid-template-columns: 1fr; gap: 9px; }
    .checkin-summary, .checkin-progress-wrap { border-left: 0; padding-left: 0; border-top: 1px solid var(--sr-line); padding-top: 8px; }
    .route-actions .trip-btn { padding: 8px 5px; font-size: 12px; }
    .trip-header h1 { font-size: 24px; }
}
@media (prefers-reduced-motion: reduce) {
    .trip-btn, #checkinProgressFill { transition: none; }
}
.trip-confirm-modal {
    width: min(460px, 92vw);
    max-height: 90vh;
    margin: auto;
    padding: 26px;
    border: 1px solid #dce5e8;
    border-radius: 16px;
    background: #ffffff;
    color: #19303b;
    box-shadow: 0 20px 60px rgba(0,0,0,0.18);
}

.trip-confirm-modal::backdrop {
    background: rgba(15, 35, 40, 0.45);
    backdrop-filter: blur(3px);
}

.trip-confirm-icon {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    background: #e7f4f0;
    color: #236d69;
    border-radius: 12px;
    margin-bottom: 16px;
}

.trip-confirm-modal h2 {
    font-size: 22px;
    color: #195953;
    margin: 0 0 12px;
}

.trip-confirm-modal p {
    color: #64757d;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 16px;
}

.trip-confirm-warning {
    padding: 12px;
    background: #fff7e8;
    color: #946617;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 18px;
}

.trip-confirm-actions {
    display: flex;
    gap: 12px;
    margin-top: 20px;
}

.trip-confirm-actions button {
    flex: 1;
    padding: 12px;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    font-size: 14px;
}

.trip-confirm-cancel {
    background: white;
    border: 1px solid #d1d5db;
    color: #344054;
}

.trip-confirm-accept {
    background: #236d69;
    border: 1px solid #236d69;
    color: white;
}

.trip-confirm-accept:hover {
    background: #195953;
}
</style>
@endpush

@section('content')

<div class="trip-page" id="tripPage" data-api-token="{{ session('api_token') }}" data-user-id="{{ auth()->id() }}">
    {{-- Self-contained, decorative UI icons. No additional icon library required. --}}
    <svg xmlns="http://www.w3.org/2000/svg" width="0" height="0" aria-hidden="true" style="position:absolute;overflow:hidden">
        <symbol id="sr-i-pin" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.5"/></symbol>
        <symbol id="sr-i-route" viewBox="0 0 24 24"><circle cx="6" cy="18" r="3"/><circle cx="18" cy="6" r="3"/><path d="M9 18h5a4 4 0 0 0 0-8h-4a3 3 0 0 1 0-6h5"/></symbol>
        <symbol id="sr-i-walk" viewBox="0 0 24 24"><circle cx="13" cy="4" r="2"/><path d="m7 21 4-7 2-6-5 4m5-4 3 4 4 1m-9 1 5 3 2 5"/></symbol>
        <symbol id="sr-i-bus" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="17" rx="3"/><path d="M4 12h16M8 20v2m8-2v2M8 16h.01M16 16h.01"/></symbol>
        <symbol id="sr-i-car" viewBox="0 0 24 24"><path d="m5 11 2-6h10l2 6M5 18H3v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5h-2M5 18h14M6 18v3m12-3v3M7 14h.01M17 14h.01"/></symbol>
        <symbol id="sr-i-cng" viewBox="0 0 24 24"><path d="M3 17V7h10l5 4h3v6h-2M8 17h7M4 10h8v4M12 7V4"/><circle cx="6" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></symbol>
        <symbol id="sr-i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 6v6l4 2"/></symbol>
        <symbol id="sr-i-shield" viewBox="0 0 24 24"><path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/><path d="m9 12 2 2 4-4"/></symbol>
        <symbol id="sr-i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 6-3 6-3 9h18c0-3-3-3-3-9m-8 12a2 2 0 0 0 4 0"/></symbol>
        <symbol id="sr-i-users" viewBox="0 0 24 24"><circle cx="9" cy="7" r="3"/><path d="M3 20v-3a6 6 0 0 1 12 0v3m2-16a3 3 0 0 1 0 6m1 4a5 5 0 0 1 3 5v1"/></symbol>
        <symbol id="sr-i-send" viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4 20-7zM22 2 11 13"/></symbol>
        <symbol id="sr-i-bookmark" viewBox="0 0 24 24"><path d="M6 3h12v18l-6-4-6 4V3z"/></symbol>
        <symbol id="sr-i-radio" viewBox="0 0 24 24"><circle cx="12" cy="12" r="2"/><path d="M7.8 7.8a6 6 0 0 0 0 8.4m8.4-8.4a6 6 0 0 1 0 8.4M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></symbol>
        <symbol id="sr-i-link" viewBox="0 0 24 24"><path d="M10 13a4 4 0 0 0 6 0l4-4a4 4 0 0 0-6-6l-3 3m3 5a4 4 0 0 0-6 0l-4 4a4 4 0 0 0 6 6l3-3"/></symbol>
        <symbol id="sr-i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
        <symbol id="sr-i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10h.01"/></symbol>
        <symbol id="sr-i-dot" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="2" fill="currentColor"/></symbol>
    </svg>

    <main class="trip-main">
        <div class="trip-header">
            <svg class="sr-icon" aria-hidden="true"><use href="#sr-i-pin"/></svg>
            <div><h1>Trip Planner</h1><p>Plan and share your journey safely.</p></div>
        </div>
        <div id="tripMessage" class="trip-message" role="status"></div>

        <div class="trip-workspace">
            <div class="trip-column">
                <section class="trip-panel plan-panel">
                    <h2><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-route"/></svg>Plan a Trip</h2>
                    <form id="routeForm" class="trip-form">
                        <div class="trip-field">
                            <label for="startAutocomplete">From</label>
                            <div class="autocomplete-host">
                                <input id="startAutocomplete" type="text" placeholder="Search starting location" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="startSuggestions">
                                <div id="startSuggestions" class="autocomplete-suggestions" role="listbox" hidden></div>
                            </div>
                            <small id="startSelected"></small>
                        </div>
                        <div class="trip-field">
                            <label for="destinationAutocomplete">To</label>
                            <div class="autocomplete-host">
                                <input id="destinationAutocomplete" type="text" placeholder="Search destination" autocomplete="off" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="destinationSuggestions">
                                <div id="destinationSuggestions" class="autocomplete-suggestions" role="listbox" hidden></div>
                            </div>
                            <small id="destinationSelected"></small>
                        </div>
                        <div class="trip-field">
                            <label>Travel mode</label>
                            <div>
                                <select id="travelMode" class="trip-mode-select" aria-hidden="true" tabindex="-1">
                                    <option value="walking">Walking</option><option value="cng">CNG</option><option value="car">Car</option>
                                </select>
                                <div class="trip-mode-buttons" role="group" aria-label="Travel mode">
                                    <button type="button" class="trip-mode-button active" data-mode="walking" aria-pressed="true"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-walk"/></svg>Walk</button>
                                    <button type="button" class="trip-mode-button" data-mode="cng" aria-pressed="false"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-cng"/></svg>CNG</button>
                                    <button type="button" class="trip-mode-button" data-mode="car" aria-pressed="false"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-car"/></svg>Car</button>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="trip-btn trip-find-button" id="searchButton" formnovalidate>Find Routes</button>

                        <section class="trip-settings" aria-labelledby="arrivalSettingsHeading">
                            <h3 class="settings-heading" id="arrivalSettingsHeading"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-clock"/></svg>Arrival check-in</h3>
                            <div class="checkin-settings-grid">
                                <div>
                                    <div class="deadline-input-row">
                                        <label for="checkinMinutes">Confirm arrival within</label>
                                        <input type="number" id="checkinMinutes" min="1" max="10085" step="1" placeholder="Auto">
                                        <span class="deadline-unit">minutes</span>
                                        <button type="button" id="resetCheckinMinutes" class="reset-checkin" hidden>Use default</button>
                                    </div>
                                    @if(app()->environment('local'))
                                        <label class="checkin-demo-row"><input type="checkbox" id="checkinDemo"><span>Quick demo <small>(30 sec)</small></span></label>
                                    @endif
                                </div>
                                <div class="checkin-summary">
                                    <div class="checkin-summary-line"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-clock"/></svg><span id="checkinEtaSummary">Select a route for ETA + 5 min</span></div>
                                    <div class="checkin-summary-line"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-shield"/></svg><span id="checkinGraceSummary">Grace period: 5 min</span></div>
                                    <div class="checkin-summary-line"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-bell"/></svg><span>Automatic alert after: <strong id="checkinTotalSummary">—</strong></span></div>
                                </div>
                            </div>
                        </section>

                        <section class="trip-settings" aria-labelledby="sharingSettingsHeading">
                            <h3 class="settings-heading" id="sharingSettingsHeading"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-users"/></svg>Share with trusted contacts</h3>
                            <div class="contact-list">
                                @forelse($sharingContacts ?? [] as $contact)
                                    @php
                                        $contactId = data_get($contact, 'id', '');
                                        $contactName = (string) data_get($contact, 'name', '');
                                    @endphp
                                    <label class="contact-card">
                                        <input type="checkbox" class="share-contact" value="{{ $contactId }}" data-contact-name="{{ $contactName }}">
                                        <span class="contact-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($contactName, 0, 1)) }}</span>
                                        <span class="contact-text"><strong>{{ $contactName }}</strong><small><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-send"/></svg>Telegram · Connected</small></span>
                                    </label>
                                @empty
                                    <p class="empty-state">No verified Telegram-connected contacts. You can still copy a tracking link.</p>
                                @endforelse
                            </div>
                            <p class="contact-warning" id="contactSelectionNote">No contacts selected. Automatic alerts will not be sent to anyone.</p>
                            <p class="trip-note"><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-info"/></svg><span>Selected contacts receive tracking links and overdue alerts. Anyone with the secret link can view your trip until it ends. Keep the planner open for GPS updates.</span></p>
                        </section>
                    </form>
                </section>

                <section class="trip-panel saved-routes-panel">
                    <h2><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-bookmark"/></svg>Saved Routes</h2>
                    <div id="savedRoutes" class="route-list"><p class="empty-state">Loading saved routes...</p></div>
                </section>
            </div>
            <div class="trip-column">
                <section class="trip-panel route-options-panel">
                    <h2><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-pin"/></svg>Route Options</h2>
                    <div id="tripMap" aria-label="Journey map"></div>
                    <p class="map-status" id="mapStatus">Choose your starting point and destination to preview your journey.</p>
                    <div id="routeResults" class="route-list"><p class="empty-state">Your route options will appear here.</p></div>
                    <div id="routeActions" class="route-actions"></div>
                </section>
                <section class="trip-panel active-trip-panel">
                    <div class="active-heading">
                        <h2><svg class="sr-icon" aria-hidden="true"><use href="#sr-i-radio"/></svg>Active Trip</h2>
                        <span id="activeTripBadge" class="trip-status" hidden></span>
                    </div>
                    <p id="tripSocketStatus" class="trip-note" role="status">Connecting to live updates…</p>
                    <button type="button" class="trip-btn trip-secondary" id="refreshTripStatus">Refresh trip status</button>
                    <div id="activeTrip"><p class="empty-state">Checking active trip status...</p></div>
                </section>
            </div>
        </div>
    </main>
    <dialog id="tripConfirmModal"
        class="trip-confirm-modal"
        aria-labelledby="tripConfirmTitle"
        aria-describedby="tripConfirmMessage">

    <div class="trip-confirm-icon">
        <svg class="sr-icon" aria-hidden="true">
            <use href="#sr-i-pin"/>
        </svg>
    </div>

    <h2 id="tripConfirmTitle"></h2>

    <p id="tripConfirmMessage"></p>

    <div id="tripConfirmWarning"
         class="trip-confirm-warning" hidden>
        Quick demo: Real Telegram alerts may be sent.
    </div>

    <form method="dialog" class="trip-confirm-actions">

        <button value="cancel"
                class="trip-confirm-cancel"
                autofocus>
            Cancel
        </button>

        <button value="confirm"
                id="tripConfirmButton"
                class="trip-confirm-accept">
            Confirm
        </button>

    </form>

</dialog>
</div>


@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="{{ asset('js/saferoute-realtime.js') }}"></script>
@php
    $safeRouteSocketConfig = [
    'key' => config('broadcasting.connections.reverb.key'),
    'enabled' => config('broadcasting.default') === 'reverb',
    'host' => config('saferoute.ws_host'),
    'port' => config('saferoute.ws_port'),
    'scheme' => config('saferoute.ws_scheme'),
];
@endphp
<script>
const API = '/api';
const apiToken = document.getElementById('tripPage').dataset.apiToken;
const ownerId = document.getElementById('tripPage').dataset.userId;
const socketConfig = @json($safeRouteSocketConfig);
let ownerSocket = null;
let ownerSocketState = 'connecting';
let ownerRefreshPending = false;


let tripMap = null;
let startMarker = null;
let destinationMarker = null;
let routePolyline = null;

let selectedPlaces = {
    start: null,
    destination: null
};

let selectedRoute = null;
let routeSearchVersion = 0;
let activeTripId = null;
let activeStatusKnown = false;
let tripMutation = false;
let statusVersion = 0;
let locationTimer = null;
let trackingTripId = null;
let locationBusy = false;
let trackingUrl = null;
let trackingGeneration = 0;
let sharingDelivery = [];
let checkinTrip = null;
let checkinSyncBusy = false;
let checkinRefreshFailed = false;
let checkinReminderShownFor = null;

function trackingStatus(message) {
    const el = document.getElementById('liveLocationStatus');
    if (el) el.textContent = message;
}
function stopLocationTracking() {
    trackingGeneration++;
    clearInterval(locationTimer);
    locationTimer = null;
    trackingTripId = null;
}
function startLocationTracking(id) {
    if (trackingTripId === id && locationTimer !== null) return;
    stopLocationTracking();
    trackingTripId = id;
    const generation = trackingGeneration;
    if (!navigator.geolocation) {
        trackingStatus('Location unavailable. Use HTTPS or localhost.');
        return;
    }
    const upload = () => {
        if (locationBusy || trackingTripId !== id || generation !== trackingGeneration || tripMutation) return;
        locationBusy = true;
        navigator.geolocation.getCurrentPosition(async position => {
            try {
                if (trackingTripId !== id || generation !== trackingGeneration || tripMutation) return;
                await apiRequest('/trips/' + id + '/location', {
                    method: 'POST',
                    body: JSON.stringify({latitude: position.coords.latitude, longitude: position.coords.longitude})
                });
                if (generation === trackingGeneration) trackingStatus('Location uploaded: ' + new Date().toLocaleTimeString());
            } catch (e) {
                if (generation === trackingGeneration) trackingStatus('Location update failed: ' + e.message);
            } finally { locationBusy = false; }
        }, error => {
            locationBusy = false;
            if (generation === trackingGeneration) trackingStatus('Location unavailable: ' + error.message);
        }, {enableHighAccuracy: true, timeout: 10000, maximumAge: 0});
    };
    // GPS reporting is a device-to-server write, not status polling.
    locationTimer = setInterval(upload, 15000);
    upload();
}

const messageBox = document.getElementById('tripMessage');
const routeResults = document.getElementById('routeResults');
const savedRoutes = document.getElementById('savedRoutes');
const activeTrip = document.getElementById('activeTrip');
const routeActions = document.getElementById('routeActions');

function tripIcon(name) {
    return `<svg class="sr-icon" aria-hidden="true"><use href="#sr-i-${name}"/></svg>`;
}
function travelLabel(mode) {
    return ({walking: 'Walk', bus: 'Bus', cng: 'CNG', car: 'Car'})[mode] || mode || 'Unknown';
}
function travelIcon(mode) {
    return ({walking: 'walk', bus: 'bus', cng: 'cng', car: 'car'})[mode] || 'route';
}
function setActiveBadge(trip) {
    const badge = document.getElementById('activeTripBadge');
    badge.hidden = !trip;
    badge.classList.toggle('is-emergency', trip?.status === 'emergency');
    badge.textContent = trip ? (trip.status === 'emergency' ? 'Emergency' : 'Active') : '';
}

// Keep the default ETA + 5 minutes until the commuter sets a custom value.
let customCheckinMinutes = null;
const checkinMinutesInput = document.getElementById('checkinMinutes');
const checkinDemoInput = document.getElementById('checkinDemo');
const resetCheckinButton = document.getElementById('resetCheckinMinutes');

function syncCheckinSettings(writeInput = true) {
    const demo = Boolean(checkinDemoInput?.checked);
    const eta = Number(selectedRoute?.estimated_duration_minutes);
    const hasEta = Number.isFinite(eta) && eta >= 1;
    const recommended = hasEta ? eta + 5 : null;
    const chosen = demo ? 0 : (customCheckinMinutes ?? recommended);
    checkinMinutesInput.disabled = demo;
    if (writeInput) {
    checkinMinutesInput.value = demo ? '' : (chosen ?? '');
    checkinMinutesInput.placeholder = demo ? 'Immediate' : 'Auto';
}
    resetCheckinButton.hidden = demo || customCheckinMinutes === null;
    document.getElementById('checkinEtaSummary').textContent = demo
        ? 'Demo deadline: 30 sec'
        : hasEta ? `ETA: ${eta} min + safety buffer: 5 min` : 'Select a route for ETA + 5 min';
    document.getElementById('checkinGraceSummary').textContent = demo ? 'Grace period: 30 sec' : 'Grace period: 5 min';
    const valid = chosen !== null && Number.isInteger(Number(chosen)) && Number(chosen) >= 1 && Number(chosen) <= 10085;
    document.getElementById('checkinTotalSummary').textContent = demo ? '30 sec'
        : valid ? (Number(chosen) + 5) + ' min' : '—';
}
checkinMinutesInput.addEventListener('input', () => {
    customCheckinMinutes = checkinMinutesInput.value === '' ? null : checkinMinutesInput.value;
    syncCheckinSettings(false);
});
checkinMinutesInput.addEventListener('blur', () => {
    if (customCheckinMinutes === null) syncCheckinSettings();
});
checkinDemoInput?.addEventListener('change', () => syncCheckinSettings());
resetCheckinButton.addEventListener('click', () => {
    customCheckinMinutes = null;
    syncCheckinSettings();
});
function updateContactSelection() {
    const choices = [...document.querySelectorAll('.share-contact')];
    choices.forEach(input => input.closest('.contact-card')?.classList.toggle('is-selected', input.checked));
    const note = document.getElementById('contactSelectionNote');
    note.hidden = choices.some(input => input.checked);
}
document.querySelectorAll('.share-contact').forEach(input => input.addEventListener('change', updateContactSelection));
syncCheckinSettings();
updateContactSelection();


// Keep the Figma-style travel mode buttons in sync with the select value
// used by the existing route-search API.
document.querySelectorAll('.trip-mode-button').forEach(button => {
    button.addEventListener('click', () => {
        if (document.getElementById('travelMode').value !== button.dataset.mode) invalidateRouteSearch();
        const mode = button.dataset.mode;
        document.getElementById('travelMode').value = mode;

        document.querySelectorAll('.trip-mode-button').forEach(item => {
            const active = item === button;
            item.classList.toggle('active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    });
});


function showMessage(message, type = 'success') {
    messageBox.textContent = message;
    messageBox.className = 'trip-message trip-' + type;
    messageBox.style.display = 'block';
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

async function apiRequest(url, options = {}) {
    const response = await fetch(API + url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + apiToken,
            ...options.headers
        }
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Request failed.');
    }

    return data;
}

// =====================================
// LEAFLET + OPENSTREETMAP INITIALIZATION
// =====================================

function initializeTripPlannerMap() {
    const status = document.getElementById('mapStatus');

    if (!window.L) {
        status.textContent = 'The map library could not load. Check your network connection and refresh.';
        return;
    }

    tripMap = L.map('tripMap', {
        scrollWheelZoom: false,
        preferCanvas: true
    }).setView([23.8103, 90.4125], 12);

    L.tileLayer(@json(config('saferoute.tile_url')), {
        maxZoom: 19,
        attribution: @json(config('saferoute.tile_attribution'))
    }).addTo(tripMap);

    status.textContent = 'OpenStreetMap loaded. Search for both locations to plan your journey.';
    setupAutocomplete('startAutocomplete', 'start');
    setupAutocomplete('destinationAutocomplete', 'destination');

    // Leaflet needs a size refresh when the page has finished laying out.
    requestAnimationFrame(() => tripMap && tripMap.invalidateSize());
}

function makeEndpointMarker(place, color, label) {
    return L.circleMarker([place.lat, place.lng], {
        radius: 9,
        color: '#ffffff',
        weight: 3,
        fillColor: color,
        fillOpacity: 1
    }).bindTooltip(label, {direction: 'top', offset: [0, -8]});
}

function updateMap() {
    if (!tripMap) return;

    if (startMarker) {
        tripMap.removeLayer(startMarker);
        startMarker = null;
    }
    if (destinationMarker) {
        tripMap.removeLayer(destinationMarker);
        destinationMarker = null;
    }

    const points = [];

    if (selectedPlaces.start) {
        startMarker = makeEndpointMarker(selectedPlaces.start, '#087f83', 'Start').addTo(tripMap);
        points.push([selectedPlaces.start.lat, selectedPlaces.start.lng]);
    }

    if (selectedPlaces.destination) {
        destinationMarker = makeEndpointMarker(selectedPlaces.destination, '#2563eb', ' Destination').addTo(tripMap);
        points.push([selectedPlaces.destination.lat, selectedPlaces.destination.lng]);
    }

    if (points.length === 2) {
        tripMap.fitBounds(L.latLngBounds(points), {padding: [35, 35], maxZoom: 15});
        document.getElementById('mapStatus').textContent =
            'Both locations selected. Search for available routes.';
    } else if (points.length === 1) {
        tripMap.setView(points[0], 15);
        document.getElementById('mapStatus').textContent =
            'Location selected. Choose the other location to plan your journey.';
    } else {
        tripMap.setView([23.8103, 90.4125], 12);
        document.getElementById('mapStatus').textContent =
            'Choose your starting point and destination to preview your journey.';
    }
}

// Google-compatible encoded polyline decoder. The route API can keep returning
// its existing encoded polyline without any backend response changes.
function decodeRoutePolyline(encoded) {
    if (typeof encoded !== 'string' || !encoded.length) return [];

    let index = 0;
    let latitude = 0;
    let longitude = 0;
    const coordinates = [];

    while (index < encoded.length) {
        let result = 0;
        let shift = 0;
        let byte;

        do {
            if (index >= encoded.length) return coordinates;
            byte = encoded.charCodeAt(index++) - 63;
            result |= (byte & 0x1f) << shift;
            shift += 5;
        } while (byte >= 0x20);

        latitude += (result & 1) ? ~(result >> 1) : (result >> 1);

        result = 0;
        shift = 0;

        do {
            if (index >= encoded.length) return coordinates;
            byte = encoded.charCodeAt(index++) - 63;
            result |= (byte & 0x1f) << shift;
            shift += 5;
        } while (byte >= 0x20);

        longitude += (result & 1) ? ~(result >> 1) : (result >> 1);
        coordinates.push([latitude / 1e5, longitude / 1e5]);
    }

    return coordinates;
}

function drawSelectedRoute(encodedPolyline) {
    if (!tripMap || !encodedPolyline) return;

    if (routePolyline) {
        tripMap.removeLayer(routePolyline);
        routePolyline = null;
    }

    const path = decodeRoutePolyline(encodedPolyline);
    if (!path.length) {
        document.getElementById('mapStatus').textContent =
            'Route details are available, but the map geometry could not be decoded.';
        return;
    }

    routePolyline = L.polyline(path, {
        color: '#087f83',
        opacity: 0.92,
        weight: 5,
        lineCap: 'round',
        lineJoin: 'round'
    }).addTo(tripMap);

    const bounds = routePolyline.getBounds();
    if (selectedPlaces.start) bounds.extend([selectedPlaces.start.lat, selectedPlaces.start.lng]);
    if (selectedPlaces.destination) bounds.extend([selectedPlaces.destination.lat, selectedPlaces.destination.lng]);

    if (bounds.isValid()) {
        tripMap.fitBounds(bounds, {padding: [35, 35], maxZoom: 16});
    }

    loadNearbySafePlaces(path);
}

// FILE: resources/views/trips/index.blade.php
// ACTION: find   let nearbySafePlacesLayer = null;   and replace that line AND the whole
//         async function loadNearbySafePlaces(path) { ... }   with the block below.
//         (It ends just before the "// Photon provides location search" comment.)

let nearbySafePlacesLayer = null;
const SAFE_PLACE_RADIUS_METERS = 500;

async function loadNearbySafePlaces(path) {
    if (!tripMap || !Array.isArray(path) || !path.length) return;

    if (!nearbySafePlacesLayer) {
        nearbySafePlacesLayer = L.layerGroup().addTo(tripMap);
    }
    nearbySafePlacesLayer.clearLayers();

    const status = document.getElementById('mapStatus');
    const routeLabel = (selectedRoute && selectedRoute.route) ? selectedRoute.route : 'Route';

    // Send the route line itself (up to ~400 points, always including the first and last point).
    // The server measures distance to the line between points, so thinning the path is safe.
    const step = Math.max(1, Math.ceil(path.length / 400));
    const sampled = [];
    for (let i = 0; i < path.length; i += step) {
        sampled.push({ lat: Number(path[i][0]), lng: Number(path[i][1]) });
    }
    const last = path[path.length - 1];
    sampled.push({ lat: Number(last[0]), lng: Number(last[1]) });

    try {
        const res = await fetch('/safe-places/data/nearby-route', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({ points: sampled, radius_meters: SAFE_PLACE_RADIUS_METERS })
        });

        if (!res.ok) {
            console.error('Safe places lookup failed', res.status, await res.text());
            const reason = res.status === 419 ? 'session expired, refresh the page'
                : res.status === 401 ? 'please log in again'
                : `error ${res.status}`;
            if (status) status.textContent = `${routeLabel} selected. Safe places could not be loaded (${reason}).`;
            return;
        }

        const json = await res.json();
        const places = json.data || [];

        places.forEach((place) => {
            const marker = L.circleMarker([place.latitude, place.longitude], {
                radius: 9,
                color: '#15803d',
                fillColor: '#22c55e',
                fillOpacity: 0.95,
                weight: 3
            }).addTo(nearbySafePlacesLayer);

            const hours = place.opening_hours ? `<br><strong>Hours:</strong> ${escapeHtml(place.opening_hours)}` : '';
            const phone = place.phone ? `<br><strong>Phone:</strong> ${escapeHtml(place.phone)}` : '';
            marker.bindPopup(
                `<strong>Safe Place: ${escapeHtml(place.name)}</strong>` +
                `<br>${place.distance_meters} m from route` +
                hours +
                phone
            );
        });

        if (status) {
            status.textContent = places.length
                ? `${routeLabel} selected. ${places.length} approved safe place${places.length === 1 ? '' : 's'} within ${SAFE_PLACE_RADIUS_METERS} m of the route (green dots).`
                : `${routeLabel} selected. No approved safe places within ${SAFE_PLACE_RADIUS_METERS} m of this route.`;
        }
    } catch (e) {
        console.error('Safe places lookup error', e);
        if (status) status.textContent = `${routeLabel} selected. Safe places could not be loaded (network error).`;
    }
}

// Photon provides location search without a Google Places key. Requests are
// debounced and restricted to Bangladesh results to match the former bd-only
// Google autocomplete configuration.
const photonCache = new Map();

function photonAddress(properties) {
    const street = [properties.housenumber, properties.street].filter(Boolean).join(' ');
    const primary = properties.name || street || properties.suburb || properties.district || properties.city || 'Selected location';
    const parts = [primary, properties.suburb, properties.district, properties.city, properties.state, properties.country]
        .filter(Boolean);
    return parts.filter((part, index) => parts.findIndex(item => item.toLowerCase() === part.toLowerCase()) === index).join(', ');
}

function setupAutocomplete(inputId, type) {
    const input = document.getElementById(inputId);
    const suggestions = document.getElementById(type === 'start' ? 'startSuggestions' : 'destinationSuggestions');
    const selectedLabel = document.getElementById(type === 'start' ? 'startSelected' : 'destinationSelected');

    let debounceTimer = null;
    let requestController = null;
    let currentFeatures = [];
    let activeIndex = -1;

    function closeSuggestions() {
        suggestions.hidden = true;
        suggestions.replaceChildren();
        input.setAttribute('aria-expanded', 'false');
        activeIndex = -1;
    }

    function setActiveSuggestion(index) {
        const buttons = [...suggestions.querySelectorAll('.autocomplete-suggestion')];
        if (!buttons.length) return;
        activeIndex = (index + buttons.length) % buttons.length;
        buttons.forEach((button, i) => {
            button.setAttribute('aria-selected', i === activeIndex ? 'true' : 'false');
            if (i === activeIndex) button.scrollIntoView({block: 'nearest'});
        });
    }

    function chooseFeature(feature) {
        const properties = feature.properties || {};
        const coordinates = feature.geometry?.coordinates;
        if (!Array.isArray(coordinates) || coordinates.length < 2) return;

        const address = photonAddress(properties);
        selectedPlaces[type] = {
            name: properties.name || address,
            address,
            lat: Number(coordinates[1]),
            lng: Number(coordinates[0])
        };

        input.value = address;
        selectedLabel.textContent = address;
        closeSuggestions();
        invalidateRouteSearch();
        updateMap();
    }

    function renderSuggestions(features, emptyMessage) {
        suggestions.replaceChildren();
        currentFeatures = features;
        activeIndex = -1;

        if (!features.length) {
            const empty = document.createElement('div');
            empty.className = 'autocomplete-empty';
            empty.textContent = emptyMessage;
            suggestions.appendChild(empty);
        } else {
            features.forEach((feature, index) => {
                const properties = feature.properties || {};
                const address = photonAddress(properties);
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'autocomplete-suggestion';
                button.setAttribute('role', 'option');
                button.setAttribute('aria-selected', 'false');
                button.textContent = address;
                button.addEventListener('mousedown', event => event.preventDefault());
                button.addEventListener('click', () => chooseFeature(currentFeatures[index]));
                suggestions.appendChild(button);
            });
        }

        suggestions.hidden = false;
        input.setAttribute('aria-expanded', 'true');
    }

    async function searchPlaces(query) {
        if (requestController) requestController.abort();
        requestController = new AbortController();

        const cacheKey = query.toLowerCase();
        if (photonCache.has(cacheKey)) {
            renderSuggestions(photonCache.get(cacheKey), 'No matching locations found in Bangladesh.');
            return;
        }

        const url = new URL('https://photon.komoot.io/api/');
        url.searchParams.set('q', query);
        url.searchParams.set('limit', '8');
        url.searchParams.set('lang', 'en');
        url.searchParams.set('lat', '23.8103');
        url.searchParams.set('lon', '90.4125');

        try {
            const response = await fetch(url.toString(), {
                headers: {Accept: 'application/geo+json'},
                signal: requestController.signal
            });
            if (!response.ok) throw new Error('Location search is temporarily unavailable.');

            const data = await response.json();
            const features = (data.features || []).filter(feature => {
                const country = String(feature.properties?.country || '').toLowerCase();
                return country === 'bangladesh';
            });

            photonCache.set(cacheKey, features);
            renderSuggestions(features, 'No matching locations found in Bangladesh.');
        } catch (error) {
            if (error.name === 'AbortError') return;
            renderSuggestions([], 'Could not search locations. Check your connection and try again.');
        }
    }

    input.addEventListener('input', () => {
        // Typing after a selection invalidates that endpoint, preventing stale coordinates.
        selectedPlaces[type] = null;
        selectedLabel.textContent = '';
        if (requestController) requestController.abort();
        invalidateRouteSearch();
        updateMap();

        clearTimeout(debounceTimer);
        const query = input.value.trim();
        if (query.length < 3) {
            if (requestController) requestController.abort();
            closeSuggestions();
            return;
        }

        suggestions.replaceChildren();
        const loading = document.createElement('div');
        loading.className = 'autocomplete-empty';
        loading.textContent = 'Searching locations…';
        suggestions.appendChild(loading);
        suggestions.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        debounceTimer = setTimeout(() => searchPlaces(query), 350);
    });

    input.addEventListener('keydown', event => {
        const buttons = suggestions.querySelectorAll('.autocomplete-suggestion');
        if (event.key === 'ArrowDown' && !suggestions.hidden) {
            event.preventDefault();
            setActiveSuggestion(activeIndex + 1);
        } else if (event.key === 'ArrowUp' && !suggestions.hidden) {
            event.preventDefault();
            setActiveSuggestion(activeIndex < 0 ? buttons.length - 1 : activeIndex - 1);
        } else if (event.key === 'Enter' && !suggestions.hidden && activeIndex >= 0) {
            event.preventDefault();
            chooseFeature(currentFeatures[activeIndex]);
        } else if (event.key === 'Escape') {
            closeSuggestions();
        }
    });

    input.addEventListener('blur', () => setTimeout(closeSuggestions, 140));
}

initializeTripPlannerMap();

// =====================================
// ROUTE SEARCH
// =====================================

function invalidateRouteSearch() {
    routeSearchVersion++;
    selectedRoute = null;
    syncCheckinSettings();
    if (routePolyline && tripMap) {
        tripMap.removeLayer(routePolyline);
        routePolyline = null;
    }
    routeResults.innerHTML = '<p class="empty-state">Search for available routes.</p>';
    routeActions.innerHTML = '';
}

document.getElementById('routeForm').addEventListener('submit', async event => {
    event.preventDefault();

    if (!selectedPlaces.start || !selectedPlaces.destination) {
        showMessage(
            'Please select both locations from the location suggestions.',
            'error'
        );
        return;
    }

    const button = document.getElementById('searchButton');

    button.disabled = true;
    button.textContent = 'Searching...';

    invalidateRouteSearch();
    const version = routeSearchVersion;

    try {
        const data = await apiRequest('/routes/search', {
            method: 'POST',
            body: JSON.stringify({
                start_location: selectedPlaces.start.address,
                destination: selectedPlaces.destination.address,
                start_latitude: selectedPlaces.start.lat,
                start_longitude: selectedPlaces.start.lng,
                destination_latitude: selectedPlaces.destination.lat,
                destination_longitude: selectedPlaces.destination.lng,
                travel_mode: document.getElementById('travelMode').value
            })
        });

        if (version !== routeSearchVersion) return;
        renderRoutes(data.routes);

        showMessage('Available routes retrieved successfully.');

    } catch (error) {
        if (version === routeSearchVersion) showMessage(error.message, 'error');

    } finally {
        button.disabled = false;
        button.textContent = 'Find Routes';
    }
});

// =====================================
// DISPLAY ROUTES
// =====================================

function renderRoutes(routes) {
    routeResults.innerHTML = '';
    routeActions.innerHTML = '';

    if (!Array.isArray(routes) || routes.length === 0) {
        routeResults.innerHTML = '<p class="empty-state">No routes found for this journey.</p>';
        return;
    }

    routes.forEach((route, index) => {
        const card = document.createElement('label');
        card.className = 'route-card';
        const routeName = route.route || `Route ${String.fromCharCode(65 + index)}`;
        card.innerHTML = `
            <span class="route-card-main">
                <input class="route-radio" type="radio" name="selectedRoute" aria-label="Select ${escapeHtml(routeName)}">
                <span>${escapeHtml(routeName)}</span>
            </span>
            <span class="route-metrics">${escapeHtml(route.distance_km)} km · ${escapeHtml(route.estimated_duration_minutes)} min</span>
        `;

        const chooseRoute = () => {
            selectedRoute = route;
            syncCheckinSettings();
            routeResults.querySelectorAll('.route-card').forEach(item => {
                item.classList.toggle('selected', item === card);
            });
            drawSelectedRoute(route.polyline);
            document.getElementById('mapStatus').textContent = routeName + ' selected.';

            routeActions.innerHTML = `
                <button type="button" class="trip-btn trip-secondary" id="saveSelectedRoute">Save Route</button>
                <button type="button" class="trip-btn" id="startSelectedTrip">Start Trip</button>
            `;
            document.getElementById('saveSelectedRoute').addEventListener('click', saveRoute);
            document.getElementById('startSelectedTrip').addEventListener('click', startTrip);
            updateStartButton();
        };

        card.querySelector('.route-radio').addEventListener('change', event => {
            if (event.target.checked) chooseRoute();
        });
        routeResults.appendChild(card);
    });

    // Native radio change also supports keyboard interaction.
    const firstRadio = routeResults.querySelector('.route-radio');
    if (firstRadio) firstRadio.click();
}

// =====================================
// SAVE ROUTE
// =====================================

async function saveRoute() {
    if (!selectedRoute) return;

    const name = prompt('Enter a name for this saved route:');

    if (!name || !name.trim()) return;

    try {
        await apiRequest('/routes/save', {
            method: 'POST',
            body: JSON.stringify({
                name: name.trim(),
                start_location: selectedPlaces.start.address,
                destination: selectedPlaces.destination.address,
                travel_mode: document.getElementById('travelMode').value,
                distance_km: selectedRoute.distance_km,
                estimated_duration_minutes:
                    selectedRoute.estimated_duration_minutes
            })
        });

        showMessage('Route saved successfully.');
        loadSavedRoutes();

    } catch (error) {
        showMessage(error.message, 'error');
    }
}
function showTripConfirmation(title, message, buttonText, demo = false) {

    const modal = document.getElementById('tripConfirmModal');

    if (modal.open) return Promise.resolve(false);

    document.getElementById('tripConfirmTitle').textContent = title;

    document.getElementById('tripConfirmMessage').textContent = message;

    document.getElementById('tripConfirmButton').textContent = buttonText;

    document.getElementById('tripConfirmWarning').hidden = !demo;

    return new Promise(resolve => {
        modal.returnValue = '';

        modal.addEventListener('close', () => {
            resolve(modal.returnValue === 'confirm');
        }, { once: true });

        modal.showModal();
    });
}
// =====================================
// START TRIP
// =====================================

async function startTrip() {
    if (!selectedRoute || tripMutation) return;
    if (!activeStatusKnown || activeTripId !== null) {
        showMessage('Check or complete your active trip before starting another.', 'error');
        return;
    }
    const checkinInput = document.getElementById('checkinMinutes');
    const demo = document.getElementById('checkinDemo')?.checked || false;
    const minutes = checkinInput.value === '' ? null : Number(checkinInput.value);
    if (!demo && !checkinInput.checkValidity()) {
        checkinInput.reportValidity();
        return;
    }
    const contactIds = Array.from(document.querySelectorAll('.share-contact:checked')).map(el => Number(el.value));
    const consent = contactIds.length
        ? 'Selected contacts will receive the tracking link and any missed check-in alert.'
        : 'No contacts selected. You will have a timer, but nobody will receive an overdue alert.';
    const confirmed = await showTripConfirmation(
    'Start your trip?',
    'Live location sharing will be enabled. ' + consent,
    'Start Trip',
    demo
);

if (!confirmed) return;

if (!activeStatusKnown || activeTripId !== null || tripMutation) return;
    tripMutation = true;
    statusVersion++;
    updateStartButton();

    try {
        const data = await apiRequest('/trips/start', {
            method: 'POST',
            body: JSON.stringify({
                start_location: selectedPlaces.start.address,
                destination: selectedPlaces.destination.address,
                travel_mode: document.getElementById('travelMode').value,
                route_polyline: selectedRoute.polyline || null,
                contact_ids: contactIds,
                checkin_minutes: demo ? null : minutes,
                checkin_demo: demo,
                distance_km: selectedRoute.distance_km,
                estimated_duration_minutes:
                    selectedRoute.estimated_duration_minutes
            })
        });

        activeTripId = data.data.id;
        trackingUrl = data.tracking_url || null;
        sharingDelivery = data.sharing_delivery || [];
        renderActiveTrip(data.data);

        showMessage('Your trip has started.');

    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        tripMutation = false;
        await loadActiveTrip();
        if (ownerRefreshPending) refreshCheckinState();
    }
}

// =====================================
// ACTIVE TRIP
// =====================================

function renderActiveTrip(trip) {
    activeTripId = trip.id;
    checkinTrip = trip;
    checkinRefreshFailed = ownerSocketState !== 'live';
    setActiveBadge(trip);

    activeTrip.innerHTML = `
        <div class="active-trip-address">
            <div class="saved-route-point">${tripIcon('dot')}<span><b>From:</b> ${escapeHtml(trip.start_location)}</span></div>
            <div class="saved-route-point">${tripIcon('pin')}<span><b>To:</b> ${escapeHtml(trip.destination)}</span></div>
        </div>
        <div class="active-trip-meta">
            <span>${tripIcon(travelIcon(trip.travel_mode))}${escapeHtml(travelLabel(trip.travel_mode))}</span>
            <span>${tripIcon('route')}${escapeHtml(trip.distance_km)} km</span>
            <span>${tripIcon('clock')}${escapeHtml(trip.estimated_duration_minutes)} min (ETA)</span>
        </div>

        <div id="checkinPanel" hidden>
            <div class="checkin-timer-layout">
                <div class="checkin-clock">
                    ${tripIcon('clock')}
                    <div><div id="checkinCountdown"></div><div id="checkinTimerLabel">Time until check-in</div></div>
                </div>
                <div class="checkin-progress-wrap">
                    <p id="checkinArrival"></p>
                    <div class="checkin-progress-line" id="checkinProgressLine">
                        <div class="checkin-progress" id="checkinProgress" role="progressbar" aria-label="Time remaining" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div id="checkinProgressFill"></div></div>
                        <span id="checkinPercent"></span>
                    </div>
                </div>
            </div>
            <p id="checkinStatus" role="status"></p>
            <p id="checkinDelivery"></p>
            <p id="checkinRefreshStatus"></p>
        </div>
        <div id="liveSharingPanel" class="sharing-panel"></div>
        <button type="button" class="trip-btn" id="completeTripButton">${tripIcon('check')} Confirm Safe Arrival</button>
    `;

    updateCheckinCountdown();
    document.getElementById('completeTripButton').addEventListener('click', completeTrip);
    const panel = document.getElementById('liveSharingPanel');
    if (trackingUrl) {
        panel.innerHTML = `
            <div class="sharing-title">
                <h3>${tripIcon('pin')} Live Trip Sharing</h3>
                <button type="button" class="trip-btn trip-secondary" id="copyTripLink">${tripIcon('link')} Copy tracking link</button>
            </div>
            <p id="liveLocationStatus">Tracking enabled. Waiting for next location update.</p>
            <div class="share-delivery" id="shareDeliveryStatus"></div>
            <details class="share-link-details" id="shareLinkDetails"><summary>Show tracking link</summary>
                <input id="shareTripLink" type="text" readonly aria-label="Secret tracking link">
            </details>
            <p class="trip-note">${tripIcon('info')}<span>Keep this page open for GPS updates. The secret link expires when you complete the trip.</span></p>`;
        document.getElementById('shareTripLink').value = trackingUrl;
        document.getElementById('copyTripLink').addEventListener('click', async () => {
            const input = document.getElementById('shareTripLink');
            try { await navigator.clipboard.writeText(input.value); showMessage('Tracking link copied.'); }
            catch {
                document.getElementById('shareLinkDetails').open = true;
                input.focus();
                input.select();
                showMessage('Select and copy the link manually.');
            }
        });

        const deliveryPanel = document.getElementById('shareDeliveryStatus');
        if (sharingDelivery.length) {
            sharingDelivery.forEach(row => {
                const element = document.createElement('div');
                element.className = 'share-delivery-row';
                const name = document.createElement('span'); name.textContent = row.name;
                const badge = document.createElement('span');
                badge.className = 'delivery-pill' + (row.status === 'accepted' ? ' accepted' : row.status === 'failed' ? ' failed' : '');
                badge.textContent = ({accepted: 'Telegram accepted', failed: 'Send failed', skipped_local_url: 'Local link · not sent'}[row.status] || row.status);
                element.append(name, badge);
                deliveryPanel.appendChild(element);
            });
        } else if ((trip.checkin_contact_ids || []).length) {
            // The original sharing receipt is not persisted by this API.
            // Show saved recipients without guessing whether delivery succeeded.
            const knownContacts = [...document.querySelectorAll('.share-contact')];
            (trip.checkin_contact_ids || []).forEach(id => {
                const contact = knownContacts.find(input => String(input.value) === String(id));
                const element = document.createElement('div');
                element.className = 'share-delivery-row';
                const name = document.createElement('span');
                name.textContent = contact?.dataset.contactName || 'Contact #' + id;
                const badge = document.createElement('span');
                badge.className = 'delivery-pill';
                badge.textContent = 'Delivery unknown';
                element.append(name, badge);
                deliveryPanel.appendChild(element);
            });
        }
        if (!tripMutation) startLocationTracking(trip.id);
    } else {
        stopLocationTracking();
        panel.innerHTML = '<p class="empty-state">No sharing link on this trip.</p>';
    }
}

// Countdown is a display only; the Laravel scheduler owns the reminder and alerts.
function updateCheckinCountdown() {
    const trip = checkinTrip;
    const panel = document.getElementById('checkinPanel');
    if (!panel) return;
    if (!trip || !trip.checkin_grace_seconds || !trip.expected_arrival) {
        panel.hidden = true;
        return;
    }
    panel.hidden = false;
    const arrival = Date.parse(trip.expected_arrival);
    const now = Date.now();
    const reminder = trip.checkin_reminded_at ? Date.parse(trip.checkin_reminded_at) : null;
    const graceEnds = reminder === null ? null : reminder + Number(trip.checkin_grace_seconds) * 1000;
    const remaining = Math.max(0, Math.ceil(((graceEnds ?? arrival) - now) / 1000));
    const minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
    const seconds = String(remaining % 60).padStart(2, '0');
    const countdown = document.getElementById('checkinCountdown');
    const status = document.getElementById('checkinStatus');
    const delivery = document.getElementById('checkinDelivery');
    const contacts = (trip.checkin_contact_ids || []).length;

    panel.classList.toggle('checkin-warning', !trip.checkin_alerted_at && now >= arrival);
    panel.classList.toggle('checkin-alert', Boolean(trip.checkin_alerted_at));
    countdown.textContent = minutes + ':' + seconds;
    panel.classList.toggle('checkin-sos', trip.status === 'emergency');
    const timerLabel = document.getElementById('checkinTimerLabel');
    const progressLine = document.getElementById('checkinProgressLine');
    const progress = document.getElementById('checkinProgress');
    const progressFill = document.getElementById('checkinProgressFill');
    const progressPercent = document.getElementById('checkinPercent');
    const totalSeconds = reminder !== null ? Number(trip.checkin_grace_seconds)
        : Math.max(0, (arrival - Date.parse(trip.started_at)) / 1000);
    const percent = Number.isFinite(totalSeconds) && totalSeconds > 0
        ? Math.max(0, Math.min(100, Math.round(remaining / totalSeconds * 100))) : 0;
    progressLine.hidden = Boolean(trip.checkin_alerted_at) || trip.status === 'emergency' || !Number.isFinite(totalSeconds) || totalSeconds <= 0;
    progressFill.style.width = percent + '%';
    progress.setAttribute('aria-valuenow', String(percent));
    progressPercent.textContent = percent + '%';
    timerLabel.textContent = trip.checkin_alerted_at ? 'Missed check-in'
        : trip.status === 'emergency' ? 'Manual SOS active'
        : reminder !== null ? 'Grace period remaining'
        : now >= arrival ? 'Awaiting grace period' : 'Time until check-in';
    const arrivalDate = new Date(arrival);
    const arrivalLabel = arrivalDate.toDateString() === new Date(now).toDateString()
        ? arrivalDate.toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'})
        : arrivalDate.toLocaleString();
    document.getElementById('checkinArrival').textContent = 'Expected arrival: ' + arrivalLabel;
    document.getElementById('checkinRefreshStatus').textContent = checkinRefreshFailed
        ? 'Live status may be stale. Use Refresh trip status to verify alert delivery.' : '';
    if (trip.checkin_alerted_at) {
        countdown.textContent = 'Overdue';
        status.textContent = 'Missed check-in recorded. Confirm safe arrival when you are safe.';
        delivery.textContent = contacts ? (trip.checkin_delivery || []).map(item =>
            (item.name || 'Contact #' + item.contact_id) + ': ' + ({
                pending: 'awaiting delivery result',
                accepted: 'Telegram accepted',
                failed: 'send failed',
                skipped: 'contact unavailable',
                cancelled: 'trip no longer active'
            }[item.status] || item.status)
        ).join('; ') || 'Delivery status unavailable.' : 'No contacts were selected. Nobody was notified.';
    } else if (trip.status === 'emergency') {
        countdown.textContent = 'SOS active';
        status.textContent = 'Automatic check-in delivery is suspended during a manual SOS; the deadline is unchanged.';
        delivery.textContent = '';
    } else if (now >= arrival || reminder !== null) {
        if (checkinReminderShownFor !== trip.id && !tripMutation) {
            checkinReminderShownFor = trip.id;
            showMessage('Arrival reminder: Are you safe? Confirm safe arrival in the Active Trip section.', 'error');
        }
        status.textContent = graceEnds === null
            ? 'Arrival reminder: Are you safe? Waiting for the server to start the grace period.'
            : remaining > 0
                ? 'Arrival reminder: Confirm safe arrival before the grace period ends.'
                : 'Grace period ended. Waiting for the server to process the missed check-in.';
        delivery.textContent = contacts ? contacts + ' selected contact(s).' : 'No contacts selected; nobody will be notified.';
    } else {
        status.textContent = 'Confirm safe arrival when you reach your destination.';
        delivery.textContent = contacts ? contacts + ' selected contact(s) will be alerted if overdue.' : 'No contacts selected; nobody will be notified.';
    }
}

// Server events request a snapshot, never a periodic HTTP status check.
function showSocketState(state) {
    ownerSocketState = state;
    const online = state === 'live';
    document.getElementById('tripSocketStatus').textContent = online
        ? 'Live updates connected'
        : ['connecting', 'initialized', 'subscribing'].includes(state)
            ? 'Connecting to live updates…'
            : 'Live updates disconnected. Refresh trip status to check.';
    if (!online) checkinRefreshFailed = true;
    updateCheckinCountdown();
}
async function refreshCheckinState() {
    if (tripMutation || checkinSyncBusy) {
        ownerRefreshPending = true;
        return;
    }
    checkinSyncBusy = true;
    ownerRefreshPending = false;
    const version = statusVersion;
    const id = activeTripId;
    try {
        const data = await apiRequest('/trips/active', {cache: 'no-store'});
        if (version !== statusVersion || tripMutation || id !== activeTripId) {
            ownerRefreshPending = true;
            return;
        }
        if (!data.success || !Object.prototype.hasOwnProperty.call(data, 'data')) throw new Error('Invalid response');
        if (!activeStatusKnown || (data.data?.id ?? null) !== id ||
            (data.data && (data.data.status !== checkinTrip?.status || (data.tracking_url || null) !== trackingUrl))) {
            await loadActiveTrip();
            return;
        }
        checkinTrip = data.data;
        checkinRefreshFailed = ownerSocketState !== 'live';
        updateCheckinCountdown();
    } catch (error) {
        if (version === statusVersion) {
            checkinRefreshFailed = true;
            updateCheckinCountdown();
        }
    } finally {
        checkinSyncBusy = false;
        if (ownerRefreshPending && !tripMutation) {
            ownerRefreshPending = false;
            refreshCheckinState();
        }
    }
}
function connectTripUpdates() {
    try {
        if (!window.SafeRouteRealtime) throw new Error('Missing realtime bundle');
        ownerSocket = window.SafeRouteRealtime.subscribe({
            config: socketConfig,
            channel: 'trip-owner.' + ownerId,
            authEndpoint: API + '/trips/socket-auth',
            token: apiToken,
            onChange: refreshCheckinState,
            onState: showSocketState,
        });
    } catch { showSocketState('unavailable'); }
}

async function completeTrip() {
    if (!activeTripId || tripMutation) return;
    const confirmingTripId = activeTripId;

const confirmed = await showTripConfirmation(
    'Confirm safe arrival?',
    'Your trip will be completed and live location sharing will stop.',
    'Complete Trip'
);

if (!confirmed || tripMutation || activeTripId !== confirmingTripId) return;

    const id = activeTripId;
    tripMutation = true;
    statusVersion++;
    updateStartButton();
    const button = document.getElementById('completeTripButton');
    if (button) button.disabled = true;

    try {
        await apiRequest('/trips/' + id + '/complete', {
            method: 'PATCH',
            body: JSON.stringify({})
        });
        activeTripId = null;
        checkinTrip = null;
        stopLocationTracking();
        trackingUrl = null;
        sharingDelivery = [];
        showMessage('Trip completed successfully.');
    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        tripMutation = false;
        await loadActiveTrip();
        if (ownerRefreshPending) refreshCheckinState();
    }
}

// =====================================
// SAVED ROUTES
// =====================================

async function loadSavedRoutes() {
    try {
        const data = await apiRequest('/routes/saved');

        if (!data.data.length) {
            savedRoutes.innerHTML =
                '<p class="empty-state">No saved routes yet.</p>';
            return;
        }

        savedRoutes.innerHTML = '';

        data.data.forEach(route => {
            const card = document.createElement('article');
            card.className = 'saved-route-card';
            card.innerHTML = `
                <h3 class="saved-route-name">${tripIcon('bookmark')}${escapeHtml(route.name)}</h3>
                <div class="saved-route-path">
                    <div class="saved-route-point">${tripIcon('dot')}<span><b>From:</b> ${escapeHtml(route.start_location)}</span></div>
                    <div class="saved-route-point">${tripIcon('pin')}<span><b>To:</b> ${escapeHtml(route.destination)}</span></div>
                </div>
                <div class="saved-route-meta">
                    <span>${tripIcon(travelIcon(route.travel_mode))}${escapeHtml(travelLabel(route.travel_mode))}</span>
                    <span>${tripIcon('route')}${escapeHtml(route.distance_km)} km</span>
                    <span>${tripIcon('clock')}${escapeHtml(route.estimated_duration_minutes)} min</span>
                </div>
            `;

            savedRoutes.appendChild(card);
        });

    } catch (error) {
        savedRoutes.innerHTML =
            '<p class="empty-state">Could not load saved routes.</p>';
    }
}

// =====================================
// ACTIVE TRIP SYNCHRONIZATION
// =====================================

function updateStartButton() {
    const button = document.getElementById('startSelectedTrip');
    if (!button) return;
    button.disabled = tripMutation || !activeStatusKnown || activeTripId !== null;
    button.textContent = tripMutation ? 'Please wait...' :
        !activeStatusKnown ? 'Checking Trip Status' :
        activeTripId !== null ? 'Trip Already Active' : 'Start Trip';
}

async function loadActiveTrip() {
    if (tripMutation) return;
    const version = ++statusVersion;
    activeStatusKnown = false;
    updateStartButton();
    try {
        const data = await apiRequest('/trips/active', { cache: 'no-store' });
        if (version !== statusVersion) return;
        if (!data.success || !Object.prototype.hasOwnProperty.call(data, 'data')) {
            throw new Error('Invalid active trip response.');
        }
        activeStatusKnown = true;
        if (data.data) {
            if (activeTripId !== data.data.id) sharingDelivery = [];
            trackingUrl = data.tracking_url || null;
            renderActiveTrip(data.data);
        } else {
            activeTripId = null;
            checkinTrip = null;
            trackingUrl = null;
            sharingDelivery = [];
            stopLocationTracking();
            setActiveBadge(null);
            activeTrip.innerHTML = '<p class="empty-state">No active trip. Select a route and start your journey.</p>';
        }
    } catch (error) {
        if (version !== statusVersion) return;
        stopLocationTracking();
        setActiveBadge(null);
        activeTrip.textContent = 'Unable to verify active trip status. Refresh to retry.';
        showMessage(error.message, 'error');
    } finally {
        if (version === statusVersion) updateStartButton();
    }
}

// =====================================
// INITIALIZE
// =====================================

if (!apiToken) {
    showMessage('Authentication token missing. Please log in again.', 'error');
    activeTrip.textContent = 'Please log in again.';
} else {
    loadSavedRoutes();
    loadActiveTrip();
    setInterval(updateCheckinCountdown, 1000);
    connectTripUpdates();
    document.getElementById('refreshTripStatus').addEventListener('click', refreshCheckinState);
    window.addEventListener('focus', refreshCheckinState);
    window.addEventListener('pageshow', event => {
        if (event.persisted) refreshCheckinState();
    });
}
</script>

@endpush