<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\MotorController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PengajuanKreditController;
use App\Http\Controllers\Admin\KreditController;
use App\Http\Controllers\Admin\AngsuranController;
use App\Http\Controllers\Admin\PengirimanController;
use App\Http\Controllers\Admin\Master\JenisMotorController;
use App\Http\Controllers\Admin\Master\JenisCicilanController;
use App\Http\Controllers\Admin\Master\AsuransiController;
use App\Http\Controllers\Admin\Master\MetodePembayaranController;
use App\Http\Controllers\Admin\Master\UserController;
use App\Http\Controllers\Admin\ProfileController as AdminProfile;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Shared\InvoiceController;

// Customer Controllers
use App\Http\Controllers\Customer\Auth\LoginController as CustomerLogin;
use App\Http\Controllers\Customer\Auth\RegisterController as CustomerRegister;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboard;
use App\Http\Controllers\Customer\PengajuanKreditController as CustomerPengajuan;
use App\Http\Controllers\Customer\KreditController as CustomerKredit;
use App\Http\Controllers\Customer\ProfileController as CustomerProfile;
use App\Http\Controllers\Customer\MidtransController;

use Illuminate\Support\Facades\Route;

// ─── PUBLIC (LANDING) ─────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/catalog', [LandingController::class, 'catalog'])->name('catalog');
Route::get('/motor/{motor}', [LandingController::class, 'motorDetail'])->name('motor.detail');

// ─── AUTH ─────────────────────────────────────────────────────────
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ─── ADMIN (PROTECTED) ────────────────────────────────────────────
Route::middleware(['auth', 'read_only'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Routes khusus Admin, Marketing, dan CEO (Operasional)
    Route::middleware(['role:admin,marketing,ceo'])->group(function () {
        // Pengajuan
        Route::post('/pengajuan/hitung', [PengajuanKreditController::class, 'hitung'])->name('pengajuan.hitung');
        Route::resource('pengajuan', PengajuanKreditController::class);

        // Kredit
        Route::get('/kredit', [KreditController::class, 'index'])->name('kredit.index');
        Route::get('/kredit/{kredit}', [KreditController::class, 'show'])->name('kredit.show');
        Route::post('/kredit/{kredit}/status', [KreditController::class, 'updateStatus'])->name('kredit.updateStatus');

        // Angsuran
        Route::post('/kredit/{kredit}/angsuran', [AngsuranController::class, 'store'])->name('angsuran.store');
        Route::delete('/kredit/{kredit}/angsuran/{angsuran}', [AngsuranController::class, 'destroy'])->name('angsuran.destroy');

        // Invoice
        Route::get('/angsuran/{angsuran}/invoice', [InvoiceController::class, 'installment'])->name('angsuran.invoice');
        Route::get('/pengajuan/{pengajuan}/invoice', [InvoiceController::class, 'dp'])->name('pengajuan.invoice');

        // Motor & Pelanggan
        Route::resource('motor', MotorController::class);
        Route::resource('pelanggan', PelangganController::class);
        
        // Master Kategori Motor
        Route::get('/master/jenis-motor', [JenisMotorController::class, 'index'])->name('master.jenismotor.index');
        Route::post('/master/jenis-motor', [JenisMotorController::class, 'store'])->name('master.jenismotor.store');
        Route::put('/master/jenis-motor/{jenisMotor}', [JenisMotorController::class, 'update'])->name('master.jenismotor.update');
        Route::delete('/master/jenis-motor/{jenisMotor}', [JenisMotorController::class, 'destroy'])->name('master.jenismotor.destroy');
    });

    // Routes khusus Admin SAJA (Konfigurasi)
    Route::middleware(['role:admin'])->group(function () {
        // Tenor & Cicilan
        Route::get('/master/jenis-cicilan', [JenisCicilanController::class, 'index'])->name('master.jeniscicilan.index');
        Route::post('/master/jenis-cicilan', [JenisCicilanController::class, 'store'])->name('master.jeniscicilan.store');
        Route::put('/master/jenis-cicilan/{jenisCicilan}', [JenisCicilanController::class, 'update'])->name('master.jeniscicilan.update');
        Route::delete('/master/jenis-cicilan/{jenisCicilan}', [JenisCicilanController::class, 'destroy'])->name('master.jeniscicilan.destroy');

        // Asuransi
        Route::get('/master/asuransi', [AsuransiController::class, 'index'])->name('master.asuransi.index');
        Route::post('/master/asuransi', [AsuransiController::class, 'store'])->name('master.asuransi.store');
        Route::put('/master/asuransi/{asuransi}', [AsuransiController::class, 'update'])->name('master.asuransi.update');
        Route::delete('/master/asuransi/{asuransi}', [AsuransiController::class, 'destroy'])->name('master.asuransi.destroy');

        // Metode Pembayaran
        Route::get('/master/metode-pembayaran', [MetodePembayaranController::class, 'index'])->name('master.metode.index');
        Route::post('/master/metode-pembayaran', [MetodePembayaranController::class, 'store'])->name('master.metode.store');
        Route::put('/master/metode-pembayaran/{metodePembayaran}', [MetodePembayaranController::class, 'update'])->name('master.metode.update');
        Route::delete('/master/metode-pembayaran/{metodePembayaran}', [MetodePembayaranController::class, 'destroy'])->name('master.metode.destroy');

        // Manajemen User
        Route::resource('master/user', UserController::class)->names('master.user');
    });

    // Pengiriman
    Route::middleware(['role:admin,kurir,ceo'])->group(function () {
        Route::get('/pengiriman', [PengirimanController::class, 'index'])->name('pengiriman.index');
        Route::get('/pengiriman/{pengiriman}', [PengirimanController::class, 'show'])->name('pengiriman.show');
    });

    Route::middleware(['role:kurir'])->group(function () {
        Route::put('/pengiriman/{pengiriman}', [PengirimanController::class, 'update'])->name('pengiriman.update');
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::get('/kredit/{kredit}/pengiriman/create', [PengirimanController::class, 'create'])->name('pengiriman.create');
        Route::post('/kredit/{kredit}/pengiriman', [PengirimanController::class, 'store'])->name('pengiriman.store');
    });

    // Laporan
    Route::prefix('report')->name('report.')->middleware('role:ceo')->group(function () {
        Route::get('/order', [ReportController::class, 'order'])->name('order');
        Route::get('/order/pdf', [ReportController::class, 'orderPdf'])->name('order.pdf');
        Route::get('/kredit', [ReportController::class, 'kredit'])->name('kredit');
        Route::get('/kredit/pdf', [ReportController::class, 'kreditPdf'])->name('kredit.pdf');
        Route::get('/payment', [ReportController::class, 'payment'])->name('payment');
        Route::get('/payment/pdf', [ReportController::class, 'paymentPdf'])->name('payment.pdf');
    });

    // Profile
    Route::get('/profile', [AdminProfile::class, 'show'])->name('profile');
    Route::put('/profile', [AdminProfile::class, 'update'])->name('profile.update');
});

