<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SetJsonApiHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Set standard JSON API headers
        $response->headers->set('Content-Type', 'application/json');
        $response->headers->set('Accept', 'application/json');
        $response->headers->set('X-API-Version', 'v1');

        return $response;
    }
}
