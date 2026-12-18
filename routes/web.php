<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IdeaCheckController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerhitunganHppController;
use App\Http\Controllers\RencanaUsahaController;
use App\Http\Controllers\LegalitasUsahaController;
use App\Http\Controllers\BisnisController;
use App\Http\Controllers\ProdukStokController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\FavoritController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Route Web Mrintis
|--------------------------------------------------------------------------
| File ini adalah peta alamat website.
| Contoh: alamat "/" membuka landing page, "/dashboard" membuka dashboard.
| Tahap ini hanya halaman yang sudah ada desainnya di Figma yang dibuat.
*/

// Halaman publik: bisa dibuka tanpa login.
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang', [PageController::class, 'about'])->name('about');
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/marketplace/produk/{produk}', [MarketplaceController::class, 'show'])
    ->name('marketplace.show');

    Route::get('/marketplace/toko/{toko:tautan_toko}', [MarketplaceController::class, 'toko'])
    ->name('marketplace.toko');

    

// Halaman tamu: hanya untuk pengguna yang belum login.
Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');

    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [ForgotPasswordController::class, 'create'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])
    ->name('password.email');

Route::get('/reset-password/{token}', [ResetPasswordController::class, 'create'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'store'])
    ->name('password.update');
});

// Halaman pengguna login: dashboard, Cek Ide Usaha, dan profil.
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/cek-ide-usaha', [IdeaCheckController::class, 'create'])->name('idea.create');
    Route::post('/cek-ide-usaha', [IdeaCheckController::class, 'store'])->name('idea.store');
    Route::get('/cek-ide-usaha/{ideaCheck}', [IdeaCheckController::class, 'show'])->name('idea.show');
    Route::delete('/cek-ide-usaha/{ideaCheck}', [IdeaCheckController::class, 'destroy'])
    ->name('idea.destroy');

    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/kalkulator-hpp', [PerhitunganHppController::class, 'create'])
    ->name('hpp.create');

    Route::post('/kalkulator-hpp', [PerhitunganHppController::class, 'store'])
    ->name('hpp.store');

    Route::get('/kalkulator-hpp/{perhitunganHpp}', [PerhitunganHppController::class, 'show'])
    ->name('hpp.show');

    Route::patch('/kalkulator-hpp/{perhitunganHpp}/keuntungan', [PerhitunganHppController::class, 'updateKeuntungan'])
    ->name('hpp.update-keuntungan');

    Route::get('/rencana-usaha', [RencanaUsahaController::class, 'index'])
    ->name('rencana-usaha.index');

Route::get('/rencana-usaha/buat', [RencanaUsahaController::class, 'create'])
    ->name('rencana-usaha.create');

Route::post('/rencana-usaha', [RencanaUsahaController::class, 'store'])
    ->name('rencana-usaha.store');

Route::get('/rencana-usaha/{rencanaUsaha}', [RencanaUsahaController::class, 'show'])
    ->name('rencana-usaha.show');

Route::get('/rencana-usaha/{rencanaUsaha}/edit', [RencanaUsahaController::class, 'edit'])
    ->name('rencana-usaha.edit');

Route::patch('/rencana-usaha/{rencanaUsaha}', [RencanaUsahaController::class, 'update'])
    ->name('rencana-usaha.update');

Route::delete('/rencana-usaha/{rencanaUsaha}', [RencanaUsahaController::class, 'destroy'])
    ->name('rencana-usaha.destroy');

    Route::get('/legalitas', [LegalitasUsahaController::class, 'index'])
    ->name('legalitas.index');

Route::get('/legalitas/buat', [LegalitasUsahaController::class, 'create'])
    ->name('legalitas.create');

Route::post('/legalitas', [LegalitasUsahaController::class, 'store'])
    ->name('legalitas.store');

Route::get('/legalitas/{legalitas}', [LegalitasUsahaController::class, 'show'])
    ->name('legalitas.show');

Route::get('/legalitas/{legalitas}/edit', [LegalitasUsahaController::class, 'edit'])
    ->name('legalitas.edit');

Route::patch('/legalitas/{legalitas}', [LegalitasUsahaController::class, 'update'])
    ->name('legalitas.update');

Route::delete('/legalitas/{legalitas}', [LegalitasUsahaController::class, 'destroy'])
    ->name('legalitas.destroy');

Route::get('/daftar-bisnis', [BisnisController::class, 'create'])
    ->name('bisnis.create');

Route::post('/daftar-bisnis', [BisnisController::class, 'store'])
    ->name('bisnis.store');

Route::get('/kelola-toko/edit', [BisnisController::class, 'edit'])
    ->name('bisnis.edit');

Route::patch('/kelola-toko', [BisnisController::class, 'update'])
    ->name('bisnis.update');

Route::get('/kelola-produk', [ProdukStokController::class, 'index'])
    ->name('kelola-produk.index');

Route::get('/kelola-produk/buat', [ProdukStokController::class, 'create'])
    ->name('kelola-produk.create');

Route::post('/kelola-produk', [ProdukStokController::class, 'store'])
    ->name('kelola-produk.store');

Route::get('/kelola-produk/{produk}/edit', [ProdukStokController::class, 'edit'])
    ->name('kelola-produk.edit');

Route::patch('/kelola-produk/{produk}', [ProdukStokController::class, 'update'])
    ->name('kelola-produk.update');

Route::post('/kelola-produk/{produk}/tambah-stok', [ProdukStokController::class, 'tambahStok'])
    ->name('kelola-produk.tambah-stok');

Route::delete('/kelola-produk/{produk}', [ProdukStokController::class, 'destroy'])
    ->name('kelola-produk.destroy');

    Route::get('/keranjang', [KeranjangController::class, 'index'])
    ->name('keranjang.index');

Route::post('/keranjang/produk/{produk}', [KeranjangController::class, 'store'])
    ->name('keranjang.store');

Route::patch('/keranjang/detail/{detail}', [KeranjangController::class, 'update'])
    ->name('keranjang.update');

Route::delete('/keranjang/detail/{detail}', [KeranjangController::class, 'destroy'])
    ->name('keranjang.destroy');

    Route::get('/favorit', [FavoritController::class, 'index'])
    ->name('favorit.index');

Route::post('/favorit/produk/{produk}', [FavoritController::class, 'toggle'])
    ->name('favorit.toggle');

    Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout.index');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

Route::get('/checkout/berhasil', [CheckoutController::class, 'berhasil'])
    ->name('checkout.berhasil');

    Route::get('/pesanan', [PesananController::class, 'index'])
    ->name('pesanan.index');

Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])
    ->name('pesanan.show');

    

    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
});