<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/subscription/success', [SubscriptionController::class, 'handleWebhook']);
});

Route::get('/subscription/detail', [SubscriptionController::class, 'getSubscriptionInfo']);
Route::post('/subscription', [SubscriptionController::class, 'subscription']);
Route::post('/subscription/renew', [SubscriptionController::class, 'renewSubscription']);


Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('facilities')->group(function () {
        Route::apiResources([
            'room' => RoomController::class,
            'bed' => BedController::class
        ]);
    });
    Route::apiResources([
        'category' => CategoryController::class,
        'service' => ServiceController::class,
    ]);
});
