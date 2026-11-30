<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\BookingVerificationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\SystemAlertController;
use App\Http\Controllers\Admin\UserVerificationController;
use App\Http\Controllers\Admin\VehicleController as AdminVehicleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Penyewa\BookingController as PenyewaBookingController;
use App\Http\Controllers\Penyewa\DashboardController as PenyewaDashboardController;
use App\Http\Controllers\Penyewa\PaymentController as PenyewaPaymentController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/kendaraan/{vehicle}', [HomeController::class, 'showVehicle'])->name('vehicles.show');
Route::get('/pengumuman', [HomeController::class, 'announcements'])->name('announcements.public');
Route::get('/cek-status', [AuthController::class, 'checkStatusForm'])->name('status.check');
Route::post('/cek-status', [AuthController::class, 'checkStatusLookup'])->name('status.lookup');

// Guest auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/status-akun', [AuthController::class, 'accountStatus'])->name('account.status');

    // Penyewa routes (verified account required for booking & payment)
    Route::prefix('penyewa')
        ->name('penyewa.')
        ->middleware(['role:penyewa', 'approved.penyewa'])
        ->group(function () {
            Route::get('/dashboard', [PenyewaDashboardController::class, 'index'])->name('dashboard');
            Route::get('/pemesanan', [PenyewaBookingController::class, 'index'])->name('bookings.index');
            Route::get('/pemesanan/buat', [PenyewaBookingController::class, 'create'])->name('bookings.create');
            Route::post('/pemesanan', [PenyewaBookingController::class, 'store'])->name('bookings.store');
            Route::get('/pemesanan/{booking}', [PenyewaBookingController::class, 'show'])->name('bookings.show');
            Route::patch('/pemesanan/{booking}/batal', [PenyewaBookingController::class, 'cancel'])->name('bookings.cancel');

            Route::get('/pemesanan/{booking}/bayar', [PenyewaPaymentController::class, 'create'])->name('payments.create');
            Route::post('/pemesanan/{booking}/bayar', [PenyewaPaymentController::class, 'store'])->name('payments.store');
        });

    // Admin routes
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::get('/penyewa', [UserVerificationController::class, 'index'])->name('users.index');
            Route::patch('/penyewa/{user}/setujui', [UserVerificationController::class, 'approve'])->name('users.approve');
            Route::patch('/penyewa/{user}/tolak', [UserVerificationController::class, 'reject'])->name('users.reject');

            Route::resource('kendaraan', AdminVehicleController::class)
                ->parameters(['kendaraan' => 'vehicle'])
                ->names('vehicles')
                ->except(['show']);

            Route::get('/pemesanan', [BookingVerificationController::class, 'index'])->name('bookings.index');
            Route::patch('/pemesanan/{booking}/setujui', [BookingVerificationController::class, 'approve'])->name('bookings.approve');
            Route::patch('/pemesanan/{booking}/tolak', [BookingVerificationController::class, 'reject'])->name('bookings.reject');
            Route::patch('/pemesanan/{booking}/selesai', [BookingVerificationController::class, 'complete'])->name('bookings.complete');

            Route::get('/pembayaran', [PaymentVerificationController::class, 'index'])->name('payments.index');
            Route::patch('/pembayaran/{payment}/verifikasi', [PaymentVerificationController::class, 'verify'])->name('payments.verify');
            Route::patch('/pembayaran/{payment}/tolak', [PaymentVerificationController::class, 'reject'])->name('payments.reject');

            Route::resource('pengumuman', AdminAnnouncementController::class)
                ->parameters(['pengumuman' => 'announcement'])
                ->names('announcements')
                ->except(['show']);

            Route::get('/system-alerts', [SystemAlertController::class, 'index'])->name('alerts.index');
            Route::post('/system-alerts/test', [SystemAlertController::class, 'triggerTest'])->name('alerts.test');
            Route::patch('/system-alerts/{alert}/resolve', [SystemAlertController::class, 'resolve'])->name('alerts.resolve');
            Route::post('/system-alerts/resolve-all', [SystemAlertController::class, 'resolveAll'])->name('alerts.resolveAll');
        });
});
