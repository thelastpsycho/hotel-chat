<?php

use App\Http\Controllers\Api\V1\HotelController;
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
    // Public routes (no auth required for now)
    Route::get('/hotels', [HotelController::class, 'index']);
    Route::post('/hotels', [HotelController::class, 'store']);

    // Protected routes (require JWT auth)
    Route::middleware(['auth.jwt', 'hotel.access'])->group(function () {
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
    });
});
