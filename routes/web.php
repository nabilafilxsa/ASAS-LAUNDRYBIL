<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\OrderStatusController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

// Redirect halaman awal (/) langsung ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Grup rute yang wajib Login (Auth)
Route::middleware('auth')->group(function () {

    // 1. Rute Dashboard & Rekap (Admin & Kasir)
    Route::get('admin/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Rute Transaksi Baru (Admin & Kasir)
    Route::get('transaksi/create', [OrderController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [OrderController::class, 'store'])->name('transaksi.store');

    // 3. Rute Update Status (Admin & Kasir)
    Route::patch('/orders/{order}/status', [OrderStatusController::class, 'update'])->name('admin.orders.status');

    // 4. Rute Laporan & Cetak (Admin & Kasir)
    Route::get('admin/laporan', [ReportController::class, 'index'])->name('laporan.index');

    // 5. Rute KHUSUS ADMIN (CRUD Data Layanan)
    // Menggunakan middleware 'role:admin' agar Kasir tidak bisa akses/masuk
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('services', ServiceController::class)->except(['show']);
    });

});

// Rute bawaan Laravel Breeze (Login, Logout, dll)
require __DIR__.'/auth.php';
