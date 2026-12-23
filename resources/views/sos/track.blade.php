<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="referrer" content="strict-origin">
<title>Live Tracking | SafeRoute</title>
<style>
body{margin:0;font-family:system-ui,sans-serif;background:#f4f8f8;color:#29464b}.wrap{max-width:720px;margin:auto;padding:24px 16px}.brand{color:#087f83;font-weight:800;font-size:18px;margin-bottom:16px}.card{background:white;border:1px solid #e8eeee;border-radius:15px;padding:20px}.banner{border-radius:10px;padding:14px;margin-bottom:16px;font-weight:700;background:#e9f6ee;color:#367b53}.banner.em{background:#fff0f0;color:#a12f2f}h1{font-size:22px;margin:0 0 8px}.muted{color:#526970;font-size:13px}#map{width:100%;height:360px;border-radius:12px;margin-top:12px;background:#edf3f3}.btn{display:inline-block;background:#087f83;color:white;text-decoration:none;padding:10px 16px;border-radius:8px;margin-top:12px}[hidden]{display:none!important}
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
<p class="muted" id="mapStatus"></p>
<a class="btn" id="maps-link" target="_blank" rel="noopener noreferrer" hidden>Open latest location in Google Maps</a>
</div>
<p class="muted" id="pollStatus">Checking every 15 seconds while this page is open.</p>
</div>
<script>
const el = id => document.getElementById(id);
const endpoint = '/api/track/' + encodeURIComponent(el('trackingPage').dataset.token);
let map = null, line = null, marker = null, firstMarker = null, lastMarker = null;
let lastPolyline = null, latest = null, stopped = false, busy = false, timer = null;
function clearMap() {
    [line, marker, firstMarker, lastMarker].forEach(item => { if (item) item.setMap(null); });
    line = marker = firstMarker = lastMarker = null;
    lastPolyline = null;
    el('map').hidden = true;
    el('maps-link').hidden = true;
    el('maps-link').removeAttribute('href');
}
function expire() {
    stopped = true;
    clearInterval(timer);
    latest = null;
    clearMap();
    el('who').textContent = 'Tracking link expired or invalid';
    ['route','updated','mapStatus'].forEach(id => el(id).textContent = '');
    el('banner').hidden = true;
    el('pollStatus').textContent = 'Live sharing has ended. No further location data is available.';
}
function renderMap(data) {
    if (!map || stopped) return;
    const loc = data.last_known_location || {};
    const hasLocation = loc.latitude != null && loc.longitude != null;
    const encoded = data.route_polyline || null;
    el('map').hidden = false;
    if (encoded !== lastPolyline) {
        [line, firstMarker, lastMarker].forEach(item => { if (item) item.setMap(null); });
        line = firstMarker = lastMarker = null;
        lastPolyline = encoded;
        if (encoded) {
            try {
                const path = google.maps.geometry.encoding.decodePath(encoded);
                if (path.length) {
                    line = new google.maps.Polyline({map, path, strokeColor:'#a4139f', strokeWeight:5});
                    firstMarker = new google.maps.Marker({map, position:path[0], label:'Start'});
                    lastMarker = new google.maps.Marker({map, position:path[path.length-1], label:'Destination'});
                    const bounds = new google.maps.LatLngBounds();
                    path.forEach(point => bounds.extend(point));
                    if (hasLocation) bounds.extend({lat:Number(loc.latitude), lng:Number(loc.longitude)});
                    map.fitBounds(bounds, 45);
                }
            } catch { el('mapStatus').textContent = 'Route geometry could not be displayed.'; }
        }
    }
    if (hasLocation) {
        const position = {lat:Number(loc.latitude), lng:Number(loc.longitude)};
        if (!marker) {
            marker = new google.maps.Marker({map, position, title:'Latest reported location', zIndex:2000,
                icon:{path:google.maps.SymbolPath.CIRCLE, scale:10, fillColor:'#4285f4', fillOpacity:1, strokeColor:'#fff', strokeWeight:3}});
            if (!line) { map.setCenter(position); map.setZoom(15); }
        } else { marker.setMap(map); marker.setPosition(position); }
        if (!map.getBounds()?.contains(position)) map.panTo(position);
    } else if (marker) { marker.setMap(null); marker = null; }
}
window.initTrackingMap = function () {
    if (stopped) return;
    el('map').hidden = false;
    map = new google.maps.Map(el('map'), {center:{lat:23.8103,lng:90.4125}, zoom:12, streetViewControl:false, mapTypeControl:false});
    if (latest) renderMap(latest);
};
window.gm_authFailure = function () { el('mapStatus').textContent = 'Google Maps unavailable. Check the browser API key and allowed origins.'; };
async function load() {
    if (stopped || busy) return;
    busy = true;
    try {
        const res = await fetch(endpoint, {cache:'no-store', headers:{Accept:'application/json'}});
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
        const loc = d.last_known_location || {};
        const hasLocation = loc.latitude != null && loc.longitude != null;
        if (hasLocation) {
            const age = loc.updated_at ? Math.max(0, Math.floor((Date.now() - new Date(loc.updated_at).getTime())/1000)) : null;
            el('updated').textContent = 'Last reported: ' + (loc.updated_at ? new Date(loc.updated_at).toLocaleString() : 'unknown') + (age !== null && age > 45 ? ' (stale location)' : '');
            el('maps-link').href = 'https://www.google.com/maps?q=' + encodeURIComponent(loc.latitude + ',' + loc.longitude);
            el('maps-link').hidden = false;
        } else {
            el('updated').textContent = 'No device location reported yet.';
            el('maps-link').hidden = true;
            el('maps-link').removeAttribute('href');
        }
        el('pollStatus').textContent = 'Checking every 15 seconds while this page is open.';
        renderMap(d);
    } catch {
        el('pollStatus').textContent = 'Connection lost. Showing last available information; retrying.';
    } finally { busy = false; }
}
timer = setInterval(load, 15000);
load();
window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
</script>
@if(config('services.google_maps.browser_key'))
<script async defer src="https://maps.googleapis.com/maps/api/js?key={{ urlencode(config('services.google_maps.browser_key')) }}&loading=async&libraries=geometry&callback=initTrackingMap"></script>
@else
<script>document.getElementById('mapStatus').textContent = 'Google Maps browser key is missing. Location details are still available.';</script>
@endif
</body>
</html>
