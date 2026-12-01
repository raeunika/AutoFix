<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\OngkirController;
use App\Http\Controllers\Admin\JamBookingController;
use App\Http\Controllers\Admin\MontirController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PenjemputanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;


// bahasa
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session()->put('locale', $locale);
    }
    return back();
})->name('lang.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');

// register
Route::get('/register', function () {
    return view('register');
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// login
Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// katalog produk
Route::get('/produk', [KatalogController::class, 'index'])->name('produk');
Route::get('/produk/{produk}', [KatalogController::class, 'show'])->name('produk.show');
Route::post('/keranjang/{produk}', [KatalogController::class, 'tambahKeranjang'])->name('keranjang.tambah');

Route::get('/layanan', function () {
    return view('layanan.index');
})->name('layanan');

// keranjang belanja
Route::get('/keranjang', [KeranjangController::class, 'index'])->name('keranjang.index');
Route::patch('/keranjang/{produk}', [KeranjangController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{produk}', [KeranjangController::class, 'destroy'])->name('keranjang.destroy');
Route::post('/keranjang-promo', [KeranjangController::class, 'promo'])->name('keranjang.promo');

// notifikasi midtrans: dipanggil server Midtrans langsung, jadi HARUS di luar
// middleware 'auth' dan dikecualikan dari CSRF (lihat catatan di bootstrap/app.php)
Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])
    ->name('midtrans.notification');

// ongkir
Route::middleware('auth')->group(function () {
    Route::get('/ongkir/cari', [OngkirController::class, 'cari'])->name('ongkir.cari');
    Route::post('/ongkir/hitung', [OngkirController::class, 'hitung'])->name('ongkir.hitung');
});

// booking
Route::prefix('booking')->name('booking.')->middleware('auth')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::post('/waktu', [BookingController::class, 'simpanWaktu'])->name('simpanWaktu');
    Route::get('/kendaraan', [BookingController::class, 'kendaraan'])->name('kendaraan');
    Route::post('/simpanKendaraan', [BookingController::class, 'simpanKendaraan'])->name('simpanKendaraan');
    Route::get('/konfirmasi', [BookingController::class, 'konfirmasi'])->name('konfirmasi');
    Route::post('/konfirmasi', [BookingController::class, 'simpanKonfirmasi'])->name('simpanKonfirmasi');
    Route::get('/sukses/{booking}', [BookingController::class, 'sukses'])->name('sukses');
});

// admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');
    Route::post('/produk', [ProdukController::class, 'store'])
    ->name('produk.store');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])
    ->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])
    ->name('produk.destroy');

    Route::resource('kategori', KategoriController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy']);

    Route::resource('pelanggan', PelangganController::class)
    ->only(['index', 'update', 'destroy']);

    Route::resource('montir', MontirController::class)
    ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('booking', AdminBookingController::class)
    ->only(['index', 'store', 'update', 'destroy']);
    Route::patch('booking/{booking}/status', [AdminBookingController::class, 'ubahStatus'])
    ->name('booking.status');

    Route::get('/penjemputan', [PenjemputanController::class, 'index'])
    ->name('penjemputan.index');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])
    ->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])
    ->name('pengaturan.update');

    Route::post('jam-booking', [JamBookingController::class, 'store'])->name('jam-booking.store');
    Route::put('jam-booking/{jamBooking}', [JamBookingController::class, 'update'])->name('jam-booking.update');
    Route::delete('jam-booking/{jamBooking}', [JamBookingController::class, 'destroy'])->name('jam-booking.destroy');
});

// laporan bulanan (hanya admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('laporan.export');
});

// layanan admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/export', [LayananController::class, 'export'])->name('layanan.export');
    Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::put('/layanan/{booking}', [LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{booking}', [LayananController::class, 'destroy'])->name('layanan.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/foto', [ProfilController::class, 'updateFoto'])->name('profil.foto');
    Route::put('/profil/foto/hapus', [ProfilController::class, 'hapusFoto'])->name('profil.foto.hapus');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');
    

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'bayar'])->name('checkout.bayar');
    Route::post('/checkout/{pesanan}/selesai', [CheckoutController::class, 'selesai'])->name('checkout.selesai');
});

Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'customerIndex'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'customerSend'])->name('chat.send');
    Route::get('/chat/fetch', [ChatController::class, 'customerFetch'])->name('chat.fetch');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/chat/{customer?}', [ChatController::class, 'adminIndex'])->name('admin.chat.index');
    Route::post('/chat/{customer}', [ChatController::class, 'adminSend'])->name('admin.chat.send');
    Route::get('/chat/{customer}/fetch', [ChatController::class, 'adminFetch'])->name('admin.chat.fetch');
});