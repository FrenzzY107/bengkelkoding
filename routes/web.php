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
use App\Http\Controllers\Dokter\DashboardController as DokterDashboardController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Dokter\AntrianController;

// Controller Pasien
use App\Http\Controllers\Pasien\DashboardController as PasienDashboardController;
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

    // Halaman profil
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    // Ubah password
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

    // Manajemen Poli
    Route::resource('polis', AdminPoliController::class);

    // Manajemen Dokter
    Route::resource('dokter', DokterController::class);

    // Manajemen Pasien
    Route::resource('pasien', PasienController::class);

    // Manajemen Obat
    Route::resource('obat', ObatController::class);

});


// ==============================
// ROUTE PASIEN
// ==============================

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {

    // Dashboard Pasien Dinamis
    Route::get('/dashboard', [PasienDashboardController::class, 'index'])
        ->name('pasien.dashboard');


    // ==========================
    // PENDAFTARAN POLI
    // ==========================

    Route::get('/daftar', [PoliController::class, 'get'])
        ->name('pasien.daftar');

    Route::post('/daftar', [PoliController::class, 'submit'])
        ->name('pasien.daftar.submit');


    // ==========================
    // RIWAYAT PENDAFTARAN
    // ==========================

    Route::get('/riwayat-pendaftaran', [RiwayatPendaftaranController::class, 'index'])
        ->name('pasien.riwayat.index');

    Route::get('/riwayat-pendaftaran/{id}', [RiwayatPendaftaranController::class, 'show'])
        ->name('pasien.riwayat.show');

});


// ==============================
// ROUTE DOKTER
// ==============================

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {

    // Dashboard Dokter Dinamis
    Route::get('/dashboard', [DokterDashboardController::class, 'index'])
        ->name('dokter.dashboard');


    // ==========================
    // SISTEM ANTRIAN PASIEN
    // ==========================

    // Panggil dan Panggil Ulang Pasien
    Route::post('/antrian/{id}/panggil', [
        AntrianController::class,
        'panggil'
    ])
        ->whereNumber('id')
        ->name('dokter.antrian.panggil');


    // Mulai Pemeriksaan Pasien
    Route::post('/antrian/{id}/mulai', [
        AntrianController::class,
        'mulai'
    ])
        ->whereNumber('id')
        ->name('dokter.antrian.mulai');


    // ==========================
    // JADWAL PEMERIKSAAN
    // ==========================

    Route::resource('jadwal-periksa', JadwalPeriksaController::class);


    // ==========================
    // PEMERIKSAAN PASIEN
    // ==========================

    // Daftar Pasien
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
        ->name('periksa-pasien.index');

    // Simpan Pemeriksaan
    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
        ->name('periksa-pasien.store');

    // Form Pemeriksaan
    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
        ->name('periksa-pasien.create');


    // ==========================
    // RIWAYAT PEMERIKSAAN PASIEN
    // ==========================

    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
        ->name('riwayat-pasien.index');

    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
        ->name('riwayat-pasien.show');

});