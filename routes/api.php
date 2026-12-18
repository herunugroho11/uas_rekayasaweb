
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\EventController;
use App\Http\Controllers\Api\V1\PendaftaranController;

Route::prefix('v1')->group(function () {

    // Login API
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('api.v1.login');

    // Daftar dan detail seminar
    Route::get('/events', [EventController::class, 'index'])
        ->name('api.v1.events.index');

    Route::get('/events/{id}', [EventController::class, 'show'])
        ->name('api.v1.events.show');

    // API yang membutuhkan token Sanctum
    Route::middleware('auth:sanctum')->group(function () {

        // Logout admin
        Route::post('/logout', [AuthController::class, 'logout'])
            ->middleware('role:admin')
            ->name('api.v1.logout');

        // Pengelolaan seminar oleh admin
        Route::middleware('role:admin')->group(function () {

            Route::post('/events', [EventController::class, 'store'])
                ->name('api.v1.events.store');

            Route::put('/events/{id}', [EventController::class, 'update'])
                ->name('api.v1.events.update');

            Route::delete('/events/{id}', [EventController::class, 'destroy'])
                ->name('api.v1.events.destroy');
        });

        // Pendaftaran dan riwayat peserta
        Route::middleware('role:peserta')->group(function () {

            Route::get('/pendaftaran', [PendaftaranController::class, 'index'])
                ->name('api.v1.pendaftaran.index');

            Route::post('/pendaftaran', [PendaftaranController::class, 'store'])
                ->name('api.v1.pendaftaran.store');
        });
    });
});
