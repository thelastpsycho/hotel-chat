<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\V1\HotelController;
use App\Http\Controllers\Api\V1\RoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// API versioning (per API-01)
Route::prefix('v1')->group(function () {
    // Public authentication routes
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/guest-session', [AuthController::class, 'guestSession']);

    // Protected routes (require JWT auth)
    Route::middleware(['auth.jwt', 'hotel.access'])->group(function () {
        // Authentication endpoints
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        // Public routes (no auth required for now)
        Route::get('/hotels', [HotelController::class, 'index']);
        Route::post('/hotels', [HotelController::class, 'store']);

    // Protected routes (require JWT auth)
    Route::middleware(['auth.jwt', 'hotel.access'])->group(function () {
        // Room management (scoped to hotel) - must come before hotel/{id} routes
        Route::prefix('hotels/{hotelId}')->group(function () {
            Route::get('/rooms', [RoomController::class, 'index']);
            Route::post('/rooms', [RoomController::class, 'store']);
        });

        // Hotel management
        Route::get('/hotels/{id}', [HotelController::class, 'show']);
        Route::put('/hotels/{id}', [HotelController::class, 'update']);
        Route::patch('/hotels/{id}', [HotelController::class, 'update']);
        Route::delete('/hotels/{id}', [HotelController::class, 'destroy']);

        // Specific hotel endpoints
        Route::prefix('hotels/{id}')->group(function () {
            Route::get('/rooms', [HotelController::class, 'rooms']);
            Route::get('/staff', [HotelController::class, 'staff']);
        });

        // Individual room operations
        Route::prefix('rooms')->group(function () {
            Route::get('/{id}', [RoomController::class, 'show']);
            Route::put('/{id}', [RoomController::class, 'update']);
            Route::patch('/{id}', [RoomController::class, 'update']);
            Route::delete('/{id}', [RoomController::class, 'destroy']);

            // QR code operations (ROOM-03)
            Route::get('/{id}/qr-code', [RoomController::class, 'downloadQrCode']);
            Route::post('/{id}/qr-code/regenerate', [RoomController::class, 'regenerateQrCode']);
        });
    });
});
