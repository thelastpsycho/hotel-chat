<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\GuestSessionRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Room;
use App\Models\User;
use App\Services\Jwt\JwtService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private JwtService $jwtService;

    public function __construct(JwtService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    /**
     * POST /api/v1/auth/login
     * Staff login with email/password (per AUTH-01, D-01)
     */
    public function login(LoginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'error' => 'Invalid credentials',
            ], 401);
        }

        // Generate JWT token
        $token = $this->jwtService->generateStaffToken($user);

        // Return user data and set token in httpOnly cookie
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'hotel_id' => $user->hotel_id,
                'department_access' => $user->departments->pluck('id')->toArray(),
                'telegram_id' => $user->telegram_id,
                'email_verified_at' => $user->email_verified_at,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ],
        ])->cookie(
            'jwt_token',
            $token,
            config('jwt.staff_expiry'), // 7 days (per D-01)
            '/',
            null,
            true, // secure (HTTPS only in production)
            true  // httpOnly (prevents XSS)
        );
    }

    /**
     * POST /api/v1/auth/guest-session
     * Create guest session from room QR code (per AUTH-03, D-02, D-04)
     */
    public function guestSession(GuestSessionRequest $request)
    {
        $room = Room::with('hotel')->findOrFail($request->room_id);

        if (!$room->is_active) {
            return response()->json([
                'error' => 'Room is not active',
            ], 403);
        }

        // Generate guest JWT token
        $token = $this->jwtService->generateGuestToken($room);

        // Return room/hotel info and set token in httpOnly cookie
        return response()->json([
            'room' => [
                'id' => $room->id,
                'room_number' => $room->room_number,
                'hotel_id' => $room->hotel_id,
                'hotel_name' => $room->hotel->name,
            ],
        ])->cookie(
            'jwt_token',
            $token,
            config('jwt.guest_expiry'), // 24 hours (per D-02)
            '/',
            null,
            true,
            true
        );
    }

    /**
     * POST /api/v1/auth/logout
     * Clear JWT cookie
     */
    public function logout(Request $request)
    {
        return response()->json([
            'message' => 'Logged out successfully',
        ])->cookie(
            'jwt_token',
            null, // Clear cookie
            -1,    // Expire immediately
            '/'
        );
    }

    /**
     * GET /api/v1/auth/me
     * Get current authenticated user/guest info
     */
    public function me(Request $request)
    {
        $payload = $request->attributes->get('jwt_payload');

        if ($payload['type'] === 'staff') {
            $user = User::with('departments')->find($payload['user_id']);
            return response()->json([
                'type' => 'staff',
                'user' => $user,
            ]);
        }

        if ($payload['type'] === 'guest') {
            $room = Room::with('hotel')->find($payload['room_id']);
            return response()->json([
                'type' => 'guest',
                'room' => $room,
            ]);
        }

        return response()->json(['error' => 'Invalid token type'], 401);
    }
}
