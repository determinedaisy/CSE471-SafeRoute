@extends('layouts.app')

@section('title', 'Alert Log & Analytics | SafeRoute')

@push('styles')
<style>
    .alert-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 28px 30px 50px;
        color: #263b40;
    }

    .alert-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .alert-header h1 {
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 7px;
        color: #173f43;
    }

    .alert-header p {
        margin: 0;
        color: #718187;
        font-size: 14px;
    }

    .refresh-btn {
        border: 0;
        border-radius: 9px;
        background: #087f83;
        color: white;
        padding: 11px 17px;
        font-weight: 650;
        cursor: pointer;
        transition: .2s;
    }

    .refresh-btn:hover {
        background: #06696d;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 17px;
        margin-bottom: 23px;
    }

    .stat-card {
        background: white;
        border: 1px solid #e6eeee;
        border-radius: 13px;
        padding: 20px;
        box-shadow: 0 3px 12px rgba(20, 65, 68, .035);
    }

    .stat-label {
        color: #718187;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 13px;
    }

    .stat-value {
        color: #087f83;
        font-size: 29px;
        font-weight: 750;
    }

    .stat-note {
        color: #96a3a6;
        font-size: 12px;
        margin-top: 7px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1.15fr .85fr;
        gap: 20px;
        margin-bottom: 23px;
    }

    .panel {
        background: white;
        border: 1px solid #e6eeee;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(20, 65, 68, .035);
        min-width: 0;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .panel-heading h2 {
        color: #173f43;
        font-size: 17px;
        font-weight: 750;
        margin: 0;
    }

    .panel-heading span {
        font-size: 12px;
        color: #8a999d;
    }

    .timeline-chart {
        height: 230px;
        display: flex;
        align-items: end;
        gap: 13px;
        padding: 15px 5px 0;
        border-bottom: 1px solid #e9eeee;
        overflow-x: auto;
    }

    .chart-column {
        flex: 1;
        min-width: 34px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: end;
        align-items: center;
        gap: 8px;
    }

    .chart-count {
        color: #527176;
        font-size: 11px;
        font-weight: 700;
    }

    .chart-bar {
        width: min(34px, 75%);
        min-height: 4px;
        background: linear-gradient(180deg, #13a6a1, #087f83);
        border-radius: 7px 7px 2px 2px;
        transition: height .3s ease;
    }

    .chart-date {
        color: #829195;
        font-size: 10px;
        white-space: nowrap;
        padding-bottom: 10px;
    }

    .chart-empty {
        width: 100%;
        align-self: center;
        text-align: center;
        color: #8a999d;
        font-size: 13px;
    }

    .response-box {
        text-align: center;
        padding: 25px 10px;
    }

    .response-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        background: #e5f5f3;
        color: #087f83;
        display: grid;
        place-items: center;
        font-size: 25px;
        margin: 0 auto 17px;
    }

    .response-value {
        font-size: 34px;
        font-weight: 800;
        color: #087f83;
        margin-bottom: 7px;
    }

    .response-description {
        color: #829195;
        font-size: 13px;
        line-height: 1.6;
    }

    .history-panel {
        padding: 22px;
    }

    .history-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1100px;
    }

    .history-table th {
        text-align: left;
        padding: 13px 12px;
        background: #f4f8f8;
        color: #718187;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .5px;
        font-weight: 700;
    }

    .history-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf1f1;
        color: #40575b;
        font-size: 13px;
        vertical-align: top;
    }

    .history-table tbody tr:hover {
        background: #f9fbfb;
    }

    .type-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #e5f5f3;
        color: #087f83;
        white-space: nowrap;
    }

    .type-badge.missed {
        background: #fff3df;
        color: #a66a13;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        background: #f0f3f4;
        color: #66777b;
        white-space: nowrap;
    }

    .status-badge.failed {
        background: #fdeaea;
        color: #b43e3e;
    }

    .contact-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
        min-width: 160px;
    }

    .contact-item {
        color: #40575b;
        font-size: 12px;
    }

    .contact-item small {
        display: block;
        color: #91a0a3;
        margin-top: 3px;
    }

    .muted {
        color: #9aa6a9;
    }

    .empty-state,
    .loading-state,
    .error-state {
        padding: 35px 15px;
        text-align: center;
        color: #829195;
        font-size: 14px;
    }

    .error-state {
        color: #b43e3e;
    }

    .privacy-note {
        margin-top: 18px;
        color: #829195;
        font-size: 12px;
    }

    @media (max-width: 1000px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .content-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .alert-page {
            padding: 22px 15px 35px;
        }

        .alert-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .alert-header h1 {
            font-size: 23px;
        }

        .stats-grid {
            gap: 10px;
        }

        .stat-card {
            padding: 15px;
        }

        .stat-value {
            font-size: 24px;
        }

        .panel {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="alert-page">

    <div class="alert-header">
        <div>
            <h1>Alert Log & Analytics</h1>
            <p>Review SOS alerts across SafeRoute users and trusted contact responses.</p>
        </div>

        <button class="refresh-btn" id="refreshBtn" type="button">
            ↻ Refresh Data
        </button>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-label">Total Alerts</div>
            <div class="stat-value" id="totalAlerts">—</div>
            <div class="stat-note">All recorded alerts</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">SOS Alerts</div>
            <div class="stat-value" id="sosAlerts">—</div>
            <div class="stat-note">Emergency alerts recorded</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Missed Check-ins</div>
            <div class="stat-value" id="missedCheckins">—</div>
            <div class="stat-note">Recorded missed check-ins</div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Average Response</div>
            <div class="stat-value" id="averageResponse">—</div>
            <div class="stat-note">Based on acknowledged notifications</div>
        </div>

    </div>

    <div class="content-grid">

        <div class="panel">
            <div class="panel-heading">
                <h2>Alert Activity</h2>
                <span>Alerts by date</span>
            </div>

            <div class="timeline-chart" id="timelineChart">
                <div class="chart-empty">Loading timeline...</div>
            </div>
        </div>

        <div class="panel">
            <div class="panel-heading">
                <h2>Contact Response Time</h2>
            </div>

            <div class="response-box">
                <div class="response-icon">◷</div>
                <div class="response-value" id="responseDetail">—</div>
                <div class="response-description">
                    Average time between an SOS alert being triggered
                    and a contact acknowledging it.
                </div>
            </div>
        </div>

    </div>

    <div class="panel history-panel">

        <div class="panel-heading">
            <h2>Alert History</h2>
            <span id="historyCount">Loading...</span>
        </div>

        <div class="history-table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Alert Type</th>
                        <th>Date & Time</th>
                        <th>Commuter</th>
                        <th>Location</th>
                        <th>Notified Contacts</th>
                        <th>Notification Status</th>
                        <th>Handoff Time</th>
                        <th>Contact Acknowledgement</th>
                    </tr>
                </thead>

                <tbody id="historyBody">
                    <tr>
                        <td colspan="8" class="loading-state">
                            Loading alert history...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="privacy-note">
            This administrative page displays alert records across SafeRoute users.
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const BASE = @json(url('/alert-log'));

    const totalAlertsEl = document.getElementById('totalAlerts');
    const sosAlertsEl = document.getElementById('sosAlerts');
    const missedCheckinsEl = document.getElementById('missedCheckins');
    const averageResponseEl = document.getElementById('averageResponse');
    const responseDetailEl = document.getElementById('responseDetail');
    const timelineChart = document.getElementById('timelineChart');
    const historyBody = document.getElementById('historyBody');
    const historyCount = document.getElementById('historyCount');
    const refreshBtn = document.getElementById('refreshBtn');

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    async function fetchJson(url) {
        const response = await fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin'
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {
            throw new Error(data.message || 'Unable to retrieve alert data.');
        }

        return data;
    }

    function formatResponseTime(seconds) {
        if (seconds === null || seconds === undefined) {
            return 'N/A';
        }

        const total = Math.round(Number(seconds));

        if (!Number.isFinite(total) || total < 0) {
            return 'N/A';
        }

        if (total < 60) {
            return total + ' sec';
        }

        if (total < 3600) {
            const minutes = Math.floor(total / 60);
            const remainingSeconds = total % 60;

            return minutes + ' min' +
                (remainingSeconds ? ' ' + remainingSeconds + ' sec' : '');
        }

        const hours = Math.floor(total / 3600);
        const minutes = Math.floor((total % 3600) / 60);

        return hours + ' hr' + (minutes ? ' ' + minutes + ' min' : '');
    }

    function formatDate(value) {
        if (!value) return '—';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '—';

        return date.toLocaleString(undefined, {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function renderAnalytics(analytics) {
        totalAlertsEl.textContent = analytics.total_alerts ?? 0;
        sosAlertsEl.textContent = analytics.sos_alerts ?? 0;
        missedCheckinsEl.textContent = analytics.missed_checkins ?? 0;

        const response = analytics.average_response_time_seconds;

        averageResponseEl.textContent = formatResponseTime(response);
        responseDetailEl.textContent = formatResponseTime(response);
    }

    function renderTimeline(timeline) {
        if (!timeline || timeline.length === 0) {
            timelineChart.innerHTML =
                '<div class="chart-empty">No alert activity recorded yet.</div>';
            return;
        }

        const maxValue = Math.max(
            ...timeline.map(item => Number(item.total_alerts) || 0),
            1
        );

        timelineChart.innerHTML = timeline.map(item => {
            const count = Number(item.total_alerts) || 0;
            const height = Math.max((count / maxValue) * 145, 5);

            const date = new Date(item.alert_date + 'T00:00:00');

            const label = Number.isNaN(date.getTime())
                ? item.alert_date
                : date.toLocaleDateString(undefined, {
                    month: 'short',
                    day: 'numeric'
                });

            return `
                <div class="chart-column">
                    <div class="chart-count">${count}</div>
                    <div class="chart-bar" style="height:${height}px"
                         title="${escapeHtml(label)}: ${count} alerts"></div>
                    <div class="chart-date">${escapeHtml(label)}</div>
                </div>
            `;
        }).join('');
    }

    function renderContacts(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">No contacts recorded</span>';
        }

        return `
            <div class="contact-list">
                ${notifications.map(notification => {
                    const contact = notification.trusted_contact;

                    if (contact) {
                        return `
                            <div class="contact-item">
                                <strong>${escapeHtml(contact.name || 'Unknown contact')}</strong>
                                <small>${escapeHtml(contact.phone || '')}</small>
                            </div>
                        `;
                    }

                    return `
                        <div class="contact-item">
                            <strong>${escapeHtml(notification.recipient || 'Recipient not confirmed')}</strong>
                            <small>${escapeHtml(notification.type || '')}</small>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }

    // Notification status is independent of contact acknowledgement.
    function renderNotificationStatus(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">No notifications</span>';
        }

        return notifications.map(notification => {
            const status = String(notification.status || 'unknown').toLowerCase();

            const cssClass = status === 'failed'
                ? 'failed'
                : '';

            const label = status.charAt(0).toUpperCase() + status.slice(1);

            return `
                <div style="margin-bottom:6px">
                    <span class="status-badge ${cssClass}">
                        ${escapeHtml(label)}
                    </span>
                </div>
            `;
        }).join('');
    }

    // Shows the actual contact response and its timestamp.
    function renderAcknowledgements(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">—</span>';
        }

        return notifications.map(notification => {
            const response = notification.acknowledgement_response;

            const responseLabels = {
                received: 'Received',
                responding: 'Responding',
                unable_to_help: 'Unable to help'
            };

            const responseLabel = response
                ? responseLabels[response] || response
                : 'Not acknowledged';

            return `
                <div style="margin-bottom:10px">
                    <strong>${escapeHtml(responseLabel)}</strong>

                    ${notification.acknowledged_at
                        ? `<small style="display:block;color:#829195;margin-top:3px">
                            ${escapeHtml(formatDate(notification.acknowledged_at))}
                           </small>`
                        : ''}
                </div>
            `;
        }).join('');
    }

    // Shows handoff information separately.
    function renderHandoff(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">—</span>';
        }

        return notifications.map(notification => {
            return `
                <div style="margin-bottom:10px">
                    ${notification.handed_off_at
                        ? escapeHtml(formatDate(notification.handed_off_at))
                        : '<span class="muted">Not recorded</span>'}
                </div>
            `;
        }).join('');
    }

    function renderHistory(alerts) {
        historyCount.textContent = alerts.length + ' records';

        if (!alerts || alerts.length === 0) {
            historyBody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-state">
                        No alerts have been recorded yet.
                    </td>
                </tr>
            `;
            return;
        }

        historyBody.innerHTML = alerts.map(alert => {
            const isMissed = alert.alert_type === 'missed_checkin';

            const typeLabel = isMissed
                ? 'Missed Check-in'
                : String(alert.alert_type || 'Alert')
                    .replaceAll('_', ' ')
                    .toUpperCase();

           const lat = Number(alert.latitude);
const lng = Number(alert.longitude);

const hasLocation =
    alert.latitude != null &&
    alert.longitude != null &&
    Number.isFinite(lat) &&
    Number.isFinite(lng) &&
    Math.abs(lat) <= 90 &&
    Math.abs(lng) <= 180;

const location = hasLocation
    ? `<a href="https://www.google.com/maps?q=${lat},${lng}"
          target="_blank"
          rel="noopener noreferrer"
          style="color:#087f83;font-weight:600">
          View Location ↗
       </a>
       <small style="display:block;color:#829195;margin-top:5px">
           ${lat.toFixed(5)}, ${lng.toFixed(5)}
       </small>`
    : '<span class="muted">Location not shared</span>';

            const commuter = alert.user
                ? (alert.user.name || alert.user.email || 'Unknown user')
                : 'Unknown user';

            const notifications = alert.notifications || [];

            return `
                <tr>
                    <td>
                        <span class="type-badge ${isMissed ? 'missed' : ''}">
                            ${escapeHtml(typeLabel)}
                        </span>
                    </td>

                    <td>${escapeHtml(formatDate(alert.triggered_at))}</td>

                    <td>${escapeHtml(commuter)}</td>

                   <td>${location}</td>

                    <td>${renderContacts(notifications)}</td>

                    <td>${renderNotificationStatus(notifications)}</td>

                    <td>${renderHandoff(notifications)}</td>

                    <td>${renderAcknowledgements(notifications)}</td>
                </tr>
            `;
        }).join('');
    }

    async function loadDashboard() {
        refreshBtn.disabled = true;
        refreshBtn.textContent = 'Refreshing...';

        historyBody.innerHTML = `
            <tr>
                <td colspan="8" class="loading-state">
                    Loading alert history...
                </td>
            </tr>
        `;

        try {
            const [historyData, analyticsData, timelineData] = await Promise.all([
                fetchJson(BASE + '/data'),
                fetchJson(BASE + '/analytics'),
                fetchJson(BASE + '/timeline')
            ]);

            renderAnalytics(analyticsData.analytics || {});
            renderTimeline(timelineData.timeline || []);
            renderHistory(historyData.alerts || []);

        } catch (error) {
            console.error('Alert dashboard error:', error);

            historyBody.innerHTML = `
                <tr>
                    <td colspan="8" class="error-state">
                        ${escapeHtml(error.message)}
                    </td>
                </tr>
            `;

            timelineChart.innerHTML =
                '<div class="chart-empty">Unable to load timeline.</div>';

            totalAlertsEl.textContent = '—';
            sosAlertsEl.textContent = '—';
            missedCheckinsEl.textContent = '—';
            averageResponseEl.textContent = '—';
            responseDetailEl.textContent = '—';
            historyCount.textContent = 'Unable to load';
        } finally {
            refreshBtn.disabled = false;
            refreshBtn.textContent = '↻ Refresh Data';
        }
    }

    refreshBtn.addEventListener('click', loadDashboard);

    loadDashboard();
});
</script>
@endpush