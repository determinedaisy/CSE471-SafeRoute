@extends('layouts.app')

@section('title', 'Trip Planner | SafeRoute')

@push('styles')
<style>

:root {
    --sr-ink: #17212b;
    --sr-muted: #74818c;
    --sr-line: #dce4e9;
    --sr-blue: #68afc7;
    --sr-blue-dark: #3799b8;
    --sr-blue-soft: #e2f2f8;
    --sr-sidebar: #ffffff;
}
.trip-page {
    width: min(1320px, 100%);
    margin: 0 auto;
    color: var(--sr-ink);
    display: block;
    align-items: stretch;
}
.trip-main {
    width: 100%;
    min-width: 0;
    padding: 26px 10px 36px;
}
.trip-header { margin-bottom: 22px; }
.trip-header h1 {
    color: #111827;
    font-size: 27px;
    line-height: 1.2;
    font-weight: 800;
    margin: 0 0 7px;
}
.trip-header p { color: var(--sr-muted); font-size: 13px; margin: 0; }
.trip-message {
    display: none;
    padding: 12px 14px;
    border-radius: 7px;
    margin-bottom: 16px;
    font-size: 13px;
}
.trip-error { background: #fff0f0; color: #a83232; }
.trip-success { background: #e8f7ee; color: #237347; }
.trip-workspace {
    display: grid;
    grid-template-columns: minmax(0, 1.04fr) minmax(330px, .96fr);
    gap: 22px;
    align-items: stretch;
}
.trip-panel {
    background: #fff;
    border: 1px solid #dfe5e9;
    border-radius: 10px;
    padding: 20px;
    margin: 0 0 20px;
    min-width: 0;
}
.trip-panel h2 {
    color: #111827;
    font-size: 15px;
    font-weight: 750;
    margin: 0 0 18px;
}
.trip-form {
    display: grid;
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
}
.trip-field {
    display: flex;
    flex-direction: column;
    gap: 7px;
    min-width: 0;
}
.trip-field label {
    color: #202b35;
    font-size: 12px;
    font-weight: 700;
}
.autocomplete-host {
    width: 100%;
    min-width: 0;
    min-height: 43px;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    padding: 0 7px;
    border: 1px solid #cfd9df;
    border-radius: 6px;
    background: #fff;
    transition: border-color .2s, box-shadow .2s;
}
.autocomplete-host:focus-within {
    border-color: #3d9dbb;
    box-shadow: 0 0 0 2px rgba(61,157,187,.12);
}
.autocomplete-host gmp-place-autocomplete {
    display: block;
    flex: 1;
    width: 100%;
    min-width: 0;
}
#startSelected, #destinationSelected {
    color: var(--sr-muted);
    font-size: 11px;
    line-height: 1.35;
    min-height: 0;
}
.trip-mode-select { display: none !important; }
.trip-mode-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.trip-mode-button {
    min-width: 54px;
    padding: 8px 12px;
    border: 1px solid #cfd9df;
    border-radius: 6px;
    background: #fff;
    color: #26323d;
    font-size: 12px;
    font-weight: 650;
    cursor: pointer;
}
.trip-mode-button:hover { border-color: var(--sr-blue-dark); }
.trip-mode-button.active {
    background: var(--sr-blue-soft);
    border-color: var(--sr-blue-dark);
    color: #16718e;
}
.trip-btn {
    background: var(--sr-blue);
    color: #fff;
    border: 1px solid var(--sr-blue-dark);
    border-radius: 6px;
    padding: 10px 17px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 750;
    transition: background .15s ease;
}
.trip-btn:hover { background: #4d9fb9; }
.trip-btn:disabled { opacity: .5; cursor: not-allowed; }
.trip-secondary {
    background: #fff;
    color: #26323d;
    border: 1px solid #cfd9df;
}
.trip-secondary:hover { background: #f4f8fa; }
.trip-find-button { width: 100%; margin-top: 1px; min-height: 39px; }
.route-options-panel { min-height: 100%; }
#tripMap {
    width: 100%;
    height: 150px;
    border-radius: 7px;
    background: #edf3f3;
    overflow: hidden;
    margin-bottom: 12px;
}
.map-status {
    color: var(--sr-muted);
    font-size: 11px;
    margin: -4px 0 12px;
    line-height: 1.4;
}
.route-list { display: grid; gap: 7px; }
.route-card {
    border: 1px solid transparent;
    border-radius: 6px;
    padding: 10px 9px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    background: #fff;
    cursor: pointer;
}
.route-card:hover { background: #f5fafc; }
.route-card.selected {
    border-color: transparent;
    background: #e2f2fc;
}
.route-card-main {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}
.route-radio {
    width: 13px;
    height: 13px;
    accent-color: #4ba8c6;
    flex: 0 0 auto;
}
.route-card h3 {
    font-size: 11px;
    font-weight: 750;
    color: #1c2732;
    margin: 0;
}
.route-card p {
    font-size: 10px;
    color: #53616d;
    margin: 3px 0 0;
}
.route-card .route-select-label {
    font-size: 10px;
    color: #65737e;
    white-space: nowrap;
}
.route-actions {
    display: flex;
    gap: 8px;
    border-top: 1px solid #e2e7eb;
    margin-top: 12px;
    padding-top: 11px;
}
.route-actions .trip-btn { flex: 1; }
.route-actions:empty { display: none; }
.trip-lower-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 22px;
}
.empty-state {
    color: var(--sr-muted);
    font-size: 12px;
    padding: 7px 0;
    margin: 0;
}
.trip-status {
    padding: 10px 12px;
    border-radius: 6px;
    background: #e8f7ee;
    color: #237347;
    margin-bottom: 12px;
    font-size: 12px;
}
#activeTrip h3 { font-size: 13px; margin: 8px 0; }
#activeTrip p { font-size: 11px; color: var(--sr-muted); }
@media (max-width: 900px) {
    .trip-page { width: 100%; }
    .trip-main { padding: 22px 10px 30px; }
    .trip-workspace { grid-template-columns: 1fr; }
    .route-options-panel { min-height: 0; }
    #tripMap { height: 210px; }
}
@media (max-width: 600px) {
    .trip-page { display: block; }
    .trip-main { padding: 20px 0; }
    .trip-workspace, .trip-lower-grid { grid-template-columns: 1fr; gap: 0; }
    .trip-panel { padding: 16px; }
}

</style>
@endpush

@section('content')

<div class="trip-page" id="tripPage" data-api-token="{{ session('api_token') }}">
    <main class="trip-main">
        <div class="trip-header">
            <h1>Plan a Trip</h1>
            <p>Find the best route, save it, and start safely.</p>
        </div>

        <div id="tripMessage" class="trip-message"></div>

        <div class="trip-workspace">
            {{-- Plan a Trip --}}
            <section class="trip-panel">
                <h2>Plan a Trip</h2>

                <form id="routeForm" class="trip-form">
                    <div class="trip-field">
                        <label for="startAutocomplete">From</label>
                        <div id="startAutocomplete" class="autocomplete-host"></div>
                        <small id="startSelected"></small>
                    </div>

                    <div class="trip-field">
                        <label for="destinationAutocomplete">To</label>
                        <div id="destinationAutocomplete" class="autocomplete-host"></div>
                        <small id="destinationSelected"></small>
                    </div>

                    <div class="trip-field">
                        <label>Travel mode</label>
                        <select id="travelMode" class="trip-mode-select" aria-hidden="true" tabindex="-1">
                            <option value="walking">Walking</option>
                            <option value="bus">Bus</option>
                            <option value="cng">CNG</option>
                            <option value="car">Car</option>
                        </select>
                        <div class="trip-mode-buttons" role="group" aria-label="Travel mode">
                            <button type="button" class="trip-mode-button active" data-mode="walking" aria-pressed="true">Walk</button>
                            <button type="button" class="trip-mode-button" data-mode="bus" aria-pressed="false">Bus</button>
                            <button type="button" class="trip-mode-button" data-mode="cng" aria-pressed="false">CNG</button>
                            <button type="button" class="trip-mode-button" data-mode="car" aria-pressed="false">Car</button>
                        </div>
                    </div>

                    <button type="submit" class="trip-btn trip-find-button" id="searchButton">
                        Find Routes
                    </button>
                </form>
            </section>

            {{-- Route options and live Google Map --}}
            <section class="trip-panel route-options-panel">
                <h2>Route Options</h2>
                <div id="tripMap" aria-label="Journey map"></div>
                <p class="map-status" id="mapStatus">
                    Choose your starting point and destination to preview your journey.
                </p>
                <div id="routeResults" class="route-list">
                    <p class="empty-state">Your route options will appear here.</p>
                </div>
                <div id="routeActions" class="route-actions"></div>
            </section>
        </div>

        <div class="trip-lower-grid">
            <section class="trip-panel">
                <h2>Saved Routes</h2>
                <div id="savedRoutes" class="route-list">
                    <p class="empty-state">Loading saved routes...</p>
                </div>
            </section>

            <section class="trip-panel">
                <h2>Active Trip</h2>
                <div id="activeTrip">
                    <p class="empty-state">Checking active trip status...</p>
                </div>
            </section>
        </div>
    </main>
</div>

@endsection

@push('scripts')

<script>
const API = '/api';
const apiToken = document.getElementById('tripPage').dataset.apiToken;

let tripMap = null;
let startMarker = null;
let destinationMarker = null;
let routePolyline = null;

let selectedPlaces = {
    start: null,
    destination: null
};

let selectedRoute = null;
let activeTripId = null;
let activeStatusKnown = false;
let tripMutation = false;
let statusVersion = 0;

const messageBox = document.getElementById('tripMessage');
const routeResults = document.getElementById('routeResults');
const savedRoutes = document.getElementById('savedRoutes');
const activeTrip = document.getElementById('activeTrip');
const routeActions = document.getElementById('routeActions');

// Keep the Figma-style travel mode buttons in sync with the select value
// used by the existing route-search API.
document.querySelectorAll('.trip-mode-button').forEach(button => {
    button.addEventListener('click', () => {
        const mode = button.dataset.mode;
        document.getElementById('travelMode').value = mode;

        document.querySelectorAll('.trip-mode-button').forEach(item => {
            const active = item === button;
            item.classList.toggle('active', active);
            item.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    });
});


function showMessage(message, type = 'success') {
    messageBox.textContent = message;
    messageBox.className = 'trip-message trip-' + type;
    messageBox.style.display = 'block';
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

async function apiRequest(url, options = {}) {
    const response = await fetch(API + url, {
        ...options,
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'Authorization': 'Bearer ' + apiToken,
            ...options.headers
        }
    });

    const data = await response.json();

    if (!response.ok) {
        throw new Error(data.message || 'Request failed.');
    }

    return data;
}

// =====================================
// GOOGLE MAP INITIALIZATION
// =====================================

window.initTripPlannerMap = async function () {
    try {
        const { Map } = await google.maps.importLibrary('maps');
        const { PlaceAutocompleteElement } =
            await google.maps.importLibrary('places');

        tripMap = new Map(document.getElementById('tripMap'), {
            center: { lat: 23.8103, lng: 90.4125 },
            zoom: 12,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: true
        });

   const blueMarker = {
    path: google.maps.SymbolPath.CIRCLE,
    scale: 11,
    fillColor: '#087f83',
    fillOpacity: 1,
    strokeColor: '#ffffff',
    strokeWeight: 3
};

startMarker = new google.maps.Marker({
    map: tripMap,
    position: null,
    title: 'Starting Location',
    label: {
        text: 'A',
        color: '#ffffff',
        fontWeight: 'bold'
    },
    icon: blueMarker,
    zIndex: 1001
});

destinationMarker = new google.maps.Marker({
    map: tripMap,
    position: null,
    title: 'Destination',
    label: {
        text: 'B',
        color: '#ffffff',
        fontWeight: 'bold'
    },
    icon: {
        ...blueMarker,
        fillColor: '#2563eb'
    },
    zIndex: 1002
});

        function setupAutocomplete(containerId, type) {
            const autocomplete = new PlaceAutocompleteElement({
                includedRegionCodes: ['bd']
            });

            document.getElementById(containerId)
                .appendChild(autocomplete);

            autocomplete.addEventListener('gmp-select', async (event) => {
                try {
                    const place = event.placePrediction.toPlace();

                    await place.fetchFields({
                        fields: [
                            'displayName',
                            'formattedAddress',
                            'location'
                        ]
                    });

                    if (!place.location) {
                        throw new Error('Location coordinates unavailable.');
                    }

                    selectedPlaces[type] = {
                        name: place.displayName,
                        address: place.formattedAddress,
                        lat: place.location.lat(),
                        lng: place.location.lng()
                    };

                    const marker = type === 'start'
                        ? startMarker
                        : destinationMarker;

                    marker.setMap(tripMap);
                    marker.setPosition(place.location);

                    // A new location invalidates the previously displayed route.
                    if (routePolyline) {
                        routePolyline.setMap(null);
                        routePolyline = null;
                    }
                    selectedRoute = null;

                    document.getElementById(
                        type === 'start'
                            ? 'startSelected'
                            : 'destinationSelected'
                    ).textContent = place.formattedAddress;

                    updateMap();

                } catch (error) {
                    showMessage(error.message, 'error');
                }
            });
        }

        setupAutocomplete('startAutocomplete', 'start');
        setupAutocomplete('destinationAutocomplete', 'destination');

        document.getElementById('mapStatus').textContent =
            'Google Maps loaded. Select both locations to begin.';

    } catch (error) {
        console.error('Google Maps error:', error);

        document.getElementById('mapStatus').textContent =
            'Google Maps could not load. Check your API key and enabled APIs.';
    }
};

function updateMap() {
    if (!tripMap) return;

    const bounds = new google.maps.LatLngBounds();
    let hasLocation = false;

    if (selectedPlaces.start) {
        const startPosition = {
            lat: selectedPlaces.start.lat,
            lng: selectedPlaces.start.lng
        };

        startMarker.setMap(tripMap);
        startMarker.setPosition(startPosition);
        bounds.extend(startPosition);
        hasLocation = true;
    } else {
        startMarker.setMap(null);
    }

    if (selectedPlaces.destination) {
        const destinationPosition = {
            lat: selectedPlaces.destination.lat,
            lng: selectedPlaces.destination.lng
        };

        destinationMarker.setMap(tripMap);
        destinationMarker.setPosition(destinationPosition);
        bounds.extend(destinationPosition);
        hasLocation = true;
    } else {
        destinationMarker.setMap(null);
    }

    if (selectedPlaces.start && selectedPlaces.destination) {
        tripMap.fitBounds(bounds, 70);
        document.getElementById('mapStatus').textContent =
            'Both locations selected. Search for available routes.';
    } else if (hasLocation) {
        const place = selectedPlaces.start || selectedPlaces.destination;
        tripMap.setCenter({ lat: place.lat, lng: place.lng });
        tripMap.setZoom(15);
        document.getElementById('mapStatus').textContent =
            'Location selected. Choose the other location to plan your journey.';
    } else {
        tripMap.setCenter({ lat: 23.8103, lng: 90.4125 });
        tripMap.setZoom(12);
    }
}

function drawSelectedRoute(encodedPolyline) {
    if (!tripMap || !encodedPolyline) return;

    if (routePolyline) {
        routePolyline.setMap(null);
    }

    const path = google.maps.geometry.encoding.decodePath(
        encodedPolyline
    );

    routePolyline = new google.maps.Polyline({
    path: path,
    geodesic: true,
    strokeColor: '#087f83',
    strokeOpacity: 0.9,
    strokeWeight: 6,
    map: tripMap,

    icons: [{
        icon: {
            path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
            scale: 3,
            fillColor: '#087f83',
            fillOpacity: 1,
            strokeColor: '#087f83'
        },
        offset: '50%',
        repeat: '120px'
    }]
});

    const bounds = new google.maps.LatLngBounds();

    path.forEach(point => bounds.extend(point));

    // Include both selected endpoints to ensure the complete journey is visible.
    if (selectedPlaces.start) {
        bounds.extend({
            lat: selectedPlaces.start.lat,
            lng: selectedPlaces.start.lng
        });
    }

    if (selectedPlaces.destination) {
        bounds.extend({
            lat: selectedPlaces.destination.lat,
            lng: selectedPlaces.destination.lng
        });
    }

    startMarker.setMap(tripMap);
    destinationMarker.setMap(tripMap);
    startMarker.setZIndex(1001);
    destinationMarker.setZIndex(1002);

    tripMap.fitBounds(bounds, 70);
}

// =====================================
// ROUTE SEARCH
// =====================================

document.getElementById('routeForm').addEventListener('submit', async event => {
    event.preventDefault();

    if (!selectedPlaces.start || !selectedPlaces.destination) {
        showMessage(
            'Please select both locations from Google suggestions.',
            'error'
        );
        return;
    }

    const button = document.getElementById('searchButton');

    button.disabled = true;
    button.textContent = 'Searching...';

    selectedRoute = null;

    try {
        const data = await apiRequest('/routes/search', {
            method: 'POST',
            body: JSON.stringify({
                start_location: selectedPlaces.start.address,
                destination: selectedPlaces.destination.address,
                travel_mode: document.getElementById('travelMode').value
            })
        });

        renderRoutes(data.routes);

        showMessage('Available routes retrieved successfully.');

    } catch (error) {
        showMessage(error.message, 'error');

    } finally {
        button.disabled = false;
        button.textContent = 'Search Routes';
    }
});

// =====================================
// DISPLAY ROUTES
// =====================================

function renderRoutes(routes) {
    routeResults.innerHTML = '';
    routeActions.innerHTML = '';

    if (!Array.isArray(routes) || routes.length === 0) {
        routeResults.innerHTML = '<p class="empty-state">No routes found for this journey.</p>';
        return;
    }

    routes.forEach((route, index) => {
        const card = document.createElement('div');
        card.className = 'route-card';
        card.setAttribute('role', 'button');
        card.setAttribute('tabindex', '0');

        const routeName = route.route || `Route ${String.fromCharCode(65 + index)}`;
        card.innerHTML = `
            <div class="route-card-main">
                <input class="route-radio" type="radio" name="selectedRoute"
                    aria-label="Select ${escapeHtml(routeName)}">
                <div>
                    <h3>${escapeHtml(routeName)} · ${escapeHtml(route.distance_km)} km · ${escapeHtml(route.estimated_duration_minutes)} min</h3>
                    <p>Estimated journey duration</p>
                </div>
            </div>
            <span class="route-select-label">Select</span>
        `;

        const chooseRoute = () => {
            selectedRoute = route;

            document.querySelectorAll('.route-card').forEach(item => {
                item.classList.remove('selected');
                const radio = item.querySelector('.route-radio');
                if (radio) radio.checked = false;
            });

            card.classList.add('selected');
            card.querySelector('.route-radio').checked = true;
            drawSelectedRoute(route.polyline);

            routeActions.innerHTML = `
                <button type="button" class="trip-btn trip-secondary" id="saveSelectedRoute">Save Route</button>
                <button type="button" class="trip-btn" id="startSelectedTrip">Start Trip</button>
            `;

            document.getElementById('saveSelectedRoute')
                .addEventListener('click', saveRoute);
            document.getElementById('startSelectedTrip')
                .addEventListener('click', startTrip);
            updateStartButton();
        };

        card.addEventListener('click', chooseRoute);
        card.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                chooseRoute();
            }
        });

        routeResults.appendChild(card);
    });

    // Select the first route by default, matching the previous working flow.
    const firstCard = routeResults.querySelector('.route-card');
    if (firstCard) firstCard.click();
}

// =====================================
// SAVE ROUTE
// =====================================

async function saveRoute() {
    if (!selectedRoute) return;

    const name = prompt('Enter a name for this saved route:');

    if (!name || !name.trim()) return;

    try {
        await apiRequest('/routes/save', {
            method: 'POST',
            body: JSON.stringify({
                name: name.trim(),
                start_location: selectedPlaces.start.address,
                destination: selectedPlaces.destination.address,
                travel_mode: document.getElementById('travelMode').value,
                distance_km: selectedRoute.distance_km,
                estimated_duration_minutes:
                    selectedRoute.estimated_duration_minutes
            })
        });

        showMessage('Route saved successfully.');
        loadSavedRoutes();

    } catch (error) {
        showMessage(error.message, 'error');
    }
}

// =====================================
// START TRIP
// =====================================

async function startTrip() {
    if (!selectedRoute || tripMutation) return;
    if (!activeStatusKnown || activeTripId !== null) {
        showMessage('Check or complete your active trip before starting another.', 'error');
        return;
    }
    tripMutation = true;
    statusVersion++;
    updateStartButton();

    try {
        const data = await apiRequest('/trips/start', {
            method: 'POST',
            body: JSON.stringify({
                start_location: selectedPlaces.start.address,
                destination: selectedPlaces.destination.address,
                travel_mode: document.getElementById('travelMode').value,
                distance_km: selectedRoute.distance_km,
                estimated_duration_minutes:
                    selectedRoute.estimated_duration_minutes
            })
        });

        activeTripId = data.data.id;

        renderActiveTrip(data.data);

        showMessage('Your trip has started.');

    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        tripMutation = false;
        await loadActiveTrip();
    }
}

// =====================================
// ACTIVE TRIP
// =====================================

function renderActiveTrip(trip) {
    activeTripId = trip.id;

    activeTrip.innerHTML = `
        <div class="trip-status">Trip currently active</div>

        <h3>
            ${escapeHtml(trip.start_location)}
            → ${escapeHtml(trip.destination)}
        </h3>

        <p>Travel mode: ${escapeHtml(trip.travel_mode)}</p>
        <p>Distance: ${escapeHtml(trip.distance_km)} km</p>

        <p>Estimated duration:
            ${escapeHtml(trip.estimated_duration_minutes)} minutes
        </p>

        <button class="trip-btn" id="completeTripButton">
            Complete Trip
        </button>
    `;

    document.getElementById('completeTripButton')
        .addEventListener('click', completeTrip);
}

async function completeTrip() {
    if (!activeTripId || tripMutation) return;
    if (!confirm('Complete your current trip?')) return;

    const id = activeTripId;
    tripMutation = true;
    statusVersion++;
    updateStartButton();
    const button = document.getElementById('completeTripButton');
    if (button) button.disabled = true;

    try {
        await apiRequest('/trips/' + id + '/complete', {
            method: 'PATCH',
            body: JSON.stringify({})
        });
        activeTripId = null;
        showMessage('Trip completed successfully.');
    } catch (error) {
        showMessage(error.message, 'error');
    } finally {
        tripMutation = false;
        await loadActiveTrip();
    }
}

// =====================================
// SAVED ROUTES
// =====================================

async function loadSavedRoutes() {
    try {
        const data = await apiRequest('/routes/saved');

        if (!data.data.length) {
            savedRoutes.innerHTML =
                '<p class="empty-state">No saved routes yet.</p>';
            return;
        }

        savedRoutes.innerHTML = '';

        data.data.forEach(route => {
            const card = document.createElement('div');
            card.className = 'route-card';

            card.innerHTML = `
                <div>
                    <h3>${escapeHtml(route.name)}</h3>
                    <p>
                        ${escapeHtml(route.start_location)}
                        → ${escapeHtml(route.destination)}
                    </p>
                    <p>
                        ${escapeHtml(route.travel_mode)}
                        | ${escapeHtml(route.distance_km)} km
                    </p>
                    <p>
                        ${escapeHtml(route.estimated_duration_minutes)} minutes
                    </p>
                </div>
            `;

            savedRoutes.appendChild(card);
        });

    } catch (error) {
        savedRoutes.innerHTML =
            '<p class="empty-state">Could not load saved routes.</p>';
    }
}

// =====================================
// ACTIVE TRIP SYNCHRONIZATION
// =====================================

function updateStartButton() {
    const button = document.getElementById('startSelectedTrip');
    if (!button) return;
    button.disabled = tripMutation || !activeStatusKnown || activeTripId !== null;
    button.textContent = tripMutation ? 'Please wait...' :
        !activeStatusKnown ? 'Checking Trip Status' :
        activeTripId !== null ? 'Trip Already Active' : 'Start Trip';
}

async function loadActiveTrip() {
    if (tripMutation) return;
    const version = ++statusVersion;
    activeStatusKnown = false;
    updateStartButton();
    try {
        const data = await apiRequest('/trips/active', { cache: 'no-store' });
        if (version !== statusVersion) return;
        if (!data.success || !Object.prototype.hasOwnProperty.call(data, 'data')) {
            throw new Error('Invalid active trip response.');
        }
        activeStatusKnown = true;
        if (data.data) {
            renderActiveTrip(data.data);
        } else {
            activeTripId = null;
            activeTrip.innerHTML = '<p class="empty-state">No active trip.</p>';
        }
    } catch (error) {
        if (version !== statusVersion) return;
        activeTrip.textContent = 'Unable to verify active trip status. Refresh to retry.';
        showMessage(error.message, 'error');
    } finally {
        if (version === statusVersion) updateStartButton();
    }
}

// =====================================
// INITIALIZE
// =====================================

if (!apiToken) {
    showMessage('Authentication token missing. Please log in again.', 'error');
    activeTrip.textContent = 'Please log in again.';
} else {
    loadSavedRoutes();
    loadActiveTrip();
    window.addEventListener('focus', loadActiveTrip);
    window.addEventListener('pageshow', event => {
        if (event.persisted) loadActiveTrip();
    });
}
</script>

@if(config('services.google_maps.browser_key'))
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ urlencode(config('services.google_maps.browser_key')) }}&loading=async&libraries=places,geometry,marker&callback=initTripPlannerMap"
    async
    defer>
</script>
@else
<script>
document.getElementById('mapStatus').textContent =
    'Google Maps browser API key is missing. Configure GOOGLE_MAPS_BROWSER_KEY in .env.';
</script>
@endif

@endpush