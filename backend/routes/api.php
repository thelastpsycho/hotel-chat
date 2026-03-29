<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Api\V1\AnalyticsController;
use App\Http\Controllers\Api\V1\BroadcastingController;
use App\Http\Controllers\Api\V1\ChatController;
use App\Http\Controllers\Api\V1\HotelController;
use App\Http\Controllers\Api\V1\RoomController;
use App\Http\Controllers\Api\V1\ServiceRequestController;
use App\Http\Controllers\Api\V1\SettingsController;
use App\Http\Controllers\Api\V1\StaffDashboardController;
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

// Public chat routes for guests (no auth required - room-based access)
Route::prefix('v1/chat')->middleware(['json.headers', 'throttle:100,1'])->group(function () {
    Route::get('/room/{qrCode}', [ChatController::class, 'getConversation']);
    Route::post('/messages', [ChatController::class, 'sendMessage'])->middleware('validate.json');
});

// Public service request creation for guests
Route::prefix('v1/service-requests')->middleware(['json.headers', 'throttle:50,1'])->group(function () {
    Route::post('/', [ServiceRequestController::class, 'store'])->middleware('validate.json');
    Route::post('/{id}/rating', [ServiceRequestController::class, 'createRating'])->middleware('validate.json');
});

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
                // Broadcasting authentication (for WebSocket private channels)
                Route::post('/broadcasting/auth', [BroadcastingController::class, 'authenticate']);

                // Authentication endpoints
                Route::post('/auth/logout', [AuthController::class, 'logout']);

                // Hotel management with standard rate limiting
                Route::middleware(['throttle:60,1'])->group(function () {
                    // Read operations (no validation needed for GET)
                });

                // Expensive operations with strict rate limiting
                Route::middleware(['throttle:30,1'])->group(function () {
                    // Service request updates (status, assignment, reclassification)
                    Route::prefix('service-requests')->group(function () {
                        Route::patch('/{id}', [ServiceRequestController::class, 'update']);
                        Route::post('/{id}/self-assign', [ServiceRequestController::class, 'selfAssign']);
                    });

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

            // Chat routes for staff (authenticated)
            Route::prefix('chat')->group(function () {
                Route::get('/conversations/{id}/messages', [ChatController::class, 'getMessages']);
                Route::get('/rooms/{roomId}/active-conversation', [ChatController::class, 'getActiveConversation']);
            });

            // Service request routes for staff (authenticated)
            Route::prefix('service-requests')->group(function () {
                Route::get('/{id}', [ServiceRequestController::class, 'show']);
                Route::get('/conversations/{conversationId}', [ServiceRequestController::class, 'getByConversation']);
                Route::get('/{id}/timeline', [ServiceRequestController::class, 'getTimeline']);
                Route::get('/{id}/rating', [ServiceRequestController::class, 'getRating']);
            });

            // Hotel-scoped service request routes
            Route::prefix('hotels/{hotelId}')->group(function () {
                Route::get('/service-requests', [ServiceRequestController::class, 'getByHotel']);
            });

            // Dashboard endpoints
            Route::prefix('dashboard/hotels/{hotelId}')->group(function () {
                Route::get('/stats', [StaffDashboardController::class, 'getStats']);
                Route::get('/staff', [StaffDashboardController::class, 'getStaff']);
                Route::get('/departments', [StaffDashboardController::class, 'getDepartments']);
            });

            // Analytics endpoints (ANAL-01 through ANAL-07)
            Route::prefix('analytics')->group(function () {
                Route::get('/dashboard', [AnalyticsController::class, 'dashboard']);
                Route::get('/staff-performance', [AnalyticsController::class, 'staffPerformance']);
            });

            // Settings endpoints (ADMIN-01 through ADMIN-06)
            Route::prefix('settings')->group(function () {
                // Hotel settings (admin/manager only)
                Route::get('/hotel', [SettingsController::class, 'getHotelSettings']);
                Route::put('/hotel', [SettingsController::class, 'updateHotelSettings']);

                // Staff notification preferences
                Route::get('/staff/{id}', [SettingsController::class, 'getStaffSettings']);
                Route::put('/staff/{id}', [SettingsController::class, 'updateStaffSettings']);

                // Telegram account linking
                Route::post('/telegram/generate-code', [SettingsController::class, 'generateTelegramCode']);

                // Audit logs (AUDIT-04: queryable)
                Route::get('/audit-logs', [SettingsController::class, 'getAuditLogs']);
            });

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
