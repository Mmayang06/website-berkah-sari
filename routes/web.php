<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KetuaDashboardController;
use App\Http\Controllers\PengurusDashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LingkunganController;
use App\Http\Controllers\PengepulController;
use App\Http\Controllers\KategoriSampahController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TabunganLingkunganController;
use App\Http\Controllers\PetugasInputController;
use App\Http\Controllers\PenyetoranIndukController;
use Illuminate\Support\Facades\Route;

// portal login (ketua, pengurus, petugas)
Route::get('/', [AuthController::class, 'showLogin'])->name('portal.login');
Route::get('/portal-pengurus', [AuthController::class, 'showLogin']);
Route::post('/', [AuthController::class, 'login']);
Route::post('/portal-pengurus', [AuthController::class, 'login'])->name('portal.login.submit');
Route::post('/portal-pengurus/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('portal.logout');


// ketua (formerly admin)
Route::prefix('ketua')->name('ketua.')->middleware(['auth', 'role:admin,ketua'])->group(function () {
    Route::get('/dashboard', [KetuaDashboardController::class, 'index'])->name('dashboard');

    Route::get('/akun-saya', function () {
        return view('ketua.akun-saya');
    })->name('akun-saya');

    Route::get('/kelola-user', [UserController::class, 'index'])->name('kelola-user');
    Route::post('/kelola-user', [UserController::class, 'store'])->name('kelola-user.store');
    Route::put('/kelola-user/{user}', [UserController::class, 'update'])->name('kelola-user.update');
    Route::delete('/kelola-user/{user}', [UserController::class, 'destroy'])->name('kelola-user.destroy');
    Route::patch('/kelola-user/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('kelola-user.toggle-status');

    Route::get('/kelola-lingkungan', [LingkunganController::class, 'index'])->name('kelola-lingkungan');
    Route::post('/kelola-lingkungan', [LingkunganController::class, 'store'])->name('kelola-lingkungan.store');
    Route::put('/kelola-lingkungan/{id}', [LingkunganController::class, 'update'])->name('kelola-lingkungan.update');
    Route::delete('/kelola-lingkungan/{id}', [LingkunganController::class, 'destroy'])->name('kelola-lingkungan.destroy');

    // Manajemen
    Route::get('/pengepul', [PengepulController::class, 'index'])->name('pengepul');
    Route::post('/pengepul', [PengepulController::class, 'store'])->name('pengepul.store');
    Route::delete('/pengepul/{id}', [PengepulController::class, 'destroy'])->name('pengepul.destroy');
    Route::get('/katalog/{id?}', [PengepulController::class, 'katalog'])->name('katalog');
    Route::post('/katalog/tambah-harga', [PengepulController::class, 'storeHarga'])->name('katalog.store-harga');
    Route::post('/katalog/update-harga', [PengepulController::class, 'updateHarga'])->name('katalog.update-harga');
    Route::delete('/katalog/hapus-harga/{id}', [PengepulController::class, 'destroyHarga'])->name('katalog.destroy-harga');

    Route::get('/kategori-sampah', [KategoriSampahController::class, 'index'])->name('kategori-sampah');
    Route::post('/kategori-sampah', [KategoriSampahController::class, 'store'])->name('kategori-sampah.store');
    Route::put('/kategori-sampah/{id}', [KategoriSampahController::class, 'update'])->name('kategori-sampah.update');
    Route::delete('/kategori-sampah/{id}', [KategoriSampahController::class, 'destroy'])->name('kategori-sampah.destroy');
    Route::get('/daftar-kategori/{jenis?}', [KategoriSampahController::class, 'daftar'])->name('daftar-kategori');

    Route::get('/penyetoran', [PenyetoranIndukController::class, 'index'])->name('penyetoran');
    Route::post('/penyetoran', [PenyetoranIndukController::class, 'store'])->name('penyetoran.store');
    Route::get('/penyetoran/export-bsi', [PenyetoranIndukController::class, 'exportBsi'])->name('penyetoran.export-bsi');

    Route::get('/tabungan-lingkungan', [TabunganLingkunganController::class, 'index'])->name('tabungan-lingkungan');
    Route::get('/tabungan-lingkungan/export', [TabunganLingkunganController::class, 'export'])->name('tabungan-lingkungan.export');
    Route::post('/tabungan-lingkungan/update-status', [TabunganLingkunganController::class, 'updateStatus'])->name('tabungan-lingkungan.update-status');

    // Laporan
    Route::get('/laporan-bank-sampah', [LaporanController::class, 'bankSampah'])->name('laporan-bank-sampah');
    Route::get('/laporan-bank-sampah/export', [LaporanController::class, 'exportBankSampah'])->name('laporan-bank-sampah.export');
    Route::get('/laporan-minyak-jelantah', [LaporanController::class, 'minyakJelantah'])->name('laporan-minyak-jelantah');
    Route::get('/laporan-minyak-jelantah/export', [LaporanController::class, 'exportMinyakJelantah'])->name('laporan-minyak-jelantah.export');
    Route::get('/laporan-operasional', [LaporanController::class, 'operasional'])->name('laporan-operasional');
    Route::get('/laporan-operasional/export', [LaporanController::class, 'exportOperasional'])->name('laporan-operasional.export');
    Route::post('/laporan-operasional', [LaporanController::class, 'storeOperasional'])->name('laporan-operasional.store');
    Route::post('/pengaturan-operasional', [LaporanController::class, 'updatePersenOperasional'])->name('pengaturan-operasional.update');
    Route::get('/laporan-arus-kas', [LaporanController::class, 'rekonsiliasi'])->name('laporan-arus-kas');
    Route::get('/laporan-arus-kas/export', [LaporanController::class, 'exportRekonsiliasi'])->name('laporan-arus-kas.export');
    Route::get('/laporan-rekonsiliasi', [LaporanController::class, 'rekonsiliasi'])->name('laporan-rekonsiliasi');
    Route::get('/laporan-rekonsiliasi/export', [LaporanController::class, 'exportRekonsiliasi'])->name('laporan-rekonsiliasi.export');
});


// petugas input
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas,ketua,admin'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('petugas.pilih');
    });

    Route::get('/pilih-input', [PetugasInputController::class, 'pilih'])->name('pilih');

    Route::get('/dashboard', function () {
        return redirect()->route('petugas.pilih');
    })->name('dashboard');

    Route::get('/dashboard-bs', [PetugasInputController::class, 'dashboardBs'])->name('dashboard_bs');
    Route::get('/dashboard-mijel', [PetugasInputController::class, 'dashboardMijel'])->name('dashboard_mijel');

    Route::post('/store', [PetugasInputController::class, 'store'])->name('store');
    Route::post('/store-donatur', [PetugasInputController::class, 'storeDonatur'])->name('store_donatur');
    Route::delete('/destroy/{id}', [PetugasInputController::class, 'destroy'])->name('destroy');
});


