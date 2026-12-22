<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\WargaController;
use App\Http\Controllers\Admin\IuranController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Warga\DashboardController as WargaDashboardController;
use App\Http\Controllers\Warga\PembayaranController as WargaPembayaranController;
use App\Http\Controllers\Warga\ProfileController as WargaProfileController;
use App\Http\Controllers\Ai\SahabatSampahController;
use App\Http\Controllers\MidtransWebhookController;

// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {

    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === 'admin') {
        return redirect()->route('dashboard');
    }

    return redirect()->route('warga.dashboard');
});


// ==========================================
// HALAMAN LOGIN
// ==========================================

Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('login.store');

Route::post('/midtrans/notification', [MidtransWebhookController::class, 'notification'])
    ->name('midtrans.notification');


// ==========================================
// HALAMAN YANG MEMERLUKAN LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // DASHBOARD ADMIN
    // ======================================

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ======================================
    // MODUL ADMIN
    // ======================================

    Route::prefix('admin')->name('admin.')->group(function () {

        // MODUL PROFIL ADMIN
        Route::get('profil', [ProfileController::class, 'index'])
            ->name('profil.index');

        Route::put('profil', [ProfileController::class, 'update'])
            ->name('profil.update');


        // MODUL DATA WARGA
        Route::resource('warga', WargaController::class)
            ->except(['show']);


        // MODUL DATA IURAN
        Route::resource('iuran', IuranController::class)
            ->except(['show']);


        // MODUL DATA PEMBAYARAN
        Route::get('pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');

        Route::get('pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])
            ->name('pembayaran.bukti');

        Route::post('pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])
            ->name('pembayaran.verifikasi');

        Route::post('pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])
            ->name('pembayaran.tolak');

        Route::post('pembayaran/{pembayaran}/sync-midtrans', [PembayaranController::class, 'syncMidtrans'])
            ->name('pembayaran.sync-midtrans');


        // MODUL LAPORAN
        Route::get('laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('laporan/export', [LaporanController::class, 'export'])
            ->name('laporan.export');


        // MODUL TAGIHAN
        Route::get('tagihan', [TagihanController::class, 'index'])
            ->name('tagihan.index');

        Route::post('tagihan/generate', [TagihanController::class, 'generate'])
            ->name('tagihan.generate');

        Route::put('tagihan/{tagihan}/jatuh-tempo', [TagihanController::class, 'updateJatuhTempo'])
            ->name('tagihan.jatuh-tempo.update');
    });


    // ======================================
    // DASHBOARD WARGA
    // ======================================

    Route::get('/warga/dashboard', [WargaDashboardController::class, 'index'])
        ->name('warga.dashboard');


    // ======================================
    // MODUL PROFIL WARGA
    // ======================================

    Route::get('/warga/profil', [WargaProfileController::class, 'index'])
        ->name('warga.profil.index');

    Route::put('/warga/profil', [WargaProfileController::class, 'update'])
        ->name('warga.profil.update');


    // ======================================
    // FORM DAN PENGIRIMAN PEMBAYARAN
    // ======================================

    Route::get('/warga/pembayaran/{tagihan}/buat', [WargaPembayaranController::class, 'create'])
        ->name('warga.pembayaran.create');

    Route::post('/warga/pembayaran/{tagihan}', [WargaPembayaranController::class, 'store'])
        ->name('warga.pembayaran.store');

    Route::get('/warga/pembayaran/transaksi/{pembayaran}', [WargaPembayaranController::class, 'show'])
        ->name('warga.pembayaran.show');

    Route::post('/warga/pembayaran/transaksi/{pembayaran}/sync', [WargaPembayaranController::class, 'sync'])
        ->name('warga.pembayaran.sync');


    // ======================================
    // SAHABAT SAMPAH — ASISTEN RT SIAGA
    // ======================================

    Route::prefix('ai')->name('ai.')->middleware('throttle:20,1')->group(function () {
        Route::get('chat/history', [SahabatSampahController::class, 'history'])
            ->name('chat.history');

        Route::post('chat', [SahabatSampahController::class, 'chat'])
            ->name('chat');

        Route::delete('chat', [SahabatSampahController::class, 'clear'])
            ->name('chat.clear');
    });


    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [LoginController::class, 'destroy'])
        ->name('logout');
});
