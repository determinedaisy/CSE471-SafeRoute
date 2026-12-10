
@extends('layouts.app')

@section('content')

<style>
    .th-page {
        padding: 24px;
        color: #1e293b;
    }

    .th-page h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .th-subtitle {
        color: #64748b;
        margin-bottom: 24px;
    }

    .th-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .th-card, .th-panel {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,.04);
    }

    .th-card span {
        display: block;
        color: #64748b;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .th-card strong {
        font-size: 26px;
        color: #0f766e;
    }

    .th-panel {
        margin-bottom: 24px;
    }

    .th-panel h2 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .th-filters {
        display: flex;
        flex-wrap: wrap;
        align-items: end;
        gap: 12px;
        margin-bottom: 24px;
    }

    .th-field {
        flex: 1;
        min-width: 130px;
    }

    .th-field label {
        display: block;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 6px;
    }

    .th-field input,
    .th-field select {
        width: 100%;
        padding: 10px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: white;
        color: #334155;
    }

    .th-btn {
        background: #0f766e;
        color: white;
        padding: 10px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .th-secondary {
        background: #e2e8f0;
        color: #334155;
    }

    .th-btn:disabled {
        opacity: .45;
        cursor: not-allowed;
    }

    .th-table-wrap {
        overflow-x: auto;
    }

    .th-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .th-table th {
        background: #f8fafc;
        color: #64748b;
        text-align: left;
        padding: 12px;
    }

    .th-table td {
        padding: 16px 12px;
        border-bottom: 1px solid #e2e8f0;
    }

    .th-status {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
    }

    .th-status.completed {
        background: #dcfce7;
        color: #166534;
    }

    .th-delete {
        background: #fee2e2;
        color: #b91c1c;
        padding: 7px 12px;
        border: none;
        border-radius: 7px;
        cursor: pointer;
    }

    .th-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-top: 22px;
    }

    .th-route {
        padding: 15px 0;
        border-bottom: 1px solid #e2e8f0;
    }

    .th-route-title {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-weight: 600;
    }

    .th-route-detail {
        font-size: 13px;
        color: #64748b;
        margin-top: 8px;
    }

    .th-bar {
        height: 7px;
        background: #e2e8f0;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 10px;
    }

    .th-fill {
        background: #0f766e;
        height: 100%;
        border-radius: 8px;
    }

    .th-message {
        display: none;
        padding: 12px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .th-message.error {
        display: block;
        background: #fee2e2;
        color: #991b1b;
    }

    .th-message.success {
        display: block;
        background: #dcfce7;
        color: #166534;
    }

    .th-empty {
        text-align: center;
        color: #64748b;
        padding: 25px;
    }

    @media(max-width: 900px) {
        .th-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media(max-width: 550px) {
        .th-stats {
            grid-template-columns: 1fr;
        }

        .th-page {
            padding: 12px;
        }
    }
</style>

<div class="th-page">

    <h1>Trip History &amp; Statistics</h1>

    <p class="th-subtitle">
        Review your journeys and discover your travel patterns.
    </p>

    <div id="thMessage" class="th-message" role="alert"></div>

    <!-- STATISTICS CARDS -->

    <div class="th-stats">

        <div class="th-card">
            <span>Total Trips</span>
            <strong id="totalTrips">--</strong>
        </div>

        <div class="th-card">
            <span>Completed Trips</span>
            <strong id="completedTrips">--</strong>
        </div>

        <div class="th-card">
            <span>Total Route Distance</span>
            <strong id="totalDistance">--</strong>
        </div>

        <div class="th-card">
            <span>Average Trip Distance</span>
            <strong id="averageDistance">--</strong>
        </div>

        <div class="th-card">
            <span>Total Estimated Duration</span>
            <strong id="totalDuration">--</strong>
        </div>

        <div class="th-card">
            <span>Average Estimated Duration</span>
            <strong id="averageDuration">--</strong>
        </div>

    </div>

    <!-- TRIP HISTORY -->

    <div class="th-panel">

        <h2>Trip History</h2>

        <form id="tripFilters" class="th-filters">

            <div class="th-field">
                <label>Status</label>

                <select id="statusFilter">
                    <option value="">All statuses</option>
                    <option value="completed">Completed</option>
                    <option value="active">Active</option>
                </select>
            </div>

            <div class="th-field">
                <label>Travel Mode</label>

                <select id="modeFilter">
                    <option value="">All modes</option>
                    <option value="DRIVE">Driving</option>
                    <option value="WALK">Walking</option>
                    <option value="BICYCLE">Cycling</option>
                    <option value="TRANSIT">Transit</option>
                    <option value="TWO_WHEELER">Two-wheeler</option>
                </select>
            </div>

            <div class="th-field">
                <label>From Date</label>
                <input type="date" id="fromDate">
            </div>

            <div class="th-field">
                <label>To Date</label>
                <input type="date" id="toDate">
            </div>

            <button type="submit" class="th-btn">
                Apply Filters
            </button>

            <button type="button"
                    id="resetFilters"
                    class="th-btn th-secondary">
                Reset
            </button>

        </form>

        <div class="th-table-wrap">

            <table class="th-table">

                <thead>
                    <tr>
                        <th>Route</th>
                        <th>Date</th>
                        <th>Mode</th>
                        <th>Distance</th>
                        <th>Est. Time</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody id="tripTable">
                    <tr>
                        <td colspan="7" class="th-empty">
                            Loading trips...
                        </td>
                    </tr>
                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->

        <div class="th-pagination">

            <button type="button"
                    id="prevPage"
                    class="th-btn th-secondary"
                    disabled>
                Previous
            </button>

            <span id="pageInfo">Page 1 of 1</span>

            <button type="button"
                    id="nextPage"
                    class="th-btn th-secondary"
                    disabled>
                Next
            </button>

        </div>

    </div>

    <!-- FREQUENT ROUTES -->

    <div class="th-panel">

        <h2>Frequent Routes</h2>

        <div id="frequentRoutes">
            <p class="th-empty">Loading routes...</p>
        </div>

    </div>

</div>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const token = {!! json_encode(session('api_token')) !!};

    let currentPage = 1;
    let lastPage = 1;

    const byId = id => document.getElementById(id);

    function showMessage(message, type = 'error') {
        const box = byId('thMessage');
        box.textContent = message;
        box.className = 'th-message ' + type;
    }

    function clearMessage() {
        byId('thMessage').textContent = '';
        byId('thMessage').className = 'th-message';
    }

    async function apiRequest(url, method = 'GET') {

        if (!token) {
            throw new Error('Please log out and log in again.');
        }

        const response = await fetch(url, {
            method: method,
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + token
            }
        });

        const data = await response.json().catch(() => ({}));

        if (!response.ok) {

            if (response.status === 401) {
                throw new Error(
                    'Session expired. Please log in again.'
                );
            }

            throw new Error(
                data.message || 'Request failed: ' + response.status
            );
        }

        return data;
    }

    function element(tag, text = '', className = '') {

        const el = document.createElement(tag);

        el.textContent = text ?? '';
        el.className = className;

        return el;
    }

    function formatNumber(value) {

        return Number(value ?? 0).toLocaleString('en-US', {
            maximumFractionDigits: 2
        });
    }

    function formatDate(value) {

        if (!value) return '--';

        const date = new Date(value);

        return Number.isNaN(date.getTime())
            ? '--'
            : date.toLocaleDateString('en-GB');
    }

    function tableMessage(message) {

        const tbody = byId('tripTable');

        tbody.replaceChildren();

        const row = document.createElement('tr');
        const cell = element('td', message, 'th-empty');

        cell.colSpan = 7;

        row.appendChild(cell);
        tbody.appendChild(row);
    }

    // API 7: LOAD STATISTICS

    async function loadStatistics() {

        const data = await apiRequest(
            '/api/trips/statistics'
        );

        const s = data.statistics;

        byId('totalTrips').textContent =
            s.total_trips;

        byId('completedTrips').textContent =
            s.completed_trips;

        byId('totalDistance').textContent =
            formatNumber(s.total_distance_km) + ' km';

        byId('averageDistance').textContent =
            formatNumber(s.average_distance_km) + ' km';

        byId('totalDuration').textContent =
            formatNumber(s.total_estimated_duration_minutes) + ' min';

        byId('averageDuration').textContent =
            formatNumber(s.average_estimated_duration_minutes) + ' min';
    }

    // API 6: LOAD TRIP HISTORY

    async function loadTrips() {

        tableMessage('Loading trips...');

        const params = new URLSearchParams({
            page: currentPage,
            per_page: 10
        });

        const status = byId('statusFilter').value;
        const mode = byId('modeFilter').value;
        const fromDate = byId('fromDate').value;
        const toDate = byId('toDate').value;

        if (status) params.set('status', status);
        if (mode) params.set('travel_mode', mode);
        if (fromDate) params.set('from_date', fromDate);
        if (toDate) params.set('to_date', toDate);

        const data = await apiRequest(
            '/api/trips/history?' + params.toString()
        );

        const pagination = data.trips;

        // Supports both paginated and non-paginated responses.

        const trips = Array.isArray(pagination)
            ? pagination
            : pagination.data;

        currentPage = pagination.current_page || 1;
        lastPage = pagination.last_page || 1;

        const tbody = byId('tripTable');

        tbody.replaceChildren();

        if (trips.length === 0) {
            tableMessage('No trips found.');
        }

        trips.forEach(trip => {

            const row = document.createElement('tr');

            row.appendChild(element(
                'td',
                trip.start_location + ' → ' + trip.destination
            ));

            row.appendChild(element(
                'td',
                formatDate(trip.started_at)
            ));

            row.appendChild(element(
                'td',
                trip.travel_mode || '--'
            ));

            row.appendChild(element(
                'td',
                trip.distance_km == null
                    ? '--'
                    : formatNumber(trip.distance_km) + ' km'
            ));

            row.appendChild(element(
                'td',
                trip.estimated_duration_minutes == null
                    ? '--'
                    : formatNumber(trip.estimated_duration_minutes) + ' min'
            ));

            const statusCell = document.createElement('td');

            statusCell.appendChild(element(
                'span',
                trip.status,
                'th-status' +
                (trip.status === 'completed' ? ' completed' : '')
            ));

            row.appendChild(statusCell);

            const actionCell = document.createElement('td');

            if (trip.status === 'completed') {

                const button = element(
                    'button',
                    'Delete',
                    'th-delete'
                );

                button.type = 'button';

                button.addEventListener('click', () => {
                    deleteTrip(trip.id, button);
                });

                actionCell.appendChild(button);

            } else {
                actionCell.textContent = '--';
            }

            row.appendChild(actionCell);
            tbody.appendChild(row);
        });

        byId('pageInfo').textContent =
            `Page ${currentPage} of ${lastPage}`;

        byId('prevPage').disabled = currentPage <= 1;
        byId('nextPage').disabled = currentPage >= lastPage;
    }

    // API 8: LOAD FREQUENT ROUTES

    async function loadFrequentRoutes() {

        const data = await apiRequest(
            '/api/trips/frequent-routes'
        );

        const container = byId('frequentRoutes');

        container.replaceChildren();

        if (data.frequent_routes.length === 0) {

            container.appendChild(element(
                'p',
                'No completed routes yet.',
                'th-empty'
            ));

            return;
        }

        const maximum = Math.max(
            ...data.frequent_routes.map(
                route => Number(route.trip_count)
            )
        );

        data.frequent_routes.forEach(route => {

            const item = element('div', '', 'th-route');

            const title = element('div', '', 'th-route-title');

            title.appendChild(element(
                'span',
                route.start_location + ' → ' + route.destination
            ));

            title.appendChild(element(
                'span',
                route.trip_count + ' trips'
            ));

            item.appendChild(title);

            const distance = route.average_distance_km == null
                ? '--'
                : formatNumber(route.average_distance_km) + ' km';

            const duration = route.average_duration_minutes == null
                ? '--'
                : formatNumber(route.average_duration_minutes) + ' min';

            item.appendChild(element(
                'div',
                'Avg. distance: ' + distance +
                ' | Avg. estimated time: ' + duration,
                'th-route-detail'
            ));

            const bar = element('div', '', 'th-bar');
            const fill = element('div', '', 'th-fill');

            fill.style.width =
                (Number(route.trip_count) / maximum * 100) + '%';

            bar.appendChild(fill);
            item.appendChild(bar);
            container.appendChild(item);
        });
    }

    async function refreshTrips() {

        try {

            await loadTrips();

        } catch (error) {

            tableMessage('Unable to load trips.');
            showMessage(error.message);
        }
    }

    async function loadAll() {

        try {

            await Promise.all([
                loadStatistics(),
                refreshTrips(),
                loadFrequentRoutes()
            ]);

        } catch (error) {

            showMessage(error.message);
        }
    }

    // API 9: DELETE TRIP

    async function deleteTrip(id, button) {

        if (!confirm('Permanently delete this trip?')) {
            return;
        }

        clearMessage();

        button.disabled = true;

        try {

            const data = await apiRequest(
                '/api/trips/' + id,
                'DELETE'
            );

            showMessage(data.message, 'success');

            currentPage = 1;

            await loadAll();

        } catch (error) {

            showMessage(error.message);

        } finally {

            button.disabled = false;
        }
    }

    // FILTER EVENTS

    byId('tripFilters').addEventListener('submit', event => {

        event.preventDefault();

        clearMessage();

        currentPage = 1;

        refreshTrips();
    });

    byId('resetFilters').addEventListener('click', () => {

        byId('tripFilters').reset();

        clearMessage();

        currentPage = 1;

        refreshTrips();
    });

    // PAGINATION EVENTS

    byId('prevPage').addEventListener('click', () => {

        if (currentPage > 1) {

            currentPage--;

            refreshTrips();
        }
    });

    byId('nextPage').addEventListener('click', () => {

        if (currentPage < lastPage) {

            currentPage++;

            refreshTrips();
        }
    });

    // INITIAL PAGE LOAD

    loadAll();

});

</script>

@endsection
