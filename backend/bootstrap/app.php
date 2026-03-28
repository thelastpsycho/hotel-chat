<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Exceptions\Handler;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'auth.jwt' => \App\Http\Middleware\AuthenticateJwt::class,
            'hotel.access' => \App\Http\Middleware\CheckHotelAccess::class,
            'throttle' => \App\Http\Middleware\ThrottleRequests::class,
            'validate.json' => \App\Http\Middleware\ValidateJsonApi::class,
            'json.headers' => \App\Http\Middleware\SetJsonApiHeaders::class,
        ]);

        // Configure CORS for httpOnly cookies
        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Register custom API exception handling
        $exceptions->renderable(function (\Throwable $e, \Illuminate\Http\Request $request) {
            // Only handle API routes
            if (!$request->is('api/*')) {
                return null;
            }

            $handler = new Handler(app());
            return $handler->render($request, $e);
        });
    })->create();
