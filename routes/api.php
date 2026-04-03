<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PesertaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Peserta routes
    Route::get('/peserta', [PesertaController::class, 'index']); // Admin only
    Route::get('/peserta/my-data', [PesertaController::class, 'myData']); // Siswa
    Route::get('/peserta/statistics', [PesertaController::class, 'statistics']); // Admin only
    Route::get('/peserta/{id}', [PesertaController::class, 'show']);
});
