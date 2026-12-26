@extends('layouts.app')

@section('title', 'Report Verification | SafeRoute')

@push('styles')
<style>
    .rv-wrap { max-width: 1250px; margin: 0 auto; font-family: Arial, sans-serif; color: #2d3b45; }
    .rv-wrap h1 { margin: 0 0 4px; font-size: 26px; }
    .rv-wrap .sub { margin: 0 0 18px; color: #66787d; }
    .rv-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
    .rv-tab { border: 0; border-radius: 999px; padding: 8px 16px; cursor: pointer; background: #e4edf6; color: #2d3b45; font-size: 14px; }
    .rv-tab.on { background: #2f6fa8; color: #fff; }
    .rv-tab b { margin-left: 6px; }
    .rv-msg { min-height: 20px; margin-bottom: 8px; font-size: 14px; }
    .rv-msg.err { color: #b3261e; }
    .rv-msg.ok { color: #1b6b3a; }
    .rv-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08); overflow-x: auto; }
    .rv-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
    .rv-table th { text-align: left; padding: 12px 14px; background: #f1f5f9; color: #4a5a63; font-weight: 600; white-space: nowrap; }
    .rv-table td { padding: 12px 14px; border-top: 1px solid #e8edf1; vertical-align: top; }
    .rv-table small { display: block; color: #66787d; margin-top: 2px; }
    .rv-badge { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 12px; background: #e1e7e8; }
    .rv-badge.pending { background: #fff0c9; color: #7a5a00; }
    .rv-badge.verified { background: #cfe8d6; color: #1b5e33; }
    .rv-badge.rejected { background: #f6d6d3; color: #8a1d16; }
    .rv-actions { display: flex; flex-direction: column; gap: 6px; min-width: 190px; }
    .rv-actions input { border: 1px solid #c9d4da; border-radius: 8px; padding: 6px 8px; font-size: 13px; }
    .rv-actions .btns { display: flex; gap: 6px; }
    .rv-actions button { flex: 1; border: 0; border-radius: 8px; padding: 7px; cursor: pointer; font-size: 13px; }
    .rv-actions .good { background: #cfe8d6; color: #1b5e33; }
    .rv-actions .bad { background: #f6d6d3; color: #8a1d16; }
    .rv-actions button:disabled { opacity: 0.6; cursor: wait; }
    .rv-empty { padding: 28px; text-align: center; color: #66787d; }
    .rv-ai { font-size: 11px; background: #e8e4fb; color: #4b3b9a; border-radius: 6px; padding: 1px 6px; margin-left: 6px; }
</style>
@endpush

@section('content')
<div class="rv-wrap">
    <h1>Report Verification</h1>
    <p class="sub">Commuter reports stay off the heatmap until you approve them. You can see who filed each one.</p>

    <div class="rv-tabs" id="tabs">
        <button type="button" class="rv-tab on" data-status="pending">Pending<b id="c-pending">0</b></button>
        <button type="button" class="rv-tab" data-status="verified">Approved<b id="c-verified">0</b></button>
        <button type="button" class="rv-tab" data-status="rejected">Rejected<b id="c-rejected">0</b></button>
        <button type="button" class="rv-tab" data-status="all">All<b id="c-all">0</b></button>
    </div>

    <div class="rv-msg" id="msg"></div>

    <div class="rv-card">
        <table class="rv-table">
            <thead>
                <tr>
                    <th>Reported by</th>
                    <th>Category</th>
                    <th>What happened</th>
                    <th>When</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Decision</th>
                </tr>
            </thead>
            <tbody id="rows"></tbody>
        </table>
    </div>
</div>
@include('safety._admin_extra')
@endsection

@push('scripts')
<script>
(function () {
    const CSRF = "{{ csrf_token() }}";
    const BASE = "{{ url('/safety/data') }}";
    const $ = (id) => document.getElementById(id);
    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    let status = 'pending';
    let list = [];

    async function api(path, opts) {
        opts = opts || {};
        const headers = { 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest' };
        if (opts.body) headers['Content-Type'] = 'application/json';
        const res = await fetch(BASE + path, { method: opts.method || 'GET', headers: headers, body: opts.body ? JSON.stringify(opts.body) : undefined });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) {
            throw new Error(data.errors ? Object.values(data.errors).flat().join(' ') : (data.message || 'Request failed'));
        }
        return data;
    }

    function say(text, kind) {
        $('msg').textContent = text || '';
        $('msg').className = 'rv-msg' + (kind ? ' ' + kind : '');
    }

    const label = (s) => (s === 'verified' ? 'approved' : s);
    const catLabel = (r) => {
        const n = r.category ? r.category.name : '';
        return n === 'Other' ? (r.custom_category ? 'Others: ' + r.custom_category : 'Others') : n;
    };

    function render() {
        if (!list.length) {
            $('rows').innerHTML = '<tr><td colspan="7" class="rv-empty">No reports in this list.</td></tr>';
            return;
        }
        $('rows').innerHTML = list.map((r) => {
            const u = r.user || {};
            const map = 'https://www.openstreetmap.org/?mlat=' + r.latitude + '&mlon=' + r.longitude + '#map=17/' + r.latitude + '/' + r.longitude;
            const rev = r.review
                ? '<small>' + (r.review.decision === 'confirmed' ? 'Approved' : 'Rejected') + ' by ' + esc(r.review.by || 'an admin') + (r.review.remarks ? ' - ' + esc(r.review.remarks) : '') + '</small>'
                : '';
            const progress = r.community_progress || {};
            const approve = r.status !== 'verified' ? '<button type="button" class="good" data-id="' + r.id + '" data-vote="confirmed">Approve</button>' : '';
            const reject = r.status !== 'rejected' ? '<button type="button" class="bad" data-id="' + r.id + '" data-vote="rejected">' + (r.status === 'verified' ? 'Unpublish' : 'Reject') + '</button>' : '';
            return '<tr>' +
                '<td><strong>' + esc(u.name || 'Unknown') + '</strong><small>' + esc(u.email || '') + '</small><small>' + esc(u.phone || '') + '</small></td>' +
                '<td>' + esc(catLabel(r)) + '<small>severity ' + esc(r.severity) + '</small></td>' +
                '<td>' + esc(r.description) + (r.ai_edited ? '<span class="rv-ai">AI-polished</span>' : '') + '</td>' +
                '<td>' + esc(r.incident_date) + '<small>' + esc(r.incident_time) + '</small></td>' +
                '<td>' + esc(r.address || '') + '<small><a href="' + map + '" target="_blank" rel="noopener">View on map</a></small></td>' +
                '<td><span class="rv-badge ' + esc(r.status) + '">' + esc(label(r.status)) + '</span>' +
                    '<small>Commuter confirmations: ' + Number(progress.commuter_confirmations || 0) + '/' + Number(progress.required_confirmations || 2) + '</small>' +
                    '<small>Top-five approval: ' + (progress.top_five_approved ? 'Received' : 'Waiting') + '</small>' + rev + '</td>' +
                '<td><div class="rv-actions"><input type="text" maxlength="255" placeholder="Note (optional)" data-note="' + r.id + '"><div class="btns">' + approve + reject + (r.status === 'pending' ? '<button type="button" class="bad" data-id="' + r.id + '" data-false="1">Mark false</button>' : '') + '</div></div></td>' +
                '</tr>';
        }).join('');
    }

    async function load() {
        try {
            const data = await api('/reports/review?status=' + status);
            list = data.reports;
            const c = data.counts || {};
            const n = (k) => Number(c[k] || 0);
            $('c-pending').textContent = n('pending');
            $('c-verified').textContent = n('verified');
            $('c-rejected').textContent = n('rejected');
            $('c-all').textContent = n('pending') + n('verified') + n('rejected');
            render();
        } catch (e) {
            say(e.message, 'err');
        }
    }

    $('tabs').addEventListener('click', (e) => {
        const b = e.target.closest('.rv-tab');
        if (!b) return;
        status = b.dataset.status;
        document.querySelectorAll('.rv-tab').forEach((t) => t.classList.toggle('on', t === b));
        say('');
        load();
    });

    $('rows').addEventListener('click', async (e) => {
        const f = e.target.closest('button[data-false]');
        if (f) {
            if (!confirm('Reject as false and record a strike against this user?')) return;
            f.disabled = true;
            const res = await fetch("{{ url('/safety/verification') }}/" + f.dataset.id + '/decide', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                body: JSON.stringify({ action: 'false' }),
            });
            if (res.ok) location.reload(); else { say('Could not record the strike.', 'err'); f.disabled = false; }
            return;
        }
        const b = e.target.closest('button[data-vote]');
        if (!b) return;
        const id = b.dataset.id;
        const note = document.querySelector('input[data-note="' + id + '"]');
        b.disabled = true;
        try {
            const res = await api('/reports/' + id + '/verify', { method: 'POST', body: { status: b.dataset.vote, remarks: note ? note.value.trim() : '' } });
            say(res.message, 'ok');
            load();
        } catch (err) {
            say(err.message, 'err');
            b.disabled = false;
        }
    });

    load();
})();
</script>
@endpush
