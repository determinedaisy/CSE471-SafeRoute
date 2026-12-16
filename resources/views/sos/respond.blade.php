<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SOS Alert | SafeRoute</title>
    <style>
        body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: #f4f8f8; color: #29464b; }
        .wrap { max-width: 560px; margin: 0 auto; padding: 24px 16px; }
        .brand { color: #087f83; font-weight: 800; font-size: 18px; margin-bottom: 16px; }
        .banner { background: #fff0f0; border: 1px solid #f3cccc; color: #a12f2f; border-radius: 12px; padding: 14px 16px; font-weight: 700; margin-bottom: 16px; }
        .card { background: #fff; border: 1px solid #e8eeee; border-radius: 15px; padding: 20px; margin-bottom: 16px; }
        .msg { white-space: pre-line; font-size: 14px; line-height: 1.6; color: #3d5a5e; }
        .muted { color: #819295; font-size: 13px; }
        .btn { display: block; width: 100%; box-sizing: border-box; border: none; border-radius: 10px; padding: 15px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 10px; text-align: center; text-decoration: none; }
        .b-track { background: #087f83; color: #fff; }
        .b-way { background: #2f7a50; color: #fff; }
        .b-no { background: #f0f3f3; color: #4d6366; font-weight: 600; font-size: 14px; }
        .b-link { background: #eaf5f4; color: #087f83; }
        .done { background: #e9f6ee; border: 1px solid #d1eadb; color: #2f7a50; border-radius: 12px; padding: 14px 16px; font-weight: 700; }
        .btn:disabled { opacity: .6; cursor: wait; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand">SafeRoute</div>
    <div class="banner" id="title">Loading alert…</div>

    <div class="card">
        <div class="msg" id="message"></div>
        <a class="btn b-link" id="tracking" href="#" target="_blank" rel="noopener" style="display:none;">📍 Open live tracking</a>
        <a class="btn b-link" id="maps" href="#" target="_blank" rel="noopener" style="display:none;">🗺️ Last known location</a>
    </div>

    <div class="card" id="actions" style="display:none;">
        <div class="muted" style="margin-bottom:4px;">Let them know you've seen this:</div>
        <button class="btn b-track" data-response="tracking">👀 I'm tracking you</button>
        <button class="btn b-way" data-response="on_my_way">🏃 I'm on my way</button>
        <button class="btn b-no" data-response="unable_to_help">I can't help right now</button>
    </div>

    <div id="result"></div>
</div>

<script>
(function () {
    const endpoint = @json(url('/api/acknowledge/' . $token));
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const labels = { tracking: "I'm tracking you", on_my_way: "I'm on my way", unable_to_help: "I can't help right now" };

    function showDone(text) {
        document.getElementById('actions').style.display = 'none';
        const box = document.createElement('div'); box.className = 'done'; box.textContent = text;
        document.getElementById('result').replaceChildren(box);
    }

    async function load() {
        const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
        const d = await res.json();
        if (!res.ok) { document.getElementById('title').textContent = d.message || 'This alert link is invalid.'; return; }

        document.getElementById('title').textContent = '🚨 SOS from ' + (d.commuter || 'your contact');
        document.getElementById('message').textContent = d.message || '';
        if (d.live_tracking_url) { const a = document.getElementById('tracking'); a.href = d.live_tracking_url; a.style.display = 'block'; }
        if (d.last_known_location) { const m = document.getElementById('maps'); m.href = d.last_known_location.maps_link; m.style.display = 'block'; }

        if (d.you_already_responded) return showDone('You responded: ' + (labels[d.your_response] || d.your_response || 'acknowledged'));
        if (d.alert_status !== 'active') return showDone('This SOS has already been closed.');
        document.getElementById('actions').style.display = 'block';
    }

    document.querySelectorAll('[data-response]').forEach(btn => btn.addEventListener('click', async () => {
        document.querySelectorAll('[data-response]').forEach(b => b.disabled = true);
        try {
            const res = await fetch(endpoint, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest' },
                body: JSON.stringify({ response: btn.dataset.response })
            });
            const d = await res.json();
            if (res.ok) showDone('✅ Sent: "' + d.response_label + '". They can now see your response.');
            else { showDone(d.message || 'Could not send your response.'); }
        } catch (e) {
            document.querySelectorAll('[data-response]').forEach(b => b.disabled = false);
            alert('Network error. Please try again.');
        }
    }));

    load().catch(() => { document.getElementById('title').textContent = 'Could not load this alert.'; });
})();
</script>
</body>
</html>
