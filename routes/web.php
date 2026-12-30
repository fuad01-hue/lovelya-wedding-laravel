<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Landing
Route::get('/', [DashboardController::class, 'landing'])->name('landing');

// Midtrans Webhook (tanpa auth, bebas CSRF di bootstrap/app.php)
Route::post('/webhooks/midtrans', [PaymentController::class, 'midtransWebhook'])->name('webhooks.midtrans');

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.update');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/paket/{id}', [DashboardController::class, 'paketDetail'])->name('paket.detail');

    // Customer Booking
    Route::get('/pesan', [BookingController::class, 'orderCustomer'])->name('customer.order');
    Route::post('/pesan', [BookingController::class, 'simpanCustomer'])->name('customer.order.simpan');
    Route::get('/pesanan/{id}/bukti', [BookingController::class, 'bukti'])->name('booking.bukti');
    Route::post('/pesanan/{id}/bayar-dummy', [PaymentController::class, 'bayarDummy'])->name('booking.bayar-dummy');
    Route::post('/pesanan/{id}/midtrans/token', [PaymentController::class, 'midtransToken'])->name('booking.midtrans.token');
    Route::post('/pesanan/{id}/midtrans/cek-status', [PaymentController::class, 'midtransCekStatus'])->name('booking.midtrans.status');

    // Staff / Tim Lapangan Schedule
    Route::middleware('role:Tim Lapangan,MUA,Dekorasi,Administrator,Admin,Pemilik,Owner')->group(function () {
    Route::get('/jadwal-tim', [BookingController::class, 'jadwalTimLapangan'])->name('jadwal.tim');
    Route::post('/jadwal-tim/{id}/terima', [BookingController::class, 'terimaTugas'])->name('jadwal.tim.terima');
    });

    // Admin & Staff Management Routes
    Route::middleware('role:Administrator,Admin,Pemilik,Owner,Kasir')->group(function () {
        Route::get('/pesanan', [BookingController::class, 'index'])->name('pesanan.index');
        Route::post('/pesanan', [BookingController::class, 'simpan'])->name('pesanan.simpan');
        Route::get('/pesanan/{id}', [BookingController::class, 'detail'])->name('pesanan.detail');
        Route::post('/pesanan/{id}/update', [BookingController::class, 'update'])->name('pesanan.update');
        Route::post('/pesanan/{id}/batalkan', [BookingController::class, 'batalkan'])->name('pesanan.batalkan');
        Route::post('/pesanan/{id}/assign-tim', [BookingController::class, 'assignTim'])->name('pesanan.assign_tim');

        Route::get('/pembayaran', [PaymentController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran', [PaymentController::class, 'simpan'])->name('pembayaran.simpan');
        Route::get('/pembayaran/{id}/kuitansi', [PaymentController::class, 'kuitansi'])->name('pembayaran.kuitansi');

        Route::get('/master', [MasterController::class, 'index'])->name('master.index');
        Route::post('/master/klien', [MasterController::class, 'simpanKlien'])->name('master.klien.simpan');
        Route::post('/master/paket', [MasterController::class, 'simpanPaket'])->name('master.paket.simpan');

        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    });

    Route::middleware('role:Administrator,Admin,Pemilik,Owner,Tim Lapangan,MUA,Dekorasi')->group(function () {
        Route::get('/inventaris', [InventoryController::class, 'index'])->name('inventaris.index');
    });

    Route::middleware('role:Administrator,Admin,Pemilik,Owner')->group(function () {
        Route::get('/inventaris/{id}/detail', [InventoryController::class, 'detail'])->name('inventaris.detail');
        Route::post('/inventaris/barang', [InventoryController::class, 'simpanBarang'])->name('inventaris.barang.simpan');
        Route::post('/inventaris/keluar', [InventoryController::class, 'barangKeluar'])->name('inventaris.keluar');
        Route::post('/inventaris/kembali', [InventoryController::class, 'barangKembali'])->name('inventaris.kembali');

        Route::get('/pengguna', [UserController::class, 'index'])->name('pengguna.index');
        Route::post('/pengguna', [UserController::class, 'simpan'])->name('pengguna.simpan');
    });

    Route::middleware('role:Pemilik,Owner')->group(function () {
        Route::post('/pengguna/{id}/divisi', [UserController::class, 'updateDivisi'])->name('pengguna.divisi');
        Route::post('/pengguna/{id}/toggle', [UserController::class, 'toggle'])->name('pengguna.toggle');
    });
});
