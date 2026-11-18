<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');

Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');

Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');

Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');

Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');

Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;

Route::get('/menu', [OrderController::class, 'index'])->name('orders.index');
Route::post('/menu', [OrderController::class, 'order'])->name('orders.process');
Route::get('/crud', [MenuController::class, 'index'])->name('menus.index');
Route::post('/crud', [MenuController::class, 'store'])->name('menus.store');
Route::put('/crud/{menu}', [MenuController::class, 'update'])->name('menus.update');
Route::delete('/crud/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');