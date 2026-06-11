<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::post('/login-tentor', [AuthController::class, 'loginTentor']);
Route::get('dashboard/{id}', [AuthController::class, 'dashboardTentor']);
Route::get('/profil-tentor/{id}', [AuthController::class, 'profilTentor']);
Route::post('/update-profil/{id}', [AuthController::class, 'updateProfil']);
Route::get('/jadwal-tentor/{id}', [AuthController::class, 'jadwalTentor']);
Route::post('/absensi', [AuthController::class,'absensi']);
Route::get('/riwayat-absensi/{id}', [AuthController::class,'riwayatAbsensi']);
Route::post('/ajukan-cuti',[AuthController::class,'ajukanCuti']);
Route::get('/riwayat-cuti/{id}', [AuthController::class,'riwayatCuti']);
Route::get('/gaji-tentor/{id}',[AuthController::class,'gajiTentor']);
Route::get('absensi/hari-ini/{id}', [AuthController::class, 'cekAbsensiHariIni']);
Route::get('/slip-gaji/{id}', [AuthController::class, 'slipApi']);
Route::post('/konfirmasi-gaji/{id}', [AuthController::class, 'konfirmasiGaji']);