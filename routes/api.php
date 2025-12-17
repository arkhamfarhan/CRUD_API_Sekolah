<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;

// Route Login (Public)
Route::post('/login', [AuthController::class, 'login']);

// Group Route yang butuh Token (Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    
    // SISWA
    Route::get('/siswa/read', [SiswaController::class, 'read']);
    Route::get('/siswa/read/{id}', [SiswaController::class, 'show']);
    Route::post('/siswa/create', [SiswaController::class, 'create']);
    Route::put('/siswa/update/{id}', [SiswaController::class, 'update']);
    Route::delete('/siswa/delete/{id}', [SiswaController::class, 'delete']);

    // GURU
    Route::get('/guru/read', [GuruController::class, 'read']);
    Route::get('/guru/read/{id}', [SiswaController::class, 'show']);
    Route::post('/guru/create', [GuruController::class, 'create']);
    Route::put('/guru/update/{id}', [GuruController::class, 'update']);
    Route::delete('/guru/delete/{id}', [GuruController::class, 'delete']);

    // KELAS
    Route::get('/kelas/read', [KelasController::class, 'read']);
    Route::get('/kelas/read/{id}', [KelasController::class, 'show']);
    Route::post('/kelas/create', [KelasController::class, 'create']);
    Route::put('/kelas/update/{id}', [KelasController::class, 'update']);
    Route::delete('/kelas/delete/{id}', [KelasController::class, 'delete']);

    // Logout
    Route::get('/logout', [AuthController::class, 'logout']);
});