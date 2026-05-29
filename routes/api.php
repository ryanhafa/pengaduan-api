<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PengaduanController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\DashboardController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Warga
    Route::apiResource('pengaduan', PengaduanController::class);

    // Admin
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard',                    [DashboardController::class, 'index']);
        Route::get('/pengaduan',                    [AdminController::class, 'index']);
        Route::put('/pengaduan/{id}/status',        [AdminController::class, 'updateStatus']);
        Route::post('/pengaduan/{id}/balas',        [AdminController::class, 'balas']);
    });
});