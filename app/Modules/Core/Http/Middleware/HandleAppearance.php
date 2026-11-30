<?php

namespace App\Modules\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to share Inertia view data for appearance settings.
 */
class HandleAppearance
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Example: share theme information with Inertia.
        // You can customize as needed.
        return $next($request);
    }
}
