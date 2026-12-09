<?php

use App\Http\Controllers\API\GeminiController;
use App\Http\Controllers\API\GeoController;
use App\Http\Controllers\API\HeatmapController;
use App\Http\Controllers\API\ReportController;
use Illuminate\Support\Facades\Route;

// Browser pages (session login) plus the JSON endpoints those pages call.
Route::middleware('auth')->prefix('safety')->name('safety.')->group(function () {
    Route::view('/report', 'safety.report')->name('report');
    Route::view('/heatmap', 'safety.heatmap')->name('heatmap');

    Route::prefix('data')->group(function () {
        Route::get('/categories', [ReportController::class, 'categories']);
        Route::get('/reports', [ReportController::class, 'index']);
        Route::get('/reports/pending', [ReportController::class, 'pending']);
        Route::post('/reports', [ReportController::class, 'store']);
        Route::put('/reports/{report}', [ReportController::class, 'update']);
        Route::delete('/reports/{report}', [ReportController::class, 'destroy']);
        Route::post('/reports/{report}/verify', [ReportController::class, 'verify']);
        Route::get('/heatmap', [HeatmapController::class, 'index']);
        Route::get('/heatmap/area', [HeatmapController::class, 'area']);
        Route::get('/heatmap/overview', [HeatmapController::class, 'overview']);
        Route::post('/ai/refine', [GeminiController::class, 'refine'])->middleware('throttle:10,1');
        Route::post('/ai/summarize', [GeminiController::class, 'summarize'])->middleware('throttle:10,1');
        Route::get('/geo/search', [GeoController::class, 'search']);
        Route::get('/geo/reverse', [GeoController::class, 'reverse']);
    });
});
