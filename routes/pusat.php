<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\AdminPusat\DashboardPusatController;
use App\Http\Controllers\Backend\AdminPusat\CabangController;
use App\Http\Controllers\Backend\AdminPusat\PenggunaCabangController;
use App\Http\Controllers\Backend\AdminPusat\PeriodeLaporanController;
use App\Http\Controllers\Backend\AdminPusat\PengajuanController;
use App\Http\Controllers\Backend\AdminPusat\LaporanPusatController;

Route::middleware(['web', 'auth', 'peran.pusat'])->prefix('pusat')->name('pusat.')->group(function () {
    Route::get('/dashboard', [DashboardPusatController::class, 'index'])->name('dashboard');
    Route::get('/cabang/data', [CabangController::class, 'data'])->name('cabang.data');
    Route::get('/cabang/{cabang}', [CabangController::class, 'show'])->name('cabang.show');
    Route::delete('/cabang/{cabang}', [CabangController::class, 'destroy'])->name('cabang.destroy');
    Route::resource('/cabang', CabangController::class)->except(['show', 'destroy']);
    Route::patch('/cabang/{cabang}/status', [CabangController::class, 'ubahStatus'])->name('cabang.status');
    Route::get('/pengguna-cabang/data', [PenggunaCabangController::class, 'index'])->name('pengguna.data');
    Route::get('/pengguna-cabang/daftar-data', [PenggunaCabangController::class, 'index'])->name('pengguna.daftar-data');
    Route::get('/pengguna-cabang', [PenggunaCabangController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna-cabang/tambah', [PenggunaCabangController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna-cabang', [PenggunaCabangController::class, 'store'])->name('pengguna.store');
    Route::patch('/pengguna-cabang/{keanggotaan}/status', [PenggunaCabangController::class, 'ubahStatus'])->name('pengguna.status');
    Route::get('/pengguna-cabang/{keanggotaan}', [PenggunaCabangController::class, 'show'])->name('pengguna.show');
    Route::get('/pengguna-cabang/{keanggotaan}/edit', [PenggunaCabangController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna-cabang/{keanggotaan}', [PenggunaCabangController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna-cabang/{keanggotaan}', [PenggunaCabangController::class, 'destroy'])->name('pengguna.destroy');
    Route::resource('/periode-laporan', PeriodeLaporanController::class)->except(['show', 'destroy'])->parameters(['periode-laporan' => 'periode'])->names('periode');
    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::patch('/pengajuan/{pengajuan}/proses', [PengajuanController::class, 'proses'])->name('pengajuan.proses');
    Route::get('/laporan', [LaporanPusatController::class, 'index'])->name('laporan.index');
    Route::get('/audit', [LaporanPusatController::class, 'audit'])->name('audit.index');
});
