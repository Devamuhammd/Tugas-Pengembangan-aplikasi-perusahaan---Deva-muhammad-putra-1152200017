<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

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

    // 1. Cek Profil (Bisa diakses semua role: admin, manager, employee)
    Route::get('/me', [AuthController::class, 'me']);

    // 2. Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--- Contoh Rute Khusus Role ---|
    */

    // Hanya ADMIN yang bisa akses rute di dalam grup ini
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/stats', function () {
            return response()->json(['message' => 'Ini data rahasia Admin']);
        });
    });

    // ADMIN dan MANAGER bisa akses rute ini
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('/dashboard/reports', function () {
            return response()->json(['message' => 'Ini laporan untuk Manager & Admin']);
        });
    });

});
