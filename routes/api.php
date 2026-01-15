<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login']);

Route::post('/users', [App\Http\Controllers\UserController::class, 'store']);
Route::get('/users', [App\Http\Controllers\UserController::class, 'index']);

Route::post('/rooms', [App\Http\Controllers\RoomController::class, 'store']);

Route::middleware('auth:api')->group(function () {
    Route::post('/rent', [App\Http\Controllers\PaymentController::class, 'rent']);
    Route::get('/payments', [App\Http\Controllers\PaymentController::class, 'index']);
    Route::get('/utilities', [App\Http\Controllers\PaymentController::class, 'utilities']);
    Route::post('/utilities', [App\Http\Controllers\PaymentController::class, 'storeUtilities']);
    Route::post('/payments/{payment}/approve', [App\Http\Controllers\PaymentController::class, 'approve']);
});
