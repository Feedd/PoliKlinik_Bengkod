<?php

use App\Http\Controllers\Admin\AdminPoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ObatController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PasswordResetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dokter\JadwalPeriksaController;
use App\Http\Controllers\Dokter\PeriksaPasienController;
use App\Http\Controllers\Dokter\RiwayatPasienController;
use App\Http\Controllers\Pasien\PoliController;
use App\Http\Controllers\Pasien\RiwayatPendaftaranController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password.update');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/export/dokter/excel', [ExportController::class, 'dokterExcel'])
        ->name('admin.export.dokter.excel');
    Route::get('/export/dokter/pdf', [ExportController::class, 'dokterPdf'])
        ->name('admin.export.dokter.pdf');
    Route::get('/export/pasien/excel', [ExportController::class, 'pasienExcel'])
        ->name('admin.export.pasien.excel');
    Route::get('/export/pasien/pdf', [ExportController::class, 'pasienPdf'])
        ->name('admin.export.pasien.pdf');
    Route::get('/export/obat/excel', [ExportController::class, 'obatExcel'])
        ->name('admin.export.obat.excel');
    Route::get('/export/obat/pdf', [ExportController::class, 'obatPdf'])
        ->name('admin.export.obat.pdf');
    Route::get('/dokter/{dokter}/password', [PasswordResetController::class, 'editDokter'])
        ->name('admin.dokter.password.edit');
    Route::put('/dokter/{dokter}/password', [PasswordResetController::class, 'updateDokter'])
        ->name('admin.dokter.password.update');
    Route::get('/pasien/{pasien}/password', [PasswordResetController::class, 'editPasien'])
        ->name('admin.pasien.password.edit');
    Route::put('/pasien/{pasien}/password', [PasswordResetController::class, 'updatePasien'])
        ->name('admin.pasien.password.update');
    Route::resource('polis', AdminPoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('pasien', PasienController::class);
    Route::resource('obat', ObatController::class)->except(['show'])->names('admin.obat');
});

Route::middleware(['auth', 'role:dokter'])->prefix('dokter')->group(function () {
    Route::get('/dashboard', function () {
        return view('dokter.dashboard');
    })->name('dokter.dashboard');
    Route::resource('jadwal-periksa', JadwalPeriksaController::class)
        ->except(['show'])
        ->parameters(['jadwal-periksa' => 'jadwalPeriksa'])
        ->names('dokter.jadwal-periksa');
    Route::get('/periksa-pasien', [PeriksaPasienController::class, 'index'])
                ->name('periksa-pasien.index');
    Route::post('/periksa-pasien', [PeriksaPasienController::class, 'store'])
                ->name('periksa-pasien.store');
    Route::get('/periksa-pasien/{id}', [PeriksaPasienController::class, 'create'])
                ->name('periksa-pasien.create');
    Route::get('/riwayat-pasien', [RiwayatPasienController::class, 'index'])
                ->name('riwayat-pasien.index');
    Route::get('/riwayat-pasien/{id}', [RiwayatPasienController::class, 'show'])
                ->name('riwayat-pasien.show');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->group(function () {
    Route::get('/dashboard', function () {
        return view('pasien.dashboard');
    })->name('pasien.dashboard');
    Route::get('/daftar', [PoliController::class, 'get'])->name('pasien.daftar');
    Route::post('/daftar', [PoliController::class, 'submit'])
        ->name('pasien.daftar.submit');
    Route::get('/riwayat-pendaftaran', [RiwayatPendaftaranController::class, 'index'])
        ->name('pasien.riwayat-pendaftaran.index');
    Route::get('/riwayat-pendaftaran/{daftarPoli}', [RiwayatPendaftaranController::class, 'show'])
        ->name('pasien.riwayat-pendaftaran.show');
});

// Semua fitur obat ada di dalam grup route yang dilindungi middleware **auth dan role admin
// jadi hanya pengguna yang sudah login dengan role admin yang bisa mengaksesnya, selainnya akan ditolak 403 oleh RoleMiddleware.
// Di baris 31 saya pakai `Route::resource('obat', ObatController::class)`. Resource route ini otomatis memetakan tujuh aturan RESTful: index untuk daftar,
// create dan store untuk tambah, edit dan update untuk ubah, serta destroy untuk hapus. Saya mengecualikan `show` karena daftar obat tidak butuh halaman detail terpisah,
// dan saya beri nama sertifikat khusus `admin.obat` supaya lebih rapi."
