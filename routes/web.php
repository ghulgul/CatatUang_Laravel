<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/pencatatan', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/tambah', [TransaksiController::class, 'create'])->name('tambah');
Route::post('/tambah', [TransaksiController::class, 'store'])->name('store');
Route::get('transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::delete('transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
Route::get('/history/{bulan?}', [TransaksiController::class, 'history'])->name('history');
