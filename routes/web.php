<?php

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BengkelController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// halaman utama publik
Route::get('/', [BengkelController::class, 'home'])->name('home');

// arahkan dashboard setelah login sesuai role masing-masing
Route::get('/dashboard', function (Request $request) {
    /** @var User $user */
    $user = $request->user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('user.layanan');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // route untuk user / pelanggan
    Route::get('/user/layanan', [BengkelController::class, 'layanan'])->name('user.layanan');
    Route::get('/user/pesan', [BengkelController::class, 'formPesan'])->name('user.pesan');
    Route::post('/user/pesan/konfirmasi', [BengkelController::class, 'konfirmasi'])->name('user.pesan.konfirmasi');
    Route::get('/user/pesan/konfirmasi', [BengkelController::class, 'cekPesanan'])->name('user.pesan.cek');
    Route::get('/user/pesan/ubah', [BengkelController::class, 'ubahPesanan'])->name('user.pesan.ubah');
    Route::post('/user/pesan', [BengkelController::class, 'storeOrder'])->name('user.pesan.store');
    Route::get('/user/pesan/berhasil/{id}', [BengkelController::class, 'berhasil'])->name('user.pesan.berhasil');
    Route::get('/user/riwayat', [BengkelController::class, 'riwayat'])->name('user.riwayat');
    Route::post('/user/order/{id}/batal', [BengkelController::class, 'batalOrder'])->name('user.order.batal');

    // cetak nota pdf
    Route::get('/order/{id}/nota', [BengkelController::class, 'nota'])->name('order.nota');

    // route khusus admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/order/{id}/status', [AdminController::class, 'ubahStatusOrder'])->name('order.status');

        Route::get('/layanan', [AdminController::class, 'layananIndex'])->name('layanan.index');
        Route::get('/layanan/tambah', [AdminController::class, 'layananCreate'])->name('layanan.create');
        Route::post('/layanan', [AdminController::class, 'layananStore'])->name('layanan.store');
        Route::get('/layanan/{id}/edit', [AdminController::class, 'layananEdit'])->name('layanan.edit');
        Route::put('/layanan/{id}', [AdminController::class, 'layananUpdate'])->name('layanan.update');
        Route::delete('/layanan/{id}', [AdminController::class, 'layananDestroy'])->name('layanan.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
