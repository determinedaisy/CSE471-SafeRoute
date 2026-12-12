
@extends('layouts.app')

@section('content')

<style>
    .trip-statistics {
        padding: 32px;
        color: #202939;
    }

    .trip-statistics h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .trip-statistics .page-description {
        color: #64748b;
        margin-bottom: 28px;
    }

    .trip-statistics .overview-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
    }

    .overview-header h3 {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
    }

    .overview-header select {
        padding: 10px 16px;
        border: 1px solid #dbe2e9;
        border-radius: 8px;
        background: white;
        color: #344054;
        cursor: pointer;
    }

    .trip-statistics .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .trip-statistics .stat-card,
    .trip-statistics .chart-card {
        background: #ffffff;
        border: 1px solid #dfe5ec;
        border-radius: 14px;
        padding: 22px;
        min-width: 0;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.04);
    }

    .stat-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .stat-card-header span {
        color: #64748b;
        font-size: 15px;
    }

    .stat-card-header svg {
        width: 21px;
        height: 21px;
        color: #3c756e;
        flex-shrink: 0;
    }

    .trip-statistics .stat-card h2 {
        color: #3c756e;
        font-size: 28px;
        font-weight: 700;
        margin-top: 14px;
        margin-bottom: 0;
    }

    .trip-statistics .charts-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }

    .trip-statistics .chart-card h3 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .trip-statistics .chart-card p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .trip-statistics .chart-container {
        position: relative;
        height: 280px;
    }

    #statisticsError {
        color: #b42318;
        background: #fef3f2;
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 16px;
    }

    #statisticsError[hidden] {
        display: none;
    }

    #statisticsLoading {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 16px;
    }

    @media (max-width: 1000px) {
        .trip-statistics .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .trip-statistics .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .trip-statistics .stats-grid {
            grid-template-columns: 1fr;
        }

        .trip-statistics {
            padding: 16px;
        }

        .overview-header {
            flex-wrap: wrap;
        }
    }
</style>

<div class="trip-statistics">

    <h1>User Trip Statistics</h1>

    <p class="page-description">
        Monitor platform-wide trip activities
        and travel patterns.
    </p>

    <div class="overview-header">

        <h3>Platform Overview</h3>

        <select id="daysFilter" aria-label="Statistics period">
            <option value="7">Last 7 days</option>
            <option value="30" selected>Last 30 days</option>
            <option value="90">Last 90 days</option>
            <option value="365">Last 365 days</option>
        </select>

    </div>

    <div id="statisticsError" role="alert" hidden></div>

    <div id="statisticsLoading" role="status" hidden>
        Loading trip statistics...
    </div>

    <div class="stats-grid">

        <!-- Total Trips -->
        <div class="stat-card">
            <div class="stat-card-header">
                <span>Total Trips</span>
                <i data-lucide="route"></i>
            </div>
            <h2 id="totalTrips">—</h2>
        </div>

        <!-- Completed Trips -->
        <div class="stat-card">
            <div class="stat-card-header">
                <span>Completed Trips</span>
                <i data-lucide="circle-check"></i>
            </div>
            <h2 id="completedTrips">—</h2>
        </div>

        <!-- Active Trips -->
        <div class="stat-card">
            <div class="stat-card-header">
                <span>Active Trips</span>
                <i data-lucide="navigation"></i>
            </div>
            <h2 id="activeTrips">—</h2>
        </div>

        <!-- Average Trip Distance -->
        <div class="stat-card">
            <div class="stat-card-header">
                <span>Average Trip Distance</span>
                <i data-lucide="chart-no-axes-column"></i>
            </div>
            <h2 id="averageDistance">—</h2>
        </div>

        <!-- Total Route Distance -->
        <div class="stat-card">
            <div class="stat-card-header">
                <span>Total Route Distance</span>
                <i data-lucide="map-pin"></i>
            </div>
            <h2 id="totalDistance">—</h2>
        </div>

        <!-- Unique Travelers -->
        <div class="stat-card">
            <div class="stat-card-header">
                <span>Unique Travelers</span>
                <i data-lucide="users"></i>
            </div>
            <h2 id="uniqueTravelers">—</h2>
        </div>

    </div>

    <div class="charts-grid">

        <!-- Trip Activity -->
        <div class="chart-card">

            <h3>Trip Activity</h3>

            <p>Trips recorded over time</p>

            <div class="chart-container">
                <canvas id="tripActivityChart"></canvas>
            </div>

        </div>

        <!-- Travel Mode Distribution -->
        <div class="chart-card">

            <h3>Travel Mode Distribution</h3>

            <p>Percentage of total trips</p>

            <div class="chart-container">
                <canvas id="travelModeChart"></canvas>
            </div>

        </div>

    </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.9/dist/chart.umd.min.js"></script>

<!-- Lucide Icons -->
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>

