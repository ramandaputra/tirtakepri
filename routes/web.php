<?php

use App\Http\Controllers\Admin\BerandaController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\Admin\HeaderFooterController as AdminHeaderFooterController;
use App\Http\Controllers\Admin\InfoPelangganController as AdminInfoPelangganController;
use App\Http\Controllers\Admin\KontakController as AdminKontakController;
use App\Http\Controllers\Admin\PesanMasukController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CekTagihanController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\GitHubDeployWebhookController;
use App\Http\Controllers\InfoPelangganController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\TmaController;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::get('/tma-terkini', TmaController::class)->name('tma.latest');

Route::get('/profil', ProfilController::class)->name('profil');

Route::get('/info-pelanggan', InfoPelangganController::class)->name('info-pelanggan');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita');

Route::get('/berita/percepatan-perbaikan-waduk-sei-jago-demi-ketahanan-air-bintan-utara', [BeritaController::class, 'showDefault'])->name('berita.detail');

Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/kontak', KontakController::class)->name('kontak');

Route::post('/cek-tagihan', CekTagihanController::class)->name('cek-tagihan.lookup');

Route::post('/pesan-kontak', [ContactMessageController::class, 'store'])->name('contact-messages.store');

Route::post('/deploy/github', GitHubDeployWebhookController::class)->name('deploy.github');

Route::get('/storage/{path}', PublicStorageController::class)
    ->where('path', '.*')
    ->name('storage.public');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function (): void {
    Route::get('/', fn (): RedirectResponse => redirect()->route('admin.beranda.edit'))->name('index');
    Route::get('/beranda', [BerandaController::class, 'edit'])->name('beranda.edit');
    Route::put('/beranda', [BerandaController::class, 'update'])->name('beranda.update');
    Route::get('/profil', [AdminProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [AdminProfilController::class, 'update'])->name('profil.update');
    Route::get('/info-pelanggan', [AdminInfoPelangganController::class, 'edit'])->name('info-pelanggan.edit');
    Route::put('/info-pelanggan', [AdminInfoPelangganController::class, 'update'])->name('info-pelanggan.update');
    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::put('/berita/banner', [AdminBeritaController::class, 'updateBanner'])->name('berita.banner.update');
    Route::get('/berita/tambah', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{article}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{article}', [AdminBeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{article}', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');
    Route::get('/kontak', [AdminKontakController::class, 'edit'])->name('kontak.edit');
    Route::put('/kontak', [AdminKontakController::class, 'update'])->name('kontak.update');
    Route::get('/pesan-masuk', [PesanMasukController::class, 'index'])->name('pesan-masuk.index');
    Route::delete('/pesan-masuk', [PesanMasukController::class, 'clear'])->name('pesan-masuk.clear');
    Route::put('/pesan-masuk/{contactMessage}', [PesanMasukController::class, 'update'])->name('pesan-masuk.update');
    Route::delete('/pesan-masuk/{contactMessage}', [PesanMasukController::class, 'destroy'])->name('pesan-masuk.destroy');
    Route::get('/header-footer', [AdminHeaderFooterController::class, 'edit'])->name('header-footer.edit');
    Route::put('/header-footer', [AdminHeaderFooterController::class, 'update'])->name('header-footer.update');
});
