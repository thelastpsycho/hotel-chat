<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // For now, skip actual JWT validation since we haven't implemented auth yet
        // This will be implemented in Plan 01-02 or later
        // TODO: Implement proper JWT validation

        // Mock user for testing (remove when JWT is implemented)
        if (!$request->user()) {
            // Allow requests to proceed without auth for now
            // This is a temporary measure for API development
        }

        return $next($request);
    }
}
