<?php

use App\Http\Controllers\API\GeminiController;
use App\Http\Controllers\API\GeoController;
use App\Http\Controllers\API\HeatmapController;
use App\Http\Controllers\API\ReportController;
use Illuminate\Support\Facades\Route;

// Token API (Postman). Loaded from routes/api.php, so every path starts with /api.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/categories', [ReportController::class, 'categories']);

    // Commuters: their own reports only
    Route::get('/reports', [ReportController::class, 'index']);
    Route::post('/reports', [ReportController::class, 'store']);
    Route::get('/reports/{report}', [ReportController::class, 'show'])->whereNumber('report');
    Route::match(['put', 'patch'], '/reports/{report}', [ReportController::class, 'update'])->whereNumber('report');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->whereNumber('report');

    // Admins: every report with its reporter, plus approve / reject
    Route::get('/reports/review', [ReportController::class, 'review'])->middleware('admin');
    Route::post('/reports/{report}/verify', [ReportController::class, 'verify'])->whereNumber('report')->middleware('admin');

    // Heatmap shows only reports an admin has approved
    Route::get('/heatmap', [HeatmapController::class, 'index']);
    Route::get('/heatmap/area', [HeatmapController::class, 'area']);
    Route::get('/heatmap/overview', [HeatmapController::class, 'overview']);

    Route::post('/ai/refine', [GeminiController::class, 'refine'])->middleware('throttle:10,1');
    Route::post('/ai/summarize', [GeminiController::class, 'summarize'])->middleware('throttle:10,1');
    Route::get('/geo/search', [GeoController::class, 'search']);
    Route::get('/geo/suggest', [GeoController::class, 'suggest'])->middleware('throttle:60,1');
    Route::get('/geo/reverse', [GeoController::class, 'reverse']);
});
