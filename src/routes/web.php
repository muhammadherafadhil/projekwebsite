<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PengaduanPublicController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanAdminController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;

// ============ PUBLIC ============
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/lacak', [PengaduanPublicController::class, 'lacakForm'])->name('lacak');
Route::post('/lacak', [PengaduanPublicController::class, 'lacak'])->name('lacak.post');

// Pengaduan tanpa login
Route::get('/pengaduan/buat', [PengaduanPublicController::class, 'create'])->name('pengaduan.public.create');
Route::post('/pengaduan/buat', [PengaduanPublicController::class, 'store'])->name('pengaduan.public.store');
Route::get('/pengaduan/sukses/{kode}', [PengaduanPublicController::class, 'sukses'])->name('pengaduan.public.sukses');
Route::get('/pengaduan/detail/{kode}', [PengaduanPublicController::class, 'detail'])->name('pengaduan.public.detail');

// ============ AUTH ============
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============ DASHBOARD (admin + petugas) ============
Route::middleware(['auth', 'role:admin,petugas'])->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Pengaduan management
    Route::get('/pengaduan', [PengaduanAdminController::class, 'index'])->name('admin.pengaduan.index');
    Route::get('/pengaduan/{pengaduan}', [PengaduanAdminController::class, 'show'])->name('admin.pengaduan.show');
    Route::post('/pengaduan/{pengaduan}/verifikasi', [PengaduanAdminController::class, 'verifikasi'])->name('admin.pengaduan.verifikasi');
    Route::post('/pengaduan/{pengaduan}/tolak', [PengaduanAdminController::class, 'tolak'])->name('admin.pengaduan.tolak');
    Route::post('/pengaduan/{pengaduan}/status', [PengaduanAdminController::class, 'updateStatus'])->name('admin.pengaduan.status');
    Route::post('/pengaduan/{pengaduan}/tanggapan', [PengaduanAdminController::class, 'tanggapi'])->name('admin.pengaduan.tanggapi');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('admin.laporan');
    Route::get('/laporan/export', [LaporanController::class, 'export'])->name('admin.laporan.export');

    // Khusus admin: CRUD user & kategori
    Route::middleware('role:admin')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class);
    });
});