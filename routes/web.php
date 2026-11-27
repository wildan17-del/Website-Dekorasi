<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer;
use App\Http\Controllers\DecorationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\Vendor;
use App\Http\Controllers\VendorPageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [DecorationController::class, 'index'])->name('decorations.index');
Route::get('/katalog/{decoration}', [DecorationController::class, 'show'])->name('decorations.show');
Route::get('/paket', [PackageController::class, 'index'])->name('packages.index');
Route::get('/vendor/{vendor}', [VendorPageController::class, 'show'])->name('vendor.show');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Customer
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', Customer\DashboardController::class)->name('dashboard');

    Route::get('/desain', [Customer\DesignController::class, 'index'])->name('designs.index');
    Route::get('/desain/buat', [Customer\DesignController::class, 'create'])->name('designs.create');
    Route::post('/desain', [Customer\DesignController::class, 'store'])->name('designs.store');
    Route::get('/desain/{design}', [Customer\DesignController::class, 'show'])->name('designs.show');
    Route::delete('/desain/{design}', [Customer\DesignController::class, 'destroy'])->name('designs.destroy');
    Route::post('/desain/{design}/kirim', [Customer\DesignController::class, 'send'])->name('designs.send');

    Route::get('/pesanan', [Customer\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/pesanan/buat', [Customer\BookingController::class, 'create'])->name('bookings.create');
    Route::post('/pesanan', [Customer\BookingController::class, 'store'])->name('bookings.store');
    Route::get('/pesanan/{booking}', [Customer\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/pesanan/{booking}/batal', [Customer\BookingController::class, 'cancel'])->name('bookings.cancel');

    Route::get('/pembayaran/{booking}', [Customer\PaymentController::class, 'show'])->name('payments.show');
    Route::post('/pembayaran/{booking}', [Customer\PaymentController::class, 'pay'])->name('payments.pay');

    Route::get('/ulasan/{booking}', [Customer\ReviewController::class, 'create'])->name('reviews.create');
    Route::post('/ulasan/{booking}', [Customer\ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/profil', [Customer\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [Customer\ProfileController::class, 'update'])->name('profile.update');

    Route::post('/vendor/{vendor}/konsultasi', [VendorPageController::class, 'consult'])->name('consult');
});

/*
|--------------------------------------------------------------------------
| Vendor Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:vendor'])->prefix('vendor-dashboard')->name('vendor.')->group(function () {
    Route::get('/dashboard', Vendor\DashboardController::class)->name('dashboard');

    Route::get('/profil', [Vendor\ProfileController::class, 'edit'])->name('profile');
    Route::put('/profil', [Vendor\ProfileController::class, 'update'])->name('profile.update');

    Route::get('/dekorasi', [Vendor\DecorationController::class, 'index'])->name('decorations.index');
    Route::get('/dekorasi/buat', [Vendor\DecorationController::class, 'create'])->name('decorations.create');
    Route::post('/dekorasi', [Vendor\DecorationController::class, 'store'])->name('decorations.store');
    Route::get('/dekorasi/{decoration}/edit', [Vendor\DecorationController::class, 'edit'])->name('decorations.edit');
    Route::put('/dekorasi/{decoration}', [Vendor\DecorationController::class, 'update'])->name('decorations.update');
    Route::delete('/dekorasi/{decoration}', [Vendor\DecorationController::class, 'destroy'])->name('decorations.destroy');

    Route::get('/paket', [Vendor\PackageController::class, 'index'])->name('packages.index');
    Route::get('/paket/buat', [Vendor\PackageController::class, 'create'])->name('packages.create');
    Route::post('/paket', [Vendor\PackageController::class, 'store'])->name('packages.store');
    Route::get('/paket/{package}/edit', [Vendor\PackageController::class, 'edit'])->name('packages.edit');
    Route::put('/paket/{package}', [Vendor\PackageController::class, 'update'])->name('packages.update');
    Route::delete('/paket/{package}', [Vendor\PackageController::class, 'destroy'])->name('packages.destroy');

    Route::get('/pesanan', [Vendor\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/pesanan/{booking}', [Vendor\BookingController::class, 'show'])->name('bookings.show');
    Route::post('/pesanan/{booking}/status', [Vendor\BookingController::class, 'updateStatus'])->name('bookings.status');

    Route::get('/konsultasi', [Vendor\ConsultationController::class, 'index'])->name('consultations.index');
    Route::post('/konsultasi/{consultation}/baca', [Vendor\ConsultationController::class, 'markRead'])->name('consultations.read');
    Route::post('/konsultasi/{consultation}/balas', [Vendor\ConsultationController::class, 'reply'])->name('consultations.reply');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', Admin\DashboardController::class)->name('dashboard');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [Admin\UserController::class, 'updateRole'])->name('users.role');

    Route::get('/vendors', [Admin\VendorController::class, 'index'])->name('vendors.index');
    Route::put('/vendors/{vendor}/verify', [Admin\VendorController::class, 'toggleVerify'])->name('vendors.verify');

    Route::get('/dekorasi', [Admin\DecorationController::class, 'index'])->name('decorations.index');
    Route::get('/dekorasi/buat', [Admin\DecorationController::class, 'create'])->name('decorations.create');
    Route::post('/dekorasi', [Admin\DecorationController::class, 'store'])->name('decorations.store');
    Route::get('/dekorasi/{decoration}/edit', [Admin\DecorationController::class, 'edit'])->name('decorations.edit');
    Route::put('/dekorasi/{decoration}', [Admin\DecorationController::class, 'update'])->name('decorations.update');
    Route::put('/dekorasi/{decoration}/populer', [Admin\DecorationController::class, 'togglePopular'])->name('decorations.popular');
    Route::delete('/dekorasi/{decoration}', [Admin\DecorationController::class, 'destroy'])->name('decorations.destroy');

    Route::get('/paket', [Admin\PackageController::class, 'index'])->name('packages.index');
    Route::delete('/paket/{package}', [Admin\PackageController::class, 'destroy'])->name('packages.destroy');

    Route::get('/pesanan', [Admin\BookingController::class, 'index'])->name('bookings.index');
    Route::get('/pesanan/{booking}', [Admin\BookingController::class, 'show'])->name('bookings.show');
    Route::put('/pesanan/{booking}/status', [Admin\BookingController::class, 'updateStatus'])->name('bookings.status');
});
