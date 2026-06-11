<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TentorController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\JadwalPenggantiController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\GajiController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| SEMUA ROUTE HARUS LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');
    
    Route::get('/laporan/tentor', [TentorController::class, 'cetakPdf'])
        ->name('tentor.pdf');
    Route::get('/laporan/absensi', [AbsensiController::class, 'cetakPdf'])
        ->name('absensi.pdf');
    Route::get('/laporan/cuti', [CutiController::class, 'cetakPdf'])
        ->name('cuti.pdf');
    Route::get('/gaji/pdf', [GajiController::class, 'pdf'])
        ->name('gaji.pdf');
    

    /*
    |--------------------------------------------------------------------------
    | ADMIN SAJA (FULL CRUD & APPROVAL)
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])->group(function () {
        // Approval Absensi (Valid/Tolak)
        Route::patch('/absensi/{id}/status', [AbsensiController::class, 'updateStatus'])
            ->name('absensi.updateStatus');

        // Approval Cuti (Setujui/Tolak)
        Route::patch('/cuti/{id}/status', [CutiController::class, 'updateStatus'])
            ->name('cuti.updateStatus');


        Route::resource('pengguna', PenggunaController::class);

        Route::resource('tentor', TentorController::class)
            ->except(['index','show']);

        Route::resource('kelas', KelasController::class)
            ->except(['index','show']);

        Route::resource('jadwal', JadwalController::class)
            ->except(['index','show']);
        
        Route::get('/jadwal/tentor-by-tanggal', [JadwalController::class, 'getTentorByTanggal'])
            ->name('jadwal.tentorByTanggal');
        
        Route::get('/jadwal/kelas-by-tanggal', [JadwalController::class, 'getKelasByTanggal'])
            ->name('jadwal.kelasByTanggal');

        Route::resource('jadwal_pengganti', JadwalPenggantiController::class)
            ->except(['index','show']);
            
        // Admin bisa hapus data gaji jika salah hitung sebelum dibayar
        Route::resource('gaji', GajiController::class)
            ->only(['destroy']);
            
        Route::resource('cuti', CutiController::class)
            ->only(['destroy']);

        Route::get('/cuti/pengganti/{id}', [CutiController::class, 'getPengganti']);
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN + KEPALA 
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin,kepala'])->group(function () {

        Route::resource('tentor', TentorController::class)
            ->only(['index']);

        Route::resource('kelas', KelasController::class)
            ->only(['index','show']);

        Route::resource('jadwal', JadwalController::class)
            ->only(['index','show']);

        Route::resource('jadwal_pengganti', JadwalPenggantiController::class)
            ->only(['index','show']);

        Route::resource('absensi', AbsensiController::class)
            ->only(['index','show']);

        Route::resource('cuti', CutiController::class)
            ->only(['index','show']);

        Route::resource('gaji', GajiController::class)
            ->only(['index','show']);

        Route::get('/gaji/{id}/slip', [GajiController::class, 'slip'])
            ->name('gaji.slip');

    });

    /*
    |--------------------------------------------------------------------------
    | KEPALA SAJA
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:kepala'])->group(function () {
        // Konfirmasi Pembayaran Gaji
        Route::resource('gaji', GajiController::class)
            ->only(['update']);
        
        Route::post('/gaji/bayar-semua', [GajiController::class, 'bayarSemua'])
            ->name('gaji.bayarSemua');
    });

});