<?php

use App\Http\Controllers\JenisController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard default (optional)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role == 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/peminjaman');
    })->name('dashboard');
});

// 🔥 ADMIN
Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('jenis', JenisController::class);
    Route::resource('pelanggan', PelangganController::class);
});

// 🔥 PETUGAS
Route::middleware(['auth', 'verified', 'role:petugas'])->group(function () {
    Route::resource('peminjaman', PeminjamanController::class);
    Route::post('peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
});
