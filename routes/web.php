<?php

use App\Http\Controllers\Admin\BankController as AdminBankController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KasirController as AdminKasirController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\VerifikasiPembayaranController as AdminVerifikasiController;
use App\Http\Controllers\Admin\WilayahController as AdminWilayahController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Manager\ClusteringController as ManagerClusteringController;
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\LaporanController as ManagerLaporanController;
use App\Http\Controllers\Manager\PegawaiController as ManagerPegawaiController;
use Illuminate\Support\Facades\Route;

// Public & Customer Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
Route::get('/produk/{id}', [HomeController::class, 'detail'])->name('produk.detail');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::post('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
Route::post('/keranjang/hapus', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/riwayat-pesanan', [CustomerOrderController::class, 'index'])->name('pesanan.riwayat');
    Route::get('/pesanan/{nomor_pesanan}', [CustomerOrderController::class, 'show'])->name('pesanan.detail');
    Route::post('/pesanan/{nomor_pesanan}/konfirmasi', [CustomerOrderController::class, 'confirmPayment'])->name('pesanan.konfirmasi');
    Route::post('/pesanan/{nomor_pesanan}/selesai', [CustomerOrderController::class, 'markReceived'])->name('pesanan.selesai');
    Route::get('/profil', [HomeController::class, 'profil'])->name('profil');
    Route::put('/profil', [HomeController::class, 'updateProfil'])->name('profil.update');
});

// Admin / Back-Office Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/kategori', [AdminKategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [AdminKategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [AdminKategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminKategoriController::class, 'destroy'])->name('kategori.destroy');

    Route::resource('produk', AdminProdukController::class)->except(['show']);

    Route::get('/wilayah', [AdminWilayahController::class, 'index'])->name('wilayah.index');
    Route::post('/wilayah', [AdminWilayahController::class, 'store'])->name('wilayah.store');
    Route::put('/wilayah/{id}', [AdminWilayahController::class, 'update'])->name('wilayah.update');
    Route::delete('/wilayah/{id}', [AdminWilayahController::class, 'destroy'])->name('wilayah.destroy');

    Route::get('/bank', [AdminBankController::class, 'index'])->name('bank.index');
    Route::post('/bank', [AdminBankController::class, 'store'])->name('bank.store');
    Route::put('/bank/{id}', [AdminBankController::class, 'update'])->name('bank.update');
    Route::delete('/bank/{id}', [AdminBankController::class, 'destroy'])->name('bank.destroy');

    Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [AdminPesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{id}/status', [AdminPesananController::class, 'updateStatus'])->name('pesanan.status');

    Route::get('/kasir', [AdminKasirController::class, 'index'])->name('kasir.index');
    Route::post('/kasir', [AdminKasirController::class, 'store'])->name('kasir.store');
    Route::get('/kasir/{pesanan}/struk', [AdminKasirController::class, 'struk'])->name('kasir.struk');

    Route::get('/verifikasi-pembayaran', [AdminVerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::post('/verifikasi-pembayaran/{id}', [AdminVerifikasiController::class, 'verify'])->name('verifikasi.process');

    Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');
});

// Manager / Owner Routes
Route::middleware(['auth', 'role:manager'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pegawai', [ManagerPegawaiController::class, 'index'])->name('pegawai.index');
    Route::post('/pegawai', [ManagerPegawaiController::class, 'store'])->name('pegawai.store');
    Route::put('/pegawai/{pegawai}', [ManagerPegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{pegawai}', [ManagerPegawaiController::class, 'destroy'])->name('pegawai.destroy');

    Route::get('/clustering', [ManagerClusteringController::class, 'index'])->name('clustering.index');
    Route::post('/clustering/proses', [ManagerClusteringController::class, 'process'])->name('clustering.process');
    Route::get('/clustering/riwayat', [ManagerClusteringController::class, 'history'])->name('clustering.history');
    Route::get('/clustering/{id}', [ManagerClusteringController::class, 'show'])->name('clustering.show');

    Route::get('/laporan/penjualan', [ManagerLaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/pemesanan', [ManagerLaporanController::class, 'pemesanan'])->name('laporan.pemesanan');
    Route::get('/laporan/stok-klaster', [ManagerLaporanController::class, 'stokKlaster'])->name('laporan.stok_klaster');
    Route::get('/laporan/pelanggan', [ManagerLaporanController::class, 'pelanggan'])->name('laporan.pelanggan');
    Route::get('/laporan/pegawai', [ManagerLaporanController::class, 'pegawai'])->name('laporan.pegawai');
});
