<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TrustedContactController;
use App\Http\Controllers\API\AlertController;
use App\Http\Controllers\API\TripController;
use App\Http\Controllers\API\AreaRiskSummaryController;
use App\Http\Controllers\API\SafePlaceController;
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

    // Trip Creation & Route Planning APIs
    Route::post('/routes/save', [TripController::class, 'saveRoute']);
    Route::get('/routes/saved', [TripController::class, 'getSavedRoutes']);
    Route::post('/routes/search', [TripController::class, 'findRoutes']);
    Route::post('/trips/start', [TripController::class, 'startTrip']);
    Route::patch('/trips/{id}/complete', [TripController::class, 'completeTrip']);
    Route::get('/trips/active', [TripController::class, 'getActiveTrip'
]);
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




// AI Area Risk Summary APIs
Route::post('/risk-summary', [AreaRiskSummaryController::class, 'summarize'])
    ->middleware('throttle:20,1');

Route::get('/risk-summary/stats', [AreaRiskSummaryController::class, 'stats']);

// Safe Places Directory: public read endpoints
Route::get('/safe-places', [SafePlaceController::class, 'index']);
Route::get('/safe-places/{id}', [SafePlaceController::class, 'show']);

require __DIR__.'/safety_api.php';