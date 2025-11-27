<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;

Route::get('/',function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', function () {Auth::logout();return redirect('/login'); })->name('logout');

Route::middleware('auth')->group(function (){


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');



// Produk
Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
Route::get('/produk/create', [ProdukController::class, 'create'])->name('produk.create');
Route::post('/produk/store', [ProdukController::class, 'store'])->name('produk.store');
Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])->name('produk.edit');
Route::put('/produk/{id}/update', [ProdukController::class, 'update'])->name('produk.update');
Route::delete('/produk/{id}/delete', [ProdukController::class, 'destroy'])->name('produk.destroy');


// PELANGGAN
Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/create', [PelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan/store', [PelangganController::class, 'store'])->name('pelanggan.store');
Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/{id}/update', [PelangganController::class, 'update'])->name('pelanggan.update');
Route::delete('/pelanggan/{id}/delete', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

// PELANGGAN
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');


// PENJUALAN
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('/penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('/penjualan/store', [PenjualanController::class, 'store'])->name('penjualan.store');
Route::get('/penjualan/{id}/edit', [PenjualanController::class, 'edit'])->name('penjualan.edit');
Route::get('/penjualan/{id}/show', [DetailPenjualanController::class, 'show'])->name('detailpenjualan.show');
Route::put('/penjualan/{id}/update', [PenjualanController::class, 'update'])->name('penjualan.update');
Route::delete('/penjualan/{id}/delete', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
Route::get('/penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
Route::get('/penjualan/{id}/struk', [App\Http\Controllers\PenjualanController::class, 'struk'])->name('penjualan.struk');


Route::resource('detailpenjualan', DetailPenjualanController::class)->only(['show']);


});











