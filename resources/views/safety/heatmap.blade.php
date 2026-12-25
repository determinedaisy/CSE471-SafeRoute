@extends('layouts.app')

@section('title', 'Safety Heatmap | SafeRoute')

@push('styles')
    @include('safety._base')
@endpush

@section('content')
<div class="sf-wrap">
    <div id="sfMap"></div>

    <div class="sf-search">
        <span>&#128269;</span>
        <input type="text" id="searchBox" autocomplete="off" placeholder="Search for Location">
        <button type="button" id="searchBtn" aria-label="Search">&rarr;</button>
    </div>

    <button type="button" class="sf-locate" id="locateBtn" title="Use my location">&#9678;</button>

    <div class="sf-panel">
        <div class="sf-head">
            <h2>Search for Reports</h2>
        </div>

        <div class="sf-legend">
            <span>Few reports</span>
            <i class="sf-legend-bar"></i>
            <span>Many / severe</span>
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#128205;</span>Location Details</div></div>
            <input class="sf-input" id="location" type="text" autocomplete="off" placeholder="Search a place, or tap a hotspot">
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#9888;</span>Category</div></div>
            <select class="sf-select" id="category"><option value="">All categories</option></select>
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#128339;</span>Time of incident</div></div>
            <label class="sf-check"><input type="checkbox" id="allDay" checked> All Day</label>
            <select class="sf-select" id="daypart" disabled>
                <option value="">Select Time</option>
                <option value="21:00-05:00">After 9 PM (9 PM - 5 AM)</option>
                <option value="05:00-12:00">Morning (5 AM - 12 PM)</option>
                <option value="12:00-17:00">Afternoon (12 PM - 5 PM)</option>
                <option value="17:00-21:00">Evening (5 PM - 9 PM)</option>
            </select>
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#128197;</span>Date of the incident</div></div>
            <input class="sf-input" id="dateBox" placeholder="All dates (pick a day or a range)">
            <button type="button" class="sf-btn alt" id="clearDates" style="margin-top:6px;padding:6px">Clear dates</button>
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#9998;</span><span id="listTitle">Lists of Incidents</span></div></div>
            <ul class="sf-list" id="incidentList"></ul>
            <button type="button" class="sf-btn alt" id="resetArea" style="display:none;padding:6px">Show reports around the map centre</button>
            <button type="button" class="sf-gemini" id="summaryBtn">&#10024; Summarise with Gemini</button>
            <div class="sf-msg" id="summary"></div>
        </div>

        <div class="sf-msg" id="msg"></div>
    </div>

    <div class="sf-overview">
        <div class="top">
            <h3>Incidents Overview</h3>
            <select id="overviewBy">
                <option value="month">By Month</option>
                <option value="category">By Category</option>
                <option value="daypart">By Time of day</option>
            </select>
        </div>
        <div class="sf-bars" id="bars"></div>
        <div class="sf-bar-labels" id="barLabels"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
