<script>
// Sends the person's position to SafeRoute every few minutes, but only if they agreed to share it
// (Report Verification > Requests tab). Nothing is sent otherwise, and they can turn it off any time.
(function () {
    if (!navigator.geolocation) return;
    const BASE = "{{ url('/safety/data') }}";
    const CSRF = "{{ csrf_token() }}";
    const EVERY_MS = 5 * 60 * 1000;
    const KEY = 'safetyLastPing';
    let timer = null;

    const headers = { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' };

    function lastPing() { try { return Number(localStorage.getItem(KEY)) || 0; } catch (e) { return 0; } }
    function markPing() { try { localStorage.setItem(KEY, String(Date.now())); } catch (e) { /* storage blocked: fine */ } }

    function ping() {
        if (Date.now() - lastPing() < EVERY_MS) return;
        navigator.geolocation.getCurrentPosition((pos) => {
            markPing();
            fetch(BASE + '/verification/ping', {
                method: 'POST', headers: headers,
                body: JSON.stringify({ latitude: pos.coords.latitude, longitude: pos.coords.longitude }),
            }).catch(() => {});
        }, () => {}, { maximumAge: 60000, timeout: 15000 });
    }

    function start() { if (timer) return; ping(); timer = setInterval(ping, 60000); }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }

    window.addEventListener('safety-consent', (e) => (e.detail ? start() : stop()));
    fetch(BASE + '/verification/consent', { headers: headers })
        .then((r) => (r.ok ? r.json() : null))
        .then((c) => { if (c && c.share_location) start(); })
        .catch(() => {});
})();
</script>
