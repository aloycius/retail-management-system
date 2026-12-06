<?php

use App\Http\Controllers\Api\HealthController;
use App\Modules\Identity\Http\Controllers\LoginController;
use App\Modules\Identity\Http\Controllers\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/health', [HealthController::class, 'index']);

Route::post('/register', RegisterController::class)->name('register');

Route::post('/login', LoginController::class)->middleware('throttle:5,1')->name('login');
