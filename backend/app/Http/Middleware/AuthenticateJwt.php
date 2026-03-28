<?php

namespace App\Http\Middleware;

use App\Models\Room;
use App\Services\Jwt\JwtException;
use App\Services\Jwt\JwtService;
use Closure;
use Illuminate\Http\Request;

class AuthenticateJwt
{
    private JwtService $jwtService;

    public function __construct(JwtService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    public function handle(Request $request, Closure $next)
    {
        try {
            $token = $this->jwtService->getTokenFromRequest($request);

            if (!$token) {
                throw new JwtException('Token not provided', 401);
            }

            $payload = $this->jwtService->validateToken($token);

            // Store payload in request for later use
            $request->attributes->set('jwt_payload', $payload);

            // Auto-renew guest tokens if needed (per D-02)
            if ($this->jwtService->shouldRenewGuestToken($payload)) {
                $newToken = $this->jwtService->generateGuestToken(
                    Room::findOrFail($payload['room_id'])
                );
                // Will be set as cookie in response
                $request->attributes->set('renewed_token', $newToken);
            }

            return $next($request);

        } catch (JwtException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], $e->getCode());
        }
    }
}
