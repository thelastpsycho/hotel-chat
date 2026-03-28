<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckHotelAccess
{
    public function handle(Request $request, Closure $next)
    {
        $payload = $request->attributes->get('jwt_payload');

        if (!$payload || !isset($payload['hotel_id'])) {
            return response()->json(['error' => 'Unauthorized: No hotel context'], 403);
        }

        // Add hotel_id to request for easy access in controllers
        $request->attributes->set('hotel_id', $payload['hotel_id']);

        // Add user context if staff
        if (isset($payload['user_id'])) {
            $request->attributes->set('user_id', $payload['user_id']);
            $request->attributes->set('user_role', $payload['role']);
            $request->attributes->set('department_access', $payload['department_access'] ?? []);
        }

        // Add room context if guest
        if (isset($payload['room_id'])) {
            $request->attributes->set('room_id', $payload['room_id']);
        }

        return $next($request);
    }
}
