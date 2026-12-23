<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TrustedContactController;
use App\Http\Controllers\API\AlertController;
use App\Http\Controllers\API\TripController;
use App\Http\Controllers\API\TripSocketController;
use App\Http\Controllers\API\AreaRiskSummaryController;
use App\Http\Controllers\API\SafePlaceController;
use App\Http\Controllers\API\SosController;
use App\Http\Controllers\API\AcknowledgementApiController;
use App\Http\Controllers\Api\AdminTripController;

// Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return response()->json($request->user());
    });

    // Admin Trip Statistics
    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/trip-statistics', [
            AdminTripController::class, 'getStatistics'
        ]);
    });

    // Trusted Contacts APIs
    Route::post('/trusted-contacts', [TrustedContactController::class, 'store']);
    Route::get('/trusted-contacts', [TrustedContactController::class, 'index']);
    Route::get('/trusted-contacts/{id}', [TrustedContactController::class, 'show']);
    Route::put('/trusted-contacts/{id}', [TrustedContactController::class, 'update']);
    Route::delete('/trusted-contacts/{id}', [TrustedContactController::class, 'destroy']);

    // SOS Preferences
    Route::put('/sos-preferences', [TrustedContactController::class, 'updatePreferences']);

    // Phone Verification
    Route::post('/trusted-contacts/{id}/send-code', [TrustedContactController::class, 'sendCode']);
    Route::post('/trusted-contacts/{id}/verify-code', [TrustedContactController::class, 'verifyCode']);

    // Alert Log & Analytics APIs
    Route::post('/alerts', [AlertController::class, 'store']);
    Route::get('/alerts/analytics', [AlertController::class, 'analytics']);
    Route::get('/alerts/timeline', [AlertController::class, 'timeline']);
    Route::get('/alerts/{id}', [AlertController::class, 'show']);
    Route::get('/alerts', [AlertController::class, 'index']);

    // SOS Button with SMS Alert
    Route::post('/sos/trigger', [SosController::class, 'trigger'])->middleware('throttle:10,1');
    Route::get('/sos/active', [SosController::class, 'active']);
    Route::get('/sos/{id}', [SosController::class, 'show'])->whereNumber('id');
    Route::patch('/sos/{id}/resolve', [SosController::class, 'resolve'])->whereNumber('id');
    Route::post('/trips/{id}/location', [SosController::class, 'updateLocation'])->whereNumber('id');

    // Contact Acknowledgment (commuter side)
    Route::get('/sos/{id}/acknowledgements', [SosController::class, 'acknowledgements'])->whereNumber('id');
    Route::post('/sos/{id}/escalate', [SosController::class, 'escalate'])->whereNumber('id');

    // Contact Acknowledgment (commuter side)
    Route::get('/sos/{id}/acknowledgements', [SosController::class, 'acknowledgements'])->whereNumber('id');
    Route::post('/sos/{id}/escalate', [SosController::class, 'escalate'])->whereNumber('id');

    // Trip Creation & Route Planning APIs
    Route::post('/routes/save', [TripController::class, 'saveRoute']);
    Route::get('/routes/saved', [TripController::class, 'getSavedRoutes']);
    Route::post('/routes/search', [TripController::class, 'findRoutes']);
    Route::post('/trips/start', [TripController::class, 'startTrip']);
    Route::patch('/trips/{id}/complete', [TripController::class, 'completeTrip']);
    Route::post('/trips/socket-auth', [TripSocketController::class, 'owner'])->middleware('throttle:60,1');
    Route::get('/trips/active', [TripController::class, 'getActiveTrip']);

    // Trip History & Statistics
    Route::get('/trips/history', [TripController::class, 'gethistory']);
    Route::get('/trips/statistics', [TripController::class, 'getStatistics']);
    Route::get('/trips/frequent-routes', [TripController::class, 'getFrequentRoutes']);
    Route::delete('/trips/{id}', [TripController::class, 'deleteTrip'])
        ->whereNumber('id');

    // Safe Places Directory: protected modifications
    Route::post('/safe-places', [SafePlaceController::class, 'store']);
    Route::put('/safe-places/{id}', [SafePlaceController::class, 'update']);
    Route::delete('/safe-places/{id}', [SafePlaceController::class, 'destroy']);
});

// Public live-tracking link (sent inside the SOS SMS)
Route::get('/track/{token}', [SosController::class, 'track'])
    ->where('token', '[A-Za-z0-9]{40}')
    ->middleware('throttle:60,1');

Route::post('/track/{token}/socket-auth', [TripSocketController::class, 'tracking'])
    ->where('token', '[A-Za-z0-9]{40}')->middleware('throttle:60,1');

// Contact Acknowledgment (public link the trusted contact opens)
Route::get('/acknowledge/{token}', [AcknowledgementApiController::class, 'show'])
    ->where('token', '[a-f0-9]{64}')
    ->middleware('throttle:60,1');
Route::post('/acknowledge/{token}', [AcknowledgementApiController::class, 'store'])
    ->where('token', '[a-f0-9]{64}')
    ->middleware('throttle:10,1');

// AI Area Risk Summary APIs
Route::post('/risk-summary', [AreaRiskSummaryController::class, 'summarize'])
    ->middleware('throttle:20,1');

Route::get('/risk-summary/stats', [AreaRiskSummaryController::class, 'stats']);

// Safe Places Directory: public read endpoints
Route::get('/safe-places', [SafePlaceController::class, 'index']);
Route::post('/safe-places/nearby-route', [SafePlaceController::class, 'nearbyAlongRoute']);
Route::get('/safe-places/{id}', [SafePlaceController::class, 'show']);

require __DIR__.'/safety_api.php';

