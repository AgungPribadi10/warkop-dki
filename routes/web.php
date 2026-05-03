<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\TableController as AdminTableController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\Owner\RevenueController as OwnerRevenueController;
use App\Http\Controllers\Owner\StaffController as OwnerStaffController;
use App\Http\Controllers\Karyawan\AbsensiController as KaryawanAbsensiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Guest)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu
Route::prefix('menu')->name('menu.')->group(function () {
    Route::get('/', [MenuController::class, 'index'])->name('index');
    Route::get('/{slug}', [MenuController::class, 'show'])->name('show');
});

// Cart
Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah', [CartController::class, 'add'])->name('add');
    Route::patch('/update', [CartController::class, 'update'])->name('update');
    Route::delete('/hapus/{menuId}', [CartController::class, 'remove'])->name('remove');
});

// Reservasi
Route::prefix('reservasi')->name('reservation.')->group(function () {
    Route::get('/', [ReservationController::class, 'create'])->name('create');
    Route::post('/', [ReservationController::class, 'store'])->name('store');
    Route::post('/cek-ketersediaan', [ReservationController::class, 'checkAvailability'])->name('check');
    Route::post('/meja-tersedia', [ReservationController::class, 'availableTables'])->name('available-tables');
    Route::get('/sukses/{code}', [ReservationController::class, 'success'])->name('success');
});

// Order / Checkout
Route::get('/checkout', [OrderController::class, 'create'])->name('checkout');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{code}', [OrderController::class, 'show'])->name('order.show');

// Payment
Route::post('/pembayaran/{payment}/proses', [PaymentController::class, 'process'])->name('payment.process');

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze - Single Login Page)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes — role: owner | admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:owner|admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Kategori
    Route::resource('kategori', AdminCategoryController::class)->parameters(['kategori' => 'category']);

    // Menu
    Route::resource('menu', AdminMenuController::class)->parameters(['menu' => 'menu']);

    // Meja
    Route::resource('meja', AdminTableController::class)->parameters(['meja' => 'table']);

    // Reservasi
    Route::prefix('reservasi')->name('reservations.')->group(function () {
        Route::get('/', [AdminReservationController::class, 'index'])->name('index');
        Route::get('/{reservation}', [AdminReservationController::class, 'show'])->name('show');
        Route::patch('/{reservation}/status', [AdminReservationController::class, 'updateStatus'])->name('updateStatus');
    });

    // Order
    Route::prefix('order')->name('orders.')->group(function () {
        Route::get('/', [AdminOrderController::class, 'index'])->name('index');
        Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
    });

    // Absensi (Admin Side)
    Route::prefix('mulai-absen')->name('absensi.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\AbsensiController::class, 'index'])->name('index');
        Route::get('/token', [\App\Http\Controllers\Admin\AbsensiController::class, 'getToken'])->name('token');
    });
});

/*
|--------------------------------------------------------------------------
| Owner Routes — role: owner only
|--------------------------------------------------------------------------
*/

Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard',  [OwnerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/revenue',    [OwnerRevenueController::class,   'index'])->name('revenue');
    Route::get('/staff',      [OwnerStaffController::class,     'index'])->name('staff');
});

/*
|--------------------------------------------------------------------------
| Karyawan Routes — role: karyawan only
|--------------------------------------------------------------------------
*/

Route::prefix('karyawan')->name('karyawan.')->middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/absensi', [KaryawanAbsensiController::class, 'index'])->name('absensi');
    Route::post('/absensi/masuk', [KaryawanAbsensiController::class, 'clockIn'])->name('absensi.clock-in');
    Route::post('/absensi/pulang', [KaryawanAbsensiController::class, 'clockOut'])->name('absensi.clock-out');
    Route::post('/absensi/scan-qr', [KaryawanAbsensiController::class, 'scanQr'])->name('absensi.scan-qr');
});
