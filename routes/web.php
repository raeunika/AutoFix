<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenjemputanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\CheckoutController;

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

// notifikasi midtrans: dipanggil server Midtrans langsung, jadi HARUS di luar
// middleware 'auth' dan dikecualikan dari CSRF (lihat catatan di bootstrap/app.php)
Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])
    ->name('midtrans.notification');

// admin
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    Route::get('/penjemputan', [PenjemputanController::class, 'index'])->name('penjemputan.index');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/selesai/{order}', [CheckoutController::class, 'selesai'])->name('checkout.selesai');
});

Route::prefix('laporan')->name('laporan.')->middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('laporan.transaksi.index'))->name('index');

    Route::get('/transaksi', [LaporanController::class, 'transaksi'])->name('transaksi.index');

    Route::get('/pelanggan', [LaporanController::class, 'pelanggan'])->name('pelanggan.index');
    Route::post('/pelanggan', [LaporanController::class, 'pelangganStore'])->name('pelanggan.store');
    Route::put('/pelanggan/{id}', [LaporanController::class, 'pelangganUpdate'])->name('pelanggan.update');
    Route::delete('/pelanggan/{id}', [LaporanController::class, 'pelangganDestroy'])->name('pelanggan.destroy');

    Route::get('/montir', [LaporanController::class, 'montir'])->name('montir.index');
    Route::post('/montir', [LaporanController::class, 'montirStore'])->name('montir.store');
    Route::put('/montir/{id}', [LaporanController::class, 'montirUpdate'])->name('montir.update');
    Route::delete('/montir/{id}', [LaporanController::class, 'montirDestroy'])->name('montir.destroy');

    Route::get('/{jenis}/export', [LaporanController::class, 'export'])
        ->whereIn('jenis', ['transaksi', 'pelanggan', 'montir'])
        ->name('export');
});