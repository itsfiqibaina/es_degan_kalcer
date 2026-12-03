<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\DanaController;
use App\Http\Controllers\AkunController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [MasukController::class, 'index'])->name('login');
Route::post('/login', [MasukController::class, 'login'])->name('login.process');
Route::post('/logout', [MasukController::class, 'logout'])->name('logout');

Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/menu', [MenuController::class, 'index'])->name('admin.menu');
    Route::get('/menu/tambah', [MenuController::class, 'create'])->name('admin.menu.create');
    Route::post('/menu', [MenuController::class, 'store'])->name('admin.menu.store');
    Route::get('/menu/{id}/ubah', [MenuController::class, 'edit'])->name('admin.menu.edit');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('admin.menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('admin.menu.destroy');
    Route::get('/transaksi', [TransaksiController::class, 'kelola'])->name('admin.transaksi');
    Route::get('/riwayat/download', [TransaksiController::class, 'downloadDataset'])->name('kasir.riwayat.download');
    Route::get('/riwayat/{id}', [TransaksiController::class, 'detailRiwayat'])
    ->name('admin.riwayat.detail');
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('admin.transaksi.destroy');
    Route::get('/kelolaakun', [AkunController::class, 'index'])->name('admin.kelolaakun');
    Route::get('/kelolaakun/tambah', [AkunController::class, 'create'])->name('admin.kelolaakun.create');
    Route::post('/kelolaakun', [AkunController::class, 'store'])->name('admin.kelolaakun.store');
    Route::get('/kelolaakun/{id}/ubah', [AkunController::class, 'edit'])->name('admin.kelolaakun.edit');
    Route::put('/kelolaakun/{id}', [AkunController::class, 'update'])->name('admin.kelolaakun.update');
    Route::delete('/kelolaakun/{id}', [AkunController::class, 'destroy'])->name('admin.kelolaakun.destroy');
});

Route::middleware('kasir')->prefix('kasir')->group(function () {
    Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.kasir');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::post('/qris/payment-page', [DanaController::class, 'paymentPage'])->name('qris.payment.page');
    Route::post('/qris/status', [DanaController::class, 'status'])->name('qris.status');
    Route::get('/qris/payment-return', [DanaController::class, 'paymentReturn'])->name('qris.return');
    Route::get('/pesanan', [TransaksiController::class, 'index'])->name('kasir.pesanan');
    Route::get('/riwayat', [TransaksiController::class, 'riwayat'])->name('kasir.riwayat');
    Route::get('/riwayat/{id}', [TransaksiController::class, 'detailRiwayat'])
    ->name('kasir.riwayat.detail');
    Route::patch('/pesanan/{id}/status', [TransaksiController::class, 'updateStatus'])->name('pesanan.updateStatus');
    Route::get('/pesanan/{id}/edit', [TransaksiController::class, 'editPesanan'])->name('pesanan.edit');
    Route::patch('/pesanan/{id}/update', [TransaksiController::class, 'updatePesanan'])->name('pesanan.update');
});