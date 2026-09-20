<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Admin\ProdukController;

// bahasa
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session()->put('locale', $locale);
    }
    return back();
})->name('lang.switch');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// katalog produk
Route::get('/produk', [KatalogController::class, 'index'])->name('produk');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.show');
Route::post('/keranjang/{produk}', [KatalogController::class, 'tambahKeranjang'])->name('keranjang.tambah');

// keranjang belanja
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::patch('/keranjang/{produk}', [KeranjangController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{produk}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
Route::post('/keranjang-promo', [KeranjangController::class, 'promo'])->name('keranjang.promo');

// admin
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
});