<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstallation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $isInstalled = file_exists(storage_path('app/installed.lock'));

        // Routes that should bypass installation check
        $bypassRoutes = [
            'onboarding',
            'onboarding/*',
            'install'
        ];

        // Check if current route should bypass installation check
        foreach ($bypassRoutes as $pattern) {
            if ($request->is($pattern)) {
                // If trying to access onboarding but already installed, redirect to home
                if ($isInstalled && str_starts_with($request->path(), 'onboarding')) {
                    return redirect('/');
                }
                return $next($request);
            }
        }

        // If not installed and trying to access any other route, redirect to onboarding
        if (!$isInstalled) {
            return redirect('/onboarding');
        }

        return $next($request);
    }
}
