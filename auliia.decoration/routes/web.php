<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\DecorationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dekorasi', [DecorationController::class, 'index'])->name('decorations.index');
Route::get('/dekorasi/{decoration:slug}', [DecorationController::class, 'show'])->name('decorations.show');
Route::get('/kategori/{slug}', function (string $slug) {
    return redirect()->route('decorations.index', ['kategori' => $slug]);
})->name('categories.show');

// Cek ketersediaan tanggal (dipakai form pemesanan lewat fetch)
Route::get('/api/cek-tanggal', [OrderController::class, 'cekTanggal'])->name('orders.cek-tanggal');

/*
|--------------------------------------------------------------------------
| Autentikasi (Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Pesanan (user login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => redirect()->route('orders.index'))->name('dashboard');

    Route::get('/pesan/{decoration:slug}', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan-saya', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan-saya/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/pesanan-saya/{order}/bayar', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/pesanan-saya/{order}/bayar/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Panel admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', Admin\CategoryController::class)
        ->except(['show'])
        ->parameters(['kategori' => 'category'])
        ->names('categories');

    Route::resource('dekorasi', Admin\DecorationController::class)
        ->except(['show'])
        ->parameters(['dekorasi' => 'decoration'])
        ->names('decorations');

    Route::get('pesanan', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('pesanan/{order}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::patch('pesanan/{order}/terima', [Admin\OrderController::class, 'terima'])->name('orders.terima');
    Route::patch('pesanan/{order}/tolak', [Admin\OrderController::class, 'tolak'])->name('orders.tolak');
    Route::patch('pesanan/{order}/selesai', [Admin\OrderController::class, 'selesai'])->name('orders.selesai');

    Route::get('pembayaran', [Admin\PaymentController::class, 'index'])->name('payments.index');
    Route::patch('pembayaran/{payment}/verifikasi', [Admin\PaymentController::class, 'verifikasi'])->name('payments.verifikasi');

    Route::get('jadwal', [Admin\ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('jadwal/blokir', [Admin\ScheduleController::class, 'blokir'])->name('schedule.blokir');
    Route::delete('jadwal/blokir/{blockedDate}', [Admin\ScheduleController::class, 'unblokir'])->name('schedule.unblokir');

    Route::get('laporan', [Admin\ReportController::class, 'index'])->name('reports.index');
});
