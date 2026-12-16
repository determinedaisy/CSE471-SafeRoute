@extends('layouts.app')

@section('title', 'Alert Log | SafeRoute Admin')

@push('styles')
<style>
    .al-wrap { max-width: 1280px; margin: 0 auto; padding: 24px 16px 48px; }
    .al-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .al-head h1 { font-size: 1.6rem; font-weight: 700; margin: 0; }
    .al-head p { margin: 4px 0 0; color: #6b7280; font-size: .9rem; }
    .al-live { display: flex; align-items: center; gap: 10px; font-size: .85rem; color: #6b7280; }
    .al-dot { width: 9px; height: 9px; border-radius: 50%; background: #16a34a; display: inline-block; }
    .al-dot.paused { background: #9ca3af; }
    .al-btn { border: 1px solid #d1d5db; background: #fff; border-radius: 8px; padding: 7px 14px; font-size: .85rem; cursor: pointer; }
    .al-btn:hover { background: #f3f4f6; }
    .al-btn.primary { background: #dc2626; border-color: #dc2626; color: #fff; }
    .al-btn.primary:hover { background: #b91c1c; }

    .al-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin-bottom: 18px; }
    .al-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; }
    .al-card .lbl { font-size: .8rem; color: #6b7280; text-transform: uppercase; letter-spacing: .03em; }
    .al-card .val { font-size: 1.7rem; font-weight: 700; margin-top: 6px; }
    .al-card .sub { font-size: .8rem; color: #6b7280; margin-top: 2px; }

    .al-grid2 { display: grid; grid-template-columns: 2fr 1fr; gap: 14px; margin-bottom: 18px; }
    @media (max-width: 900px) { .al-grid2 { grid-template-columns: 1fr; } }
    .al-card h2 { font-size: 1rem; font-weight: 600; margin: 0 0 12px; }

    .al-chart { display: flex; align-items: flex-end; gap: 6px; height: 160px; padding-top: 8px; overflow-x: auto; }
    .al-bar-col { display: flex; flex-direction: column; align-items: center; justify-content: flex-end; min-width: 34px; height: 100%; }
    .al-bar { width: 22px; background: #ef4444; border-radius: 4px 4px 0 0; min-height: 2px; }
    .al-bar-num { font-size: .7rem; color: #374151; margin-bottom: 3px; }
    .al-bar-lbl { font-size: .65rem; color: #6b7280; margin-top: 4px; white-space: nowrap; }

    .al-resp-row { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; font-size: .85rem; }
    .al-resp-row .name { width: 130px; }
    .al-resp-track { flex: 1; background: #f3f4f6; border-radius: 6px; height: 10px; overflow: hidden; }
    .al-resp-fill { height: 100%; border-radius: 6px; }
    .al-resp-row .num { width: 30px; text-align: right; color: #374151; }

    .al-filters { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; margin-bottom: 14px; }
    .al-filters label { display: flex; flex-direction: column; font-size: .75rem; color: #6b7280; gap: 4px; }
    .al-filters select, .al-filters input { border: 1px solid #d1d5db; border-radius: 8px; padding: 6px 10px; font-size: .85rem; background: #fff; min-width: 150px; }
    .al-hidden { display: none !important; }

    .al-table-wrap { overflow-x: auto; }
    table.al-table { width: 100%; border-collapse: collapse; font-size: .875rem; }
    .al-table th { text-align: left; font-size: .75rem; text-transform: uppercase; letter-spacing: .03em; color: #6b7280; padding: 10px 12px; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
    .al-table td { padding: 12px; border-bottom: 1px solid #f3f4f6; vertical-align: top; }
    .al-table tr.al-row { cursor: pointer; }
    .al-table tr.al-row:hover td { background: #fafafa; }
    .al-table tr.al-row.open td { background: #fef2f2; }
    .al-caret { display: inline-block; width: 14px; color: #9ca3af; transition: transform .15s; }
    tr.al-row.open .al-caret { transform: rotate(90deg); }
    .al-muted { color: #6b7280; font-size: .8rem; }
    .al-empty { text-align: center; color: #6b7280; padding: 28px; }

    .al-badge { display: inline-block; padding: 2px 9px; border-radius: 999px; font-size: .75rem; font-weight: 600; white-space: nowrap; }
    .b-red { background: #fee2e2; color: #b91c1c; }
    .b-amber { background: #fef3c7; color: #92400e; }
    .b-green { background: #dcfce7; color: #166534; }
    .b-blue { background: #dbeafe; color: #1e40af; }
    .b-gray { background: #f3f4f6; color: #374151; }
    .b-purple { background: #ede9fe; color: #5b21b6; }

    .al-chan { display: inline-block; font-size: .72rem; border: 1px solid #e5e7eb; border-radius: 6px; padding: 1px 6px; margin: 2px 3px 0 0; color: #374151; }

    .al-detail td { background: #fffafa; padding: 0 12px 14px 38px; }
    table.al-sub { width: 100%; border-collapse: collapse; font-size: .82rem; background: #fff; border: 1px solid #f1e3e3; border-radius: 8px; }
    .al-sub th { font-size: .7rem; text-transform: uppercase; color: #9ca3af; padding: 8px 10px; text-align: left; border-bottom: 1px solid #f3f4f6; }
    .al-sub td { padding: 8px 10px; border-bottom: 1px solid #f9fafb; background: #fff; }
    .al-msg { margin: 10px 0 0; font-size: .8rem; color: #4b5563; white-space: pre-wrap; background: #f9fafb; border-radius: 8px; padding: 10px; max-height: 160px; overflow: auto; }
</style>
@endpush

@section('content')
<div class="al-wrap">

    <div class="al-head">
        <div>
            <h1>Alert Log</h1>
            <p>Every SOS and missed check-in across all commuters. Click a row to see each contact.</p>
        </div>
        <div class="al-live">
            <span class="al-dot" id="liveDot"></span>
            <span id="liveText">Live · updating every 10s</span>
            <button type="button" class="al-btn" id="toggleLive">Pause</button>
            <button type="button" class="al-btn primary" id="refreshBtn">Refresh now</button>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="al-stats">
        <div class="al-card"><div class="lbl">Total alerts</div><div class="val" id="totalAlerts">–</div></div>
        <div class="al-card"><div class="lbl">SOS alerts</div><div class="val" id="sosAlerts">–</div><div class="sub" id="activeAlerts"></div></div>
        <div class="al-card"><div class="lbl">Missed check-ins</div><div class="val" id="missedCheckins">–</div></div>
        <div class="al-card"><div class="lbl">Avg. response time</div><div class="val" id="averageResponse">–</div><div class="sub">first contact response, SOS only</div></div>
    </div>

    <div class="al-grid2">
        <div class="al-card">
            <h2>Alerts per day</h2>
            <div class="al-chart" id="timelineChart"><span class="al-muted">Loading…</span></div>
        </div>
        <div class="al-card">
            <h2>Contact responses</h2>
            <div id="responseDetail"><span class="al-muted">Loading…</span></div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="al-card">
        <div class="al-filters">
            <label>Alert type
                <select id="filterAlertType">
                    <option value="">All types</option>
                    <option value="sos">SOS</option>
                    <option value="missed_checkin">Missed check-in</option>
                </select>
            </label>
            <label>Commuter
                <select id="filterCommuter"><option value="">All commuters</option></select>
            </label>
            <label>Alert status
                <select id="filterStatus">
                    <option value="">Any status</option>
                    <option value="active">Active</option>
                    <option value="resolved">Resolved</option>
                </select>
            </label>
            <label>Date
                <select id="filterDate">
                    <option value="">All time</option>
                    <option value="today">Today</option>
                    <option value="7">Last 7 days</option>
                    <option value="30">Last 30 days</option>
                    <option value="custom">Custom range</option>
                </select>
            </label>
            <label class="al-hidden" id="customStartWrap">From
                <input type="date" id="filterStart">
            </label>
            <label class="al-hidden" id="customEndWrap">To
                <input type="date" id="filterEnd">
            </label>
            <label>Contact response
                <select id="filterAcknowledgement">
                    <option value="">Any response</option>
                    <option value="tracking">I'm tracking you</option>
                    <option value="on_my_way">I'm on my way</option>
                    <option value="received">Received (old)</option>
                    <option value="responding">Responding (old)</option>
                    <option value="unable_to_help">Can't help</option>
                    <option value="not_acknowledged">No response yet</option>
                </select>
            </label>
            <button type="button" class="al-btn" id="clearFilters">Clear</button>
        </div>

        <div class="al-muted" id="resultCount" style="margin-bottom:8px;"></div>

        <div class="al-table-wrap">
            <table class="al-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Commuter</th>
                        <th>Type</th>
                        <th>Trip</th>
                        <th>Location</th>
                        <th>Contacts</th>
                        <th>Responses</th>
                        <th>Alert status</th>
                    </tr>
                </thead>
                <tbody id="historyBody">
                    <tr><td colspan="8" class="al-empty">Loading…</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const BASE = @json(url('/alert-log'));
    const REFRESH_MS = 10000;

    const RESPONSE_LABELS = {
        tracking: "I'm tracking you",
        on_my_way: "I'm on my way",
        received: 'Received',
        responding: 'Responding',
        unable_to_help: "Can't help",
    };
    const RESPONSE_CLASS = {
        tracking: 'b-blue',
        on_my_way: 'b-green',
        received: 'b-blue',
        responding: 'b-green',
        unable_to_help: 'b-red',
    };
    const RESPONSE_COLOR = {
        tracking: '#3b82f6', on_my_way: '#16a34a', received: '#60a5fa',
        responding: '#22c55e', unable_to_help: '#ef4444', not_acknowledged: '#9ca3af',
    };
    // Delivery status only. Old rows saved as "pending" mean the same as "prepared".
    const DELIVERY = {
        prepared: ['Prepared', 'b-gray'],
        pending: ['Prepared', 'b-gray'],
        sent: ['Sent', 'b-green'],
        delivered: ['Sent', 'b-green'],
        failed: ['Failed', 'b-red'],
        acknowledged: ['Sent', 'b-green'],
    };
    const CHANNELS = { sms: 'SMS', whatsapp: 'WhatsApp', messenger: 'Messenger', telegram: 'Telegram' };

    let allAlerts = [];
    const openRows = new Set();
    let timer = null;
    let live = true;
    let loading = false;

    const $ = (id) => document.getElementById(id);

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    async function fetchJson(path) {
        const res = await fetch(BASE + path, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            cache: 'no-store',
        });
        if (!res.ok) throw new Error(path + ' returned ' + res.status);
        return res.json();
    }

    function formatResponseTime(seconds) {
        if (seconds === null || seconds === undefined || isNaN(seconds)) return '–';
        seconds = Math.max(0, Math.round(Number(seconds)));
        if (seconds < 60) return seconds + 's';
        const m = Math.floor(seconds / 60), s = seconds % 60;
        if (m < 60) return m + 'm ' + (s ? s + 's' : '');
        const h = Math.floor(m / 60);
        return h + 'h ' + (m % 60) + 'm';
    }

    function formatDate(value) {
        if (!value) return '–';
        const d = new Date(value);
        if (isNaN(d)) return escapeHtml(value);
        return d.toLocaleString(undefined, { day: '2-digit', month: 'short', year: 'numeric', hour: 'numeric', minute: '2-digit' });
    }

    function timeAgo(value) {
        if (!value) return '';
        const diff = (Date.now() - new Date(value).getTime()) / 1000;
        if (isNaN(diff)) return '';
        if (diff < 60) return 'just now';
        if (diff < 3600) return Math.floor(diff / 60) + ' min ago';
        if (diff < 86400) return Math.floor(diff / 3600) + ' h ago';
        return Math.floor(diff / 86400) + ' d ago';
    }

    function secondsBetween(a, b) {
        if (!a || !b) return null;
        const s = (new Date(b) - new Date(a)) / 1000;
        return isNaN(s) ? null : s;
    }

    function cap(text) {
        text = String(text ?? '').replace(/_/g, ' ');
        return text.charAt(0).toUpperCase() + text.slice(1);
    }

    /* ---------- summary ---------- */

    function renderAnalytics(a) {
        $('totalAlerts').textContent = a.total_alerts ?? 0;
        $('sosAlerts').textContent = a.sos_alerts ?? 0;
        $('missedCheckins').textContent = a.missed_checkins ?? 0;
        $('averageResponse').textContent = formatResponseTime(a.average_response_time_seconds);
    }

    function renderTimeline(rows) {
        const box = $('timelineChart');
        rows = (rows || []).slice(-14);
        if (!rows.length) { box.innerHTML = '<span class="al-muted">No alerts yet.</span>'; return; }
        const max = Math.max(...rows.map(r => Number(r.total_alerts) || 0), 1);
        box.innerHTML = rows.map(r => {
            const n = Number(r.total_alerts) || 0;
            const h = Math.round((n / max) * 120);
            const d = new Date(r.alert_date + 'T00:00:00');
            const lbl = isNaN(d) ? r.alert_date : d.toLocaleDateString(undefined, { day: '2-digit', month: 'short' });
            return '<div class="al-bar-col" title="' + escapeHtml(r.alert_date) + ': ' + n + '">'
                + '<div class="al-bar-num">' + n + '</div>'
                + '<div class="al-bar" style="height:' + h + 'px"></div>'
                + '<div class="al-bar-lbl">' + escapeHtml(lbl) + '</div></div>';
        }).join('');
    }

    function renderResponseDetail(alerts) {
        const counts = { tracking: 0, on_my_way: 0, received: 0, responding: 0, unable_to_help: 0, not_acknowledged: 0 };
        alerts.forEach(a => (a.notifications || []).forEach(n => {
            const r = n.acknowledged_at ? (n.acknowledgement_response || 'received') : 'not_acknowledged';
            counts[r] = (counts[r] || 0) + 1;
        }));
        const total = Object.values(counts).reduce((x, y) => x + y, 0);
        if (!total) { $('responseDetail').innerHTML = '<span class="al-muted">No contacts notified yet.</span>'; return; }
        const names = Object.assign({}, RESPONSE_LABELS, { not_acknowledged: 'No response' });
        $('responseDetail').innerHTML = Object.keys(counts)
            .filter(k => counts[k] > 0 || ['tracking', 'on_my_way', 'unable_to_help', 'not_acknowledged'].includes(k))
            .map(k => '<div class="al-resp-row"><span class="name">' + escapeHtml(names[k] || cap(k)) + '</span>'
                + '<div class="al-resp-track"><div class="al-resp-fill" style="width:' + (counts[k] / total * 100) + '%;background:' + (RESPONSE_COLOR[k] || '#9ca3af') + '"></div></div>'
                + '<span class="num">' + counts[k] + '</span></div>').join('');
    }

    /* ---------- table cells ---------- */

    function typeBadge(a) {
        return a.alert_type === 'sos'
            ? '<span class="al-badge b-red">SOS</span>'
            : '<span class="al-badge b-amber">Missed check-in</span>';
    }

    function tripCell(a) {
        if (!a.trip_id) return '<span class="al-muted">No trip</span>';
        const status = a.trip ? a.trip.status : null;
        const cls = status === 'emergency' ? 'b-red' : status === 'completed' ? 'b-green' : status === 'active' ? 'b-blue' : 'b-gray';
        return '<span class="al-badge ' + cls + '">' + escapeHtml(status ? cap(status) : 'Trip') + '</span>'
            + '<div class="al-muted">#' + escapeHtml(a.trip_id) + '</div>';
    }

    function locationCell(a) {
        if (a.latitude === null || a.latitude === undefined || a.longitude === null || a.longitude === undefined) {
            return '<span class="al-muted">Not shared</span>';
        }
        const url = 'https://www.google.com/maps?q=' + encodeURIComponent(a.latitude + ',' + a.longitude);
        return '<a href="' + url + '" target="_blank" rel="noopener" onclick="event.stopPropagation()">View map</a>'
            + '<div class="al-muted">' + Number(a.latitude).toFixed(4) + ', ' + Number(a.longitude).toFixed(4) + '</div>';
    }

    function contactsCell(a) {
        const list = a.notifications || [];
        if (!list.length) return '<span class="al-muted">None</span>';
        const people = new Set(list.map(n => n.trusted_contact_id || n.recipient));
        const channels = [...new Set(list.map(n => (n.type || '').toLowerCase()))];
        const failed = list.filter(n => n.status === 'failed').length;
        return '<strong>' + people.size + '</strong> contact' + (people.size === 1 ? '' : 's')
            + '<div>' + channels.map(c => '<span class="al-chan">' + escapeHtml(CHANNELS[c] || cap(c)) + '</span>').join('') + '</div>'
            + (failed ? '<div class="al-muted" style="color:#b91c1c">' + failed + ' failed</div>' : '');
    }

    function responsesCell(a) {
        const list = a.notifications || [];
        if (!list.length) return '<span class="al-muted">–</span>';
        const acked = list.filter(n => n.acknowledged_at);
        if (!acked.length) {
            const resends = Math.max(a.escalation_count || 0, ...list.map(n => n.resend_count || 0));
            return '<span class="al-badge b-amber">Waiting</span>'
                + '<div class="al-muted">0 of ' + list.length + (resends ? ' · re-sent ' + resends + '×' : '') + '</div>';
        }
        acked.sort((x, y) => new Date(x.acknowledged_at) - new Date(y.acknowledged_at));
        const first = acked[0];
        const r = first.acknowledgement_response || 'received';
        const who = first.trusted_contact ? first.trusted_contact.name : 'Contact';
        return '<span class="al-badge ' + (RESPONSE_CLASS[r] || 'b-gray') + '">' + escapeHtml(RESPONSE_LABELS[r] || cap(r)) + '</span>'
            + '<div class="al-muted">' + escapeHtml(who) + ' · in ' + formatResponseTime(secondsBetween(a.triggered_at, first.acknowledged_at)) + '</div>'
            + '<div class="al-muted">' + acked.length + ' of ' + list.length + ' responded</div>';
    }

    function statusCell(a) {
        const s = (a.status || 'active').toLowerCase();
        if (s === 'resolved') {
            return '<span class="al-badge b-green">Resolved</span>'
                + (a.resolved_at ? '<div class="al-muted">' + formatDate(a.resolved_at) + '</div>' : '');
        }
        if (s === 'active') return '<span class="al-badge b-red">Active</span>';
        return '<span class="al-badge b-gray">' + escapeHtml(cap(s)) + '</span>';
    }

    function deliveryBadge(status) {
        const d = DELIVERY[(status || 'prepared').toLowerCase()] || [cap(status), 'b-gray'];
        return '<span class="al-badge ' + d[1] + '">' + escapeHtml(d[0]) + '</span>';
    }

    function detailRow(a) {
        const list = (a.notifications || []).slice().sort((x, y) =>
            ((x.trusted_contact?.priority_order ?? 99) - (y.trusted_contact?.priority_order ?? 99)) || (x.id - y.id));
        const rows = list.map(n => {
            const c = n.trusted_contact || {};
            const r = n.acknowledged_at ? (n.acknowledgement_response || 'received') : null;
            const resp = r
                ? '<span class="al-badge ' + (RESPONSE_CLASS[r] || 'b-gray') + '">' + escapeHtml(RESPONSE_LABELS[r] || cap(r)) + '</span>'
                : '<span class="al-badge b-amber">Waiting</span>';
            return '<tr>'
                + '<td><strong>' + escapeHtml(c.name || n.recipient || 'Unknown') + '</strong>'
                + (c.relationship ? '<div class="al-muted">' + escapeHtml(c.relationship) + '</div>' : '') + '</td>'
                + '<td>' + escapeHtml(c.priority_order ?? '–') + '</td>'
                + '<td>' + escapeHtml(CHANNELS[(n.type || '').toLowerCase()] || cap(n.type)) + '<div class="al-muted">' + escapeHtml(n.recipient || '') + '</div></td>'
                + '<td>' + deliveryBadge(n.status)
                + (n.sent_at ? '<div class="al-muted">' + formatDate(n.sent_at) + '</div>' : '')
                + (n.resend_count ? '<div class="al-muted">re-sent ' + n.resend_count + '×</div>' : '') + '</td>'
                + '<td>' + resp + '</td>'
                + '<td>' + (n.acknowledged_at ? formatDate(n.acknowledged_at) : '–') + '</td>'
                + '<td>' + (n.acknowledged_at ? formatResponseTime(secondsBetween(a.triggered_at, n.acknowledged_at)) : '–') + '</td>'
                + '</tr>';
        }).join('');
        const table = list.length
            ? '<table class="al-sub"><thead><tr><th>Contact</th><th>Priority</th><th>Channel</th><th>Delivery</th><th>Response</th><th>Responded at</th><th>Response time</th></tr></thead><tbody>' + rows + '</tbody></table>'
            : '<div class="al-muted" style="padding:10px 0">No contacts were notified for this alert.</div>';
        const msg = a.message ? '<div class="al-msg">' + escapeHtml(a.message) + '</div>' : '';
        return '<tr class="al-detail" data-detail="' + a.id + '"><td colspan="8">' + table + msg + '</td></tr>';
    }

    /* ---------- filters ---------- */

    function populateCommuterFilter(alerts) {
        const sel = $('filterCommuter');
        const current = sel.value;
        const users = new Map();
        alerts.forEach(a => { if (a.user) users.set(String(a.user.id), a.user.name || a.user.email || ('User ' + a.user.id)); });
        const sorted = [...users.entries()].sort((x, y) => x[1].localeCompare(y[1]));
        sel.innerHTML = '<option value="">All commuters</option>'
            + sorted.map(([id, name]) => '<option value="' + escapeHtml(id) + '">' + escapeHtml(name) + '</option>').join('');
        if (current && users.has(current)) sel.value = current;
    }

    function matchesDateFilter(a) {
        const mode = $('filterDate').value;
        if (!mode) return true;
        const t = new Date(a.triggered_at);
        if (isNaN(t)) return false;
        const startOfToday = new Date(); startOfToday.setHours(0, 0, 0, 0);
        if (mode === 'today') return t >= startOfToday;
        if (mode === '7' || mode === '30') {
            const from = new Date(startOfToday); from.setDate(from.getDate() - (Number(mode) - 1));
            return t >= from;
        }
        if (mode === 'custom') {
            const s = $('filterStart').value, e = $('filterEnd').value;
            if (s && t < new Date(s + 'T00:00:00')) return false;
            if (e && t > new Date(e + 'T23:59:59')) return false;
        }
        return true;
    }

    function matchesAcknowledgementFilter(a) {
        const want = $('filterAcknowledgement').value;
        if (!want) return true;
        const list = a.notifications || [];
        if (want === 'not_acknowledged') return list.length > 0 && !list.some(n => n.acknowledged_at);
        return list.some(n => n.acknowledged_at && (n.acknowledgement_response || 'received') === want);
    }

    function applyFilters() {
        const type = $('filterAlertType').value;
        const user = $('filterCommuter').value;
        const status = $('filterStatus').value;
        const rows = allAlerts.filter(a =>
            (!type || a.alert_type === type)
            && (!user || String(a.user_id) === user)
            && (!status || (a.status || 'active') === status)
            && matchesDateFilter(a)
            && matchesAcknowledgementFilter(a));
        renderHistory(rows);
    }

    function renderHistory(rows) {
        const body = $('historyBody');
        $('resultCount').textContent = 'Showing ' + rows.length + ' of ' + allAlerts.length + ' alerts';
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="8" class="al-empty">No alerts match these filters.</td></tr>';
            return;
        }
        body.innerHTML = rows.map(a => {
            const open = openRows.has(a.id);
            const u = a.user || {};
            return '<tr class="al-row' + (open ? ' open' : '') + '" data-id="' + a.id + '">'
                + '<td><span class="al-caret">▶</span> ' + formatDate(a.triggered_at) + '<div class="al-muted" style="padding-left:18px">' + timeAgo(a.triggered_at) + '</div></td>'
                + '<td><strong>' + escapeHtml(u.name || 'Unknown') + '</strong>' + (u.phone ? '<div class="al-muted">' + escapeHtml(u.phone) + '</div>' : '') + '</td>'
                + '<td>' + typeBadge(a) + '</td>'
                + '<td>' + tripCell(a) + '</td>'
                + '<td>' + locationCell(a) + '</td>'
                + '<td>' + contactsCell(a) + '</td>'
                + '<td>' + responsesCell(a) + '</td>'
                + '<td>' + statusCell(a) + '</td>'
                + '</tr>'
                + (open ? detailRow(a) : '');
        }).join('');
    }

    /* ---------- loading ---------- */

    async function loadDashboard(showLoading) {
        if (loading) return;
        loading = true;
        if (showLoading && !allAlerts.length) {
            $('historyBody').innerHTML = '<tr><td colspan="8" class="al-empty">Loading…</td></tr>';
        }
        try {
            const [data, analytics, timeline] = await Promise.all([
                fetchJson('/data'), fetchJson('/analytics'), fetchJson('/timeline'),
            ]);
            allAlerts = data.alerts || [];
            renderAnalytics(analytics.analytics || {});
            renderTimeline(timeline.timeline || []);
            renderResponseDetail(allAlerts);
            const active = allAlerts.filter(a => (a.status || 'active') === 'active').length;
            $('activeAlerts').textContent = active ? active + ' still active' : 'none active';
            populateCommuterFilter(allAlerts);
            applyFilters();
            $('liveText').textContent = (live ? 'Live' : 'Paused') + ' · updated ' + new Date().toLocaleTimeString();
        } catch (err) {
            console.error(err);
            $('liveText').textContent = 'Could not refresh (' + err.message + ')';
            if (!allAlerts.length) {
                $('historyBody').innerHTML = '<tr><td colspan="8" class="al-empty">Could not load alerts. Check you are logged in as admin.</td></tr>';
            }
        } finally {
            loading = false;
        }
    }

    function startTimer() {
        stopTimer();
        timer = setInterval(() => { if (!document.hidden) loadDashboard(false); }, REFRESH_MS);
    }
    function stopTimer() { if (timer) clearInterval(timer); timer = null; }

    /* ---------- events ---------- */

    $('historyBody').addEventListener('click', (e) => {
        const row = e.target.closest('tr.al-row');
        if (!row) return;
        const id = Number(row.dataset.id);
        openRows.has(id) ? openRows.delete(id) : openRows.add(id);
        applyFilters();
    });

    ['filterAlertType', 'filterCommuter', 'filterStatus', 'filterAcknowledgement', 'filterStart', 'filterEnd']
        .forEach(id => $(id).addEventListener('change', applyFilters));

    $('filterDate').addEventListener('change', () => {
        const custom = $('filterDate').value === 'custom';
        $('customStartWrap').classList.toggle('al-hidden', !custom);
        $('customEndWrap').classList.toggle('al-hidden', !custom);
        applyFilters();
    });

    $('clearFilters').addEventListener('click', () => {
        ['filterAlertType', 'filterCommuter', 'filterStatus', 'filterDate', 'filterAcknowledgement', 'filterStart', 'filterEnd']
            .forEach(id => { $(id).value = ''; });
        $('customStartWrap').classList.add('al-hidden');
        $('customEndWrap').classList.add('al-hidden');
        applyFilters();
    });

    $('refreshBtn').addEventListener('click', () => loadDashboard(false));

    $('toggleLive').addEventListener('click', () => {
        live = !live;
        $('toggleLive').textContent = live ? 'Pause' : 'Resume';
        $('liveDot').classList.toggle('paused', !live);
        live ? (startTimer(), loadDashboard(false)) : stopTimer();
        $('liveText').textContent = live ? 'Live · updating every 10s' : 'Paused';
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && live) loadDashboard(false);
    });

    loadDashboard(true);
    startTimer();
})();
</script>
@endpush
