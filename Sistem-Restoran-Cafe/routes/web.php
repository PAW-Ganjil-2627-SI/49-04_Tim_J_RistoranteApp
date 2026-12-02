<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:20,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pemesanan menu (semua user yang sudah login)
    Route::get('/menu', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/menu', [OrderController::class, 'order'])->name('orders.process');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    // Khusus admin (URL dan nama route tetap sama seperti di branch masing-masing)
    Route::middleware('role:admin')->group(function () {
        // Modul Staff & Pegawai
        Route::resource('pegawai', PegawaiController::class)->except('show');

        // Modul Master Meja & Area
        Route::resource('meja', MejaController::class)->except('show');

        // Modul Buku Menu
        Route::get('/crud', [MenuController::class, 'index'])->name('menus.index');
        Route::post('/crud', [MenuController::class, 'store'])->name('menus.store');
        Route::put('/crud/{menu}', [MenuController::class, 'update'])->name('menus.update');
        Route::delete('/crud/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');

        // Modul Supplier Bahan Baku
        Route::resource('supplier', SupplierController::class);
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    });
});