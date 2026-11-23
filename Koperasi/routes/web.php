<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AngsuranController;
use App\Http\Controllers\PinjamanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SimpananController;
use App\Http\Controllers\LaporanPinjamanController;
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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('anggotas', AnggotaController::class);
Route::resource('simpanans', SimpananController::class);

/*
|--------------------------------------------------------------------------
| Admin (tanpa middleware auth)
|--------------------------------------------------------------------------
*/

Route::middleware('role:admin')->group(function () {
    Route::resource('users', UserController::class);
});

/*
|--------------------------------------------------------------------------
| Profil (semua user yang login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin dan Pengurus
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,pengurus'])->group(function () {
    Route::resource('anggota', AnggotaController::class)
        ->parameters(['anggota' => 'anggota']);
    Route::get('/laporan/pinjaman', [LaporanPinjamanController::class, 'index'])
        ->name('laporan.pinjaman');
    Route::post('/anggota', [AnggotaController::class, 'store'])->name('anggota.store');
});

/*
|--------------------------------------------------------------------------
| Admin dan Bendahara
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,bendahara'])->group(function () {
    Route::resource('simpanan', SimpananController::class);

    // Aksi khusus angsuran (diletakkan di atas resource)
    Route::post('/angsuran/{angsuran}/bayar', [AngsuranController::class, 'pay'])
        ->name('angsuran.pay');

    Route::resource('angsuran', AngsuranController::class);
});

/*
|--------------------------------------------------------------------------
| Admin, Pengurus, dan Bendahara
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,pengurus,bendahara'])->group(function () {
    // Aksi khusus pinjaman (harus diletakkan di atas resource)
    Route::post('/pinjaman/{pinjaman}/approve', [PinjamanController::class, 'approve'])->name('pinjaman.approve');
    Route::post('/pinjaman/{pinjaman}/reject', [PinjamanController::class, 'reject'])->name('pinjaman.reject');
    Route::post('/pinjaman/{pinjaman}/disburse', [PinjamanController::class, 'disburse'])->name('pinjaman.disburse');
    Route::post('/pinjaman/{pinjaman}/cancel', [PinjamanController::class, 'cancel'])->name('pinjaman.cancel');

    Route::resource('pinjaman', PinjamanController::class)
        ->parameters(['pinjaman' => 'pinjaman']);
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