// pengurus
Route::prefix('pengurus')->name('pengurus.')->middleware(['auth', 'role:pengurus,ketua,admin'])->group(function () {
    Route::get('/dashboard', [PengurusDashboardController::class, 'index'])->name('dashboard');

    Route::get('/akun-saya', function () {
        return view('pengurus.akun-saya');
    })->name('akun-saya');

    Route::put('/akun-saya/{user}', [UserController::class, 'update'])->name('akun-saya.update');

    // Manajemen
    Route::get('/pengepul', [PengepulController::class, 'index'])->name('pengepul');
    Route::post('/pengepul', [PengepulController::class, 'store'])->name('pengepul.store');
    Route::delete('/pengepul/{id}', [PengepulController::class, 'destroy'])->name('pengepul.destroy');
    Route::get('/katalog/{id?}', [PengepulController::class, 'katalog'])->name('katalog');
    Route::post('/katalog/tambah-harga', [PengepulController::class, 'storeHarga'])->name('katalog.store-harga');
    Route::post('/katalog/update-harga', [PengepulController::class, 'updateHarga'])->name('katalog.update-harga');
    Route::delete('/katalog/hapus-harga/{id}', [PengepulController::class, 'destroyHarga'])->name('katalog.destroy-harga');

    Route::get('/kategori-sampah', [KategoriSampahController::class, 'index'])->name('kategori-sampah');
    Route::post('/kategori-sampah', [KategoriSampahController::class, 'store'])->name('kategori-sampah.store');
    Route::put('/kategori-sampah/{id}', [KategoriSampahController::class, 'update'])->name('kategori-sampah.update');
    Route::delete('/kategori-sampah/{id}', [KategoriSampahController::class, 'destroy'])->name('kategori-sampah.destroy');
    Route::get('/daftar-kategori/{jenis?}', [KategoriSampahController::class, 'daftar'])->name('daftar-kategori');

    Route::get('/penyetoran', [PenyetoranIndukController::class, 'index'])->name('penyetoran');
    Route::post('/penyetoran', [PenyetoranIndukController::class, 'store'])->name('penyetoran.store');
    Route::get('/penyetoran/export-bsi', [PenyetoranIndukController::class, 'exportBsi'])->name('penyetoran.export-bsi');

    // Laporan
    Route::get('/laporan-bank-sampah', [LaporanController::class, 'bankSampah'])->name('laporan-bank-sampah');
    Route::get('/laporan-bank-sampah/export', [LaporanController::class, 'exportBankSampah'])->name('laporan-bank-sampah.export');
    Route::get('/laporan-minyak-jelantah', [LaporanController::class, 'minyakJelantah'])->name('laporan-minyak-jelantah');
    Route::get('/laporan-minyak-jelantah/export', [LaporanController::class, 'exportMinyakJelantah'])->name('laporan-minyak-jelantah.export');
    Route::get('/laporan-operasional', [LaporanController::class, 'operasional'])->name('laporan-operasional');
    Route::get('/laporan-operasional/export', [LaporanController::class, 'exportOperasional'])->name('laporan-operasional.export');
    Route::post('/laporan-operasional', [LaporanController::class, 'storeOperasional'])->name('laporan-operasional.store');
    Route::post('/pengaturan-operasional', [LaporanController::class, 'updatePersenOperasional'])->name('pengaturan-operasional.update');
});
