<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriSarprasController;
use App\Http\Controllers\SarprasController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\LaporanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth Routes
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected Routes
Route::middleware('auth')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
    
    // ==============================
    // ADMIN ONLY ROUTES
    // ==============================
    Route::middleware('role:admin')->group(function () {
        // User Management
        Route::resource('users', UserController::class);
        
        // Kategori Sarpras
        Route::resource('kategori', KategoriSarprasController::class);
        
        // Sarpras (full CRUD)
        Route::resource('sarpras', SarprasController::class);
        
        // Laporan
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('peminjaman');
            Route::get('/pengaduan', [LaporanController::class, 'pengaduan'])->name('pengaduan');
            Route::get('/asset-health', [LaporanController::class, 'assetHealth'])->name('asset-health');
            Route::get('/activity-log', [LaporanController::class, 'activityLog'])->name('activity-log');
        });
    });
    
    // ==============================
    // ADMIN & PETUGAS ROUTES
    // ==============================
    Route::middleware('role:admin,petugas')->group(function () {
        // Sarpras (view only for petugas)
        Route::get('/sarpras', [SarprasController::class, 'index'])->name('sarpras.index');
        Route::get('/sarpras/{sarpra}', [SarprasController::class, 'show'])->name('sarpras.show');
        
        // Peminjaman - Approval
        Route::post('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
        Route::post('/peminjaman/{peminjaman}/dipinjam', [PeminjamanController::class, 'setDipinjam'])->name('peminjaman.dipinjam');
        
        // Pengembalian
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
        Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
        Route::get('/pengembalian/{pengembalian}', [PengembalianController::class, 'show'])->name('pengembalian.show');
        Route::post('/pengembalian/scan-qr', [PengembalianController::class, 'scanQr'])->name('pengembalian.scan-qr');
        
        // Pengaduan - Update Status & Add Note
        Route::post('/pengaduan/{pengaduan}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.updateStatus');
        Route::post('/pengaduan/{pengaduan}/catatan', [PengaduanController::class, 'addCatatan'])->name('pengaduan.addCatatan');
    });
    
    // ==============================
    // ALL AUTHENTICATED USERS
    // ==============================
    
    // ==============================
    // PENGGUNA ONLY ROUTES
    // ==============================
    Route::middleware('role:pengguna')->group(function () {
        // Peminjaman (Create)
        Route::get('/peminjaman/available', [PeminjamanController::class, 'available'])->name('peminjaman.available');
        Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
        Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

        // Pengaduan (Create)
        Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
        Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
    });

    // ==============================
    // SHARED / ALL AUTH ROUTES
    // ==============================
    
    // Peminjaman (Read Only / History)
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/{peminjaman}/cetak', [PeminjamanController::class, 'cetakBukti'])->name('peminjaman.cetak');
    
    // Pengaduan (List & Show)
    Route::get('/pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class, 'show'])->name('pengaduan.show');
    
    // API
    Route::get('/api/sarpras/availability', [SarprasController::class, 'checkAvailability'])->name('api.sarpras.availability');
    
    // API
    Route::get('/api/sarpras/availability', [SarprasController::class, 'checkAvailability'])->name('api.sarpras.availability');
});
