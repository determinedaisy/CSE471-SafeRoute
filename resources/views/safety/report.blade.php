@extends('layouts.app')

@section('title', 'Report an Unsafe Area | SafeRoute')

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
            <h2 id="panelTitle">File a Report</h2>
            <span class="sf-badge" id="badge">Draft</span>
        </div>

        <div class="sf-tabs">
            <button type="button" class="sf-tab on" data-tab="file">File</button>
            <button type="button" class="sf-tab" data-tab="mine">My reports</button>
            <button type="button" class="sf-tab" data-tab="rank">Ranking</button>
            <button type="button" class="sf-tab" data-tab="requests">Requests<span id="reqCount" class="rq-count" style="display:none"></span></button>
        </div>

        {{-- FILE / EDIT --}}
        <div id="tab-file">
            <div class="sf-msg err" id="eligibility" style="display:none"></div>
            <div class="sf-field">
                <div class="sf-label"><div class="lt"><span class="ic">&#128205;</span>Location Details</div></div>
                <input class="sf-input" id="location" type="text" autocomplete="off" placeholder="Search a place, or tap the map to drop a pin">
            </div>

            <div class="sf-field">
                <div class="sf-label">
                    <div class="lt"><span class="ic">&#128339;</span>Time of incident</div>
                    <div class="sf-toggle">
                        <button type="button" id="fmt12">12h</button><button type="button" id="fmt24" class="on">24h</button>
                    </div>
                </div>
                <div class="sf-time">
                    <input type="number" id="hh" min="0" max="23" value="12">
                    <b>:</b>
                    <input type="number" id="mm" min="0" max="59" value="00">
                    <select id="ampm" style="display:none"><option>AM</option><option>PM</option></select>
                </div>
            </div>

            <div class="sf-field">
                <div class="sf-label"><div class="lt"><span class="ic">&#128197;</span>Date of the incident</div></div>
                <input class="sf-input" id="dateBox" placeholder="Pick a date">
            </div>

            <div class="sf-field">
                <div class="sf-label"><div class="lt"><span class="ic">&#9888;</span>Category</div></div>
                <select class="sf-select" id="category"><option value="">Choose a category</option></select>
                <input class="sf-input" id="customCategory" type="text" maxlength="60" autocomplete="off" placeholder="Type your category (e.g. Stray dogs)" style="display:none;margin-top:8px">
            </div>

            <div class="sf-field">
                <div class="sf-label"><div class="lt"><span class="ic">&#9998;</span>What happened?</div></div>
                <textarea class="sf-textarea" id="description" maxlength="500" placeholder="A phone theft happened when getting off the bus"></textarea>
                <button type="button" class="sf-gemini" id="geminiBtn">&#10024; Edit with Gemini</button>
            </div>

            <button type="button" class="sf-btn" id="submitBtn">Submit report</button>
            <button type="button" class="sf-btn alt" id="cancelEdit" style="display:none">Cancel editing</button>
            <div class="sf-msg" id="msg"></div>
        </div>

        {{-- MY REPORTS --}}
        <div id="tab-mine" style="display:none">
            <ul class="sf-list" id="mineList"></ul>
        </div>

        {{-- REQUESTS --}}
        <div id="tab-requests" style="display:none">
            <div class="rk-me">
                <strong>Help verify nearby reports</strong>
                <label class="rq-check"><input type="checkbox" id="consentLoc"> Share my location while I use SafeRoute, so I can be asked to confirm incidents I was near</label>
                <label class="rq-check"><input type="checkbox" id="consentMail"> Also email me confirmation requests</label>
                <small>You can turn these off any time, and turning sharing off deletes your stored locations. Not confirming never counts against you.</small>
            </div>
            <ul class="sf-list" id="reqList"></ul>
        </div>

        {{-- RANKING --}}
        <div id="tab-rank" style="display:none">
            <div class="rk-me" id="rkMe"></div>
            <ul class="sf-list" id="rkList"></ul>
            <div class="rk-note" id="rkNote"></div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"></script>
