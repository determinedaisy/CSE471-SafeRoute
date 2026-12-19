@extends('layouts.app')

@section('title', 'Safe Places Directory | SafeRoute')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .sp-page {
        max-width: 1220px;
        margin: auto;
    }

    .sp-header {
        background: linear-gradient(120deg, #087f83, #075e68);
        color: #fff;
        padding: 28px 30px;
        border-radius: 16px;
        margin-bottom: 22px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
    }

    .sp-header h1 {
        font-size: 24px;
        margin: 0 0 6px;
    }

    .sp-header p {
        margin: 0;
        color: #d9eeee;
        font-size: 14px;
    }

    .sp-btn {
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.2s;
    }

    .sp-btn-light {
        background: #fff;
        color: #075e68;
    }

    .sp-btn-light:hover {
        background: #e5f4f3;
    }

    .sp-btn-primary {
        background: #087f83;
        color: #fff;
    }

    .sp-btn-primary:hover {
        background: #075e68;
    }

    .sp-btn-outline {
        background: #fff;
        color: #29464b;
        border: 1px solid #d5e3e3;
    }

    .sp-btn-outline:hover {
        background: #eaf7f7;
    }

    .sp-btn-success {
        background: #1d8f5f;
        color: #fff;
        padding: 7px 12px;
        font-size: 12px;
    }

    .sp-btn-warn {
        background: #d97706;
        color: #fff;
        padding: 7px 12px;
        font-size: 12px;
    }

    .sp-btn-danger {
        background: #bd5555;
        color: #fff;
        padding: 7px 12px;
        font-size: 12px;
    }

    .sp-filters {
        background: #fff;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .sp-input,
    .sp-select,
    .sp-textarea {
        border: 1px solid #d6e4e4;
        border-radius: 9px;
        padding: 9px 12px;
        font-size: 13px;
        color: #29464b;
        background: #fcfefe;
    }

    .sp-filters .sp-input {
        flex: 1;
        min-width: 200px;
    }

    .sp-layout {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 20px;
        align-items: start;
    }

    .sp-map-card {
        background: #fff;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        overflow: hidden;
        position: sticky;
        top: 90px;
    }

    #spMap {
        height: 500px;
        width: 100%;
    }

    .sp-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .sp-card {
        background: #fff;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 18px 20px;
        box-shadow: 0 4px 15px rgba(32, 63, 68, 0.035);
    }

    .sp-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 8px;
    }

    .sp-card h3 {
        margin: 0;
        font-size: 16px;
        color: #29464b;
    }

    .sp-badges {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .sp-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
        background: #e5f4f3;
        color: #087f83;
    }

    .sp-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .sp-badge.rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .sp-meta {
        font-size: 13px;
        color: #5c7175;
        margin: 4px 0;
        line-height: 1.5;
    }

    .sp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
        align-items: center;
    }

    .sp-alert {
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 13px;
        display: none;
    }

    .sp-alert.ok {
        display: block;
        background: #e6f7ef;
        color: #166534;
        border: 1px solid #bbf7d0;
    }

    .sp-alert.err {
        display: block;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .sp-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(16, 36, 40, 0.45);
        z-index: 500;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .sp-modal-backdrop.open {
        display: flex;
    }

    .sp-modal {
        background: #fff;
        border-radius: 16px;
        width: 100%;
        max-width: 540px;
        padding: 24px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .sp-modal h2 {
        margin: 0 0 6px;
        font-size: 19px;
        color: #29464b;
    }

    .sp-form-group {
        margin-bottom: 13px;
    }

    .sp-form-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #466166;
        margin-bottom: 5px;
    }

    .sp-form-group .sp-input,
    .sp-form-group .sp-select,
    .sp-form-group .sp-textarea {
        width: 100%;
        box-sizing: border-box;
    }

    .sp-coord-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    @media (max-width: 920px) {
        .sp-layout {
            grid-template-columns: 1fr;
        }

        .sp-map-card {
            position: static;
        }

        #spMap {
            height: 360px;
        }
    }

    /* ---- additions: location bar, distance, picker map, errors ---- */
    .sp-locbar {
        background: #fff;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 16px 20px;
        margin-bottom: 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .sp-locbar .sp-input {
        flex: 1;
        min-width: 220px;
    }

    .sp-locstatus {
        flex-basis: 100%;
        font-size: 12px;
        color: #5f7a7e;
    }

    .sp-banner {
        display: none;
        background: #fff7e6;
        border: 1px solid #ffe0a3;
        color: #8a5a00;
        padding: 11px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 13px;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .sp-banner.show {
        display: flex;
    }

    .sp-dist {
        display: inline-block;
        background: #e6f4f4;
        color: #075e68;
        font-size: 12px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }

    .sp-reason {
        background: #f4f9f9;
        border-left: 3px solid #087f83;
        padding: 8px 12px;
        border-radius: 6px;
        margin-top: 8px;
    }

    #pickMap {
        height: 240px;
        width: 100%;
        border-radius: 10px;
        border: 1px solid #d6e4e4;
        margin-bottom: 8px;
    }

    .sp-pick-search {
        display: flex;
        gap: 8px;
        margin-bottom: 8px;
    }

    .sp-pick-search .sp-input {
        flex: 1;
    }

    .sp-form-errors {
        display: none;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        margin-bottom: 12px;
    }

    .sp-form-errors.show {
        display: block;
    }

    .sp-form-errors ul {
        margin: 0;
        padding-left: 18px;
    }

    .sp-hint {
        font-size: 12px;
        color: #5f7a7e;
        margin-top: 4px;
    }

    .sp-input[readonly] {
        background: #f1f6f6;
    }
</style>
@endpush

@section('content')
<div class="sp-page">
    <div class="sp-header">
        <div>
            <h1>Safe Places Directory</h1>
            <p>Find 24/7 pharmacies, police stations, hospitals and safe shelters near you.</p>
        </div>
        <button type="button" class="sp-btn sp-btn-light" id="openSuggestModal">
            + Suggest a Safe Place
        </button>
    </div>

    <div id="spAlert" class="sp-alert"></div>

    @if(Auth::user()->role === 'admin')
        <div id="spPendingBanner" class="sp-banner">
            <span id="spPendingText"></span>
            <button type="button" class="sp-btn sp-btn-warn" id="reviewPendingBtn">Review waiting list</button>
        </div>
    @endif

    {{-- Location: use GPS or search any place to centre the map and sort nearest first --}}
    <div class="sp-locbar">
        <input type="text" id="locQuery" class="sp-input" placeholder="Search a place or area to see safe places near it (e.g. Dhanmondi, Dhaka)">
        <button type="button" class="sp-btn sp-btn-primary" id="locSearchBtn">Search location</button>
        <button type="button" class="sp-btn sp-btn-outline" id="locMeBtn">Use my location</button>
        <button type="button" class="sp-btn sp-btn-outline" id="locClearBtn" style="display:none;">Clear</button>
        <div class="sp-locstatus" id="locStatus">Allow location access or search a place to see the nearest safe places first.</div>
    </div>

    <div class="sp-filters">
        <input type="text" id="filterArea" class="sp-input" placeholder="Filter by name, road, or area...">

        <select id="filterCategory" class="sp-select">
            <option value="all">All Categories</option>
            <option value="police_station">Police Station</option>
            <option value="hospital">Hospital</option>
            <option value="pharmacy">24/7 Pharmacy</option>
            <option value="women_help_desk">Women Help Desk</option>
            <option value="fire_station">Fire Station</option>
            <option value="shelter">Safe Shelter</option>
            <option value="other">Other</option>
        </select>

        @if(Auth::user()->role === 'admin')
            <select id="filterStatus" class="sp-select">
                <option value="approved">Approved</option>
                <option value="pending">Pending Approval</option>
                <option value="rejected">Rejected</option>
                <option value="all">All Statuses</option>
            </select>
        @endif

        <button type="button" class="sp-btn sp-btn-primary" id="applyFilters">Filter</button>
    </div>

    <div class="sp-layout">
        <div id="spList" class="sp-list">
            <div class="sp-card">Loading safe places...</div>
        </div>

        <div class="sp-map-card">
            <div id="spMap"></div>
        </div>
    </div>
</div>

{{-- Suggest Safe Place Modal --}}
<div class="sp-modal-backdrop" id="suggestModal">
    <div class="sp-modal">
        <h2>Suggest a Safe Place</h2>
        <p class="sp-meta" style="margin-bottom: 14px;">
            Search for the place or click the map to drop a pin. An admin reviews every suggestion
            before it appears in the directory.
        </p>

        <div id="suggestErrors" class="sp-form-errors"></div>

        <form id="suggestForm" novalidate>
            <div class="sp-form-group">
                <label>Location on map *</label>
                <div class="sp-pick-search">
                    <input type="text" id="pickQuery" class="sp-input" placeholder="Search an address or place...">
                    <button type="button" class="sp-btn sp-btn-outline" id="pickSearchBtn">Search</button>
                </div>
                <div id="pickMap"></div>
                <div class="sp-hint" id="pickHint">Click the map to drop a pin. You can drag the pin to adjust it.</div>
            </div>

            <div class="sp-coord-row">
                <div class="sp-form-group">
                    <label for="spLat">Latitude</label>
                    <input type="text" id="spLat" class="sp-input" readonly placeholder="Drop a pin">
                </div>
                <div class="sp-form-group">
                    <label for="spLng">Longitude</label>
                    <input type="text" id="spLng" class="sp-input" readonly placeholder="Drop a pin">
                </div>
            </div>

            <div class="sp-form-group">
                <label for="spName">Place Name *</label>
                <input type="text" id="spName" class="sp-input" maxlength="255" placeholder="e.g. Dhanmondi Police Station">
            </div>

            <div class="sp-form-group">
                <label for="spCategory">Category *</label>
                <select id="spCategory" class="sp-select">
                    <option value="police_station">Police Station</option>
                    <option value="hospital">Hospital</option>
                    <option value="pharmacy">24/7 Pharmacy</option>
                    <option value="women_help_desk">Women Help Desk</option>
                    <option value="fire_station">Fire Station</option>
                    <option value="shelter">Safe Shelter</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <div class="sp-form-group">
                <label for="spAddress">Address * (filled in from the pin, you can edit it)</label>
                <input type="text" id="spAddress" class="sp-input" maxlength="255" placeholder="e.g. Road 6, Dhanmondi, Dhaka">
            </div>

            <div class="sp-form-group">
                <label for="spHours">Opening Hours</label>
                <input type="text" id="spHours" class="sp-input" maxlength="255" placeholder="e.g. Open 24 hours, or 8 PM - 2 AM">
            </div>

            <div class="sp-form-group">
                <label for="spPhone">Emergency / Contact Phone</label>
                <input type="text" id="spPhone" class="sp-input" maxlength="30" placeholder="e.g. 01711000001">
            </div>

            <div class="sp-form-group">
                <label for="spReason">Why is this a safe place? * (at least 15 characters)</label>
                <textarea id="spReason" class="sp-textarea" rows="3" maxlength="1000" placeholder="e.g. Open all night, well lit, security guard at the entrance..."></textarea>
                <div class="sp-hint" id="reasonCount">0 / 15 minimum</div>
            </div>

            <div class="sp-actions" style="justify-content: flex-end;">
                <button type="button" class="sp-btn sp-btn-outline" id="closeSuggestModal">Cancel</button>
                <button type="submit" class="sp-btn sp-btn-primary" id="submitSuggest">Submit Suggestion</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const IS_ADMIN = @json(Auth::user()->role === 'admin');
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const DATA_URL = @json(url('/safe-places/data'));

    // OpenStreetMap Nominatim (free geocoding, no API key). Keep to ~1 request/second.
    const NOMINATIM_URL = 'https://nominatim.openstreetmap.org';
    const GEOCODE_COUNTRY = 'bd';              // limit search to Bangladesh; set to '' to search worldwide
    const DEFAULT_CENTER = [23.7465, 90.3760]; // Dhaka
    const MIN_REASON_LENGTH = 15;

    const hasLeaflet = typeof L !== 'undefined';
    let map = null;
    let markersLayer = null;
    let originLayer = null;
    const markerMap = new Map();

    // The point places are sorted by: the user's GPS position or a searched location.
    let origin = null; // { lat, lng, label }

    // ---------- helpers ----------
    function showAlert(message, type = 'ok') {
        const el = document.getElementById('spAlert');
        el.textContent = message;
        el.className = `sp-alert ${type}`;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function formatCategory(cat) {
        return (cat || 'other').replace(/_/g, ' ');
    }

    // fetch() wrapper that never throws on bad JSON and always returns { ok, status, data }.
    async function apiRequest(url, method = 'GET', body = null) {
        const options = {
            method,
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        };
        if (method !== 'GET') options.headers['X-CSRF-TOKEN'] = CSRF_TOKEN;
        if (body !== null) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(body);
        }

        try {
            const res = await fetch(url, options);
            let data = null;
            try { data = await res.json(); } catch (e) { /* non-JSON response */ }
            return { ok: res.ok, status: res.status, data };
        } catch (networkError) {
            console.error('Network error', networkError);
            return { ok: false, status: 0, data: null };
        }
    }

    // Turn a failed response into a list of readable messages.
    function errorMessages(result, fallback) {
        if (result.status === 0) return ['Could not reach the server. Is it running?'];
        if (result.status === 419) return ['Your session expired. Please refresh the page and try again.'];
        if (result.status === 401) return ['You are logged out. Please log in again.'];
        if (result.status === 403) return [result.data?.message || 'You do not have permission to do that.'];
        if (result.status === 422 && result.data?.errors) {
            return Object.values(result.data.errors).flat();
        }
        if (result.status >= 500) {
            return [`Server error (${result.status}): ${result.data?.message || 'check storage/logs/laravel.log'}`];
        }
        return [result.data?.message || fallback];
    }

    // ---------- OpenStreetMap Nominatim ----------
    async function geocode(query) {
        const params = new URLSearchParams({ format: 'jsonv2', limit: '1', q: query });
        if (GEOCODE_COUNTRY) params.set('countrycodes', GEOCODE_COUNTRY);

        const res = await fetch(`${NOMINATIM_URL}/search?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) throw new Error(`Location search failed (${res.status}).`);

        const rows = await res.json();
        if (!rows.length) return null;
        return { lat: parseFloat(rows[0].lat), lng: parseFloat(rows[0].lon), label: rows[0].display_name };
    }

    async function reverseGeocode(lat, lng) {
        const params = new URLSearchParams({ format: 'jsonv2', zoom: '18', lat: lat, lon: lng });
        const res = await fetch(`${NOMINATIM_URL}/reverse?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) throw new Error(`Address lookup failed (${res.status}).`);
        const row = await res.json();
        return row.display_name || null;
    }

    // ---------- main directory map ----------
    if (hasLeaflet) {
        map = L.map('spMap').setView(DEFAULT_CENTER, 13);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        markersLayer = L.layerGroup().addTo(map);
        originLayer = L.layerGroup().addTo(map);
    } else {
        showAlert('The map library could not be loaded (check your internet connection). The list still works.', 'err');
    }

    function setOrigin(lat, lng, label) {
        origin = { lat, lng, label };
        document.getElementById('locClearBtn').style.display = 'inline-block';
        document.getElementById('locStatus').textContent =
            `Showing the nearest safe places to: ${label || lat.toFixed(5) + ', ' + lng.toFixed(5)}`;

        if (map) {
            originLayer.clearLayers();
            L.circleMarker([lat, lng], {
                radius: 9, color: '#c2410c', weight: 3, fillColor: '#fb923c', fillOpacity: 0.9
            }).addTo(originLayer).bindPopup('Your selected location');
        }
        loadSafePlaces();
    }

    function clearOrigin() {
        origin = null;
        if (originLayer) originLayer.clearLayers();
        document.getElementById('locClearBtn').style.display = 'none';
        document.getElementById('locStatus').textContent =
            'Allow location access or search a place to see the nearest safe places first.';
        loadSafePlaces();
    }

    function useMyLocation(silent = false) {
        if (!navigator.geolocation) {
            if (!silent) showAlert('Your browser does not support location access. Search for a place instead.', 'err');
            return;
        }
        document.getElementById('locStatus').textContent = 'Getting your location...';

        navigator.geolocation.getCurrentPosition(
            (pos) => setOrigin(pos.coords.latitude, pos.coords.longitude, 'your current location'),
            (err) => {
                const reasons = {
                    1: 'Location permission was denied. You can still search for a place above.',
                    2: 'Your position could not be determined. Try searching for a place instead.',
                    3: 'Getting your location timed out. Try again or search for a place.'
                };
                document.getElementById('locStatus').textContent =
                    'Allow location access or search a place to see the nearest safe places first.';
                if (!silent) showAlert(reasons[err.code] || 'Unable to get your location.', 'err');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
        );
    }

    async function searchLocation() {
        const query = document.getElementById('locQuery').value.trim();
        if (!query) {
            showAlert('Type a place or area to search for.', 'err');
            return;
        }
        document.getElementById('locStatus').textContent = 'Searching...';
        try {
            const found = await geocode(query);
            if (!found) {
                document.getElementById('locStatus').textContent = 'No location found. Try a different name.';
                showAlert(`No location found for "${query}".`, 'err');
                return;
            }
            if (map) map.setView([found.lat, found.lng], 15);
            setOrigin(found.lat, found.lng, found.label);
        } catch (e) {
            document.getElementById('locStatus').textContent = 'Location search is unavailable right now.';
            showAlert(e.message, 'err');
        }
    }

    // ---------- load + render the directory ----------
    async function loadSafePlaces() {
        const params = new URLSearchParams();
        const area = document.getElementById('filterArea').value.trim();
        const category = document.getElementById('filterCategory').value;
        const statusEl = document.getElementById('filterStatus');

        if (area) params.set('area', area);
        if (category && category !== 'all') params.set('category', category);
        if (statusEl) params.set('status', statusEl.value);
        if (origin) {
            params.set('latitude', origin.lat);
            params.set('longitude', origin.lng);
        }

        const result = await apiRequest(`${DATA_URL}?${params.toString()}`);

        if (!result.ok) {
            document.getElementById('spList').innerHTML =
                `<div class="sp-card">${escapeHtml(errorMessages(result, 'Unable to load safe places.').join(' '))}</div>`;
            return;
        }

        renderPlaces(result.data.data || []);
        updatePendingBanner(result.data.pending_count);
    }

    function updatePendingBanner(count) {
        const banner = document.getElementById('spPendingBanner');
        if (!banner || count === undefined) return;
        if (count > 0) {
            document.getElementById('spPendingText').textContent =
                `${count} suggestion${count === 1 ? ' is' : 's are'} waiting for your approval.`;
            banner.classList.add('show');
        } else {
            banner.classList.remove('show');
        }
    }

    function renderPlaces(places) {
        const list = document.getElementById('spList');
        if (markersLayer) markersLayer.clearLayers();
        markerMap.clear();

        if (!places.length) {
            list.innerHTML = '<div class="sp-card">No safe places match your current filter.</div>';
            return;
        }

        const bounds = [];
        if (origin) bounds.push([origin.lat, origin.lng]);

        list.innerHTML = places.map((place, index) => {
            if (map) {
                const marker = L.marker([place.latitude, place.longitude]).addTo(markersLayer);
                marker.bindPopup(
                    `<strong>${escapeHtml(place.name)}</strong><br>${escapeHtml(place.address || '')}` +
                    (place.distance_km !== undefined ? `<br>${place.distance_km} km away` : '')
                );
                markerMap.set(place.id, marker);
            }
            // Fit the view around the origin and the nearest few places, not the whole city.
            if (index < 5) bounds.push([place.latitude, place.longitude]);

            const distanceHtml = place.distance_km !== undefined
                ? `<span class="sp-dist">${place.distance_km} km away</span>` : '';
            const phoneHtml = place.phone
                ? `<div class="sp-meta"><strong>Phone:</strong> <a href="tel:${escapeHtml(place.phone)}">${escapeHtml(place.phone)}</a></div>` : '';
            const hoursHtml = place.opening_hours
                ? `<div class="sp-meta"><strong>Hours:</strong> ${escapeHtml(place.opening_hours)}</div>` : '';
            const reasonHtml = IS_ADMIN && place.reason
                ? `<div class="sp-meta sp-reason"><strong>Why it is safe (suggested by ${escapeHtml(place.suggester?.name || 'unknown')}):</strong><br>${escapeHtml(place.reason)}</div>` : '';

            const adminControls = IS_ADMIN ? `
                ${place.status !== 'approved' ? `<button type="button" class="sp-btn sp-btn-success" onclick="moderatePlace(${place.id}, 'approved')">Approve</button>` : ''}
                ${place.status !== 'rejected' ? `<button type="button" class="sp-btn sp-btn-warn" onclick="moderatePlace(${place.id}, 'rejected')">Reject</button>` : ''}
                <button type="button" class="sp-btn sp-btn-danger" onclick="deletePlace(${place.id})">Delete</button>
            ` : '';

            return `
                <div class="sp-card">
                    <div class="sp-card-top">
                        <h3>${escapeHtml(place.name)}</h3>
                        <div class="sp-badges">
                            ${distanceHtml}
                            <span class="sp-badge">${escapeHtml(formatCategory(place.category))}</span>
                            ${IS_ADMIN ? `<span class="sp-badge ${escapeHtml(place.status)}">${escapeHtml(place.status)}</span>` : ''}
                        </div>
                    </div>
                    <div class="sp-meta"><strong>Address:</strong> ${escapeHtml(place.address || 'N/A')}</div>
                    ${hoursHtml}
                    ${phoneHtml}
                    ${place.description ? `<div class="sp-meta">${escapeHtml(place.description)}</div>` : ''}
                    ${reasonHtml}
                    <div class="sp-actions">
                        <button type="button" class="sp-btn sp-btn-outline" onclick="focusPlace(${place.id}, ${place.latitude}, ${place.longitude})">
                            View on Map
                        </button>
                        ${adminControls}
                    </div>
                </div>
            `;
        }).join('');

        if (map && bounds.length) {
            map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
        }
    }

    function focusPlace(id, lat, lng) {
        if (!map) return;
        map.setView([lat, lng], 16);
        const marker = markerMap.get(id);
        if (marker) marker.openPopup();
    }

    async function moderatePlace(id, status) {
        const result = await apiRequest(`${DATA_URL}/${id}`, 'PUT', { status });
        if (result.ok) {
            showAlert(result.data?.message || `Safe place marked as ${status}.`, 'ok');
            loadSafePlaces();
        } else {
            showAlert(errorMessages(result, 'Unable to update safe place.').join(' '), 'err');
        }
    }

    async function deletePlace(id) {
        if (!confirm('Delete this safe place?')) return;
        const result = await apiRequest(`${DATA_URL}/${id}`, 'DELETE');
        if (result.ok) {
            showAlert(result.data?.message || 'Safe place deleted.', 'ok');
            loadSafePlaces();
        } else {
            showAlert(errorMessages(result, 'Unable to delete safe place.').join(' '), 'err');
        }
    }

    // ---------- suggest modal with its own picker map ----------
    const modal = document.getElementById('suggestModal');
    const form = document.getElementById('suggestForm');
    let pickMap = null;
    let pickMarker = null;

    function showFormErrors(messages) {
        const box = document.getElementById('suggestErrors');
        if (!messages || !messages.length) {
            box.classList.remove('show');
            box.innerHTML = '';
            return;
        }
        box.innerHTML = '<ul>' + messages.map(m => `<li>${escapeHtml(m)}</li>`).join('') + '</ul>';
        box.classList.add('show');
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    async function setPin(lat, lng, lookupAddress = true) {
        document.getElementById('spLat').value = Number(lat).toFixed(6);
        document.getElementById('spLng').value = Number(lng).toFixed(6);

        if (pickMap) {
            if (!pickMarker) {
                pickMarker = L.marker([lat, lng], { draggable: true }).addTo(pickMap);
                pickMarker.on('dragend', () => {
                    const p = pickMarker.getLatLng();
                    setPin(p.lat, p.lng, true);
                });
            } else {
                pickMarker.setLatLng([lat, lng]);
            }
        }

        if (!lookupAddress) return;

        const hint = document.getElementById('pickHint');
        hint.textContent = 'Looking up the address...';
        try {
            const address = await reverseGeocode(lat, lng);
            if (address) document.getElementById('spAddress').value = address.slice(0, 255);
            hint.textContent = address
                ? 'Pin placed. Address filled in below, you can edit it.'
                : 'Pin placed, but no address was found. Please type the address.';
        } catch (e) {
            hint.textContent = 'Pin placed, but the address lookup failed. Please type the address.';
        }
    }

    function openSuggestModal() {
        showFormErrors([]);
        modal.classList.add('open');

        if (!hasLeaflet) {
            showFormErrors(['The map could not be loaded, so a location cannot be picked right now. Check your internet connection and reload.']);
            return;
        }

        if (!pickMap) {
            pickMap = L.map('pickMap').setView(origin ? [origin.lat, origin.lng] : DEFAULT_CENTER, 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(pickMap);
            pickMap.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng, true));
        }
        // The map was hidden while the modal was closed, so Leaflet must re-measure it.
        setTimeout(() => {
            pickMap.invalidateSize();
            if (origin && !pickMarker) pickMap.setView([origin.lat, origin.lng], 15);
        }, 60);
    }

    function closeSuggestModal() {
        modal.classList.remove('open');
    }

    function resetSuggestForm() {
        form.reset();
        document.getElementById('spLat').value = '';
        document.getElementById('spLng').value = '';
        document.getElementById('reasonCount').textContent = `0 / ${MIN_REASON_LENGTH} minimum`;
        document.getElementById('pickHint').textContent = 'Click the map to drop a pin. You can drag the pin to adjust it.';
        if (pickMarker && pickMap) {
            pickMap.removeLayer(pickMarker);
            pickMarker = null;
        }
        showFormErrors([]);
    }

    async function searchPickLocation() {
        const query = document.getElementById('pickQuery').value.trim();
        if (!query) return;
        const hint = document.getElementById('pickHint');
        hint.textContent = 'Searching...';
        try {
            const found = await geocode(query);
            if (!found) {
                hint.textContent = 'No match found. Try a different name or click the map.';
                return;
            }
            pickMap.setView([found.lat, found.lng], 17);
            await setPin(found.lat, found.lng, false);
            document.getElementById('spAddress').value = (found.label || '').slice(0, 255);
            hint.textContent = 'Pin placed from your search. Move it if it is not exact.';
        } catch (e) {
            hint.textContent = e.message;
        }
    }

    document.getElementById('openSuggestModal').addEventListener('click', openSuggestModal);
    document.getElementById('closeSuggestModal').addEventListener('click', closeSuggestModal);
    document.getElementById('pickSearchBtn').addEventListener('click', searchPickLocation);
    document.getElementById('pickQuery').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); searchPickLocation(); }
    });

    document.getElementById('spReason').addEventListener('input', (e) => {
        const length = e.target.value.trim().length;
        document.getElementById('reasonCount').textContent = length >= MIN_REASON_LENGTH
            ? `${length} characters`
            : `${length} / ${MIN_REASON_LENGTH} minimum`;
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        showFormErrors([]);

        const lat = parseFloat(document.getElementById('spLat').value);
        const lng = parseFloat(document.getElementById('spLng').value);
        const name = document.getElementById('spName').value.trim();
        const address = document.getElementById('spAddress').value.trim();
        const reason = document.getElementById('spReason').value.trim();

        const problems = [];
        if (Number.isNaN(lat) || Number.isNaN(lng)) problems.push('Please drop a pin on the map to choose the location.');
        if (!name) problems.push('Please enter the place name.');
        if (!address) problems.push('Please enter the address.');
        if (reason.length < MIN_REASON_LENGTH) problems.push(`Please explain why this is a safe place (at least ${MIN_REASON_LENGTH} characters).`);
        if (problems.length) {
            showFormErrors(problems);
            return;
        }

        const body = {
            name,
            category: document.getElementById('spCategory').value,
            address,
            latitude: lat,
            longitude: lng,
            phone: document.getElementById('spPhone').value.trim() || null,
            opening_hours: document.getElementById('spHours').value.trim() || null,
            reason,
        };

        const submitBtn = document.getElementById('submitSuggest');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';

        const result = await apiRequest(DATA_URL, 'POST', body);

        submitBtn.disabled = false;
        submitBtn.textContent = 'Submit Suggestion';

        if (result.ok) {
            closeSuggestModal();
            resetSuggestForm();
            showAlert(result.data?.message || 'Suggestion submitted for admin approval.', 'ok');
            loadSafePlaces();
        } else {
            // Shown inside the modal so it is not hidden behind the backdrop.
            showFormErrors(errorMessages(result, 'Could not save the suggestion.'));
        }
    });

    // ---------- page events ----------
    document.getElementById('applyFilters').addEventListener('click', loadSafePlaces);
    document.getElementById('filterCategory').addEventListener('change', loadSafePlaces);
    document.getElementById('filterArea').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') loadSafePlaces();
    });
    document.getElementById('locSearchBtn').addEventListener('click', searchLocation);
    document.getElementById('locQuery').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') searchLocation();
    });
    document.getElementById('locMeBtn').addEventListener('click', () => useMyLocation(false));
    document.getElementById('locClearBtn').addEventListener('click', clearOrigin);

    const statusFilter = document.getElementById('filterStatus');
    if (statusFilter) statusFilter.addEventListener('change', loadSafePlaces);

    const reviewBtn = document.getElementById('reviewPendingBtn');
    if (reviewBtn) {
        reviewBtn.addEventListener('click', () => {
            statusFilter.value = 'pending';
            loadSafePlaces();
        });
    }

    // Start: show the list straight away, then ask for the user's position to sort nearest first.
    loadSafePlaces();
    useMyLocation(true);
</script>
@endpush