@include('safety._autocomplete')
@include('safety._ping')
<script>
(function () {
    const BASE = "{{ url('/safety/data') }}";

    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const CSRF = "{{ csrf_token() }}";

    async function api(path, params, body) {
        const qs = new URLSearchParams(params || {}).toString();
        const headers = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
        if (body) { headers['Content-Type'] = 'application/json'; headers['X-CSRF-TOKEN'] = CSRF; }
        const res = await fetch(BASE + path + (qs ? '?' + qs : ''), {
            method: body ? 'POST' : 'GET',
            headers: headers,
            body: body ? JSON.stringify(body) : undefined,
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Request failed');
            throw new Error(msg);
        }
        return data;
    }

    function say(text, kind) {
        $('msg').textContent = text || '';
        $('msg').className = 'sf-msg' + (kind ? ' ' + kind : '');
    }

    // ---------- map ----------
    const map = L.map('sfMap', { zoomControl: false, minZoom: 2, worldCopyJump: true }).setView([23.779, 90.415], 13);
    L.control.zoom({ position: 'bottomleft' }).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    let heat = null;
    let spots = L.layerGroup().addTo(map);
    let lastReports = [];
    let pinned = null;     // selected hotspot {lat, lng}
    let selected = null;   // ring around the selected hotspot

    // ---------- filters ----------
    let dateFrom = '', dateTo = '';

    const picker = flatpickr('#dateBox', {
        mode: 'range', dateFormat: 'Y-m-d', altInput: true, altFormat: 'j M, Y', disableMobile: true,
        onClose: (dates, str, inst) => {
            if (dates.length === 0) { dateFrom = dateTo = ''; return; }
            const f = (d) => inst.formatDate(d, 'Y-m-d');
            dateFrom = f(dates[0]);
            dateTo = dates.length > 1 ? f(dates[1]) : dateFrom;
            refresh();
        },
    });

    $('clearDates').addEventListener('click', () => { picker.clear(); dateFrom = dateTo = ''; refresh(); });

    $('allDay').addEventListener('change', () => {
        $('daypart').disabled = $('allDay').checked;
        if ($('allDay').checked) $('daypart').value = '';
        refresh();
    });
    $('daypart').addEventListener('change', refresh);
    $('category').addEventListener('change', refresh);
    $('overviewBy').addEventListener('change', loadOverview);

    function filters(withDates) {
        const p = {};
        if ($('category').value) p.category_id = $('category').value;
        if (!$('allDay').checked && $('daypart').value) {
            const parts = $('daypart').value.split('-');
            p.time_from = parts[0];
            p.time_to = parts[1];
        }
        if (withDates && dateFrom) { p.date_from = dateFrom; p.date_to = dateTo; }
        return p;
    }

    // "Other" in the database is shown as "Others" and always sits last in the list.
    api('/categories').then((list) => {
        const rest = list.filter((c) => c.name !== 'Other');
        const other = list.find((c) => c.name === 'Other');
        $('category').innerHTML = '<option value="">All categories</option>' +
            rest.map((c) => '<option value="' + c.id + '">' + esc(c.name) + '</option>').join('') +
            (other ? '<option value="' + other.id + '">Others</option>' : '');
    }).catch(() => say('Could not load categories.', 'err'));

    // Shows "Others: Stray dogs" for custom categories.
    function catName(r) {
        const n = r.category ? r.category.name : '';
        return n === 'Other' ? (r.custom_category ? 'Others: ' + r.custom_category : 'Others') : n;
    }

    // ---------- heatmap ----------
    async function loadHeat() {
        const data = await api('/heatmap', filters(true));

        if (heat) map.removeLayer(heat);
        spots.clearLayers();

        const points = data.cells.map((c) => [c.latitude, c.longitude, Math.max(0.25, c.intensity)]);
        heat = L.heatLayer(points, {
            radius: 40, blur: 30, maxZoom: 8, minOpacity: 0.4,
            gradient: { 0.2: '#ffe08a', 0.4: '#ffb347', 0.65: '#f0603a', 0.85: '#c1272d', 1.0: '#7b1fa2' },
        }).addTo(map);

        data.cells.forEach((c) => {
            const spot = L.circle([c.latitude, c.longitude], { radius: 300, stroke: false, fillOpacity: 0, interactive: true });
            spot.bindTooltip(c.report_count + ' report' + (c.report_count > 1 ? 's' : '') + ' - ' + c.categories.join(', '));
            spot.on('click', () => selectHotspot(c));
            spot.addTo(spots);
        });

        say(data.total_reports
            ? data.total_reports + ' verified report' + (data.total_reports > 1 ? 's' : '') + ' in ' + data.total_cells + ' hotspot' + (data.total_cells > 1 ? 's' : '') + '.'
            : 'No verified reports match these filters.', '');
    }

    function selectHotspot(c) {
        pinned = { lat: c.latitude, lng: c.longitude };
        if (selected) map.removeLayer(selected);
        selected = L.circle([c.latitude, c.longitude], { radius: 300, color: '#2f7d86', weight: 2, fillOpacity: 0.05 }).addTo(map);
        $('location').value = 'Hotspot near ' + c.latitude.toFixed(4) + ', ' + c.longitude.toFixed(4);
        $('listTitle').textContent = 'Recent reports in this hotspot';
        $('resetArea').style.display = '';
        loadList();
    }

    $('resetArea').addEventListener('click', () => {
        pinned = null;
        if (selected) { map.removeLayer(selected); selected = null; }
        $('listTitle').textContent = 'Lists of Incidents';
        $('resetArea').style.display = 'none';
        $('location').value = '';
        loadList();
    });

    // ---------- list of incidents ----------
    async function loadList() {
        const c = pinned || { lat: map.getCenter().lat, lng: map.getCenter().lng };
        const params = Object.assign({ lat: c.lat, lng: c.lng, radius: pinned ? 500 : 5000 }, filters(true));
        try {
            const data = await api('/heatmap/area', params);
            lastReports = data.reports;
            $('summary').textContent = '';
            if (!data.reports.length) { $('incidentList').innerHTML = '<li class="sf-empty">No verified reports here.</li>'; return; }
            $('incidentList').innerHTML = data.reports.map((r) =>
                '<li class="sf-item" data-lat="' + r.latitude + '" data-lng="' + r.longitude + '">' +
                '<strong>' + esc(catName(r)) + '</strong> &middot; ' + esc(r.description) +
                '<small>' + esc(r.incident_date + ' ' + r.incident_time) + ' &middot; ' + r.distance_m + ' m away</small></li>'
            ).join('');
        } catch (e) {
            $('incidentList').innerHTML = '<li class="sf-empty">' + esc(e.message) + '</li>';
        }
    }

    $('incidentList').addEventListener('click', (e) => {
        const li = e.target.closest('.sf-item');
        if (li) map.setView([parseFloat(li.dataset.lat), parseFloat(li.dataset.lng)], 17);
    });

    // ---------- Summarise with Gemini ----------
    $('summaryBtn').addEventListener('click', async () => {
        if (!lastReports.length) { $('summary').textContent = 'No reports to summarise here.'; return; }
        $('summaryBtn').disabled = true;
        $('summary').textContent = 'Gemini is summarising...';
        try {
            const items = lastReports.map((r) => ({
                category: catName(r),
                description: r.description,
                when: r.incident_date + ' ' + r.incident_time,
            }));
            const res = await api('/ai/summarize', null, { items: items });
            $('summary').textContent = res.text;
        } catch (e) {
            $('summary').textContent = e.message;
        } finally {
            $('summaryBtn').disabled = false;
        }
    });

    // ---------- overview chart ----------
    const COLORS = ['#3f8fa3', '#9cc7d3', '#0aa3c2', '#2b8aa0', '#9fb0b8', '#1f2a3c', '#8895ad', '#c9cfd6', '#173047', '#78909c', '#5b9bb0', '#a8b5bd'];

    async function loadOverview() {
        try {
            const data = await api('/heatmap/overview', Object.assign({ by: $('overviewBy').value }, filters(false)));
            const max = Math.max(1, ...data.counts);
            $('bars').innerHTML = data.counts.map((n, i) =>
                '<div class="sf-bar"><em>' + (n || '') + '</em><i style="height:' + Math.round((n / max) * 100) + '%;background:' + COLORS[i % COLORS.length] + '"></i></div>'
            ).join('');
            $('barLabels').innerHTML = data.labels.map((l) => '<span title="' + esc(l) + '">' + esc(l) + '</span>').join('');
        } catch (e) {
            $('bars').innerHTML = '<span class="sf-empty">' + esc(e.message) + '</span>';
            $('barLabels').innerHTML = '';
        }
    }

    function refresh() {
        loadHeat().catch((e) => say(e.message, 'err'));
        loadList();
        loadOverview();
    }

    // ---------- search + locate ----------
    // Zoom to fit the place: a whole country zooms out, a street or building zooms in.
    function focusPlace(j) {
        if (j.bbox && (j.bbox[2] - j.bbox[0] > 0.0005 || j.bbox[3] - j.bbox[1] > 0.0005)) {
            map.fitBounds([[j.bbox[0], j.bbox[1]], [j.bbox[2], j.bbox[3]]], { maxZoom: 17, padding: [40, 40] });
        } else {
            map.setView([j.lat, j.lng], 17);
        }
    }

    let placeMarker = null;
    let lastPlace = null;
    let youMarker = null;

    function goTo(j) {
        focusPlace(j);
        lastPlace = j;
        if (placeMarker) map.removeLayer(placeMarker);
        placeMarker = L.marker([j.lat, j.lng]).addTo(map).bindTooltip(j.label);
        $('location').value = j.label;
        $('searchBox').value = j.label;
        pinned = null;
        if (selected) { map.removeLayer(selected); selected = null; }
        $('resetArea').style.display = 'none';
        $('listTitle').textContent = 'Lists of Incidents';
        setTimeout(loadList, 400);
    }

    async function search(q) {
        q = (q || $('searchBox').value).trim();
        if (!q) return;
        try {
            goTo(await api('/geo/search', { q: q }));
        } catch (e) {
            say(e.message, 'err');
        }
    }
    $('searchBtn').addEventListener('click', () => search());

    // Both the top bar and the card's Location Details box search as you type.
    const suggestOpts = {
        url: BASE + '/geo/suggest',
        bias: () => ({ lat: map.getCenter().lat, lng: map.getCenter().lng }),
        onPick: goTo,
        onEnter: search,
    };
    sfAutocomplete($('searchBox'), suggestOpts);
    sfAutocomplete($('location'), suggestOpts);

    $('locateBtn').addEventListener('click', () => {
        if (lastPlace) { focusPlace(lastPlace); return; }
        if (!navigator.geolocation) return say('Geolocation is not supported.', 'err');
        navigator.geolocation.getCurrentPosition(
            (p) => {
                map.setView([p.coords.latitude, p.coords.longitude], 16);
                if (youMarker) map.removeLayer(youMarker);
                youMarker = L.circleMarker([p.coords.latitude, p.coords.longitude], { radius: 8, color: '#fff', weight: 3, fillColor: '#2f7d86', fillOpacity: 1 }).addTo(map);
                setTimeout(loadList, 400);
            },
            () => say('Could not get your location.', 'err')
        );
    });

    refresh();
})();
</script>
@endpush
