<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\ModelController;

// Autentikasi Pengguna SOC (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Area Terproteksi SOC (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Menu Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Menu Prediksi Koneksi
    Route::get('/predictions', [PredictionController::class, 'index'])->name('predictions.index');
    Route::post('/predictions', [PredictionController::class, 'predict'])->name('predictions.predict');
    Route::post('/predictions/csv', [PredictionController::class, 'predictCsv'])->name('predictions.csv');

    // Menu Riwayat Alert (Baca & Update Investigasi untuk semua personel SOC)
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
    Route::patch('/alerts/{alert}', [AlertController::class, 'updateStatus'])->name('alerts.update');

    // Menu Evaluasi Model
    Route::get('/evaluation', [ModelController::class, 'evaluation'])->name('evaluation.index');

    // Menu Manajemen Model & Pengaturan Ambang (Tampilan untuk semua personel SOC)
    Route::get('/models', [ModelController::class, 'manage'])->name('models.index');

    // Hak Akses Eksklusif Lead SOC (Admin)
    Route::middleware('role:admin')->group(function () {
        Route::delete('/alerts/{alert}', [AlertController::class, 'destroy'])->name('alerts.destroy');
        Route::post('/alerts/clear-all', [AlertController::class, 'clearAll'])->name('alerts.clear');
        Route::post('/settings/threshold', [ModelController::class, 'updateThreshold'])->name('settings.threshold');
        Route::post('/users', [AuthController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [AuthController::class, 'destroyUser'])->name('users.destroy');
    });
});
