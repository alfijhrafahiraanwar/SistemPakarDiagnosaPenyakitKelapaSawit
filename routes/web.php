<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// ================= USER =================

Route::get('/', [UserController::class, 'home']);
Route::get('/konsultasi', [UserController::class, 'konsultasi']);
Route::post('/diagnosa', [UserController::class, 'diagnosa']);
Route::get('/informasi', [UserController::class, 'informasi']);
Route::get('/riwayat', [UserController::class, 'riwayat']);
Route::get('/riwayat/{id}', [UserController::class, 'detailRiwayat']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/akun', [UserController::class, 'akun']);
    Route::get('/profil/edit', [UserController::class, 'editProfil']);
    Route::post('/profil/edit', [UserController::class, 'updateProfil']);
    Route::post('/riwayat/{id}/delete', [UserController::class, 'destroyRiwayat']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});


// ================= ADMIN =================

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/profil', [AdminController::class, 'profil']);
    Route::get('/profil/edit', [AdminController::class, 'editProfil']);
    Route::post('/profil/edit', [AdminController::class, 'updateProfil']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::post('/users/{id}/role', [AdminController::class, 'updateUserRole']);
    Route::post('/users/{id}/status', [AdminController::class, 'updateUserStatus']);

    Route::get('/penyakit', [AdminController::class, 'penyakit']);
    Route::get('/penyakit/create', [AdminController::class, 'createPenyakit']);
    Route::post('/penyakit', [AdminController::class, 'storePenyakit']);
    Route::get('/penyakit/{id}/edit', [AdminController::class, 'editPenyakit']);
    Route::post('/penyakit/{id}/edit', [AdminController::class, 'updatePenyakit']);
    Route::post('/penyakit/{id}/delete', [AdminController::class, 'destroyPenyakit']);

    Route::get('/gejala', [AdminController::class, 'gejala']);
    Route::get('/gejala/create', [AdminController::class, 'createGejala']);
    Route::post('/gejala', [AdminController::class, 'storeGejala']);
    Route::get('/gejala/{id}/edit', [AdminController::class, 'editGejala']);
    Route::post('/gejala/{id}/edit', [AdminController::class, 'updateGejala']);
    Route::post('/gejala/{id}/delete', [AdminController::class, 'destroyGejala']);

    Route::get('/rule', [AdminController::class, 'rule']);
    Route::get('/rule/create', [AdminController::class, 'createRule']);
    Route::post('/rule', [AdminController::class, 'storeRule']);
    Route::get('/rule/{id}/edit', [AdminController::class, 'editRule']);
    Route::post('/rule/{id}/edit', [AdminController::class, 'updateRule']);
    Route::post('/rule/{id}/delete', [AdminController::class, 'destroyRule']);

    Route::get('/riwayat', [AdminController::class, 'riwayat']);
    Route::post('/riwayat/{id}/delete', [AdminController::class, 'destroyRiwayat']);
});