<script>

    let activityChart = null;
    let modeChart = null;

    const statisticsUrl = "/admin/trip-statistics/data";

    const numberFormat = new Intl.NumberFormat();

    const distanceFormat = new Intl.NumberFormat(
        undefined,
        { maximumFractionDigits: 2 }
    );

    async function loadStatistics() {

        const filter = document.getElementById('daysFilter');
        const days = filter.value;

        const errorBox =
            document.getElementById('statisticsError');

        const loadingBox =
            document.getElementById('statisticsLoading');

        errorBox.hidden = true;
        loadingBox.hidden = false;
        filter.disabled = true;

        try {

            const response = await fetch(
                `${statisticsUrl}?days=${encodeURIComponent(days)}`,
                {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            if (response.status === 401) {
                throw new Error(
                    'Please log in to your admin account.'
                );
            }

            if (response.status === 403) {
                throw new Error(
                    'You do not have admin permission.'
                );
            }

            if (response.status === 404) {
                throw new Error(
                    'Statistics route not found.'
                );
            }

            if (!response.ok) {
                throw new Error(
                    `Unable to load statistics (${response.status}).`
                );
            }

            const data = await response.json();

            if (!data.success || !data.statistics) {
                throw new Error('Invalid statistics response.');
            }

            const stats = data.statistics;

            // Update statistics cards

            document.getElementById('totalTrips').textContent =
                numberFormat.format(stats.total_trips);

            document.getElementById('completedTrips').textContent =
                numberFormat.format(stats.completed_trips);

            document.getElementById('activeTrips').textContent =
                numberFormat.format(stats.active_trips);

            document.getElementById('averageDistance').textContent =
                distanceFormat.format(stats.average_distance_km) + ' km';

            document.getElementById('totalDistance').textContent =
                distanceFormat.format(stats.total_distance_km) + ' km';

            document.getElementById('uniqueTravelers').textContent =
                numberFormat.format(stats.unique_travelers);

            // Render charts

            if (typeof Chart === 'undefined') {
                throw new Error('Chart.js could not be loaded.');
            }

            renderActivityChart(data.trip_activity);

            renderModeChart(data.travel_mode_distribution);

        } catch (error) {

            errorBox.textContent = error.message;
            errorBox.hidden = false;

            [
                'totalTrips',
                'completedTrips',
                'activeTrips',
                'averageDistance',
                'totalDistance',
                'uniqueTravelers'
            ].forEach(id => {
                document.getElementById(id).textContent = '—';
            });

            if (activityChart) {
                activityChart.destroy();
                activityChart = null;
            }

            if (modeChart) {
                modeChart.destroy();
                modeChart = null;
            }

            console.error(error);

        } finally {

            loadingBox.hidden = true;
            filter.disabled = false;

        }

    }

    // Trip Activity Line Chart

    function renderActivityChart(activity) {

        if (activityChart) {
            activityChart.destroy();
        }

        const labels = activity.map(item => {

            const date = new Date(
                item.date + 'T00:00:00'
            );

            return date.toLocaleDateString('en-GB', {
                day: 'numeric',
                month: 'short'
            });

        });

        const values = activity.map(
            item => Number(item.total)
        );

        activityChart = new Chart(
            document.getElementById('tripActivityChart'),
            {
                type: 'line',

                data: {
                    labels: labels,

                    datasets: [{
                        label: 'Trips',
                        data: values,
                        borderColor: '#4f7c7b',
                        backgroundColor: 'rgba(79,124,123,0.12)',
                        pointBackgroundColor: '#4f7c7b',
                        pointBorderColor: '#4f7c7b',
                        pointRadius: activity.length > 30 ? 0 : 3,
                        pointHoverRadius: 5,
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    interaction: {
                        mode: 'index',
                        intersect: false
                    },

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {

                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#64748b'
                            },
                            grid: {
                                color: '#e5eaf0'
                            }
                        },

                        x: {
                            ticks: {
                                maxTicksLimit: 7,
                                color: '#64748b',
                                maxRotation: 0
                            },
                            grid: {
                                display: false
                            }
                        }

                    }

                }
            }
        );
    }

    // Travel Mode Doughnut Chart

    function renderModeChart(modes) {

        if (modeChart) {
            modeChart.destroy();
        }

        const modeNames = {
            car: 'Car',
            walking: 'Walking',
            bus: 'Bus',
            cng: 'CNG'
        };

        const modeColors = {
            car: '#4F7C7B',
            walking: '#8EB0AF',
            bus: '#D9B56B',
            cng: '#9DA8B9'
        };

        const total = modes.reduce(
            (sum, item) => sum + Number(item.total),
            0
        );

        modeChart = new Chart(
            document.getElementById('travelModeChart'),
            {
                type: 'doughnut',

                data: {

                    labels: total === 0
                        ? ['No trips']
                        : modes.map(item =>
                            `${modeNames[item.mode]} (${item.percentage}%)`
                        ),

                    datasets: [{

                        data: total === 0
                            ? [1]
                            : modes.map(item => Number(item.total)),

                        backgroundColor: total === 0
                            ? ['#E8ECEF']
                            : modes.map(item => modeColors[item.mode]),

                        borderWidth: 0,
                        hoverOffset: 4

                    }]

                },

                options: {

                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '68%',

                    plugins: {

                        legend: {
                            position: 'right',
                            display: total > 0,

                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 15,
                                color: '#344054',

                                font: {
                                    size: 12
                                }
                            },

                            onClick: function () {
                                // Keep all modes visible
                            }
                        },

                        tooltip: {
                            enabled: total > 0,

                            callbacks: {
                                label: function (context) {
                                    return `${context.label}: ${context.raw} trips`;
                                }
                            }
                        }

                    }

                },

                plugins: [{

                    id: 'centerText',

                    afterDraw(chart) {

                        const { ctx, chartArea } = chart;

                        const x =
                            (chartArea.left + chartArea.right) / 2;

                        const y =
                            (chartArea.top + chartArea.bottom) / 2;

                        ctx.save();

                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';

                        ctx.font = 'bold 26px Arial';
                        ctx.fillStyle = '#253247';

                        ctx.fillText(
                            numberFormat.format(total),
                            x,
                            y - 8
                        );

                        ctx.font = '13px Arial';
                        ctx.fillStyle = '#64748b';

                        ctx.fillText(
                            'Trips',
                            x,
                            y + 16
                        );

                        ctx.restore();

                    }

                }]

            }
        );
    }

    // Initialize Dashboard

    function initializeDashboard() {

        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

        document.getElementById('daysFilter')
            .addEventListener('change', loadStatistics);

        loadStatistics();

    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeDashboard
        );
    } else {
        initializeDashboard();
    }

</script>

@endsection
