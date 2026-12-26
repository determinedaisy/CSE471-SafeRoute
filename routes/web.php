<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TrustedContactWebController;

use App\Http\Controllers\API\AlertController;
use App\Http\Controllers\API\AreaRiskSummaryController;
use App\Http\Controllers\API\SafePlaceController;
use App\Http\Controllers\AcknowledgementController;
use App\Http\Controllers\Api\AdminTripController;
use App\Http\Controllers\Admin\AiBackupController;
// Public homepage
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('home');
})->name('home');

// Public SOS acknowledgement routes
Route::get(
    '/acknowledge/{token}',
    [AcknowledgementController::class, 'show']
)
    ->where('token', '[A-Fa-f0-9]{64}')
    ->name('notifications.acknowledge.show');

Route::post(
    '/acknowledge/{token}',
    [AcknowledgementController::class, 'store']
)
    ->where('token', '[A-Fa-f0-9]{64}')
    ->middleware('throttle:10,1')
    ->name('notifications.acknowledge.store');

// Public SOS pages (links inside the SOS message). Both read their data from /api.
Route::get('/track/{token}', fn (string $token) => response()->view('sos.track', ['token' => $token])
    ->header('Cache-Control', 'no-store')->header('Referrer-Policy', 'strict-origin'))
    ->where('token', '[A-Za-z0-9]{40}')
    ->name('sos.track');

Route::get('/respond/{token}', fn (string $token) => view('sos.respond', ['token' => $token]))
    ->where('token', '[a-f0-9]{64}')
    ->name('sos.respond');

// Guest routes
Route::middleware('guest')->group(function () {

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store'])
        ->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->name('login.store');
});

// Public trusted-contact push registration
Route::get(
    '/trusted-contact/push-register/{token}',
    [TrustedContactWebController::class, 'showPushRegistration']
)
    ->middleware('throttle:20,1')
    ->name('trusted-contacts.push-register.show');

