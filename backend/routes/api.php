<?php

use App\Http\Controllers\Api\HealthController;
use App\Modules\Identity\Http\Controllers\CreateStaffController;
use App\Modules\Identity\Http\Controllers\CurrentUserController;
use App\Modules\Identity\Http\Controllers\LoginController;
use App\Modules\Identity\Http\Controllers\LogoutController;
use App\Modules\Identity\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', CurrentUserController::class)->name('user');
    Route::post('/logout', LogoutController::class)->name('logout');
    Route::post('/staff', CreateStaffController::class)->name('staff.store');
});

Route::get('/health', [HealthController::class, 'index']);

Route::post('/register', RegisterController::class)->name('register');

Route::post('/login', LoginController::class)->middleware('throttle:5,1')->name('login');
