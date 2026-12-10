<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TrustedContactWebController;
use App\Http\Controllers\API\SafePlaceController;

// Public homepage
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return view('home');
})->name('home');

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

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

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

    // SOS Preferences
    Route::get('/sos-preferences', [TrustedContactWebController::class, 'sosPreferences'])
        ->name('sos-preferences.index');

    Route::put('/sos-preferences', [TrustedContactWebController::class, 'updatePreferences'])
        ->name('sos-preferences.update');

      Route::get('/trip-planner', function () {
    return view('trips.index');
})->name('trips.index');

    // Safe Places Directory
    Route::view('/safe-places', 'safe-places.index')->name('safe-places.index');
    Route::prefix('safe-places/data')->group(function () {
        Route::get('/', [SafePlaceController::class, 'index']);
        Route::post('/', [SafePlaceController::class, 'store']);
        Route::put('/{id}', [SafePlaceController::class, 'update']);
        Route::delete('/{id}', [SafePlaceController::class, 'destroy']);
    });
});
require __DIR__.'/safety_web.php';