@include('safety._autocomplete')
@include('safety._ping')
<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const BASE = "{{ url('/safety/data') }}";

    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    async function api(path, opts) {
        opts = opts || {};
        const headers = { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' };
        if (opts.body) headers['Content-Type'] = 'application/json';
        const res = await fetch(BASE + path, {
            method: opts.method || 'GET',
            headers: headers,
            body: opts.body ? JSON.stringify(opts.body) : undefined,
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            const msg = data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Request failed');
            throw new Error(msg);
        }
        return data;
    }

    function say(el, text, kind) {
        el.textContent = text || '';
        el.className = 'sf-msg' + (kind ? ' ' + kind : '');
    }

    // ---------- map ----------
    const map = L.map('sfMap', { zoomControl: false, minZoom: 2, worldCopyJump: true }).setView([23.779, 90.415], 13);
    L.control.zoom({ position: 'bottomleft' }).addTo(map);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    let marker = null;
    let lat = null, lng = null;
    let editingId = null;
    let aiEdited = false;
    let aiOriginal = null;
    let lastPlace = null;
    let pinAddress = '';   // what gets saved as the report's address (the location box is only a search box)

    async function reverse(la, lo) {
        try {
            const j = await api('/geo/reverse?lat=' + la + '&lng=' + lo);
            return j.label || (la.toFixed(5) + ', ' + lo.toFixed(5));
        } catch (e) {
            return la.toFixed(5) + ', ' + lo.toFixed(5);
        }
    }

    async function setPin(la, lo, address) {
        lat = la; lng = lo;
        if (!marker) {
            marker = L.marker([la, lo], { draggable: true }).addTo(map);
            marker.on('dragend', () => { const p = marker.getLatLng(); setPin(p.lat, p.lng); });
        } else {
            marker.setLatLng([la, lo]);
        }
        pinAddress = address || '';
        $('location').value = address || 'Finding address...';
        if (!address) {
            const found = await reverse(la, lo);
            if (lat === la && lng === lo) { pinAddress = found; $('location').value = found; }   // skip if the pin moved meanwhile
        }
    }

    map.on('click', (e) => setPin(e.latlng.lat, e.latlng.lng));

    // Zoom to fit the place: a whole country zooms out, a street or building zooms in.
    function focusPlace(j) {
        if (j.bbox && (j.bbox[2] - j.bbox[0] > 0.0005 || j.bbox[3] - j.bbox[1] > 0.0005)) {
            map.fitBounds([[j.bbox[0], j.bbox[1]], [j.bbox[2], j.bbox[3]]], { maxZoom: 17, padding: [40, 40] });
        } else {
            map.setView([j.lat, j.lng], 17);
        }
    }

    function goTo(j) {
        focusPlace(j);
        lastPlace = j;
        $('searchBox').value = j.label;
        setPin(j.lat, j.lng, j.label);
    }

    async function search(q) {
        q = (q || $('searchBox').value).trim();
        if (!q) return;
        try {
            goTo(await api('/geo/search?q=' + encodeURIComponent(q)));
        } catch (e) {
            say($('msg'), e.message, 'err');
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
    // Leaving the card box without choosing a place puts the pin's address back.
    $('location').addEventListener('blur', () => { setTimeout(() => { if (lat !== null) $('location').value = pinAddress; }, 200); });

    $('locateBtn').addEventListener('click', () => {
        if (marker) {
            const p = marker.getLatLng();
            if (lastPlace && Math.abs(lastPlace.lat - p.lat) < 1e-6 && Math.abs(lastPlace.lng - p.lng) < 1e-6) focusPlace(lastPlace); else map.setView(p, 17);
            return;
        }
        if (!navigator.geolocation) return say($('msg'), 'Geolocation is not supported.', 'err');
        navigator.geolocation.getCurrentPosition(
            (p) => { map.setView([p.coords.latitude, p.coords.longitude], 17); setPin(p.coords.latitude, p.coords.longitude); },
            () => say($('msg'), 'Could not get your location.', 'err')
        );
    });

    // ---------- date + time ----------
    const datePicker = flatpickr('#dateBox', {
        defaultDate: 'today', maxDate: 'today', dateFormat: 'Y-m-d', altInput: true, altFormat: 'j M, Y', disableMobile: true,
    });

    let is24 = true;
    const pad = (n) => String(n).padStart(2, '0');

    function get24() {
        let h = parseInt($('hh').value, 10), m = parseInt($('mm').value, 10);
        if (isNaN(h) || isNaN(m)) return null;
        if (!is24) {
            if (h < 1 || h > 12) return null;
            h = h % 12;
            if ($('ampm').value === 'PM') h += 12;
        }
        if (h < 0 || h > 23 || m < 0 || m > 59) return null;
        return pad(h) + ':' + pad(m);
    }

    function setTime(hhmm) {
        const parts = hhmm.split(':');
        const h = parseInt(parts[0], 10), m = parseInt(parts[1], 10);
        if (is24) {
            $('hh').value = pad(h);
        } else {
            $('hh').value = pad(h % 12 === 0 ? 12 : h % 12);
            $('ampm').value = h >= 12 ? 'PM' : 'AM';
        }
        $('mm').value = pad(m);
    }

    function setFormat(use24) {
        const current = get24();
        is24 = use24;
        $('fmt24').classList.toggle('on', use24);
        $('fmt12').classList.toggle('on', !use24);
        $('ampm').style.display = use24 ? 'none' : '';
        $('hh').min = use24 ? 0 : 1;
        $('hh').max = use24 ? 23 : 12;
        if (current) setTime(current);
    }
    $('fmt24').addEventListener('click', () => setFormat(true));
    $('fmt12').addEventListener('click', () => setFormat(false));

    function nowTime() {
        const d = new Date();
        setTime(pad(d.getHours()) + ':' + pad(d.getMinutes()));
    }

    // ---------- categories ----------
    let otherId = null;

    function toggleCustom() {
        const on = otherId !== null && String($('category').value) === String(otherId);
        $('customCategory').style.display = on ? '' : 'none';
        if (!on) $('customCategory').value = '';
        else $('customCategory').focus();
    }
    $('category').addEventListener('change', toggleCustom);

    // "Other" in the database is shown as "Others" and always sits last in the list.
    api('/categories').then((list) => {
        const other = list.find((c) => c.name === 'Other');
        otherId = other ? other.id : null;
        const rest = list.filter((c) => c.name !== 'Other');
        $('category').innerHTML = '<option value="">Choose a category</option>' +
            rest.map((c) => '<option value="' + c.id + '">' + esc(c.name) + '</option>').join('') +
            (other ? '<option value="' + other.id + '">Others (type your own)</option>' : '');
    }).catch(() => say($('msg'), 'Could not load categories.', 'err'));

    // Shows "Others: Stray dogs" for custom categories.
    function catName(r) {
        const n = r.category ? r.category.name : '';
        return n === 'Other' ? (r.custom_category ? 'Others: ' + r.custom_category : 'Others') : n;
    }

    // ---------- form ----------
    function resetForm() {
        editingId = null;
        aiEdited = false;
        aiOriginal = null;
        $('panelTitle').textContent = 'File a Report';
        $('badge').textContent = 'Draft';
        $('submitBtn').textContent = 'Submit report';
        $('cancelEdit').style.display = 'none';
        $('description').value = '';
        $('category').value = '';
        toggleCustom();
        $('location').value = '';
        pinAddress = '';
        datePicker.setDate(new Date(), true);
        nowTime();
        if (marker) { map.removeLayer(marker); marker = null; }
        lat = lng = null;
    }

    async function submit() {
        const time = get24();
        if (lat === null) return say($('msg'), 'Drop a pin on the map first.', 'err');
        if (!time) return say($('msg'), 'Enter a valid time.', 'err');
        if (!$('category').value) return say($('msg'), 'Choose a category.', 'err');
        const custom = $('customCategory').value.trim();
        if (String($('category').value) === String(otherId) && !custom) return say($('msg'), 'Type your category.', 'err');
        if (!$('description').value.trim()) return say($('msg'), 'Describe what happened.', 'err');

        const body = {
            category_id: parseInt($('category').value, 10),
            description: $('description').value.trim(),
            incident_date: $('dateBox').value,
            incident_time: time,
            latitude: Number(lat.toFixed(7)),
            longitude: Number(lng.toFixed(7)),
            address: pinAddress.slice(0, 255),
        };
        if (String($('category').value) === String(otherId)) body.custom_category = custom;
        if (aiEdited) {
            body.ai_edited = true;
            body.original_description = (aiOriginal || '').slice(0, 500);
        }

        $('submitBtn').disabled = true;
        try {
            if (editingId) {
                await api('/reports/' + editingId, { method: 'PUT', body: body });
                say($('msg'), 'Report updated. It is waiting for admin approval again.', 'ok');
            } else {
                await api('/reports', { method: 'POST', body: body });
                say($('msg'), 'Report submitted. It is waiting for admin approval before it appears on the heatmap.', 'ok');
            }
            resetForm();
            loadMine();
        } catch (e) {
            say($('msg'), e.message, 'err');
        } finally {
            $('submitBtn').disabled = false;
        }
    }
    $('submitBtn').addEventListener('click', submit);
    $('cancelEdit').addEventListener('click', () => { resetForm(); say($('msg'), ''); });

    // ---------- Edit with Gemini ----------
    $('geminiBtn').addEventListener('click', async () => {
        const text = $('description').value.trim();
        if (text.length < 5) return say($('msg'), 'Write a few words first, then Gemini can polish them.', 'err');
        $('geminiBtn').disabled = true;
        say($('msg'), 'Gemini is rewriting...', '');
        try {
            const res = await api('/ai/refine', { method: 'POST', body: { text: text } });
            if (!aiEdited) aiOriginal = text;
            aiEdited = true;
            $('description').value = res.text;
            say($('msg'), 'Rewritten by Gemini. You can still edit it before submitting.', 'ok');
        } catch (e) {
            say($('msg'), e.message, 'err');
        } finally {
            $('geminiBtn').disabled = false;
        }
    });

    // ---------- my reports ----------
    let mine = [];

    function fmtWhen(r) {
        return r.incident_date + ' ' + r.incident_time;
    }

    async function loadMine() {
        try {
            mine = await api('/reports');
        } catch (e) {
            $('mineList').innerHTML = '<li class="sf-empty">' + esc(e.message) + '</li>';
            return;
        }
        if (!mine.length) { $('mineList').innerHTML = '<li class="sf-empty">You have not filed any reports yet.</li>'; return; }
        $('mineList').innerHTML = mine.map((r) =>
            '<li class="sf-item" data-id="' + r.id + '">' +
            '<span class="sf-status ' + esc(r.status) + '">' + esc(r.status === 'verified' ? 'approved' : r.status) + '</span>' +
            '<strong>' + esc(catName(r)) + '</strong><br>' + esc(r.description) +
            '<small>' + esc(fmtWhen(r)) + ' &middot; ' + esc(r.address || '') + '</small>' +
            '<div class="row"><button type="button" data-act="edit">Edit</button>' +
            '<button type="button" class="danger" data-act="del">Delete</button></div></li>'
        ).join('');
    }

    $('mineList').addEventListener('click', async (e) => {
        const li = e.target.closest('.sf-item');
        if (!li) return;
        const r = mine.find((x) => String(x.id) === li.dataset.id);
        if (!r) return;
        const act = e.target.dataset.act;

        if (act === 'del') {
            if (!confirm('Delete this report?')) return;
            try { await api('/reports/' + r.id, { method: 'DELETE' }); loadMine(); } catch (err) { alert(err.message); }
            return;
        }

        map.setView([parseFloat(r.latitude), parseFloat(r.longitude)], 17);
        if (act === 'edit') {
            showTab('file');
            editingId = r.id;
            aiEdited = false;
            aiOriginal = null;
            $('panelTitle').textContent = 'Edit report';
            $('badge').textContent = 'Editing #' + r.id;
            $('submitBtn').textContent = 'Save changes';
            $('cancelEdit').style.display = '';
            $('category').value = r.category_id;
            toggleCustom();
            $('customCategory').value = r.custom_category || '';
            $('description').value = r.description;
            datePicker.setDate(r.incident_date, true);
            setTime(r.incident_time);
            setPin(parseFloat(r.latitude), parseFloat(r.longitude), r.address || null);
            say($('msg'), 'Change what you need, then save. Saving makes it pending again.', '');
        }
    });

    // ---------- eligibility + ranking ----------
    const badgeHtml = (b) => (b ? '<span class="rk-badge ' + esc(b.key) + '">' + esc(b.label) + '</span>' : '');

    api('/verification/me').then((me) => {
        if (!me.eligible) {
            $('eligibility').textContent = me.reason;
            $('eligibility').style.display = '';
            $('submitBtn').disabled = true;
        }
    }).catch(() => {});

    async function loadRanking() {
        try {
            const [me, board] = await Promise.all([api('/verification/me'), api('/verification/ranking')]);
            const rank = me.rank ? '#' + me.rank : 'Not ranked yet';
            $('rkMe').innerHTML = '<strong>You:</strong> ' + esc(rank) + ' &middot; ' + me.points + ' pts ' + badgeHtml(me.badge) +
                '<small>' + me.verified_reports + ' verified report' + (me.verified_reports === 1 ? '' : 's') + ' &middot; ' + me.confirmations_given + ' confirmation' + (me.confirmations_given === 1 ? '' : 's') + ' given</small>';
            $('rkList').innerHTML = board.rows.length ? board.rows.map((r) =>
                '<li class="sf-item' + (r.is_me ? ' rk-self' : '') + '"><strong>#' + r.rank + '</strong> ' + esc(r.name) + ' ' + badgeHtml(r.badge) +
                '<small>' + r.points + ' pts &middot; ' + r.verified_reports + ' verified report' + (r.verified_reports === 1 ? '' : 's') + '</small></li>'
            ).join('') : '<li class="sf-empty">No ranked reporters yet.</li>';
            const t = me.badge_tiers;
            $('rkNote').textContent = 'Badges go to the top ' + me.top_n + ' reporters only: Bronze ' + t.bronze + ' pts, Silver ' + t.silver + ' pts, Gold ' + t.gold + ' pts.';
        } catch (e) {
            say($('msg'), e.message, 'err');
        }
    }

    // ---------- confirmation requests ----------
    function setReqCount(n) {
        $('reqCount').textContent = n;
        $('reqCount').style.display = n > 0 ? '' : 'none';
    }

    function reqHtml(i) {
        let state = '';

        if (i.type === 'confirm_request') {
            if (i.my_decision === 'confirmed') state = '<small>You confirmed this.</small>';
            else if (i.my_decision === 'declined') state = '<small>You said you could not confirm.</small>';
            else if (i.can_act) state = '<div class="row"><button type="button" data-req="' + i.report_id + '" data-decision="confirm">I can confirm</button>' +
                '<button type="button" data-req="' + i.report_id + '" data-decision="decline">I cannot confirm</button></div>';
            else state = '<small>This report no longer needs confirmation.</small>';
        } else if (i.type === 'top_five_approval_request') {
            if (i.my_top_approval) state = '<small>You approved this as a top-five reporter.</small>';
            else if (i.can_top_approve) state = '<div class="row"><button type="button" data-top-approve="' + i.report_id + '">Approve as top-five reporter</button></div>';
            else state = '<small>This request is no longer available.</small>';
        }

        return '<li class="sf-item' + (i.read ? '' : ' rk-self') + '"><strong>' + esc(i.title) + '</strong><br>' + esc(i.body) + state + '</li>';
    }

    async function loadRequests() {
        try {
            const [c, n] = await Promise.all([api('/verification/consent'), api('/verification/notifications')]);
            $('consentLoc').checked = !!c.share_location;
            $('consentMail').checked = !!c.email_requests;
            $('consentMail').disabled = !c.share_location;
            $('reqList').innerHTML = n.items.length ? n.items.map(reqHtml).join('') : '<li class="sf-empty">No requests right now.</li>';
            setReqCount(0);
            if (n.unread > 0) api('/verification/notifications/read-all', { method: 'POST', body: {} }).catch(() => {});
        } catch (e) {
            say($('msg'), e.message, 'err');
        }
    }

    async function saveConsent() {
        try {
            const c = await api('/verification/consent', { method: 'PUT', body: { share_location: $('consentLoc').checked, email_requests: $('consentMail').checked } });
            $('consentMail').disabled = !c.share_location;
            $('consentMail').checked = c.email_requests;
            window.dispatchEvent(new CustomEvent('safety-consent', { detail: c.share_location }));
            say($('msg'), c.share_location ? 'Saved. Thank you for helping verify reports.' : 'Saved. Sharing is off and stored locations were deleted.', 'ok');
        } catch (e) {
            say($('msg'), e.message, 'err');
        }
    }
    $('consentLoc').addEventListener('change', saveConsent);
    $('consentMail').addEventListener('change', saveConsent);

    $('reqList').addEventListener('click', async (e) => {
        const top = e.target.closest('[data-top-approve]');
        if (top) {
            top.disabled = true;
            try {
                const r = await api('/verification/reports/' + top.dataset.topApprove + '/top-approve', {
                    method: 'POST',
                    body: {}
                });
                say($('msg'), r.message, 'ok');
            } catch (err) {
                say($('msg'), err.message, 'err');
            }
            loadRequests();
            return;
        }

        const b = e.target.closest('[data-req]');
        if (!b) return;
        b.disabled = true;
        try {
            const r = await api('/verification/reports/' + b.dataset.req + '/respond', {
                method: 'POST',
                body: { decision: b.dataset.decision }
            });
            say($('msg'), r.message, 'ok');
        } catch (err) {
            say($('msg'), err.message, 'err');
        }
        loadRequests();
    });

    api('/verification/notifications').then((n) => setReqCount(n.unread)).catch(() => {});
    const wantedTab = new URLSearchParams(location.search).get('tab');
    if (['mine', 'rank', 'requests'].includes(wantedTab)) setTimeout(() => showTab(wantedTab), 0);

    // ---------- tabs ----------
    function showTab(name) {
        ['file', 'mine', 'rank', 'requests'].forEach((t) => { $('tab-' + t).style.display = t === name ? '' : 'none'; });
        document.querySelectorAll('.sf-tab').forEach((b) => b.classList.toggle('on', b.dataset.tab === name));
        if (name === 'mine') loadMine();
        if (name === 'rank') loadRanking();
        if (name === 'requests') loadRequests();
    }
    document.querySelectorAll('.sf-tab').forEach((b) => b.addEventListener('click', () => showTab(b.dataset.tab)));

    nowTime();
})();
</script>
@endpush
