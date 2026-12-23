<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="referrer" content="strict-origin">
<title>Live Tracking | SafeRoute</title>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
<style>
body{margin:0;font-family:system-ui,sans-serif;background:#f4f8f8;color:#29464b}.wrap{max-width:780px;margin:auto;padding:24px 16px}.brand{color:#087f83;font-weight:800;font-size:18px;margin-bottom:16px}.card{background:white;border:1px solid #e8eeee;border-radius:15px;padding:20px}.banner{border-radius:10px;padding:14px;margin-bottom:16px;font-weight:700;background:#e9f6ee;color:#367b53}.banner.em{background:#fff0f0;color:#a12f2f}h1{font-size:22px;margin:0 0 8px}.muted{color:#526970;font-size:13px}#map{width:100%;height:380px;border-radius:12px;margin-top:12px;background:#edf3f3}.btn{display:inline-block;background:#087f83;color:white;text-decoration:none;padding:10px 16px;border:0;border-radius:8px;margin-top:12px;cursor:pointer;font:inherit}.secondary{background:#edf3f3;color:#29464b}.legend{display:flex;flex-wrap:wrap;gap:16px;font-size:13px;margin-top:12px}.dot{display:inline-block;width:10px;height:10px;border-radius:50%;margin-right:5px}.connection{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}.connection .btn{margin:0}[hidden]{display:none!important}
</style>
</head>
<body>
<div class="wrap" id="trackingPage" data-token="{{ $token }}">
<div class="brand">SafeRoute</div>
<div id="banner" class="banner" hidden></div>
<div class="card">
<h1 id="who">Loading live trip…</h1>
<p class="muted" id="route"></p><p class="muted" id="updated"></p>
<div id="map" aria-label="Trip route and latest location" hidden></div>
<div id="legend" class="legend" hidden><span><i class="dot" style="background:#087f83"></i>Start</span><span><i class="dot" style="background:#c36b36"></i>Destination</span><span><i class="dot" style="background:#2563eb"></i>Last reported location</span></div>
<p class="muted" id="mapStatus"></p>
<a class="btn" id="maps-link" target="_blank" rel="noopener noreferrer" hidden>Open location in OpenStreetMap</a>
</div>
<div class="connection">
<p class="muted" id="socketStatus" role="status">Connecting to live updates…</p>
<button type="button" class="btn secondary" id="retry">Refresh status</button>
</div>
</div>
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
    $safeRouteTrackingChannel = 'trip-tracking.' . hash('sha256', $token);
@endphp
<script>
const el = id => document.getElementById(id);
const endpoint = '/api/track/' + encodeURIComponent(el('trackingPage').dataset.token);
const socketConfig = @json($safeRouteSocketConfig);
const channelName = @json($safeRouteTrackingChannel);
const tileUrl = @json(config('saferoute.tile_url'));
const tileAttribution = @json(config('saferoute.tile_attribution'));
let map = null, line = null, marker = null, firstMarker = null, lastMarker = null;
let lastPolyline = null, latest = null, stopped = false, busy = false, pending = false;
let connection = null, socketState = 'connecting', failed = false;

function syncConnectionLabel() {
    if (stopped) return;
    el('socketStatus').textContent = failed ? 'Could not refresh status. Showing last available information.'
        : socketState === 'live' ? 'Live updates connected'
        : ['connecting','initialized','subscribing'].includes(socketState) ? 'Connecting to live updates…'
        : 'Live connection unavailable. Information may be stale. Refresh status to check.';
}
function clearMap() {
    if (map) { map.remove(); map = null; }
    line = marker = firstMarker = lastMarker = null;
    lastPolyline = null;
    el('map').hidden = true;
    el('legend').hidden = true;
    el('maps-link').hidden = true;
    el('maps-link').removeAttribute('href');
}
function expire() {
    stopped = true;
    connection?.disconnect();
    latest = null;
    clearMap();
    el('who').textContent = 'Tracking link expired or invalid';
    ['route','updated','mapStatus'].forEach(id => el(id).textContent = '');
    el('banner').hidden = true;
    el('retry').hidden = true;
    el('socketStatus').textContent = 'Live sharing has ended. No further location data is available.';
}
// Encoded route polyline, precision 5, compatible with both old and new routes.
function decodeRoutePolyline(encoded) {
    if (typeof encoded !== 'string' || !encoded.length) return [];
    let index = 0, lat = 0, lng = 0;
    const points = [];
    function read() {
        let result = 0, shift = 0, byte;
        do {
            if (index >= encoded.length || shift > 30) throw new Error('Invalid polyline');
            byte = encoded.charCodeAt(index++) - 63;
            if (byte < 0 || byte > 63) throw new Error('Invalid polyline');
            result |= (byte & 31) << shift;
            shift += 5;
        } while (byte >= 32);
        return (result & 1) ? ~(result >> 1) : result >> 1;
    }
    while (index < encoded.length) {
        lat += read(); lng += read();
        const point = [lat / 1e5, lng / 1e5];
        if (Math.abs(point[0]) > 90 || Math.abs(point[1]) > 180) throw new Error('Invalid coordinates');
        points.push(point);
    }
    return points;
}
function positionFor(data) {
    const loc = data?.last_known_location || {};
    if (loc.latitude == null || loc.longitude == null) return null;
    const lat = Number(loc.latitude), lng = Number(loc.longitude);
    return Number.isFinite(lat) && Number.isFinite(lng) && Math.abs(lat)<=90 && Math.abs(lng)<=180 ? [lat,lng] : null;
}
function initMap() {
    if (map) return true;
    if (!window.L) { el('mapStatus').textContent = 'Map library unavailable. Location details are still available.'; return false; }
    el('map').hidden = false;
    el('legend').hidden = false;
    map = L.map('map').setView([23.8103,90.4125],12);
    L.tileLayer(tileUrl, {maxZoom:19, attribution:tileAttribution}).addTo(map);
    return true;
}
function endpointMarker(point, color, label) {
    return L.circleMarker(point,{radius:8,color:'#fff',weight:3,fillColor:color,fillOpacity:1})
        .bindTooltip(label,{permanent:true,direction:'top',offset:[0,-8]}).addTo(map);
}
function renderMap(data) {
    if (stopped || !initMap()) return;
    const position = positionFor(data);
    const encoded = data.route_polyline || null;
    if (encoded !== lastPolyline) {
        [line, firstMarker, lastMarker].forEach(item => { if (item) map.removeLayer(item); });
        line = firstMarker = lastMarker = null;
        lastPolyline = encoded;
        el('mapStatus').textContent = '';
        if (encoded) {
            try {
                const path = decodeRoutePolyline(encoded);
                if (path.length >= 2) {
                    line = L.polyline(path,{color:'#087f83',weight:5,opacity:.9}).addTo(map);
                    firstMarker = endpointMarker(path[0],'#087f83','Start');
                    lastMarker = endpointMarker(path[path.length-1],'#c36b36','Destination');
                    const bounds = line.getBounds();
                    if (position) bounds.extend(position);
                    map.fitBounds(bounds,{padding:[35,35],maxZoom:16});
                }
            } catch { el('mapStatus').textContent = 'Route geometry could not be displayed.'; }
        }
    }
    if (position) {
        if (!marker) {
            marker = L.circleMarker(position,{radius:9,color:'#fff',weight:3,fillColor:'#2563eb',fillOpacity:1})
                .bindTooltip('Last reported location').addTo(map);
            if (!line) map.setView(position,15);
        } else marker.setLatLng(position);
        marker.bringToFront();
        if (!map.getBounds().contains(position)) map.panTo(position);
    } else if (marker) { map.removeLayer(marker); marker = null; }
}
function showLocationTime() {
    if (stopped || !latest) return;
    const loc = latest.last_known_location || {};
    if (!positionFor(latest)) { el('updated').textContent = 'No device location reported yet.'; return; }
    const millis = Date.parse(loc.updated_at);
    const age = Number.isFinite(millis) ? Math.max(0, Date.now() - millis) : null;
    el('updated').textContent = 'Last reported: ' + (age === null ? 'unknown' : new Date(millis).toLocaleString())
        + (age !== null && age > 45000 ? ' (no recent GPS report)' : '');
}
async function load() {
    if (stopped) return;
    if (busy) { pending = true; return; }
    busy = true;
    try {
        const res = await fetch(endpoint,{cache:'no-store',headers:{Accept:'application/json'}});
        if ([404,410].includes(res.status)) { expire(); return; }
        if (!res.ok) throw new Error('Tracking request failed');
        const d = await res.json();
        if (stopped) return;
        latest = d;
        el('who').textContent = (d.commuter || 'Commuter') + "'s live trip";
        el('route').textContent = d.from + ' → ' + d.to;
        const banner = el('banner');
        banner.hidden = false;
        banner.className = 'banner' + (d.is_emergency ? ' em' : '');
        banner.textContent = d.is_emergency ? 'EMERGENCY: SOS triggered' : 'Trip in progress';
        const position = positionFor(d);
        if (position) {
            const [lat,lng] = position;
            el('maps-link').href = 'https://www.openstreetmap.org/?mlat=' + lat + '&mlon=' + lng + '#map=16/' + lat + '/' + lng;
            el('maps-link').hidden = false;
        } else {
            el('maps-link').hidden = true;
            el('maps-link').removeAttribute('href');
        }
        showLocationTime();
        renderMap(d);
        failed = false;
    } catch { failed = true; }
    finally {
        busy = false;
        syncConnectionLabel();
        if (pending && !stopped) { pending = false; load(); }
    }
}
el('retry').addEventListener('click', load);
load();
try {
    if (!window.SafeRouteRealtime) throw new Error('Missing realtime bundle');
    connection = window.SafeRouteRealtime.subscribe({
        config: socketConfig,
        channel: channelName,
        authEndpoint: endpoint + '/socket-auth',
        onChange: load,
        onState: state => { socketState = state; syncConnectionLabel(); },
    });
} catch { socketState = 'unavailable'; syncConnectionLabel(); }
// Clock-only update. No timed network requests.
const ageTimer = setInterval(() => { if (stopped) clearInterval(ageTimer); else showLocationTime(); }, 1000);
window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
</script>
</body>
</html>
