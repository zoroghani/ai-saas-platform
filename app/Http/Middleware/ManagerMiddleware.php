<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManagerMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || !$request->user()->isManagerOrAdmin()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized. Manager or Admin access required.'
            ], 403);
        }

        return $next($request);
    }
}
