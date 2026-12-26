<?php

use App\Http\Controllers\API\GeminiController;
use App\Http\Controllers\API\GeoController;
use App\Http\Controllers\API\HeatmapController;
use App\Http\Controllers\API\ReportController;
use App\Http\Controllers\Safety\ConfirmationController;
use App\Http\Controllers\Safety\ReporterStandingController;
use App\Http\Controllers\Safety\SaferRouteController;
use Illuminate\Support\Facades\Route;

// Browser pages (session login) plus the JSON endpoints those pages call.
Route::middleware('auth')->prefix('safety')->name('safety.')->group(function () {
    Route::view('/report', 'safety.report')->name('report');
    Route::get('/verification', [\App\Http\Controllers\Safety\VerificationPageController::class, 'show'])->name('verification');
    Route::post('/verification/consent', [\App\Http\Controllers\Safety\VerificationPageController::class, 'consent'])->name('verification.consent');
    Route::post('/verification/{report}/respond', [\App\Http\Controllers\Safety\VerificationPageController::class, 'respond'])->name('verification.respond');
    Route::post('/verification/{report}/decide', [\App\Http\Controllers\Safety\VerificationPageController::class, 'decide'])->name('verification.decide');
    Route::post('/verification/users/{user}/lift', [\App\Http\Controllers\Safety\VerificationPageController::class, 'lift'])->name('verification.lift');
    Route::view('/heatmap', 'safety.heatmap')->name('heatmap');
    Route::view('/safer-routes', 'safety.safer-routes')->name('safer-routes');
    Route::redirect('/admin/reports', '/safety/verification')->middleware('admin')->name('admin.reports');

    Route::prefix('data')->group(function () {
        Route::get('/categories', [ReportController::class, 'categories']);

        Route::get('/reports', [ReportController::class, 'index']);
        Route::post('/reports', [ReportController::class, 'store']);
        Route::put('/reports/{report}', [ReportController::class, 'update'])->whereNumber('report');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->whereNumber('report');

        Route::get('/reports/review', [ReportController::class, 'review'])->middleware('admin');
        Route::post('/reports/{report}/verify', [ReportController::class, 'verify'])->whereNumber('report')->middleware('admin');

        Route::post('/safer-routes', [SaferRouteController::class, 'compare'])->middleware('throttle:20,1');

        Route::get('/verification/me', [ReporterStandingController::class, 'me']);
        Route::get('/verification/ranking', [ReporterStandingController::class, 'ranking']);

        Route::get('/verification/consent', [ConfirmationController::class, 'consent']);
        Route::put('/verification/consent', [ConfirmationController::class, 'saveConsent']);
        Route::post('/verification/ping', [ConfirmationController::class, 'ping'])->middleware('throttle:30,60');
        Route::get('/verification/notifications', [ConfirmationController::class, 'notifications']);
        Route::post('/verification/notifications/read-all', [ConfirmationController::class, 'readAll']);
        Route::post('/verification/reports/{report}/respond', [ConfirmationController::class, 'respond'])->whereNumber('report');
    Route::post('/verification/reports/{report}/top-approve', [ConfirmationController::class, 'topApprove'])->whereNumber('report');

        Route::get('/heatmap', [HeatmapController::class, 'index']);
        Route::get('/heatmap/area', [HeatmapController::class, 'area']);
        Route::get('/heatmap/overview', [HeatmapController::class, 'overview']);

        Route::post('/ai/refine', [GeminiController::class, 'refine'])->middleware('throttle:10,1');
        Route::post('/ai/summarize', [GeminiController::class, 'summarize'])->middleware('throttle:10,1');
        Route::get('/geo/search', [GeoController::class, 'search']);
        Route::get('/geo/suggest', [GeoController::class, 'suggest'])->middleware('throttle:60,1');
        Route::get('/geo/reverse', [GeoController::class, 'reverse']);
    });
});