// ─── CUSTOMER (PORTAL) ────────────────────────────────────────────
Route::prefix('customer')->name('customer.')->group(function () {
    
    // Auth
    Route::get('/login', [CustomerLogin::class, 'showLoginForm'])->name('login');
    Route::post('/login', [CustomerLogin::class, 'login']);
    Route::get('/register', [CustomerRegister::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [CustomerRegister::class, 'register']);
    Route::post('/logout', [CustomerLogin::class, 'logout'])->name('logout');

    // Protected
    Route::middleware(['auth:customer'])->group(function () {
        Route::get('/dashboard', [CustomerDashboard::class, 'index'])->name('dashboard');
        
        // Pengajuan Saya
        Route::get('/pengajuan', [CustomerPengajuan::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/create', [CustomerPengajuan::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [CustomerPengajuan::class, 'store'])->name('pengajuan.store');
        Route::post('/pengajuan/hitung', [CustomerPengajuan::class, 'hitung'])->name('pengajuan.hitung');
        Route::get('/pengajuan/{pengajuan}', [CustomerPengajuan::class, 'show'])->name('pengajuan.show');

        // Kredit & Cicilan Saya
        Route::get('/kredit', [CustomerKredit::class, 'index'])->name('kredit.index');
        Route::get('/kredit/{kredit}', [CustomerKredit::class, 'show'])->name('kredit.show');

        // Profil
        Route::get('/profile', [CustomerProfile::class, 'show'])->name('profile');
        Route::put('/profile', [CustomerProfile::class, 'update'])->name('profile.update');

        // DP
        Route::post('/pengajuan/{pengajuan}/midtrans/charge', [MidtransController::class, 'chargeDP'])->name('pengajuan.midtrans.charge');
        Route::get('/pengajuan/{pengajuan}/midtrans/payment', [MidtransController::class, 'paymentPageDP'])->name('pengajuan.midtrans.payment');
        Route::get('/pengajuan/{pengajuan}/midtrans/status', [MidtransController::class, 'statusDP'])->name('pengajuan.midtrans.status');

        // Cicilan
        Route::post('/kredit/{kredit}/midtrans/charge', [MidtransController::class, 'charge'])->name('midtrans.charge');
        Route::get('/kredit/{kredit}/midtrans/payment', [MidtransController::class, 'paymentPage'])->name('midtrans.payment');
        Route::get('/kredit/{kredit}/midtrans/status', [MidtransController::class, 'status'])->name('midtrans.status');

        // Invoice & Struk
        Route::get('/angsuran/{angsuran}/invoice', [InvoiceController::class, 'installment'])->name('angsuran.invoice');
        Route::get('/pengajuan/{pengajuan}/invoice', [InvoiceController::class, 'dp'])->name('pengajuan.invoice');
    });
});
