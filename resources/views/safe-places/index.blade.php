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
</style>
@endpush

@section('content')
<div class="sp-page">
    <div class="sp-header">
        <div>
            <h1>Safe Places Directory</h1>
            <p>Browse verified 24/7 pharmacies, police stations, hospitals, and safe shelters nearby.</p>
        </div>
        <button type="button" class="sp-btn sp-btn-light" id="openSuggestModal">
            + Suggest a Safe Place
        </button>
    </div>

    <div id="spAlert" class="sp-alert"></div>

    <div class="sp-filters">
        <input type="text" id="filterArea" class="sp-input" placeholder="Search by area, road, or place name...">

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

        <button type="button" class="sp-btn sp-btn-primary" id="applyFilters">Search</button>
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
            Submissions are reviewed by an admin before appearing in the public directory.
            Tip: Click anywhere on the map first to auto-fill coordinates.
        </p>

        <form id="suggestForm">
            <div class="sp-form-group">
                <label for="spName">Place Name *</label>
                <input type="text" id="spName" class="sp-input" required placeholder="e.g. Dhanmondi Police Station">
            </div>

            <div class="sp-form-group">
                <label for="spCategory">Category *</label>
                <select id="spCategory" class="sp-select" required>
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
                <label for="spAddress">Address *</label>
                <input type="text" id="spAddress" class="sp-input" required placeholder="e.g. Road 6, Dhanmondi, Dhaka">
            </div>

            <div class="sp-coord-row">
                <div class="sp-form-group">
                    <label for="spLat">Latitude *</label>
                    <input type="number" step="any" id="spLat" class="sp-input" required value="23.7465">
                </div>
                <div class="sp-form-group">
                    <label for="spLng">Longitude *</label>
                    <input type="number" step="any" id="spLng" class="sp-input" required value="90.3760">
                </div>
            </div>

            <div class="sp-form-group">
                <label for="spPhone">Emergency / Contact Phone</label>
                <input type="text" id="spPhone" class="sp-input" placeholder="e.g. 01711000001">
            </div>

            <div class="sp-form-group">
                <label for="spDescription">Description / Notes</label>
                <textarea id="spDescription" class="sp-textarea" rows="3" placeholder="Opening hours, security presence, lighting..."></textarea>
            </div>

            <div class="sp-actions" style="justify-content: flex-end;">
                <button type="button" class="sp-btn sp-btn-outline" id="closeSuggestModal">Cancel</button>
                <button type="submit" class="sp-btn sp-btn-primary">Submit Suggestion</button>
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

    const map = L.map('spMap').setView([23.7465, 90.3760], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let markersLayer = L.layerGroup().addTo(map);
    const markerMap = new Map();

    map.on('click', function (e) {
        document.getElementById('spLat').value = e.latlng.lat.toFixed(6);
        document.getElementById('spLng').value = e.latlng.lng.toFixed(6);
    });

    function showAlert(message, type = 'ok') {
        const el = document.getElementById('spAlert');
        el.textContent = message;
        el.className = `sp-alert ${type}`;
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function formatCategory(cat) {
        return (cat || 'other').replace(/_/g, ' ');
    }

    async function loadSafePlaces() {
        const params = new URLSearchParams();
        const area = document.getElementById('filterArea').value.trim();
        const category = document.getElementById('filterCategory').value;
        const statusEl = document.getElementById('filterStatus');

        if (area) params.set('area', area);
        if (category && category !== 'all') params.set('category', category);
        if (statusEl) params.set('status', statusEl.value);

        const res = await fetch(`${DATA_URL}?${params.toString()}`, {
            headers: { 'Accept': 'application/json' }
        });
        const payload = await res.json();
        renderPlaces(payload.data || []);
    }

    function renderPlaces(places) {
        const list = document.getElementById('spList');
        markersLayer.clearLayers();
        markerMap.clear();

        if (!places.length) {
            list.innerHTML = '<div class="sp-card">No safe places match your current filter.</div>';
            return;
        }

        const bounds = [];
        list.innerHTML = places.map(place => {
            const marker = L.marker([place.latitude, place.longitude]).addTo(markersLayer);
            marker.bindPopup(`<strong>${escapeHtml(place.name)}</strong><br>${escapeHtml(place.address || '')}`);
            markerMap.set(place.id, marker);
            bounds.push([place.latitude, place.longitude]);

            const phoneHtml = place.phone
                ? `<div class="sp-meta"><strong>Phone:</strong> <a href="tel:${escapeHtml(place.phone)}">${escapeHtml(place.phone)}</a></div>`
                : '';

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
                            <span class="sp-badge">${escapeHtml(formatCategory(place.category))}</span>
                            ${IS_ADMIN ? `<span class="sp-badge ${escapeHtml(place.status)}">${escapeHtml(place.status)}</span>` : ''}
                        </div>
                    </div>
                    <div class="sp-meta"><strong>Address:</strong> ${escapeHtml(place.address || 'N/A')}</div>
                    ${phoneHtml}
                    ${place.description ? `<div class="sp-meta">${escapeHtml(place.description)}</div>` : ''}
                    <div class="sp-actions">
                        <button type="button" class="sp-btn sp-btn-outline" onclick="focusPlace(${place.id}, ${place.latitude}, ${place.longitude})">
                            View on Map
                        </button>
                        ${adminControls}
                    </div>
                </div>
            `;
        }).join('');

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [30, 30], maxZoom: 15 });
        }
    }

    function focusPlace(id, lat, lng) {
        map.setView([lat, lng], 16);
        const marker = markerMap.get(id);
        if (marker) marker.openPopup();
    }

    async function moderatePlace(id, status) {
        const res = await fetch(`${DATA_URL}/${id}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify({ status })
        });
        const data = await res.json();
        if (res.ok) {
            showAlert(data.message || `Safe place marked as ${status}.`, 'ok');
            loadSafePlaces();
        } else {
            showAlert(data.message || 'Unable to update safe place.', 'err');
        }
    }

    async function deletePlace(id) {
        if (!confirm('Delete this safe place?')) return;
        const res = await fetch(`${DATA_URL}/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            }
        });
        const data = await res.json();
        if (res.ok) {
            showAlert(data.message || 'Safe place deleted.', 'ok');
            loadSafePlaces();
        } else {
            showAlert(data.message || 'Unable to delete safe place.', 'err');
        }
    }

    const modal = document.getElementById('suggestModal');
    document.getElementById('openSuggestModal').addEventListener('click', () => modal.classList.add('open'));
    document.getElementById('closeSuggestModal').addEventListener('click', () => modal.classList.remove('open'));
    document.getElementById('applyFilters').addEventListener('click', loadSafePlaces);
    document.getElementById('filterArea').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') loadSafePlaces();
    });

    document.getElementById('suggestForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = {
            name: document.getElementById('spName').value.trim(),
            category: document.getElementById('spCategory').value,
            address: document.getElementById('spAddress').value.trim(),
            latitude: parseFloat(document.getElementById('spLat').value),
            longitude: parseFloat(document.getElementById('spLng').value),
            phone: document.getElementById('spPhone').value.trim() || null,
            description: document.getElementById('spDescription').value.trim() || null,
        };

        const res = await fetch(DATA_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            body: JSON.stringify(body)
        });
        const data = await res.json();
        if (res.ok) {
            modal.classList.remove('open');
            e.target.reset();
            showAlert(data.message || 'Suggestion submitted for admin approval.', 'ok');
            loadSafePlaces();
        } else {
            showAlert(data.message || 'Please check the form fields.', 'err');
        }
    });

    loadSafePlaces();
</script>
@endpush
