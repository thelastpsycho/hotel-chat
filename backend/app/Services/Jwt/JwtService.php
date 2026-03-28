<?php

namespace App\Services\Jwt;

use App\Models\Room;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;

class JwtService
{
    private string $secret;
    private string $algorithm;

    public function __construct()
    {
        $this->secret = config('jwt.secret');
        $this->algorithm = config('jwt.algorithm', 'HS256');
    }

    /**
     * Generate JWT token for staff (per D-01, D-03)
     * Payload: user_id, hotel_id, role, department_access[], exp, type
     */
    public function generateStaffToken(User $user): string
    {
        $payload = [
            'iss' => config('app.url'),
            'iat' => now()->timestamp,
            'exp' => now()->addMinutes(config('jwt.staff_expiry'))->timestamp,
            'type' => 'staff',
            'user_id' => $user->id,
            'hotel_id' => $user->hotel_id,
            'role' => $user->role,
            'department_access' => $user->departments->pluck('id')->toArray(),
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm);
    }

    /**
     * Generate JWT token for guest (per D-02, D-04)
     * Payload: room_id, hotel_id, exp, type
     */
    public function generateGuestToken(Room $room): string
    {
        $payload = [
            'iss' => config('app.url'),
            'iat' => now()->timestamp,
            'exp' => now()->addMinutes(config('jwt.guest_expiry'))->timestamp,
            'type' => 'guest',
            'room_id' => $room->id,
            'hotel_id' => $room->hotel_id,
        ];

        return JWT::encode($payload, $this->secret, $this->algorithm);
    }

    /**
     * Validate and decode JWT token
     * @throws JwtException
     */
    public function validateToken(string $token): array
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secret, $this->algorithm));
            return (array) $decoded;
        } catch (\Exception $e) {
            throw new JwtException('Invalid or expired token', 401);
        }
    }

    /**
     * Check if guest token should be renewed (per D-02)
     * Renew if less than threshold minutes remaining
     */
    public function shouldRenewGuestToken(array $payload): bool
    {
        if (($payload['type'] ?? null) !== 'guest') {
            return false;
        }

        $expiresAt = $payload['exp'];
        $renewalThreshold = now()->addMinutes(config('jwt.guest_renewal_threshold'))->timestamp;

        return $expiresAt < $renewalThreshold;
    }

    /**
     * Get token from request (Authorization header or cookie)
     */
    public function getTokenFromRequest(Request $request): ?string
    {
        // Try Authorization header first
        $header = $request->header('Authorization');
        if ($header && preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            return $matches[1];
        }

        // Fall back to cookie
        return $request->cookie('jwt_token');
    }
}
