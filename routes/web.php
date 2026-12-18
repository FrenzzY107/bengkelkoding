<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\ObatController;

// Controller Dokter
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;

// Controller Pasien
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatPendaftaranController;


// ==============================
// HALAMAN UTAMA
// ==============================

Route::get('/', function () {
    return redirect()->route('login');
});


// ==============================
// AUTHENTICATION
// ==============================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);

Route::post('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ==============================
// PROFIL DAN UBAH PASSWORD
// ADMIN, DOKTER, DAN PASIEN
// ==============================

Route::middleware(['auth'])->group(function () {

    // Menampilkan halaman profil
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    // Mengubah password
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');

});


// ==============================
// ROUTE ADMIN
// ==============================

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {

    // Dashboard Admin Dinamis
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');


    // ==========================
    // EXPORT DATA DOKTER
    // ==========================

    Route::get('/dokter/export/excel', [DokterController::class, 'exportExcel'])
        ->name('dokter.export.excel');

    Route::get('/dokter/export/pdf', [DokterController::class, 'exportPdf'])
        ->name('dokter.export.pdf');


    // ==========================
    // EXPORT DATA PASIEN
    // ==========================

    Route::get('/pasien/export/excel', [PasienController::class, 'exportExcel'])
        ->name('pasien.export.excel');

    Route::get('/pasien/export/pdf', [PasienController::class, 'exportPdf'])
        ->name('pasien.export.pdf');


    // ==========================
    // EXPORT DATA OBAT
    // ==========================

    Route::get('/obat/export/excel', [ObatController::class, 'exportExcel'])
        ->name('obat.export.excel');

    Route::get('/obat/export/pdf', [ObatController::class, 'exportPdf'])
        ->name('obat.export.pdf');


    // ==========================
    // CRUD ADMIN
    // ==========================

    // CRUD Poli
    Route::resource('polis', AdminPoliController::class);

    // CRUD Dokter
    Route::resource('dokter', DokterController::class);

    // CRUD Pasien
    Route::resource('pasien', PasienController::class);

    // CRUD Obat
    Route::resource('obat', ObatController::class);

});


// ==============================
// ROUTE PASIEN
// ==============================

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {

    // Dashboard Pasien
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');

    // Pendaftaran Poli
    Route::get('/daftar', [PoliController::class, 'get'])
        ->name('pasien.daftar');

    Route::post('/daftar', [PoliController::class, 'submit'])
        ->name('pasien.daftar.submit');

    // Riwayat Pendaftaran Pasien
    Route::get('/riwayat-pendaftaran', [RiwayatPendaftaranController::class, 'index'])
        ->name('pasien.riwayat.index');

    // Detail Riwayat Pendaftaran Pasien
    Route::get('/riwayat-pendaftaran/{id}', [RiwayatPendaftaranController::class, 'show'])
        ->name('pasien.riwayat.show');

});


// ==============================
// ROUTE DOKTER
// ==============================

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {

    // Dashboard Dokter
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');

    // CRUD Jadwal Pemeriksaan
    Route::resource('jadwal-periksa', JadwalPeriksaController::class);

    // Pemeriksaan Pasien
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
        ->name('periksa-pasien.index');

    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
        ->name('periksa-pasien.store');

    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
        ->name('periksa-pasien.create');

    // Riwayat Pemeriksaan Pasien
    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
        ->name('riwayat-pasien.index');

    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
        ->name('riwayat-pasien.show');

});