<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SesiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KasirController;

Route::middleware(['guest'])->group(function () {
    Route::get('/', [SesiController::class, 'index'])->name('login');
    Route::post('/login', [SesiController::class, 'login']);
});

// untuk user login
Route::middleware(['auth'])->group(function () {
    // dashboard admin
    Route::get('/admin', [AdminController::class, 'index_admin'])->name('admin');

    // halaman daftar buku
    Route::get('/admin/buku', [AdminController::class, 'buku'])->name('admin.buku');

    // form tambah buku
    Route::get('/admin/create_buku', [AdminController::class, 'createBuku'])->name('admin.create_buku');
    Route::post('/admin/buku/store', [AdminController::class, 'storeBuku'])->name('admin.buku.store');

    // edit buku
    Route::get('/admin/buku/{id}/edit', [AdminController::class, 'editBuku'])->name('admin.buku.edit');
    Route::put('/admin/buku/{id}', [AdminController::class, 'updateBuku'])->name('admin.buku.update');

    // hpus buku
    Route::delete('/admin/buku/{id}', [AdminController::class, 'destroyBuku'])->name('admin.buku.destroy');

    //untuk rincian aksi buku 
    Route::get('/admin/buku/{id}', [AdminController::class, 'showBuku']);

    // Daftar kategori
    Route::get('/admin/kategori', [AdminController::class, 'TbKategori'])->name('admin.kategori');

    // Create kategori
    Route::get('/admin/create/kategori', [AdminController::class, 'createKategori'])->name('admin.create_kategori');
    Route::post('/admin/kategori/store', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');

    // Edit kategori
    Route::get('/admin/kategori/{id}/edit', [AdminController::class, 'editKategori'])->name('admin.edit_kategori');

    // Update data
    Route::put('/admin/kategori/{id}', [AdminController::class, 'updateKategori'])->name('admin.update_kategori');

    // Delete data
    Route::delete('/admin/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.delete_kategori');

    // halaman laporan
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');

    // logout
    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');

    // Menu Detail
    Route::prefix('admin')->group(function () {
        Route::get('/detail', [AdminController::class, 'detail'])->name('admin.detail');
        Route::get('/detail/create', [AdminController::class, 'createDetail'])->name('admin.createDetail');
        Route::post('/detail/store', [AdminController::class, 'storeDetail'])->name('admin.storeDetail');
        Route::get('/detail/{id}/edit', [AdminController::class, 'editDetail'])->name('admin.editDetail');
        Route::put('/detail/{id}', [AdminController::class, 'updateDetail'])->name('admin.updateDetail');
        Route::delete('/detail/{id}', [AdminController::class, 'destroyDetail'])->name('admin.destroyDetail');
    });

    // MENU DT USER
    Route::get('/admin/user', [UserController::class, 'user'])->name('admin.user');

    // Create kategori
    Route::get('/admin/create/user', [UserController::class, 'createUser'])->name('admin.create_user');
    Route::post('/admin/user/store', [UserController::class, 'storeUser'])->name('admin.store_user');

    // Edit kategori
    Route::get('/admin/user/{id}/edit', [UserController::class, 'editUser'])->name('admin.edit_user');

    // Update data
    Route::put('/admin/user/{id}', [UserController::class, 'updateUser'])->name('admin.update_user');

    // Delete data
    Route::delete('/admin/user/{id}', [UserController::class, 'destroyUser'])->name('admin.delete_user');

    // KASIR DASHBOARD
    Route::get('/kasir', [KasirController::class, 'index_kasir'])->name('kasir');

    // halaman transaksi
    Route::get('/kasir/transaksi', [KasirController::class, 'transaksi'])->name('kasir.transaksi');

    // route/web.php
    Route::post('/kasir/checkout', [KasirController::class, 'checkout'])->name('kasir.checkout');

    // halaman struk
    Route::get('/kasir/struk/{id}', [KasirController::class, 'struk'])->name('kasir.struk');
    
    // Update Stok via AJAX
    Route::post('/kasir/update-stok', [KasirController::class, 'updateStokAjax'])->name('kasir.updateStok');

    // Update Stok Realtime
    Route::post('/kasir/update-stok-realtime', [KasirController::class, 'updateStokRealtime'])->name('kasir.updateStokRealtime');

    // halaman riwayat transaksi
    Route::get('/kasir/riwayat-transaksi', [KasirController::class, 'riwayatTransaksi'])->name('kasir.riwayat');

    // halaman riwayat kasir
    Route::get('/kasir/riwayat-kasir', [KasirController::class, 'riwayatKasir'])->name('kasir.riwayatKasir');

    // Detail Transaksi
    Route::get('/kasir/transaksi/{id}/detail', [KasirController::class, 'getDetailTransaksi']);

});
