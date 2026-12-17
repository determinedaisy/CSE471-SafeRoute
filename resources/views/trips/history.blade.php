@extends('layouts.app')

@section('content')
<style>
    .th-page {
        --th-ink: #17212b;
        --th-muted: #687783;
        --th-line: #d9e1e6;
        --th-teal: #187b70;
        --th-teal-dark: #11675e;
        --th-teal-soft: #e9f4f1;
        --th-bg: #f1f4f6;
        box-sizing: border-box;
        width: min(1380px, 100%);
        margin: 0 auto;
        padding: 24px 22px 38px;
        color: var(--th-ink);
    }
    .th-page *, .th-page *::before, .th-page *::after { box-sizing: border-box; }
    .th-heading { display:flex; align-items:center; gap:15px; margin:0 0 22px; }
    .th-heading-icon { width:58px; height:58px; display:grid; place-items:center; color:#55716f; flex:0 0 auto; }
    .th-heading h1 { margin:0 0 4px; font-size:30px; line-height:1.15; font-weight:800; letter-spacing:-.7px; color:#111827; }
    .th-heading p { margin:0; color:var(--th-muted); font-size:14px; }
    .th-message { display:none; margin:0 0 16px; padding:11px 14px; border-radius:8px; font-size:13px; }
    .th-message.error { display:block; color:#9f2525; background:#fff0f0; border:1px solid #f2cccc; }
    .th-message.success { display:block; color:#17633e; background:#e9f7ee; border:1px solid #c9e9d4; }

    .th-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:16px; margin-bottom:24px; }
    .th-stat { min-width:0; display:flex; align-items:center; gap:16px; padding:17px 20px; background:#fff; border:1px solid var(--th-line); border-radius:11px; box-shadow:0 1px 2px rgba(16,24,40,.035); }
    .th-stat-icon { width:64px; height:60px; display:grid; place-items:center; flex:0 0 auto; color:var(--th-teal); background:#edf6f3; border-radius:9px; }
    .th-stat-copy { min-width:0; }
    .th-stat-label { display:block; margin-bottom:6px; color:#53616d; font-size:14px; font-weight:650; }
    .th-stat-value { display:block; color:#111827; font-size:29px; line-height:1.05; font-weight:800; letter-spacing:-.5px; white-space:nowrap; }

    .th-panel { background:#fff; border:1px solid var(--th-line); border-radius:11px; padding:19px 19px 17px; margin-bottom:22px; box-shadow:0 1px 2px rgba(16,24,40,.025); }
    .th-panel-heading { display:flex; align-items:center; gap:10px; margin:0 0 17px; color:#17212b; }
    .th-panel-heading svg { color:var(--th-teal); flex:0 0 auto; }
    .th-panel-heading h2 { margin:0; font-size:21px; line-height:1.2; font-weight:800; letter-spacing:-.25px; }
    .th-filters { display:grid; grid-template-columns:1.05fr 1.05fr 1fr 1fr auto auto; align-items:end; gap:13px; margin:0 0 22px; }
    .th-field { min-width:0; }
    .th-field label { display:block; margin:0 0 6px; color:#34404b; font-size:13px; font-weight:650; }
    .th-field select, .th-field input { width:100%; min-width:0; height:40px; padding:0 11px; border:1px solid #cbd4da; border-radius:7px; background:#fff; color:#25313b; font:inherit; font-size:13px; outline:none; }
    .th-field select:focus, .th-field input:focus { border-color:#318d80; box-shadow:0 0 0 3px rgba(24,123,112,.11); }
    .th-btn { min-height:40px; display:inline-flex; justify-content:center; align-items:center; gap:8px; padding:0 16px; border:1px solid var(--th-teal); border-radius:7px; background:var(--th-teal); color:#fff; font:inherit; font-size:13px; font-weight:700; cursor:pointer; white-space:nowrap; transition:background .15s ease,border-color .15s ease; }
    .th-btn:hover { background:var(--th-teal-dark); border-color:var(--th-teal-dark); }
    .th-btn.secondary { color:#34404b; background:#fff; border-color:#cbd4da; }
    .th-btn.secondary:hover { background:#f6f8f9; border-color:#9eabb4; }
    .th-btn:disabled { opacity:.45; cursor:not-allowed; }

    .th-table-wrap { width:100%; overflow-x:auto; border-radius:8px; }
    .th-table { width:100%; min-width:930px; border-collapse:separate; border-spacing:0; font-size:13px; }
    .th-table thead th { padding:11px 13px; background:#f0f3f5; color:#34404b; font-weight:750; text-align:left; white-space:nowrap; }
    .th-table thead th:first-child { border-radius:7px 0 0 7px; }
    .th-table thead th:last-child { border-radius:0 7px 7px 0; text-align:center; }
    .th-table tbody td { padding:10px 13px; border-bottom:1px solid #e0e5e8; color:#25313b; vertical-align:middle; }
    .th-table tbody tr:last-child td { border-bottom:0; }
    .th-table tbody tr:hover { background:#fbfdfd; }
    .th-journey { min-width:310px; }
    .th-journey-line { display:flex; align-items:flex-start; gap:9px; min-width:0; line-height:1.45; }
    .th-journey-line + .th-journey-line { margin-top:2px; }
    .th-pin { width:12px; height:12px; margin:3px 0 0 2px; border:2px solid var(--th-teal); border-radius:50%; flex:0 0 auto; position:relative; }
    .th-pin.destination { background:var(--th-teal); }
    .th-route-text { min-width:0; overflow-wrap:anywhere; }
    .th-view { display:inline-flex; align-items:center; gap:4px; margin:5px 0 0 21px; padding:0; border:0; background:none; color:var(--th-teal-dark); font:inherit; font-size:12px; font-weight:700; cursor:pointer; }
    .th-view:hover { text-decoration:underline; }
    .th-mode { display:inline-flex; align-items:center; gap:8px; white-space:nowrap; }
    .th-mode-icon { width:25px; height:25px; display:grid; place-items:center; border-radius:6px; background:#edf6f3; color:var(--th-teal); font-size:16px; }
    .th-status { display:inline-flex; align-items:center; gap:6px; padding:5px 10px; border-radius:7px; background:#fff4d8; color:#8a5a00; font-size:12px; font-weight:700; white-space:nowrap; }
    .th-status.completed { background:#d9f4df; color:#145d35; }
    .th-status.emergency { background:#ffe3e3; color:#a12727; }
    .th-action { text-align:center; }
    .th-delete { width:34px; height:34px; display:inline-grid; place-items:center; border:0; border-radius:7px; background:transparent; color:#b4232c; cursor:pointer; }
    .th-delete:hover { background:#fff0f0; }
    .th-delete:disabled { opacity:.45; cursor:wait; }
    .th-empty { padding:28px 12px !important; color:#71808a !important; text-align:center; }
    .th-table-footer { display:flex; justify-content:space-between; align-items:center; gap:16px; padding:12px 5px 0; color:#596773; font-size:13px; }
    .th-pagination { display:flex; align-items:center; justify-content:flex-end; gap:6px; }
    .th-page-btn { min-width:36px; height:34px; padding:0 9px; border:1px solid #cbd4da; border-radius:7px; background:#fff; color:#34404b; font:inherit; font-size:13px; cursor:pointer; }
    .th-page-btn:hover:not(:disabled):not(.active) { background:#f3f7f6; border-color:#9fb7b2; }
    .th-page-btn.active { background:var(--th-teal); border-color:var(--th-teal); color:#fff; font-weight:750; }
    .th-page-btn:disabled { opacity:.4; cursor:not-allowed; }
    .th-page-ellipsis { padding:0 4px; color:#74818b; }

    .th-frequent-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:15px; }
    .th-route-card { min-width:0; padding:12px 14px 11px; border:1px solid #d7dfe3; border-radius:9px; background:#fff; }
    .th-route-card-top { display:flex; align-items:flex-start; justify-content:space-between; gap:12px; }
    .th-route-card-locations { min-width:0; }
    .th-route-card .th-journey-line { font-size:13px; }
    .th-trip-count { flex:0 0 auto; padding:5px 11px; border-radius:20px; background:#e0f3e6; color:#205f3c; font-size:12px; font-weight:700; white-space:nowrap; }
    .th-route-card-stats { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:10px; padding-top:10px; border-top:1px solid #e1e6e9; }
    .th-route-stat { display:flex; align-items:center; gap:8px; min-width:0; color:#53616d; font-size:12px; }
    .th-route-stat svg { color:var(--th-teal); flex:0 0 auto; }
    .th-route-stat span { min-width:0; }
    .th-loading { color:#71808a; text-align:center; padding:22px 12px; font-size:13px; }

    .th-modal-backdrop { position:fixed; inset:0; z-index:10000; display:none; align-items:center; justify-content:center; padding:20px; background:rgba(15,23,42,.48); }
    .th-modal-backdrop.open { display:flex; }
    .th-modal { width:min(520px,100%); padding:22px; border-radius:13px; background:#fff; box-shadow:0 20px 60px rgba(0,0,0,.2); }
    .th-modal-head { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; }
    .th-modal-head h3 { margin:0; color:#17212b; font-size:20px; }
    .th-modal-close { width:34px; height:34px; display:grid; place-items:center; border:0; border-radius:7px; background:#f1f4f5; color:#53616d; cursor:pointer; }
    .th-modal-route { padding:14px; border-radius:9px; background:#f2f7f6; margin-bottom:16px; }
    .th-modal-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
    .th-modal-item small { display:block; margin-bottom:4px; color:#71808a; font-size:11px; }
    .th-modal-item strong { color:#25313b; font-size:14px; font-weight:700; overflow-wrap:anywhere; }

    @media(max-width:1120px) {
        .th-filters { grid-template-columns:repeat(4,minmax(0,1fr)); }
        .th-filters .th-btn { width:100%; }
    }
    @media(max-width:900px) {
        .th-stats { grid-template-columns:repeat(2,minmax(0,1fr)); }
        .th-frequent-grid { grid-template-columns:1fr; }
    }
    @media(max-width:620px) {
        .th-page { padding:18px 12px 28px; }
        .th-heading { gap:9px; margin-bottom:18px; }
        .th-heading-icon { width:43px; height:43px; }
        .th-heading h1 { font-size:25px; }
        .th-heading p { font-size:12px; }
        .th-stats { gap:10px; }
        .th-stat { padding:12px; gap:10px; }
        .th-stat-icon { width:43px; height:43px; }
        .th-stat-icon svg { width:27px; height:27px; }
        .th-stat-label { font-size:11px; margin-bottom:4px; }
        .th-stat-value { font-size:22px; }
        .th-panel { padding:14px 12px; }
        .th-panel-heading h2 { font-size:18px; }
        .th-filters { grid-template-columns:1fr 1fr; gap:10px; }
        .th-filters .th-btn { padding:0 10px; }
        .th-table-footer { align-items:flex-start; flex-direction:column; }
        .th-pagination { width:100%; justify-content:flex-start; flex-wrap:wrap; }
        .th-route-card-stats { grid-template-columns:1fr; gap:8px; }
    }
    @media(max-width:390px) {
        .th-stats { grid-template-columns:1fr; }
        .th-stat { padding:13px 15px; }
        .th-filters { grid-template-columns:1fr; }
        .th-modal-grid { grid-template-columns:1fr; }
    }
</style>

<div class="th-page" id="thPage" data-api-token="{{ session('api_token') }}">
    <header class="th-heading">
        <div class="th-heading-icon" aria-hidden="true">
            <svg width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M8 16a18 18 0 1 1-1 13"/><path d="M7 7v10h10"/><path d="M24 13v11l8 5"/></svg>
        </div>
        <div>
            <h1>Trip History</h1>
            <p>Review your journeys and travel patterns</p>
        </div>
    </header>

    <div id="thMessage" class="th-message" role="alert" aria-live="polite"></div>

    <section class="th-stats" aria-label="Trip statistics">
        <article class="th-stat">
            <div class="th-stat-icon" aria-hidden="true"><svg width="36" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m7 16 2.4-7.2A3 3 0 0 1 12.2 7h11.6a3 3 0 0 1 2.8 1.8L29 16"/><path d="M5 17h26v11H5z"/><path d="M9 28v2m18-2v2M9 21h4m10 0h4"/><circle cx="10" cy="24" r="1.5"/><circle cx="26" cy="24" r="1.5"/></svg></div>
            <div class="th-stat-copy"><span class="th-stat-label">Total trips</span><strong class="th-stat-value" id="totalTrips">--</strong></div>
        </article>
        <article class="th-stat">
            <div class="th-stat-icon" aria-hidden="true"><svg width="36" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="18" r="14"/><path d="m11 18 5 5 10-11"/></svg></div>
            <div class="th-stat-copy"><span class="th-stat-label">Completed</span><strong class="th-stat-value" id="completedTrips">--</strong></div>
        </article>
        <article class="th-stat">
            <div class="th-stat-icon" aria-hidden="true"><svg width="36" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="M29 20a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z"/><path d="M7 16c0 8 9 2 9 10s9 3 13-2"/><path d="m25 23 4 1 1-4"/></svg></div>
            <div class="th-stat-copy"><span class="th-stat-label">Total distance</span><strong class="th-stat-value" id="totalDistance">--</strong></div>
        </article>
        <article class="th-stat">
            <div class="th-stat-icon" aria-hidden="true"><svg width="36" height="36" viewBox="0 0 36 36" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="18" r="14"/><path d="M18 9v9l6 4"/></svg></div>
            <div class="th-stat-copy"><span class="th-stat-label">Avg. journey</span><strong class="th-stat-value" id="averageDuration">--</strong></div>
        </article>
    </section>

    <section class="th-panel" aria-labelledby="tripHistoryTitle">
        <div class="th-panel-heading">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M9 6h12M9 12h12M9 18h12"/><circle cx="4" cy="6" r="1"/><circle cx="4" cy="12" r="1"/><circle cx="4" cy="18" r="1"/></svg>
            <h2 id="tripHistoryTitle">Trip History</h2>
        </div>

        <form id="tripFilters" class="th-filters">
            <div class="th-field"><label for="statusFilter">Status</label><select id="statusFilter"><option value="">All statuses</option><option value="completed">Completed</option><option value="active">Active</option><option value="emergency">Emergency</option></select></div>
            <div class="th-field"><label for="modeFilter">Travel mode</label><select id="modeFilter"><option value="">All modes</option><option value="car">Car</option><option value="walking">Walking</option><option value="bus">Bus</option><option value="cng">CNG</option></select></div>
            <div class="th-field"><label for="fromDate">From date</label><input type="date" id="fromDate"></div>
            <div class="th-field"><label for="toDate">To date</label><input type="date" id="toDate"></div>
            <button type="submit" class="th-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16l-6.5 7.5v5l-3 1.5v-6.5L4 5Z"/></svg>Apply filters</button>
            <button type="button" id="resetFilters" class="th-btn secondary"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 12a9 9 0 1 0 2.6-6.4L3 8"/><path d="M3 3v5h5"/></svg>Reset</button>
        </form>

        <div class="th-table-wrap">
            <table class="th-table">
                <thead><tr><th>Journey</th><th>Date</th><th>Mode</th><th>Distance</th><th>Est. duration</th><th>Status</th><th>Action</th></tr></thead>
                <tbody id="tripTable"><tr><td colspan="7" class="th-empty">Loading trips...</td></tr></tbody>
            </table>
        </div>

        <div class="th-table-footer">
            <span id="resultSummary">Loading trip records...</span>
            <nav class="th-pagination" id="pagination" aria-label="Trip history pages"></nav>
        </div>
    </section>

    <section class="th-panel" aria-labelledby="frequentRoutesTitle">
        <div class="th-panel-heading">
            <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="18" r="2.5"/><circle cx="18" cy="6" r="2.5"/><path d="M8.5 18c6 0 1-12 7-12"/><path d="m13 6 2.5 0M18 8.5V11"/></svg>
            <h2 id="frequentRoutesTitle">Frequent Routes</h2>
        </div>
        <div id="frequentRoutes" class="th-frequent-grid"><p class="th-loading">Loading frequent routes...</p></div>
    </section>
</div>

<div class="th-modal-backdrop" id="tripDetailsModal" role="dialog" aria-modal="true" aria-labelledby="tripDetailsTitle">
    <div class="th-modal">
        <div class="th-modal-head"><h3 id="tripDetailsTitle">Journey details</h3><button type="button" class="th-modal-close" id="closeTripModal" aria-label="Close details">✕</button></div>
        <div id="tripDetailsContent"></div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.getElementById('thPage');
    if (!root) return;

    const token = root.dataset.apiToken;
    const byId = id => document.getElementById(id);
    const state = { page: 1, lastPage: 1, total: 0, trips: [] };

    function message(text, type = 'error') {
        const box = byId('thMessage');
        box.textContent = text;
        box.className = 'th-message ' + type;
    }
    function clearMessage() {
        const box = byId('thMessage');
        box.textContent = '';
        box.className = 'th-message';
    }
    async function apiRequest(path, options = {}) {
        if (!token) throw new Error('Your session token is missing. Please sign out and sign in again.');
        const response = await fetch(path, {
            ...options,
            headers: {
                Accept: 'application/json',
                Authorization: 'Bearer ' + token,
                ...(options.headers || {})
            }
        });
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            if (response.status === 401) throw new Error('Your session has expired. Please sign in again.');
            throw new Error(data.message || 'Request failed (' + response.status + ').');
        }
        return data;
    }
    function number(value) {
        const parsed = Number(value);
        return Number.isFinite(parsed) ? parsed.toLocaleString('en-US', { maximumFractionDigits: 2 }) : '0';
    }
    function date(value, withTime = false) {
        if (!value) return 'Not recorded';
        const parsed = new Date(value);
        if (Number.isNaN(parsed.getTime())) return 'Not recorded';
        return parsed.toLocaleString('en-GB', withTime
            ? { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' }
            : { day: '2-digit', month: 'short', year: 'numeric' });
    }
    function safeText(tag, value, className) {
        const node = document.createElement(tag);
        node.textContent = value == null ? '' : String(value);
        if (className) node.className = className;
        return node;
    }
    function modeInfo(mode) {
        const modes = {
            car: { label: 'Car', icon: '🚘' },
            cng: { label: 'CNG', icon: '🛺' },
            bus: { label: 'Bus', icon: '🚌' },
            walking: { label: 'Walking', icon: '🚶' }
        };
        return modes[String(mode || '').toLowerCase()] || { label: mode || 'Unknown', icon: '•' };
    }
    function statusLabel(status) {
        return String(status || 'unknown').replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
    }
    function pinLine(label, destination = false) {
        const line = document.createElement('div');
        line.className = 'th-journey-line';
        const pin = document.createElement('span');
        pin.className = 'th-pin' + (destination ? ' destination' : '');
        pin.setAttribute('aria-hidden', 'true');
        line.append(pin, safeText('span', label, 'th-route-text'));
        return line;
    }

    async function loadStatistics() {
        const data = await apiRequest('/api/trips/statistics');
        const stats = data.statistics || {};
        byId('totalTrips').textContent = number(stats.total_trips);
        byId('completedTrips').textContent = number(stats.completed_trips);
        byId('totalDistance').textContent = number(stats.total_distance_km) + ' km';
        byId('averageDuration').textContent = number(stats.average_estimated_duration_minutes) + ' min';
    }

    function renderPagination() {
        const nav = byId('pagination');
        nav.replaceChildren();
        const addButton = (label, page, disabled = false, active = false, aria = '') => {
            const button = safeText('button', label, 'th-page-btn' + (active ? ' active' : ''));
            button.type = 'button';
            button.disabled = disabled;
            if (aria) button.setAttribute('aria-label', aria);
            if (active) button.setAttribute('aria-current', 'page');
            button.addEventListener('click', () => {
                if (page === state.page || page < 1 || page > state.lastPage) return;
                state.page = page;
                loadTrips();
            });
            nav.appendChild(button);
        };
        addButton('‹', state.page - 1, state.page <= 1, false, 'Previous page');
        let pages = [];
        if (state.lastPage <= 5) {
            pages = Array.from({ length: state.lastPage }, (_, i) => i + 1);
        } else {
            pages = [...new Set([1, state.page - 1, state.page, state.page + 1, state.lastPage])]
                .filter(page => page >= 1 && page <= state.lastPage)
                .sort((a, b) => a - b);
        }
        let previous = 0;
        pages.forEach(page => {
            if (previous && page - previous > 1) nav.appendChild(safeText('span', '…', 'th-page-ellipsis'));
            addButton(String(page), page, false, page === state.page, 'Page ' + page);
            previous = page;
        });
        addButton('›', state.page + 1, state.page >= state.lastPage, false, 'Next page');
    }

    function showTripDetails(trip) {
        const content = byId('tripDetailsContent');
        content.replaceChildren();
        const route = document.createElement('div');
        route.className = 'th-modal-route';
        route.append(pinLine('From: ' + (trip.start_location || 'Unknown')), pinLine('To: ' + (trip.destination || 'Unknown'), true));
        content.appendChild(route);
        const grid = document.createElement('div');
        grid.className = 'th-modal-grid';
        const items = [
            ['Travel mode', modeInfo(trip.travel_mode).label],
            ['Status', statusLabel(trip.status)],
            ['Distance', trip.distance_km == null ? 'Not recorded' : number(trip.distance_km) + ' km'],
            ['Estimated duration', trip.estimated_duration_minutes == null ? 'Not recorded' : number(trip.estimated_duration_minutes) + ' min'],
            ['Started', date(trip.started_at, true)],
            ['Ended', date(trip.ended_at, true)]
        ];
        items.forEach(([label, value]) => {
            const item = document.createElement('div');
            item.className = 'th-modal-item';
            item.append(safeText('small', label), safeText('strong', value));
            grid.appendChild(item);
        });
        content.appendChild(grid);
        byId('tripDetailsModal').classList.add('open');
        byId('closeTripModal').focus();
    }
    function closeTripDetails() {
        byId('tripDetailsModal').classList.remove('open');
    }

    function renderTrips(trips, pagination) {
        const tbody = byId('tripTable');
        tbody.replaceChildren();
        state.trips = trips;
        state.page = pagination.current_page || 1;
        state.lastPage = pagination.last_page || 1;
        state.total = pagination.total || 0;

        if (!trips.length) {
            const row = document.createElement('tr');
            const cell = safeText('td', 'No trips match these filters.', 'th-empty');
            cell.colSpan = 7;
            row.appendChild(cell);
            tbody.appendChild(row);
        }

        trips.forEach(trip => {
            const row = document.createElement('tr');
            const journey = document.createElement('td');
            journey.className = 'th-journey';
            journey.append(pinLine('From: ' + (trip.start_location || 'Unknown')), pinLine('To: ' + (trip.destination || 'Unknown'), true));
            const view = safeText('button', 'View ›', 'th-view');
            view.type = 'button';
            view.addEventListener('click', () => showTripDetails(trip));
            journey.appendChild(view);
            row.appendChild(journey);
            row.appendChild(safeText('td', date(trip.started_at)));

            const modeCell = document.createElement('td');
            const mode = modeInfo(trip.travel_mode);
            const modeWrap = document.createElement('span');
            modeWrap.className = 'th-mode';
            modeWrap.append(safeText('span', mode.icon, 'th-mode-icon'), safeText('span', mode.label));
            modeCell.appendChild(modeWrap);
            row.appendChild(modeCell);
            row.appendChild(safeText('td', trip.distance_km == null ? '—' : number(trip.distance_km) + ' km'));
            row.appendChild(safeText('td', trip.estimated_duration_minutes == null ? '—' : number(trip.estimated_duration_minutes) + ' min'));

            const statusCell = document.createElement('td');
            const status = String(trip.status || 'unknown').toLowerCase();
            const statusClass = status === 'completed' ? 'completed' : (status === 'emergency' ? 'emergency' : '');
            statusCell.appendChild(safeText('span', statusLabel(status), 'th-status ' + statusClass));
            row.appendChild(statusCell);

            const action = document.createElement('td');
            action.className = 'th-action';
            if (status === 'completed') {
                const del = document.createElement('button');
                del.type = 'button';
                del.className = 'th-delete';
                del.title = 'Delete trip';
                del.setAttribute('aria-label', 'Delete trip ' + trip.id);
                del.innerHTML = '<svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/></svg>';
                del.addEventListener('click', () => deleteTrip(trip.id, del));
                action.appendChild(del);
            } else {
                action.textContent = '—';
            }
            row.appendChild(action);
            tbody.appendChild(row);
        });

        const from = pagination.from || 0;
        const to = pagination.to || 0;
        byId('resultSummary').textContent = state.total
            ? 'Showing ' + from + '–' + to + ' of ' + state.total + ' trips'
            : 'Showing 0 trips';
        renderPagination();
    }

    async function loadTrips() {
        const tbody = byId('tripTable');
        tbody.replaceChildren();
        const loadingRow = document.createElement('tr');
        const loadingCell = safeText('td', 'Loading trips...', 'th-empty');
        loadingCell.colSpan = 7;
        loadingRow.appendChild(loadingCell);
        tbody.appendChild(loadingRow);

        const params = new URLSearchParams({ page: String(state.page), per_page: '4' });
        const status = byId('statusFilter').value;
        const mode = byId('modeFilter').value;
        const fromDate = byId('fromDate').value;
        const toDate = byId('toDate').value;
        if (status) params.set('status', status);
        if (mode) params.set('travel_mode', mode);
        if (fromDate) params.set('from_date', fromDate);
        if (toDate) params.set('to_date', toDate);
        const data = await apiRequest('/api/trips/history?' + params.toString());
        const pagination = data.trips || {};
        renderTrips(Array.isArray(pagination) ? pagination : (pagination.data || []), pagination);
    }

    async function loadFrequentRoutes() {
        const data = await apiRequest('/api/trips/frequent-routes');
        const container = byId('frequentRoutes');
        container.replaceChildren();
        const routes = data.frequent_routes || [];
        if (!routes.length) {
            container.appendChild(safeText('p', 'No completed routes yet. Your frequently used routes will appear here.', 'th-loading'));
            return;
        }
        routes.forEach(route => {
            const card = document.createElement('article');
            card.className = 'th-route-card';
            const top = document.createElement('div');
            top.className = 'th-route-card-top';
            const locations = document.createElement('div');
            locations.className = 'th-route-card-locations';
            locations.append(pinLine('From: ' + (route.start_location || 'Unknown')), pinLine('To: ' + (route.destination || 'Unknown'), true));
            top.appendChild(locations);
            top.appendChild(safeText('span', number(route.trip_count) + (Number(route.trip_count) === 1 ? ' trip' : ' trips'), 'th-trip-count'));
            card.appendChild(top);
            const stats = document.createElement('div');
            stats.className = 'th-route-card-stats';
            const distance = document.createElement('div');
            distance.className = 'th-route-stat';
            distance.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17 8 7l4 10 4-7 5 7"/><path d="M3 20h18"/></svg>';
            distance.appendChild(safeText('span', 'Avg. ' + (route.average_distance_km == null ? '—' : number(route.average_distance_km) + ' km')));
            const duration = document.createElement('div');
            duration.className = 'th-route-stat';
            duration.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>';
            duration.appendChild(safeText('span', 'Avg. ' + (route.average_duration_minutes == null ? '—' : number(route.average_duration_minutes) + ' min')));
            stats.append(distance, duration);
            card.appendChild(stats);
            container.appendChild(card);
        });
    }

    async function deleteTrip(id, button) {
        if (!window.confirm('Delete this completed trip? This action cannot be undone.')) return;
        clearMessage();
        button.disabled = true;
        try {
            const data = await apiRequest('/api/trips/' + encodeURIComponent(id), { method: 'DELETE' });
            message(data.message || 'Trip deleted successfully.', 'success');
            await Promise.all([loadStatistics(), loadFrequentRoutes()]);
            await loadTrips();
            if (!state.trips.length && state.page > 1) {
                state.page -= 1;
                await loadTrips();
            }
        } catch (error) {
            message(error.message);
        } finally {
            button.disabled = false;
        }
    }

    byId('tripFilters').addEventListener('submit', async event => {
        event.preventDefault();
        clearMessage();
        if (byId('fromDate').value && byId('toDate').value && byId('fromDate').value > byId('toDate').value) {
            message('The ending date must not be earlier than the starting date.');
            return;
        }
        state.page = 1;
        try { await loadTrips(); } catch (error) { message(error.message); }
    });
    byId('resetFilters').addEventListener('click', async () => {
        byId('tripFilters').reset();
        clearMessage();
        state.page = 1;
        try { await loadTrips(); } catch (error) { message(error.message); }
    });
    byId('closeTripModal').addEventListener('click', closeTripDetails);
    byId('tripDetailsModal').addEventListener('click', event => {
        if (event.target === byId('tripDetailsModal')) closeTripDetails();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeTripDetails();
    });

    async function initialize() {
        const results = await Promise.allSettled([loadStatistics(), loadTrips(), loadFrequentRoutes()]);
        const failures = results.filter(result => result.status === 'rejected');
        if (failures.length) {
            const first = failures[0].reason;
            message(first && first.message ? first.message : 'Some trip information could not be loaded.');
            if (results[1].status === 'rejected') {
                const tbody = byId('tripTable');
                tbody.replaceChildren();
                const row = document.createElement('tr');
                const cell = safeText('td', 'Unable to load trip history. Please refresh the page.', 'th-empty');
                cell.colSpan = 7;
                row.appendChild(cell);
                tbody.appendChild(row);
                byId('resultSummary').textContent = 'Trip history unavailable';
            }
        }
    }
    initialize();
});
</script>
@endsection
