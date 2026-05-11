<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/subscription/success', [SubscriptionController::class, 'handleWebhook']);
});

Route::get('/subscription/detail', [SubscriptionController::class, 'getSubscriptionInfo']);
Route::post('/subscription', [SubscriptionController::class, 'subscription']);


Route::middleware('auth:sanctum')->group(function () {});
