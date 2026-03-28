<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckHotelAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Extract hotel_id from JWT token (set by auth.jwt middleware)
        $userHotelId = $request->user()?->hotel_id;

        if ($userHotelId) {
            // Add hotel_id to request attributes for use in controllers
            $request->attributes->set('hotel_id', $userHotelId);
        }

        return $next($request);
    }
}