Route::post(
    '/trusted-contact/push-register/{token}',
    [TrustedContactWebController::class, 'registerPushDevice']
)
    ->middleware('throttle:10,1')
    ->name('trusted-contacts.push-register.store');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post(
    '/trusted-contacts/{id}/push-registration-link',
    [TrustedContactWebController::class, 'createPushRegistrationLink']
)
    ->middleware('throttle:10,1')
    ->name('trusted-contacts.push-register.create');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Weekly email digest opt-in
    Route::post('/weekly-digest', function (\Illuminate\Http\Request $request) {
        $request->user()->update(['weekly_digest_enabled' => $request->boolean('enabled')]);

        return back();
    })->name('weekly-digest.update');

    // Logout
    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');

    // Trusted Contacts
    Route::get('/trusted-contacts', [TrustedContactWebController::class, 'index'])
        ->name('trusted-contacts.index');

    Route::post('/trusted-contacts', [TrustedContactWebController::class, 'store'])
        ->name('trusted-contacts.store');

    Route::put('/trusted-contacts/{id}', [TrustedContactWebController::class, 'update'])
        ->name('trusted-contacts.update');

    Route::delete('/trusted-contacts/{id}', [TrustedContactWebController::class, 'destroy'])
        ->name('trusted-contacts.destroy');

    // Development OTP verification
    Route::post(
        '/trusted-contacts/{id}/send-code',
        [TrustedContactWebController::class, 'sendCode']
    )->middleware('throttle:5,1')
        ->name('trusted-contacts.send-code');

    Route::post(
        '/trusted-contacts/{id}/verify-code',
        [TrustedContactWebController::class, 'verifyCode']
    )->middleware('throttle:10,1')
        ->name('trusted-contacts.verify-code');

    // Telegram: one-time link for a verified trusted contact
    Route::post(
        '/trusted-contacts/{id}/telegram-link',
        [TrustedContactWebController::class, 'createTelegramLink']
    )->middleware('throttle:10,1')
        ->name('trusted-contacts.telegram-link');

    // Telegram: send SOS push + record it in the alert log
    Route::post('/sos-preferences/send-telegram', [AlertController::class, 'storeTelegram'])
        ->middleware('throttle:10,1')
        ->name('sos-preferences.send-telegram');

    // SOS Preferences
    Route::get('/sos-preferences', [TrustedContactWebController::class, 'sosPreferences'])
        ->name('sos-preferences.index');

    Route::put('/sos-preferences', [TrustedContactWebController::class, 'updatePreferences'])
        ->name('sos-preferences.update');

    // Trip Planner
    Route::get('/trip-planner', function () {
        return view('trips.index', [
            'sharingContacts' => Auth::user()->trustedContacts()->whereNotNull('phone_verified_at')
                ->whereNotNull('telegram_chat_id')->orderBy('priority_order')->get(['id', 'name']),
        ]);
    })->name('trips.index');

    // Trip History
    Route::get('/trip-history', function () {
        return view('trips.history');
    })->name('trips.history');
    // Commuter SOS Alert History
    Route::view('/my-alerts', 'alerts.my-alerts')
        ->name('my-alerts.index');

    Route::get('/my-alerts/data', [AlertController::class, 'index'])
        ->name('my-alerts.data');
    // Safe Places Directory
    Route::view('/safe-places', 'safe-places.index')
        ->name('safe-places.index');

    Route::prefix('safe-places/data')->group(function () {
        Route::get('/', [SafePlaceController::class, 'index']);
        Route::post('/nearby-route', [SafePlaceController::class, 'nearbyAlongRoute']);
        Route::post('/', [SafePlaceController::class, 'store']);
        Route::put('/{id}', [SafePlaceController::class, 'update']);
        Route::delete('/{id}', [SafePlaceController::class, 'destroy']);
    });

    // AI Area Risk Summary
    Route::view('/risk-summary', 'risk-summary.index')
        ->name('risk-summary.index');

    Route::prefix('risk-summary/data')->group(function () {
        Route::post('/summarize', [AreaRiskSummaryController::class, 'summarize'])
            ->middleware('throttle:20,1');

        Route::get('/stats', [AreaRiskSummaryController::class, 'stats']);
    });

    // Alert Log & Analytics — Admin only
    Route::middleware('admin')->group(function () {

        Route::view('/alert-log', 'alerts.index')
            ->name('alerts.index');

        Route::get('/alert-log/data', [AlertController::class, 'adminIndex'])
            ->name('alerts.data');

        Route::get('/alert-log/analytics', [AlertController::class, 'adminAnalytics'])
            ->name('alerts.analytics');

        Route::get('/alert-log/timeline', [AlertController::class, 'adminTimeline'])
            ->name('alerts.timeline');
           // AI Backup Agent — isolated admin module
        Route::view('/admin/ai-backup', 'admin.ai-backup')
            ->name('admin.ai-backup');
	Route::prefix('admin/ai-backup')->name('admin.ai-backup.')->controller(AiBackupController::class)->group(function () {
    		Route::get('/status', 'status')->name('status');
    		Route::post('/enable', 'enable')->name('enable');
    		Route::post('/disable', 'disable')->name('disable');
    		Route::post('/touch', 'touch')->name('touch');
    		Route::post('/configure', 'configure')->name('configure');
        Route::post('/analyze', 'analyze')->name('analyze');
	});

        // Admin Trip Statistics
    Route::view('/admin/trip-statistics', 'admin.trip-statistics')
        ->name('admin.trip-statistics');

    Route::get('/admin/trip-statistics/data', [
        AdminTripController::class, 'getStatistics'
    ])->name('admin.trip-statistics.data');
    });

    // Record platform alerts
    Route::post('/sos-preferences/record-sms', [AlertController::class, 'storeSms'])
    ->name('sos-preferences.record-sms');
    Route::post('/sos-preferences/record-whatsapp', [AlertController::class, 'storeWhatsApp'])
        ->name('sos-preferences.record-whatsapp');

    Route::post('/sos-preferences/record-messenger', [AlertController::class, 'storeMessenger'])
        ->name('sos-preferences.record-messenger');
});

// Additional safety routes
require __DIR__.'/safety_web.php';
