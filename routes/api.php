<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MotorController;
use App\Http\Controllers\CreditController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/show', [AuthController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/motors', [MotorController::class, 'index']);
    Route::post('/credits', [CreditController::class, 'store']);
    Route::get('/credits/{id}', [CreditController::class, 'show']);
    Route::post('/payments', [PaymentController::class, 'store']);
});
