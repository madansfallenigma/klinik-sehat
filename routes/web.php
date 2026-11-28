<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController as AdminDoctorController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Doctor\ConsultationController as DoctorConsultationController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\DoctorCatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\Patient\BookingController;
use App\Http\Controllers\Patient\DashboardController as PatientDashboardController;
use App\Http\Controllers\Patient\PaymentController as PatientPaymentController;
use App\Http\Controllers\Patient\ProfileController as PatientProfileController;
use App\Http\Controllers\Patient\ReservationController as PatientReservationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dokter', [DoctorCatalogController::class, 'index'])->name('dokter.index');
Route::get('/dokter/{dokter}', [DoctorCatalogController::class, 'show'])
    ->whereNumber('dokter')
    ->name('dokter.show');

Route::post('/midtrans/webhook', MidtransWebhookController::class)->name('midtrans.webhook');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.update');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function (Request $request) {
    return redirect()->route($request->user()->dashboardRouteName());
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:pasien'])
    ->prefix('pasien')
    ->name('pasien.')
    ->group(function (): void {
        Route::get('/dashboard', [PatientDashboardController::class, 'index'])->name('dashboard');

        Route::get('/reservasi/dokter/{dokter}', [BookingController::class, 'create'])
            ->whereNumber('dokter')
            ->name('reservasi.create');
        Route::post('/reservasi/ringkasan', [BookingController::class, 'preview'])->name('reservasi.preview');
        Route::post('/reservasi', [BookingController::class, 'store'])->middleware('throttle:20,1')->name('reservasi.store');

        Route::get('/reservasi/{reservasi}/berhasil', [PatientReservationController::class, 'success'])
            ->whereNumber('reservasi')
            ->name('reservasi.berhasil');
        Route::get('/riwayat', [PatientReservationController::class, 'index'])->name('reservasi.index');
        Route::get('/reservasi/{reservasi}', [PatientReservationController::class, 'show'])
            ->whereNumber('reservasi')
            ->name('reservasi.show');
        Route::patch('/reservasi/{reservasi}/batalkan', [PatientReservationController::class, 'cancel'])
            ->whereNumber('reservasi')
            ->name('reservasi.cancel');
        Route::get('/reservasi/{reservasi}/reschedule', [PatientReservationController::class, 'rescheduleForm'])
            ->whereNumber('reservasi')
            ->name('reservasi.reschedule');
        Route::patch('/reservasi/{reservasi}/reschedule', [PatientReservationController::class, 'reschedule'])
            ->whereNumber('reservasi')
            ->name('reservasi.reschedule.update');

        Route::get('/pembayaran', [PatientPaymentController::class, 'index'])->name('pembayaran.index');
        Route::get('/reservasi/{reservasi}/pembayaran', [PatientPaymentController::class, 'show'])
            ->whereNumber('reservasi')
            ->name('pembayaran.show');
        Route::post('/pembayaran/{pembayaran}/bukti', [PatientPaymentController::class, 'upload'])
            ->whereNumber('pembayaran')
            ->middleware('throttle:10,1')
            ->name('pembayaran.upload');
        Route::post('/pembayaran/{pembayaran}/midtrans/token', [PatientPaymentController::class, 'midtransToken'])
            ->whereNumber('pembayaran')
            ->middleware('throttle:20,1')
            ->name('pembayaran.midtrans.token');
        Route::get('/pembayaran/{pembayaran}/bukti', [PatientPaymentController::class, 'bukti'])
            ->whereNumber('pembayaran')
            ->name('pembayaran.bukti');

        Route::get('/profil', [PatientProfileController::class, 'edit'])->name('profil.edit');
        Route::put('/profil', [PatientProfileController::class, 'update'])->name('profil.update');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('dokter', AdminDoctorController::class)->except(['show']);
        Route::resource('jadwal', AdminScheduleController::class)->except(['show']);

        Route::get('/reservasi', [AdminReservationController::class, 'index'])->name('reservasi.index');
        Route::get('/reservasi/{reservasi}', [AdminReservationController::class, 'show'])
            ->whereNumber('reservasi')
            ->name('reservasi.show');
        Route::patch('/reservasi/{reservasi}/verifikasi', [AdminReservationController::class, 'verify'])
            ->whereNumber('reservasi')
            ->name('reservasi.verify');
        Route::patch('/reservasi/{reservasi}/batalkan', [AdminReservationController::class, 'cancel'])
            ->whereNumber('reservasi')
            ->name('reservasi.cancel');

        Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/{pembayaran}', [AdminPaymentController::class, 'show'])
            ->whereNumber('pembayaran')
            ->name('pembayaran.show');
        Route::get('/pembayaran/{pembayaran}/bukti', [AdminPaymentController::class, 'bukti'])
            ->whereNumber('pembayaran')
            ->name('pembayaran.bukti');
        Route::patch('/pembayaran/{pembayaran}/verifikasi', [AdminPaymentController::class, 'verify'])
            ->whereNumber('pembayaran')
            ->name('pembayaran.verify');
        Route::patch('/pembayaran/{pembayaran}/tolak', [AdminPaymentController::class, 'reject'])
            ->whereNumber('pembayaran')
            ->name('pembayaran.reject');

        Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('laporan.export');
    });

Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->name('dokter.')
    ->group(function (): void {
        Route::get('/dashboard', [DoctorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/jadwal-konsultasi', [DoctorConsultationController::class, 'index'])->name('konsultasi.index');
        Route::get('/jadwal-konsultasi/{reservasi}', [DoctorConsultationController::class, 'show'])
            ->whereNumber('reservasi')
            ->name('konsultasi.show');
        Route::patch('/jadwal-konsultasi/{reservasi}/selesai', [DoctorConsultationController::class, 'complete'])
            ->whereNumber('reservasi')
            ->name('konsultasi.complete');
    });
