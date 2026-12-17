@extends('layouts.app')

@section('title', 'My Alert History | SafeRoute')

@push('styles')
<style>
    .my-alerts-page {
        max-width: 1250px;
        margin: 0 auto;
        padding: 28px 30px 50px;
        color: #263b40;
    }

    .alerts-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .alerts-header h1 {
        font-size: 27px;
        font-weight: 750;
        margin: 0 0 7px;
        color: #173f43;
    }

    .alerts-header p {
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
    }

    .refresh-btn:hover {
        background: #06696d;
    }

    .summary-card {
        background: white;
        border: 1px solid #e6eeee;
        border-radius: 13px;
        padding: 22px;
        margin-bottom: 23px;
        box-shadow: 0 3px 12px rgba(20, 65, 68, .035);
    }

    .summary-label {
        color: #718187;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .summary-value {
        color: #087f83;
        font-size: 30px;
        font-weight: 750;
    }

    .history-panel {
        background: white;
        border: 1px solid #e6eeee;
        border-radius: 13px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(20, 65, 68, .035);
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .panel-heading h2 {
        margin: 0;
        font-size: 19px;
        font-weight: 700;
        color: #173f43;
    }

    .record-count {
        color: #718187;
        font-size: 13px;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .history-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .history-table th {
        background: #f1f7f7;
        color: #53696d;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .history-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf1f1;
        vertical-align: top;
        font-size: 13px;
        color: #40565a;
    }

    .history-table tr:last-child td {
        border-bottom: none;
    }

    .type-badge,
    .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .type-sos {
        background: #fff0ef;
        color: #c44d43;
    }

    .type-missed {
        background: #fff6e5;
        color: #a66c13;
    }

    .type-other {
        background: #edf4f4;
        color: #557174;
    }

    .status-pending {
        background: #fff6e5;
        color: #a66c13;
    }

    .status-sent,
    .status-success {
        background: #e8f6ef;
        color: #278253;
    }

    .status-failed {
        background: #fff0ef;
        color: #c44d43;
    }

    .status-neutral {
        background: #edf1f2;
        color: #607176;
    }

    .contact-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
        min-width: 150px;
    }

    .contact-item {
        padding-bottom: 10px;
        border-bottom: 1px solid #edf1f1;
    }

    .contact-item:last-child {
        padding-bottom: 0;
        border-bottom: none;
    }

    .contact-item strong {
        display: block;
        color: #29494d;
        font-size: 13px;
    }

    .contact-item small {
        display: block;
        color: #849397;
        margin-top: 3px;
    }

    .contact-response {
        margin-bottom: 12px;
    }

    .contact-response:last-child {
        margin-bottom: 0;
    }

    .response-label {
        display: block;
        font-weight: 700;
        color: #29494d;
        margin-bottom: 4px;
    }

    .response-time {
        display: block;
        font-size: 11px;
        color: #849397;
        margin-top: 4px;
    }

    .muted {
        color: #98a5a8;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
        color: #718187;
    }

    .empty-state h3 {
        color: #29494d;
        margin-bottom: 8px;
    }

    .loading-state,
    .error-state {
        text-align: center;
        padding: 35px 15px;
        color: #718187;
    }

    .error-state {
        color: #bd4c43;
    }

    @media (max-width: 700px) {
        .my-alerts-page {
            padding: 20px 14px 35px;
        }

        .alerts-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .history-panel {
            padding: 15px;
        }

        .panel-heading {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="my-alerts-page">

    <div class="alerts-header">
        <div>
            <h1>My Alert History</h1>
            <p>Review your SOS alerts and trusted contact responses.</p>
        </div>

        <button type="button" class="refresh-btn" id="refreshAlerts">
            ↻ Refresh History
        </button>
    </div>

    <div class="summary-card">
        <div class="summary-label">Your Recorded Alerts</div>
        <div class="summary-value" id="totalAlerts">—</div>
    </div>

    <div class="history-panel">

        <div class="panel-heading">
            <h2>Alert History</h2>
            <span class="record-count" id="recordCount">Loading...</span>
        </div>

        <div class="table-wrap">
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Alert Type</th>
                        <th>Date & Time</th>
                        <th>Alert Status</th>
                        <th>Notified Contacts</th>
                        <th>Notification Status</th>
                        <th>Contact Acknowledgement</th>
                    </tr>
                </thead>

                <tbody id="historyBody">
                    <tr>
                        <td colspan="6" class="loading-state">
                            Loading your alert history...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const historyBody = document.getElementById('historyBody');
    const totalAlerts = document.getElementById('totalAlerts');
    const recordCount = document.getElementById('recordCount');
    const refreshButton = document.getElementById('refreshAlerts');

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

    function formatDate(value) {
        if (!value) return '—';

        const date = new Date(value);

        if (isNaN(date.getTime())) return '—';

        return date.toLocaleString();
    }

    function statusClass(status) {
        switch ((status || '').toLowerCase()) {
            case 'pending':
                return 'status-pending';

            case 'sent':
            case 'delivered':
                return 'status-sent';

            case 'failed':
                return 'status-failed';

            case 'acknowledged':
                return 'status-success';

            default:
                return 'status-neutral';
        }
    }

    function renderContacts(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">No contacts recorded</span>';
        }

        return `
            <div class="contact-list">
                ${notifications.map(notification => {
                    const contact = notification.trusted_contact;

                    const name = contact?.name ||
                        notification.recipient ||
                        'Unknown contact';

                    const phone = contact?.phone || '';

                    return `
                        <div class="contact-item">
                            <strong>${escapeHtml(name)}</strong>
                            <small>${escapeHtml(phone)}</small>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }

    function renderNotificationStatus(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">No notifications</span>';
        }

        return `
            <div class="contact-list">
                ${notifications.map(notification => {
                    const status = notification.status || 'unknown';

                    return `
                        <div class="contact-item">
                            <span class="status-badge ${statusClass(status)}">
                                ${escapeHtml(status.replaceAll('_', ' '))}
                            </span>
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }

function responseLabel(response) {
    const labels = {
        tracking: "I'm tracking you",
        on_my_way: "I'm on my way",
        unable_to_help: 'Unable to help',
        received: 'Received',
        responding: 'Responding'
    };

    return labels[response] || 'Not acknowledged';
}

    function renderAcknowledgements(notifications) {
        if (!notifications || notifications.length === 0) {
            return '<span class="muted">—</span>';
        }

        return `
            <div class="contact-list">
                ${notifications.map(notification => {
                    const response = notification.acknowledgement_response;
                    const acknowledgedAt = notification.acknowledged_at;

                    return `
                        <div class="contact-item">
                            <span class="response-label">
                                ${escapeHtml(responseLabel(response))}
                            </span>

                            ${
                                acknowledgedAt
                                ? `<small class="response-time">
                                    ${escapeHtml(formatDate(acknowledgedAt))}
                                   </small>`
                                : '<small class="response-time">No response received</small>'
                            }
                        </div>
                    `;
                }).join('')}
            </div>
        `;
    }

    function renderHistory(alerts) {
        totalAlerts.textContent = alerts.length;
        recordCount.textContent = `${alerts.length} record${alerts.length === 1 ? '' : 's'}`;

        if (!alerts.length) {
            historyBody.innerHTML = `
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <h3>No alerts recorded yet</h3>
                            <p>Your SOS alert history will appear here.</p>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        historyBody.innerHTML = alerts.map(alert => {

            const notifications = alert.notifications || [];

            const type = alert.alert_type || 'other';

            let typeLabel = type.replaceAll('_', ' ');
            typeLabel = typeLabel.replace(/\b\w/g, char => char.toUpperCase());

            let typeClass = 'type-other';

            if (type === 'sos') {
                typeClass = 'type-sos';
            } else if (type === 'missed_checkin') {
                typeClass = 'type-missed';
            }

            const alertStatus = alert.status || 'unknown';

            return `
                <tr>
                    <td>
                        <span class="type-badge ${typeClass}">
                            ${escapeHtml(typeLabel)}
                        </span>
                    </td>

                    <td>${escapeHtml(formatDate(alert.triggered_at))}</td>

                    <td>
                        <span class="status-badge ${statusClass(alertStatus)}">
                            ${escapeHtml(alertStatus.replaceAll('_', ' '))}
                        </span>
                    </td>

                    <td>${renderContacts(notifications)}</td>

                    <td>${renderNotificationStatus(notifications)}</td>

                    <td>${renderAcknowledgements(notifications)}</td>
                </tr>
            `;
        }).join('');
    }

    async function loadAlerts() {
        historyBody.innerHTML = `
            <tr>
                <td colspan="6" class="loading-state">
                    Loading your alert history...
                </td>
            </tr>
        `;

        try {
            const response = await fetch(
                @json(route('my-alerts.data')),
                {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) {
                throw new Error('Unable to retrieve your alert history.');
            }

            const data = await response.json();

            renderHistory(data.alerts || []);

        } catch (error) {
            console.error('Alert history error:', error);

            totalAlerts.textContent = '—';
            recordCount.textContent = 'Unable to load';

            historyBody.innerHTML = `
                <tr>
                    <td colspan="6" class="error-state">
                        ${escapeHtml(error.message)}
                        <br>
                        Please refresh the page and try again.
                    </td>
                </tr>
            `;
        }
    }

    refreshButton.addEventListener('click', loadAlerts);

    loadAlerts();
});
</script>
@endpush
