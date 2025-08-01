<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\pages\DashboardController;
use App\Http\Controllers\pages\PesananController;
use App\Http\Controllers\pages\menuController;
use App\Http\Controllers\pages\LaporanController;
use App\Http\Controllers\pages\KaryawanController;
use App\Http\Controllers\pages\PengaturanController;

Route::get('/', function () {
    return redirect('/dashboard');
});


Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
        Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])->name('menu.edit');
        
        Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
        Route::post('/pesanan/tambah', [PesananController::class, 'store']);
        Route::get('/pesanan/selesai/{id}', [PesananController::class, 'updateStatus']);
        Route::get('/pesanan/view/{id}', [PesananController::class, 'show']);
        Route::get('/pesanan/edit/{id}', [PesananController::class, 'edit']);
        Route::put('/pesanan/update/{id}', [PesananController::class, 'update']);
        Route::get('/pesanan/cetak/{id}', [PesananController::class, 'cetak'])->name('pesanan.cetak');
        Route::delete('/pesanan/hapus/{id}', [PesananController::class, 'destroy'])->name('pesanan.destroy');
        

        Route::resource('/menu', menuController::class);

        Route::resource('/karyawan', karyawanController::class);

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
    });
require __DIR__.'/auth.php';