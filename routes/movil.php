<?php

use App\Http\Controllers\movile\MovileAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Route::resource('movile_auth', MovileAuthController::class);

// Públicas
Route::post('movile_auth/register', [MovileAuthController::class, 'register'])->name('movile_auth.register');
Route::post('movile_auth/login', [MovileAuthController::class, 'login'])->name('movile_auth.login');

// Privadas
Route::middleware('auth:sanctum')->group(function () {
    Route::post('movile_auth/logout', [MovileAuthController::class, 'logout'])->name('movile_auth.logout');
});
