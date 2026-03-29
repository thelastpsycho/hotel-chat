<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\V1\HotelController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\HealthController;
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

// Public health check endpoint (INFRA-01)
Route::get('/health', [HealthController::class, 'index']);

// API versioning (per API-01)
Route::prefix('v1')->group(function () {
    // Apply JSON headers to all API routes
    Route::middleware(['json.headers'])->group(function () {
        // Apply validation to POST/PUT/PATCH routes
        Route::middleware(['validate.json'])->group(function () {
            // Public authentication routes with strict rate limiting
            Route::post('/auth/login', [AuthController::class, 'login'])
                ->middleware('throttle:5,1'); // 5 requests per minute
            Route::post('/auth/guest-session', [AuthController::class, 'guestSession'])
                ->middleware('throttle:10,1'); // 10 requests per minute

            // Protected routes (require JWT auth)
            Route::middleware(['auth.jwt', 'hotel.access'])->group(function () {
                // Authentication endpoints
                Route::post('/auth/logout', [AuthController::class, 'logout']);

                // Hotel management with standard rate limiting
                Route::middleware(['throttle:60,1'])->group(function () {
                    // Read operations (no validation needed for GET)
                });

                // Expensive operations with strict rate limiting
                Route::middleware(['throttle:30,1'])->group(function () {
                    // Write operations
                    Route::post('/hotels', [HotelController::class, 'store']);
                    Route::put('/hotels/{id}', [HotelController::class, 'update']);
                    Route::patch('/hotels/{id}', [HotelController::class, 'update']);

                    // Room management (scoped to hotel)
                    Route::prefix('hotels/{hotelId}')->group(function () {
                        Route::post('/rooms', [RoomController::class, 'store']);
                    });

                    // Individual room operations
                    Route::prefix('rooms')->group(function () {
                        Route::put('/{id}', [RoomController::class, 'update']);
                        Route::patch('/{id}', [RoomController::class, 'update']);
                        Route::delete('/{id}', [RoomController::class, 'destroy']);
                        Route::post('/{id}/qr-code/regenerate', [RoomController::class, 'regenerateQrCode']);
                    });
                });
            });
        });

        // GET endpoints don't need validation
        Route::middleware(['auth.jwt', 'hotel.access'])->group(function () {
            // Authentication endpoints
            Route::get('/auth/me', [AuthController::class, 'me']);

            // Hotel management with standard rate limiting
            Route::middleware(['throttle:60,1'])->group(function () {
                // Read operations
                Route::get('/hotels', [HotelController::class, 'index']);
                Route::get('/hotels/{id}', [HotelController::class, 'show']);

                // Room management (scoped to hotel) - must come before hotel/{id} routes
                Route::prefix('hotels/{hotelId}')->group(function () {
                    Route::get('/rooms', [RoomController::class, 'index']);
                });

                // Specific hotel endpoints
                Route::prefix('hotels/{id}')->group(function () {
                    Route::get('/rooms', [HotelController::class, 'rooms']);
                    Route::get('/staff', [HotelController::class, 'staff']);
                });

                // Individual room operations
                Route::prefix('rooms')->group(function () {
                    Route::get('/{id}', [RoomController::class, 'show']);
                    // QR code operations (ROOM-03)
                    Route::get('/{id}/qr-code', [RoomController::class, 'downloadQrCode']);
                });
            });
        });
    });
});
