<?php

namespace App\Exceptions;

use App\Services\Jwt\JwtException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->renderable(function (Throwable $e, Request $request) {
            return $this->handleApiException($e, $request);
        });
    }

    /**
     * Handle API exceptions with proper JSON responses
     * Ensures consistent error handling (API-06)
     */
    private function handleApiException(Throwable $e, Request $request): ?\Illuminate\Http\JsonResponse
    {
        // Only handle API routes
        if (!$request->is('api/*')) {
            return null;
        }

        $debug = config('api.errors.detailed', false);
        $status = 500;
        $error = 'An error occurred';
        $errors = null;

        // JWT authentication errors
        if ($e instanceof JwtException) {
            $status = $e->getCode() ?: 401;
            $error = $e->getMessage();
        }

        // Laravel authentication errors
        elseif ($e instanceof AuthenticationException) {
            $status = 401;
            $error = 'Unauthenticated';
        }

        // Model not found (404)
        elseif ($e instanceof ModelNotFoundException) {
            $status = 404;
            $error = 'Resource not found';
        }

        // Validation errors (422)
        elseif ($e instanceof ValidationException) {
            $status = 422;
            $error = 'Validation failed';
            $errors = $e->errors();
        }

        // HTTP exceptions (400, 403, 404, 500, etc.)
        elseif ($e instanceof HttpException) {
            $status = $e->getStatusCode();
            $error = match($status) {
                400 => 'Bad request',
                401 => 'Unauthenticated',
                403 => 'Unauthorized',
                404 => 'Not found',
                422 => 'Validation failed',
                429 => 'Too many requests',
                500 => 'Internal server error',
                503 => 'Service unavailable',
                default => 'An error occurred',
            };
        }

        // Log all errors (if enabled)
        if (config('api.errors.log_all', true)) {
            \Log::error('API Error', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
                'trace' => $e->getTraceAsString(),
                'request' => [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'ip' => $request->ip(),
                ],
            ]);
        }

        // Build error response
        $response = [
            'error' => $error,
        ];

        // Add validation errors if present
        if ($errors) {
            $response['errors'] = $errors;
        }

        // Add detailed error info in debug mode
        if ($debug) {
            $response['exception'] = get_class($e);
            $response['message'] = $e->getMessage();
            $response['trace'] = $e->getTraceAsString();
        }

        return response()->json($response, $status);
    }
}
