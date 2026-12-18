<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriEventController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\VerifikasiPembayaranController;
use App\Http\Controllers\Admin\PesertaController;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('peserta.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', fn () => view('admin.dashboard'))
        ->name('admin.dashboard');

    Route::resource('/kategori', KategoriEventController::class)
        ->parameters(['kategori' => 'kategori_event'])
        ->names('kategori');

    Route::resource('/event', EventController::class)->names('event');

    Route::get('/admin/peserta', [PesertaController::class, 'index'])
        ->name('admin.peserta.index');

    Route::get('/admin/pembayaran', [VerifikasiPembayaranController::class, 'index'])
        ->name('admin.pembayaran.index');

    Route::put('/admin/pembayaran/{id}', [VerifikasiPembayaranController::class, 'update'])
        ->name('admin.pembayaran.update');

    Route::get('/admin/pembayaran/{id}/bukti', [PembayaranController::class, 'bukti'])
        ->name('admin.pembayaran.bukti');
});

Route::middleware(['auth', 'role:peserta'])->group(function () {
    Route::get('/peserta/dashboard', fn () => view('peserta.dashboard'))
        ->name('peserta.dashboard');

    Route::get('/peserta/pendaftaran', [PendaftaranController::class, 'index'])
        ->name('peserta.pendaftaran.index');

    Route::post('/peserta/pendaftaran', [PendaftaranController::class, 'store'])
        ->name('peserta.pendaftaran.store');

    Route::get('/peserta/seminar-saya', [PendaftaranController::class, 'seminarSaya'])
        ->name('peserta.seminar.saya');

    Route::get('/peserta/pembayaran/{id}', [PembayaranController::class, 'create'])
        ->name('peserta.pembayaran.create');

    Route::post('/peserta/pembayaran/{id}', [PembayaranController::class, 'store'])
        ->name('peserta.pembayaran.store');

    Route::get('/peserta/pembayaran/{id}/bukti', [PembayaranController::class, 'bukti'])
        ->name('peserta.pembayaran.bukti');
});

