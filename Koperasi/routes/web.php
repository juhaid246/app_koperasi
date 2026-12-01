<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanPinjamanController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Publik
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| Semua user yang login
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin, Pengurus, dan Anggota (anggota + simpanan)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,pengurus,anggota'])->group(function () {

    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota']);

    Route::resource('simpanan', SimpananController::class);
});

/*
|--------------------------------------------------------------------------
| Admin dan Pengurus
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,pengurus'])->group(function () {

    // Aksi khusus angsuran (di atas resource)
    Route::post('/angsuran/{angsuran}/bayar', [AngsuranController::class, 'pay'])
        ->name('angsuran.pay');

    Route::get('/laporan/angsuran/wa', [LaporanController::class, 'kirimWaAngsuran'])
        ->name('laporan.angsuran.wa');

    Route::resource('angsuran', AngsuranController::class);

    // Aksi khusus pinjaman (di atas resource)
    Route::post('/pinjaman/{pinjaman}/approve', [PinjamanController::class, 'approve'])
        ->name('pinjaman.approve');
    Route::post('/pinjaman/{pinjaman}/reject', [PinjamanController::class, 'reject'])
        ->name('pinjaman.reject');
    Route::post('/pinjaman/{pinjaman}/disburse', [PinjamanController::class, 'disburse'])
        ->name('pinjaman.disburse');
    Route::post('/pinjaman/{pinjaman}/cancel', [PinjamanController::class, 'cancel'])
        ->name('pinjaman.cancel');

    Route::resource('pinjaman', PinjamanController::class)
        ->parameters(['pinjaman' => 'pinjaman']);

    // Laporan
    Route::prefix('laporan')
        ->name('laporan.')
        ->group(function () {

            // Pinjaman: controller lama
            Route::get('/pinjaman', [LaporanPinjamanController::class, 'index'])
                ->name('pinjaman');

            // Simpanan dan angsuran: LaporanController baru
            Route::controller(LaporanController::class)->group(function () {
                Route::get('/simpanan', 'simpanan')->name('simpanan');
                Route::get('/angsuran', 'angsuran')->name('angsuran');

                Route::get('/simpanan/pdf', 'simpananPdf')->name('simpanan.pdf');
                Route::get('/angsuran/pdf', 'angsuranPdf')->name('angsuran.pdf');

                Route::get('/simpanan/excel', 'simpananExcel')->name('simpanan.excel');
                Route::get('/angsuran/excel', 'angsuranExcel')->name('angsuran.excel');
            });
        });
});

/*
|--------------------------------------------------------------------------
| Khusus Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class);
});

require __DIR__ . '/auth.php';