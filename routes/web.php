<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::get('/', function () {
    return redirect('/login');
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


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* FORGOT PASSWORD */
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

/* RESET PASSWORD */
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::post('/decrypt', [TransaksiController::class, 'decrypt']);

Route::resource('barang', BarangController::class);