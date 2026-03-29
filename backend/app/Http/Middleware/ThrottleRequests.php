<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ThrottleRequests
{
    private RateLimiter $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next, int $maxAttempts = 60, int $decayMinutes = 1)
    {
        // Skip rate limiting if disabled
        if (!config('api.rate_limiting.enabled')) {
            return $next($request);
        }

        // Generate rate limit key
        $key = $this->resolveRequestSignature($request);

        // Check rate limit
        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            return $this->buildResponse($key, $maxAttempts);
        }

        // Increment counter
        $this->limiter->hit($key, $decayMinutes * 60);

        // Add rate limit headers to response
        $response = $next($request);

        return $this->addHeaders(
            $response,
            $maxAttempts,
            $this->calculateRemainingAttempts($key, $maxAttempts)
        );
    }

    /**
     * Resolve request signature (user-based or IP-based)
     * Implements per-user and per-IP limiting (API-05)
     */
    private function resolveRequestSignature(Request $request): string
    {
        $user = $request->user();
        $route = $request->route();
        $routeIdentifier = $route->getName() ?? $route->uri();

        // Prioritize user-based limiting for authenticated users
        if ($user && config('api.rate_limiting.by_user')) {
            return sha1(
                $user->id .
                '|' . $routeIdentifier .
                '|' . $request->ip()
            );
        }

        // Fall back to IP-based limiting
        if (config('api.rate_limiting.by_ip')) {
            return sha1(
                $request->ip() .
                '|' . $routeIdentifier
            );
        }

        return sha1($request->ip());
    }

    /**
     * Build rate limit exceeded response
     */
    private function buildResponse(string $key, int $maxAttempts): Response
    {
        $retryAfter = $this->limiter->availableIn($key);

        return response()->json([
            'error' => 'Too many requests. Please try again later.',
            'retry_after' => $retryAfter,
        ], 429)->header('Retry-After', $retryAfter);
    }

    /**
     * Add rate limit headers to response
     */
    private function addHeaders(Response $response, int $maxAttempts, int $remainingAttempts): Response
    {
        if (config('api.rate_limiting.retry_after_header')) {
            $response->headers->set('X-RateLimit-Limit', $maxAttempts);
            $response->headers->set('X-RateLimit-Remaining', $remainingAttempts);
        }

        return $response;
    }

    /**
     * Calculate remaining attempts
     */
    private function calculateRemainingAttempts(string $key, int $maxAttempts): int
    {
        return max(0, $maxAttempts - $this->limiter->attempts($key));
    }
}
