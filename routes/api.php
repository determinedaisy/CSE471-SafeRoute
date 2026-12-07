<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TripController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
    Route::post('/routes/save', [TripController::class, 'saveRoute']);
    Route::get('/routes/saved', [TripController::class, 'getSavedRoutes']);
});


Route::middleware('auth:sanctum')->group(function () {

    Route::post('/routes/save', [TripController::class, 'saveRoute']);

    Route::get('/routes/saved', [TripController::class, 'getSavedRoutes']);

    Route::post('/routes/search', [TripController::class, 'findRoutes']);

    Route::post('/trips/start', [TripController::class, 'startTrip']);

    Route::patch('/trips/{id}/complete', [TripController::class, 'completeTrip']);

    Route::get('/trips/history', [TripController::class, 'getTripHistory']);

    Route::get('/trips/statistics', [TripController::class, 'getTripStatistics']);

    Route::get('/trips/frequent-routes', [TripController::class, 'getFrequentRoutes']);

    Route::delete('/trips/{id}', [TripController::class, 'deleteTrip']);
});


