<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/kategori');

Route::resource('kategori', KategoriController::class)->except('show');
Route::resource('barang', BarangController::class)->except('show');
Route::resource('transaksi', TransaksiController::class)->except('show');
