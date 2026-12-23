@extends('layouts.app')

@section('title', 'AI Area Risk Summary | SafeRoute')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    .rs-page {
        max-width: 1200px;
        margin: auto;
    }

    .rs-header {
        background: linear-gradient(120deg, #087f83, #075e68);
        color: #fff;
        padding: 28px 30px;
        border-radius: 16px;
        margin-bottom: 22px;
    }

    .rs-header h1 {
        font-size: 24px;
        margin: 0 0 6px;
    }

    .rs-header p {
        margin: 0;
        color: #d9eeee;
        font-size: 14px;
    }

    .rs-controls {
        background: #fff;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 18px 20px;
        margin-bottom: 20px;
    }

    .rs-form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .rs-input,
    .rs-select {
        border: 1px solid #d6e4e4;
        border-radius: 9px;
        padding: 10px 13px;
        font-size: 13px;
        color: #29464b;
        background: #fcfefe;
    }

    .rs-input {
        flex: 1;
        min-width: 220px;
    }

    .rs-btn {
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        background: #087f83;
        color: #fff;
        transition: 0.2s;
    }

    .rs-btn:hover {
        background: #075e68;
    }

    .rs-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .rs-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
        align-items: center;
    }

    .rs-chip-label {
        font-size: 12px;
        color: #6b7f82;
        font-weight: 600;
    }

    .rs-chip {
        border: 1px solid #d3e7e7;
        background: #f2fafa;
        color: #087f83;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .rs-chip:hover {
        background: #e1f4f4;
    }

    .rs-grid {
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: 20px;
        align-items: start;
    }

    .rs-card {
        background: #fff;
        border: 1px solid #e7eeee;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 4px 15px rgba(32, 63, 68, 0.035);
        margin-bottom: 18px;
    }

    .rs-card h2 {
        margin: 0 0 12px;
        font-size: 17px;
        color: #29464b;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .rs-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        background: #e5f4f3;
        color: #087f83;
    }

    .rs-summary-text {
        font-size: 14px;
        line-height: 1.7;
        color: #29464b;
        margin: 0 0 14px;
    }

    .rs-disclaimer {
        font-size: 12px;
        color: #6f8285;
        background: #f6f9fa;
        border-left: 3px solid #087f83;
        padding: 9px 12px;
        border-radius: 6px;
    }

    .rs-stat-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 10px;
    }

    .rs-stat-box {
        background: #f8fbfb;
        border: 1px solid #e7eeee;
        border-radius: 10px;
        padding: 12px;
    }

    .rs-stat-box .label {
        font-size: 12px;
        color: #6c8083;
        margin-bottom: 4px;
    }

    .rs-stat-box .val {
        font-size: 20px;
        font-weight: 700;
        color: #087f83;
    }

    .rs-bar-row {
        margin-bottom: 10px;
    }

    .rs-bar-head {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        color: #3a575c;
        margin-bottom: 4px;
        font-weight: 600;
    }

    .rs-bar-track {
        height: 8px;
        background: #edf3f3;
        border-radius: 999px;
        overflow: hidden;
    }

    .rs-bar-fill {
        height: 100%;
        background: #087f83;
        border-radius: 999px;
    }

    #rsMap {
        height: 420px;
        width: 100%;
        border-radius: 10px;
    }

    .rs-map-hint {
        font-size: 12px;
        color: #6b7f82;
        margin-top: 10px;
    }

    .rs-alert {
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 16px;
        font-size: 13px;
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        display: none;
    }

    @media (max-width: 900px) {
        .rs-grid {
            grid-template-columns: 1fr;
        }
    }

    /* ---- additions: risk level chips ---- */
    .rs-risk-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0 0 12px;
    }

    .rs-risk-chip {
        font-size: 12px;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 999px;
        background: #eef4f4;
        color: #29464b;
    }

    .rs-risk-chip.low { background: #e6f7ef; color: #166534; }
    .rs-risk-chip.moderate { background: #fff7e6; color: #8a5a00; }
    .rs-risk-chip.high { background: #fef2f2; color: #991b1b; }
    .rs-risk-chip.unknown { background: #eef4f4; color: #5f7a7e; }
</style>
@endpush

@section('content')
<div class="rs-page">
    <div class="rs-header">
        <h1>AI Area Risk Summary</h1>
        <p>Summarize verified community safety reports by neighborhood or map coordinates before you travel.</p>
    </div>

    <div id="rsError" class="rs-alert"></div>

    <div class="rs-controls">
        <div class="rs-form-row">
            <input type="text" id="areaInput" class="rs-input" placeholder="Enter area or road name (e.g. Dhanmondi, Mirpur, Gulshan)">
            <select id="radiusSelect" class="rs-select" title="Search radius when clicking the map">
                <option value="1">1 km map radius</option>
                <option value="2" selected>2 km map radius</option>
                <option value="5">5 km map radius</option>
            </select>
            <button type="button" id="analyzeBtn" class="rs-btn">Generate Summary</button>
        </div>

        <div class="rs-chips">
            <span class="rs-chip-label">Quick areas:</span>
            <button type="button" class="rs-chip" data-area="Dhanmondi">Dhanmondi</button>
            <button type="button" class="rs-chip" data-area="Mirpur">Mirpur</button>
            <button type="button" class="rs-chip" data-area="Gulshan">Gulshan</button>
            <button type="button" class="rs-chip" data-area="Uttara">Uttara</button>
            <button type="button" class="rs-chip" data-area="Badda">Badda</button>
        </div>
    </div>

    <div class="rs-grid">
        <div>
            <div class="rs-card">
                <h2>
                    <span id="resultTitle">Area Safety Overview</span>
                    <span class="rs-badge" id="resultSource">Ready</span>
                </h2>
                <div class="rs-risk-meta" id="riskMeta"></div>
                <p class="rs-summary-text" id="resultSummary">
                    Enter an area name above or click any point on the map to generate an AI-assisted safety summary from verified community reports.
                </p>
                <div class="rs-disclaimer" id="resultDisclaimer">
                    Based on community reports, not official crime data.
                </div>
            </div>

            <div class="rs-card">
                <h2>
                    <span>Incident Breakdown</span>
                    <span class="rs-badge" id="totalReportsBadge">0 verified reports</span>
                </h2>
                <div id="categoryBreakdown">
                    <p style="font-size: 13px; color: #6c8083; margin: 0;">Run an analysis to view category statistics.</p>
                </div>
            </div>

            <div class="rs-card">
                <h2><span>Time of Day Pattern</span></h2>
                <div class="rs-stat-grid" id="timeBreakdown">
                    <div class="rs-stat-box"><div class="label">Morning (06:00-11:59)</div><div class="val">0</div></div>
                    <div class="rs-stat-box"><div class="label">Afternoon (12:00-17:59)</div><div class="val">0</div></div>
                    <div class="rs-stat-box"><div class="label">Evening (18:00-20:59)</div><div class="val">0</div></div>
                    <div class="rs-stat-box"><div class="label">Late Night (21:00-05:59)</div><div class="val">0</div></div>
                </div>
            </div>
        </div>

        <div class="rs-card">
            <h2><span>Pick Location on Map</span></h2>
            <div id="rsMap"></div>
            <div class="rs-map-hint">
                Click anywhere on the map to analyze verified reports within the selected radius around that point.
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const SUMMARIZE_URL = @json(url('/risk-summary/data/summarize'));

    const map = L.map('rsMap').setView([23.7465, 90.3760], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let selectionCircle = null;

    function showError(msg) {
        const el = document.getElementById('rsError');
        if (!msg) {
            el.style.display = 'none';
            el.textContent = '';
            return;
        }
        el.textContent = msg;
        el.style.display = 'block';
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    function sourceLabel(source) {
        if (source === 'gemini_ai') return 'Gemini AI';
        if (source === 'community_stats_fallback') return 'Community Stats';
        if (source === 'no_reports') return 'No Reports';
        return source || 'Ready';
    }

    // OpenStreetMap Nominatim: turns a typed place name into coordinates (no API key needed).
    async function geocodePlace(name) {
        try {
            const params = new URLSearchParams({ format: 'jsonv2', limit: '1', countrycodes: 'bd', q: name });
            const res = await fetch(`https://nominatim.openstreetmap.org/search?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return null;
            const rows = await res.json();
            if (!rows.length) return null;
            return { lat: parseFloat(rows[0].lat), lng: parseFloat(rows[0].lon) };
        } catch (e) {
            return null;
        }
    }

    function describeError(status, data) {
        if (status === 0) return 'Could not reach the server. Is it running?';
        if (status === 419) return 'Your session expired. Please refresh the page and try again.';
        if (status === 401) return 'You are logged out. Please log in again.';
        if (status === 422 && data?.errors) return Object.values(data.errors).flat().join(' ');
        if (status === 429) return 'Too many requests. Please wait a minute and try again.';
        if (status >= 500) return `Server error (${status}): ${data?.message || 'check storage/logs/laravel.log'}`;
        return data?.message || 'Unable to generate risk summary.';
    }

    async function requestSummary(payload) {
        try {
            const res = await fetch(SUMMARIZE_URL, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                body: JSON.stringify(payload)
            });
            let data = null;
            try { data = await res.json(); } catch (e) { /* non-JSON response */ }
            return { ok: res.ok, status: res.status, data };
        } catch (err) {
            console.error(err);
            return { ok: false, status: 0, data: null };
        }
    }

    async function runSummary(payload) {
        showError('');
        const btn = document.getElementById('analyzeBtn');
        btn.disabled = true;
        btn.textContent = 'Analyzing...';

        try {
            let result = await requestSummary(payload);

            // A typed name that matches no report address: find the place on the map and
            // look for verified reports around it instead.
            if (result.ok && result.data.total_reports === 0 && payload.area) {
                const geo = await geocodePlace(payload.area);
                if (geo) {
                    const radiusKm = parseFloat(document.getElementById('radiusSelect').value) || 2;
                    const retry = await requestSummary({
                        latitude: geo.lat,
                        longitude: geo.lng,
                        radius_km: radiusKm,
                        area_label: payload.area
                    });
                    if (retry.ok) {
                        result = retry;
                        map.setView([geo.lat, geo.lng], 14);
                        if (selectionCircle) map.removeLayer(selectionCircle);
                        selectionCircle = L.circle([geo.lat, geo.lng], {
                            radius: radiusKm * 1000,
                            color: '#087f83',
                            fillColor: '#087f83',
                            fillOpacity: 0.15
                        }).addTo(map);
                    }
                }
            }

            if (!result.ok) {
                showError(describeError(result.status, result.data));
                return;
            }

            renderSummary(result.data);
        } finally {
            btn.disabled = false;
            btn.textContent = 'Generate Summary';
        }
    }

    function renderSummary(data) {
        document.getElementById('resultTitle').textContent = `Safety Summary: ${data.area}`;
        document.getElementById('resultSource').textContent = sourceLabel(data.source);
        document.getElementById('resultSummary').textContent = data.summary;
        document.getElementById('resultDisclaimer').textContent = data.disclaimer;
        document.getElementById('totalReportsBadge').textContent = `${data.total_reports} verified report${data.total_reports === 1 ? '' : 's'}`;

        const level = data.risk_level || 'unknown';
        const levelText = { low: 'Low risk', moderate: 'Moderate risk', high: 'High risk', unknown: 'Not enough data' }[level] || level;
        const chips = [`<span class="rs-risk-chip ${escapeHtml(level)}">${escapeHtml(levelText)}</span>`];
        if (data.peak_time) {
            chips.push(`<span class="rs-risk-chip">Most incidents: ${escapeHtml(data.peak_time.split(' (')[0].replace('_', ' '))}</span>`);
        }
        if (data.most_recent_incident) {
            chips.push(`<span class="rs-risk-chip">Latest report: ${escapeHtml(data.most_recent_incident)}</span>`);
        }
        if (data.pending_reports > 0) {
            chips.push(`<span class="rs-risk-chip">${data.pending_reports} unverified report${data.pending_reports === 1 ? '' : 's'} not counted</span>`);
        }
        document.getElementById('riskMeta').innerHTML = chips.join('');

        const byCategory = data.breakdown?.by_category || {};
        const catEntries = Object.entries(byCategory);
        const catContainer = document.getElementById('categoryBreakdown');

        if (!catEntries.length) {
            catContainer.innerHTML = '<p style="font-size: 13px; color: #6c8083; margin: 0;">No verified incidents recorded for this selection.</p>';
        } else {
            const maxCount = Math.max(...catEntries.map(([, c]) => c), 1);
            catContainer.innerHTML = catEntries.map(([name, count]) => {
                const pct = Math.round((count / maxCount) * 100);
                return `
                    <div class="rs-bar-row">
                        <div class="rs-bar-head">
                            <span>${escapeHtml(name)}</span>
                            <span>${count}</span>
                        </div>
                        <div class="rs-bar-track">
                            <div class="rs-bar-fill" style="width: ${pct}%"></div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        const timeMap = data.breakdown?.by_time_of_day || {};
        const labels = [
            ['morning (06:00-11:59)', 'Morning (06:00-11:59)'],
            ['afternoon (12:00-17:59)', 'Afternoon (12:00-17:59)'],
            ['evening (18:00-20:59)', 'Evening (18:00-20:59)'],
            ['late_night (21:00-05:59)', 'Late Night (21:00-05:59)'],
        ];

        document.getElementById('timeBreakdown').innerHTML = labels.map(([key, label]) => `
            <div class="rs-stat-box">
                <div class="label">${escapeHtml(label)}</div>
                <div class="val">${timeMap[key] ?? 0}</div>
            </div>
        `).join('');
    }

    document.getElementById('analyzeBtn').addEventListener('click', () => {
        const area = document.getElementById('areaInput').value.trim();
        if (!area) {
            showError('Please enter an area name or click a point on the map.');
            return;
        }
        runSummary({ area });
    });

    document.getElementById('areaInput').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
            document.getElementById('analyzeBtn').click();
        }
    });

    document.querySelectorAll('.rs-chip').forEach(chip => {
        chip.addEventListener('click', () => {
            const area = chip.getAttribute('data-area');
            document.getElementById('areaInput').value = area;
            runSummary({ area });
        });
    });

    map.on('click', (e) => {
        const radiusKm = parseFloat(document.getElementById('radiusSelect').value) || 2;
        if (selectionCircle) {
            map.removeLayer(selectionCircle);
        }
        selectionCircle = L.circle(e.latlng, {
            radius: radiusKm * 1000,
            color: '#087f83',
            fillColor: '#087f83',
            fillOpacity: 0.15
        }).addTo(map);

        runSummary({
            latitude: parseFloat(e.latlng.lat.toFixed(6)),
            longitude: parseFloat(e.latlng.lng.toFixed(6)),
            radius_km: radiusKm
        });
    });
</script>
@endpush
