@extends('layouts.app')

@section('title', 'Safer Routes | SafeRoute')

@push('styles')
    @include('safety._base')
    <style>
        .rt-modes { display: flex; gap: 8px; margin-top: 6px; }
        .rt-modes label { flex: 1; display: flex; align-items: center; gap: 6px; background: #eef3f4; border-radius: 10px; padding: 8px 10px; font-size: 13px; cursor: pointer; }
        .rt-time { display: flex; align-items: center; gap: 8px; }
        .rt-time input[type="time"] { flex: 1; }
        .rt-note { font-size: 12px; color: #66787d; margin: 8px 0; }
        .rt-cards { display: flex; flex-direction: column; gap: 10px; margin-top: 12px; }
        .rt-card { border: 2px solid transparent; background: #eef3f4; border-radius: 14px; padding: 12px; cursor: pointer; }
        .rt-card.on { border-color: #2f7d86; background: #e4eff1; }
        .rt-card h3 { margin: 0 0 6px; font-size: 15px; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
        .rt-tag { font-size: 11px; font-weight: 600; border-radius: 999px; padding: 2px 10px; color: #fff; }
        .rt-tag.fast { background: #2b6cb0; }
        .rt-tag.safe { background: #2f9e44; }
        .rt-row { display: flex; gap: 14px; font-size: 13px; color: #2d3b45; flex-wrap: wrap; }
        .rt-score { display: inline-block; min-width: 44px; text-align: center; font-weight: 700; border-radius: 8px; padding: 2px 8px; color: #fff; }
        .rt-score.safer { background: #2f9e44; }
        .rt-score.moderate { background: #e08a00; }
        .rt-score.risky { background: #c1272d; }
        .rt-card small { display: block; color: #66787d; margin-top: 6px; }
        .rt-use { margin-top: 10px; }
    </style>
@endpush

@section('content')
<div class="sf-wrap" id="routePage" data-api-token="{{ session('api_token') }}">
    <div id="sfMap"></div>

    <div class="sf-panel">
        <div class="sf-head">
            <h2>Safer Routes</h2>
            <span class="sf-badge">Compare</span>
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#128205;</span>From</div></div>
            <input class="sf-input" id="fromBox" type="text" autocomplete="off" placeholder="Search your starting point">
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#127937;</span>To</div></div>
            <input class="sf-input" id="toBox" type="text" autocomplete="off" placeholder="Search your destination">
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#128652;</span>Travel mode</div></div>
            <select class="sf-select" id="mode">
                <option value="walking">Walking</option>
                <option value="bus">Bus</option>
                <option value="cng">CNG</option>
                <option value="car">Car</option>
            </select>
        </div>

        <div class="sf-field">
            <div class="sf-label"><div class="lt"><span class="ic">&#128339;</span>Time of day</div></div>
            <div class="rt-modes">
                <label><input type="radio" name="when" value="now" checked> Leave now</label>
                <label><input type="radio" name="when" value="pick"> Pick a time</label>
            </div>
            <div class="rt-time" style="margin-top:8px">
                <input class="sf-input" id="departTime" type="time" disabled>
            </div>
        </div>

        <button type="button" class="sf-btn" id="compareBtn">Compare routes</button>
        <div class="sf-msg" id="msg"></div>

        <div id="results"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@include('safety._autocomplete')
@include('safety._ping')
<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const BASE = "{{ url('/safety/data') }}";
    const TRIP_START_URL = "{{ url('/api/trips/start') }}";
    const TRIP_PLANNER_URL = "{{ route('trips.index') }}";
    const API_TOKEN = document.getElementById('routePage').dataset.apiToken;

    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    function say(text, kind) {
        $('msg').textContent = text || '';
        $('msg').className = 'sf-msg' + (kind ? ' ' + kind : '');
    }

    async function post(path, body) {
        const res = await fetch(BASE + path, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(body),
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Request failed'));
        }
        return data;
    }

    // ---------- map ----------
    const map = L.map('sfMap', { zoomControl: false, minZoom: 2, worldCopyJump: true }).setView([23.779, 90.415], 13);
    L.control.zoom({ position: 'bottomleft' }).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    const places = { from: null, to: null };     // {label, lat, lng}
    const pins = { from: null, to: null };

    function setPlace(which, p) {
        places[which] = { label: p.label, lat: p.lat, lng: p.lng };
        if (pins[which]) map.removeLayer(pins[which]);
        pins[which] = L.marker([p.lat, p.lng]).addTo(map).bindTooltip(which === 'from' ? 'Start' : 'Destination');
        map.setView([p.lat, p.lng], 15);
    }

    // Both boxes search as you type; choosing a suggestion (or pressing Enter) sets the place.
    function wire(inputId, which) {
        const input = $(inputId);
        sfAutocomplete(input, {
            url: BASE + '/geo/suggest',
            bias: () => ({ lat: map.getCenter().lat, lng: map.getCenter().lng }),
            onPick: (p) => setPlace(which, p),
            onEnter: async (q) => {
                if (!q) return;
                try {
                    const res = await fetch(BASE + '/geo/search?q=' + encodeURIComponent(q), { headers: { 'Accept': 'application/json' } });
                    const p = await res.json();
                    if (!res.ok) throw new Error(p.message || 'Location not found.');
                    input.value = p.label;
                    setPlace(which, p);
                } catch (e) {
                    say(e.message, 'err');
                }
            },
        });
        // Typing a new place invalidates the old choice.
        input.addEventListener('input', () => { places[which] = null; });
    }
    wire('fromBox', 'from');
    wire('toBox', 'to');

    document.querySelectorAll('input[name="when"]').forEach((r) => r.addEventListener('change', () => {
        const pick = document.querySelector('input[name="when"]:checked').value === 'pick';
        $('departTime').disabled = !pick;
        if (pick && !$('departTime').value) $('departTime').value = new Date().toTimeString().slice(0, 5);
    }));

    // ---------- polyline decoding ----------
    function decode(str) {
        const pts = [];
        let i = 0, lat = 0, lng = 0;
        while (i < str.length) {
            for (let k = 0; k < 2; k++) {
                let shift = 0, result = 0, b;
                do {
                    b = str.charCodeAt(i++) - 63;
                    result |= (b & 31) << shift;
                    shift += 5;
                } while (b >= 32 && i < str.length);
                const d = (result & 1) ? ~(result >> 1) : (result >> 1);
                if (k === 0) lat += d; else lng += d;
            }
            pts.push([lat / 1e5, lng / 1e5]);
        }
        return pts;
    }

    // ---------- results ----------
    let data = null;
    let lines = {};          // route id -> polyline layer
    let reportLayer = L.layerGroup().addTo(map);
    let selectedId = null;
    let lastRequest = null;

    const sevColor = (s) => (s >= 5 ? '#7b1fa2' : s >= 4 ? '#c1272d' : s >= 3 ? '#f0603a' : s >= 2 ? '#ffb347' : '#ffe08a');
    const levelText = { safer: 'Safer', moderate: 'Moderate', risky: 'Higher risk' };

    function card(route, tags) {
        const s = route.safety;
        const extra = route.duration_min - route.static_min;
        const traffic = extra >= 2 ? ' (+' + extra + ' min traffic)' : '';
        return '<div class="rt-card" data-id="' + route.id + '">' +
            '<h3><span>' + esc(route.name) + '</span><span>' + tags + '</span></h3>' +
            '<div class="rt-row"><span><strong>' + route.duration_min + ' min</strong>' + traffic + '</span>' +
            '<span>' + route.distance_km + ' km</span></div>' +
            '<div class="rt-row" style="margin-top:6px"><span>Safety <span class="rt-score ' + esc(s.level) + '">' + s.score + '</span> ' + esc(levelText[s.level]) + '</span>' +
            '<span>' + s.report_count + ' verified report' + (s.report_count === 1 ? '' : 's') + ' nearby</span></div>' +
            '<button type="button" class="sf-btn rt-use" data-use="' + route.id + '">Use this route</button></div>';
    }

    function render(d) {
        data = d;
        const byId = {};
        d.routes.forEach((r) => { byId[r.id] = r; });

        const tags = (id) => (id === d.fastest ? '<span class="rt-tag fast">Fastest</span> ' : '') + (id === d.safest ? '<span class="rt-tag safe">Safest</span>' : '');
        let html = '<div class="rt-note">' + esc(d.time_note) + ' Safety is scored for ' + esc(d.travel_time) + '.</div>';

        if (d.same_route) {
            html += '<div class="rt-note"><strong>Good news:</strong> the fastest route is also the safest one.</div>';
            html += '<div class="rt-cards">' + card(byId[d.fastest], tags(d.fastest)) + '</div>';
        } else {
            html += '<div class="rt-cards">' + card(byId[d.fastest], tags(d.fastest)) + card(byId[d.safest], tags(d.safest)) + '</div>';
        }
        if (d.routes.length === 1) {
            html += '<div class="rt-note">Google found only one route for this trip, so there is nothing to compare.</div>';
        }
        $('results').innerHTML = html;

        // draw every route, then highlight the safest
        Object.values(lines).forEach((l) => map.removeLayer(l));
        lines = {};
        const all = [];
        d.routes.forEach((r) => {
            const pts = decode(r.polyline);
            all.push(...pts);
            lines[r.id] = L.polyline(pts, { weight: 5, opacity: 0.5 }).addTo(map);
        });
        map.fitBounds(L.latLngBounds(all), { padding: [40, 40] });
        select(d.same_route ? d.fastest : d.safest);
    }

    function select(id) {
        selectedId = id;
        Object.keys(lines).forEach((k) => {
            const on = Number(k) === id;
            const color = Number(k) === data.safest ? '#2f9e44' : (Number(k) === data.fastest ? '#2b6cb0' : '#8a8f98');
            lines[k].setStyle({ color: color, weight: on ? 8 : 4, opacity: on ? 0.95 : 0.4 });
            if (on) lines[k].bringToFront();
        });
        document.querySelectorAll('.rt-card').forEach((c) => c.classList.toggle('on', Number(c.dataset.id) === id));

        reportLayer.clearLayers();
        const route = data.routes.find((r) => r.id === id);
        route.safety.reports.forEach((r) => {
            L.circleMarker([r.lat, r.lng], { radius: 7, color: '#fff', weight: 2, fillColor: sevColor(r.severity), fillOpacity: 0.95 })
                .bindPopup('<strong>' + esc(r.category) + '</strong><br>Severity ' + r.severity + '<br>Around ' + esc(r.time) + ' &middot; ' + r.distance + ' m from the route')
                .addTo(reportLayer);
        });
    }

    $('results').addEventListener('click', (e) => {
        const use = e.target.closest('[data-use]');
        if (use) { e.stopPropagation(); useRoute(Number(use.dataset.use)); return; }
        const c = e.target.closest('.rt-card');
        if (c) select(Number(c.dataset.id));
    });

    $('compareBtn').addEventListener('click', async () => {
        if (!places.from) return say('Pick a starting point from the suggestions.', 'err');
        if (!places.to) return say('Pick a destination from the suggestions.', 'err');
        const when = document.querySelector('input[name="when"]:checked').value;
        if (when === 'pick' && !$('departTime').value) return say('Choose a time of day.', 'err');

        lastRequest = {
            start_latitude: places.from.lat, start_longitude: places.from.lng,
            destination_latitude: places.to.lat, destination_longitude: places.to.lng,
            travel_mode: $('mode').value,
            depart_time: when === 'pick' ? $('departTime').value : null,
        };
        $('compareBtn').disabled = true;
        say('Comparing routes...');
        try {
            render(await post('/safer-routes', lastRequest));
            say('');
        } catch (e) {
            say(e.message, 'err');
        } finally {
            $('compareBtn').disabled = false;
        }
    });

    // ---------- start a trip with the chosen route ----------
    async function useRoute(id) {
        const route = data.routes.find((r) => r.id === id);
        if (!API_TOKEN) return say('Your session has expired. Please log in again.', 'err');
        if (!confirm('Start a trip on ' + route.name + ' now?')) return;

        say('Starting your trip...');
        try {
            const res = await fetch(TRIP_START_URL, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + API_TOKEN },
                body: JSON.stringify({
                    start_location: places.from.label.slice(0, 255),
                    destination: places.to.label.slice(0, 255),
                    travel_mode: lastRequest.travel_mode,
                    distance_km: route.distance_km,
                    estimated_duration_minutes: Math.max(1, route.duration_min),
                    route_polyline: route.polyline,
                }),
            });
            const out = await res.json().catch(() => ({}));
            if (!res.ok) {
                throw new Error(out.errors ? Object.values(out.errors).flat().join(' ') : (out.message || 'Could not start the trip.'));
            }
            window.location.href = TRIP_PLANNER_URL;
        } catch (e) {
            say(e.message, 'err');
        }
    }
})();
</script>
@endpush
