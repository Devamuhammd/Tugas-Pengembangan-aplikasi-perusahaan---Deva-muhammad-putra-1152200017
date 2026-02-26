<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveController; // Tambahkan ini agar tidak error

/*
|--------------------------------------------------------------------------
| Public Routes (Bisa diakses tanpa token)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Wajib pakai Bearer Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // 1. Cek Profil
    Route::get('/me', [AuthController::class, 'me']);

    // 2. Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--- Day 3: Core Leave API ---|
    */
    // Siapa pun yang sudah login bisa mengajukan cuti dan melihat daftar cutinya sendiri
    Route::post('/leaves', [LeaveController::class, 'store']); // Create request
    Route::get('/leaves', [LeaveController::class, 'index']);   // View requests

    /*
    |--- Contoh Rute Khusus Role ---|
    */

    // Hanya ADMIN yang bisa akses rute di dalam grup ini
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/stats', function () {
            return response()->json(['message' => 'Ini data rahasia Admin']);
        });

        // Opsional: Admin mungkin punya rute khusus untuk melihat semua cuti karyawan
        // Route::get('/admin/leaves', [LeaveController::class, 'indexAll']);
    });

    // ADMIN dan MANAGER bisa akses rute ini
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/dashboard/reports', function () {
            return response()->json(['message' => 'Ini laporan untuk Manager & Admin']);
        });
    });

});
