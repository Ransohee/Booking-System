<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BookingController;
use App\Http\Controllers\API\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::post('/payments/webhook', [\App\Http\Controllers\API\PaymentController::class, 'webhook']);

Route::get('/services', [\App\Http\Controllers\API\ServiceController::class, 'index']);
Route::get('/services/{id}', [\App\Http\Controllers\API\ServiceController::class, 'show']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    
    // Auth Actions
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);

    // Payment Actions
    Route::get('/payments/checkout/{bookingId}', [\App\Http\Controllers\API\PaymentController::class, 'checkout']);

    // Booking Actions
    Route::get('/bookings', [BookingController::class, 'index']);
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::get('/bookings/available-slots', [BookingController::class, 'availableSlots']);
    Route::get('/bookings/{id}', [BookingController::class, 'show']);
    Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel']);

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/dashboard/statistics', [DashboardController::class, 'index']);
        
        // Service Management
        Route::post('/services', [\App\Http\Controllers\API\ServiceController::class, 'store']);
        Route::put('/services/{id}', [\App\Http\Controllers\API\ServiceController::class, 'update']);
        Route::delete('/services/{id}', [\App\Http\Controllers\API\ServiceController::class, 'destroy']);
    });
});
