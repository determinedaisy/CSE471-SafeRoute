<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Tracking | SafeRoute</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: #f4f8f8; color: #29464b; }
        .wrap { max-width: 640px; margin: 0 auto; padding: 24px 16px; }
        .brand { color: #087f83; font-weight: 800; font-size: 18px; margin-bottom: 16px; }
        .card { background: #fff; border: 1px solid #e8eeee; border-radius: 15px; padding: 20px; margin-bottom: 16px; }
        .banner { border-radius: 12px; padding: 14px 16px; font-weight: 700; margin-bottom: 16px; }
        .banner.em { background: #fff0f0; border: 1px solid #f3cccc; color: #a12f2f; }
        .banner.ok { background: #e9f6ee; border: 1px solid #d1eadb; color: #367b53; }
        h1 { font-size: 22px; margin: 0 0 6px; }
        .muted { color: #819295; font-size: 13px; }
        iframe { width: 100%; height: 320px; border: 0; border-radius: 12px; margin-top: 12px; }
        .btn { display: inline-block; background: #087f83; color: #fff; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; font-size: 14px; margin-top: 12px; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">SafeRoute</div>
    <div id="banner" class="banner" style="display:none;"></div>
    <div class="card">
        <h1 id="who">Loading…</h1>
        <div class="muted" id="route"></div>
        <div class="muted" id="updated" style="margin-top:6px;"></div>
        <div id="map"></div>
        <a class="btn" id="maps-link" href="#" target="_blank" rel="noopener" style="display:none;">Open in Google Maps</a>
    </div>
    <p class="muted">This page updates automatically every 15 seconds.</p>
</div>

<script>
(function () {
    const endpoint = @json(url('/api/track/' . $token));
    let lastKey = null;

    async function load() {
        try {
            const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
            const d = await res.json();
            if (!res.ok) { document.getElementById('who').textContent = d.message || 'Tracking link is invalid.'; return; }

            document.getElementById('who').textContent = (d.commuter || 'Commuter') + "'s live location";
            document.getElementById('route').textContent = (d.from && d.to) ? d.from + ' → ' + d.to : '';

            const b = document.getElementById('banner');
            b.style.display = 'block';
            b.className = 'banner ' + (d.is_emergency ? 'em' : 'ok');
            b.textContent = d.is_emergency ? '🚨 EMERGENCY – this person has triggered an SOS' : 'Trip status: ' + d.trip_status;

            const loc = d.last_known_location || {};
            if (loc.latitude !== null && loc.latitude !== undefined) {
                document.getElementById('updated').textContent = 'Last updated: ' + (loc.updated_at ? new Date(loc.updated_at).toLocaleString() : 'unknown');
                const key = loc.latitude + ',' + loc.longitude;
                if (key !== lastKey) {
                    lastKey = key;
                    const frame = document.createElement('iframe');
                    frame.src = 'https://maps.google.com/maps?q=' + encodeURIComponent(key) + '&z=16&output=embed';
                    frame.loading = 'lazy';
                    document.getElementById('map').replaceChildren(frame);
                }
                const a = document.getElementById('maps-link');
                a.href = loc.maps_link; a.style.display = 'inline-block';
            } else {
                document.getElementById('updated').textContent = 'No location shared yet.';
            }
        } catch (e) {
            document.getElementById('who').textContent = 'Could not load tracking data.';
        }
    }

    load();
    setInterval(load, 15000);
})();
</script>
</body>
</html>
