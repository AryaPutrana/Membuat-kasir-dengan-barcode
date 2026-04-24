<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [TransaksiController::class, 'dashboard']);

Route::get('/transaksi', [TransaksiController::class, 'index']);

Route::post('/transaksi', [TransaksiController::class, 'store']);

Route::get('/transaksi/riwayat', [TransaksiController::class, 'riwayat']);

Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])
    ->where('id', '[0-9]+'); 

Route::get('/scan', function () {
    return view('transaksi.scan');
});

Route::post('/decrypt', [TransaksiController::class, 'decrypt']);

Route::resource('barang', BarangController::class);