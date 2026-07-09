<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('kategori', KategoriController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::resource('supplier', SupplierController::class);

    Route::resource('lokasi', LokasiController::class);

    Route::get('/barang/pdf', [BarangController::class, 'exportPdf'])
    ->name('barang.pdf');

    Route::get('/barang/excel', [BarangController::class, 'exportExcel'])
    ->name('barang.excel');

    Route::resource('barang', BarangController::class);

    Route::resource('barang_masuk', BarangMasukController::class);

    Route::resource('barang_keluar', BarangKeluarController::class);

});

require __DIR__.'/auth.php';