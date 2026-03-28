<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ValidateJsonApi
{
    public function handle(Request $request, Closure $next)
    {
        // Ensure request has JSON content type for POST/PUT/PATCH
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH'])) {
            $contentType = $request->header('Content-Type');

            if (!str_contains($contentType, 'application/json')) {
                return response()->json([
                    'error' => 'Unsupported Media Type',
                    'message' => 'Content-Type must be application/json',
                ], 415);
            }

            // Validate JSON syntax
            try {
                json_decode($request->getContent());
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new \Exception('Invalid JSON');
                }
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Invalid JSON',
                    'message' => 'Request body contains invalid JSON',
                ], 400);
            }
        }

        return $next($request);
    }
}
