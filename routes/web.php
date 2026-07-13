<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProdukController as AdminProdukController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\ReservasiController as AdminReservasiController;

use App\Http\Controllers\Pelanggan\HewanController;
use App\Http\Controllers\Pelanggan\DashboardController;
use App\Http\Controllers\Pelanggan\ProfilController;
use App\Http\Controllers\Pelanggan\ProdukController as PelangganProdukController;
use App\Http\Controllers\Pelanggan\ReservasiController as PelangganReservasiController;
use App\Http\Controllers\Pelanggan\CartController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PesananController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'index']);
Route::post('/register', [RegisterController::class, 'store']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {



        Route::resource(
            'user',
            UserController::class
        );

        Route::get('/admin/pelanggan', [CustomerController::class, 'index'])
            ->name('admin.pelanggan.index');

        Route::get(
            '/dashboard',
            [AdminController::class, 'dashboard']
        )->name('admin.dashboard');
        Route::resource(
            'layanan',
            LayananController::class
        );
        Route::resource(
            'produk',
            AdminProdukController::class
        );
        Route::get(
            '/reservasi',
            [AdminReservasiController::class, 'index']
        )->name('admin.reservasi.index');
        Route::post(
            '/reservasi/{reservasi}/status',
            [AdminReservasiController::class, 'updateStatus']
        )->name('admin.reservasi.status');

        // pembayaran
        Route::get(
            '/admin/pembayaran',
            [PembayaranController::class, 'index']
        )->name('admin.pembayaran.index');

        Route::post(
            '/admin/pembayaran/{pembayaran}/verifikasi',
            [PembayaranController::class, 'verifikasi']
        )->name('admin.pembayaran.verifikasi');

        // pesanan
        Route::get(
            '/pesanan',
            [PesananController::class, 'adminIndex']
        )->name('admin.pesanan.index');

        Route::post(
            '/pesanan/{pesanan}/status',
            [PesananController::class, 'updateStatus']
        )->name('admin.pesanan.status');
    });

// pelanggan
Route::middleware(['auth'])->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('pelanggan.dashboard');

    Route::resource('hewan', HewanController::class);

    Route::get(
        '/produk',
        [PelangganProdukController::class, 'index']
    )->name('pelanggan.produk.index');

    Route::get(
        '/produk/{produk}',
        [PelangganProdukController::class, 'show']
    )->name('pelanggan.produk.show');

    Route::get(
        '/profil',
        [ProfilController::class, 'index']
    )->name('profil.index');

    Route::get(
        '/profil/edit',
        [ProfilController::class, 'edit']
    )->name('profil.edit');

    Route::put(
        '/profil/update',
        [ProfilController::class, 'update']
    )->name('profil.update');

    Route::get(
        '/reservasi',
        [PelangganReservasiController::class, 'index']
    )->name('reservasi.index');

    Route::get(
        '/reservasi/create/{layanan}',
        [PelangganReservasiController::class, 'create']
    )->name('reservasi.create');

    Route::post(
        '/reservasi/store',
        [PelangganReservasiController::class, 'store']
    )->name('reservasi.store');

    Route::get(
        '/reservasi/riwayat',
        [PelangganReservasiController::class, 'riwayat']
    )->name('reservasi.riwayat');

    // pembayaran reservasi
    Route::get(
        '/pembayaran/{reservasi}/create',
        [PembayaranController::class, 'create']
    )->name('pembayaran.create');

    Route::post(
        '/pembayaran/{reservasi}',
        [PembayaranController::class, 'store']
    )->name('pembayaran.store');

    // riwayat pembayaran
    Route::get(
        '/riwayat-pembayaran',
        [PembayaranController::class, 'riwayat']
    )->name('pembayaran.riwayat');

    // pembayaran pesanan
    Route::get(
        '/pembayaran-pesanan/{pesanan}/create',
        [PembayaranController::class, 'createPesanan']
    )->name('pembayaran.pesanan.create');

    Route::post(
        '/pembayaran-pesanan/{pesanan}',
        [PembayaranController::class, 'storePesanan']
    )->name('pembayaran.pesanan.store');

    Route::get(
        '/pesanan/create/{produk}',
        [PesananController::class, 'create']
    )->name('pesanan.create');

    Route::post(
        '/pesanan/store/{produk}',
        [PesananController::class, 'store']
    )->name('pesanan.store');

    Route::get(
        '/riwayat-pesanan',
        [PesananController::class, 'riwayat']
    )->name('pesanan.riwayat');

    Route::get(
        '/pesanan/{pesanan}',
        [PesananController::class, 'show']
    )->name('pesanan.show');

    // keranjang 
    Route::post('/cart/add/{produk}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/update/{produk}', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove/{produk}', [CartController::class, 'remove'])->name('cart.remove');
});
