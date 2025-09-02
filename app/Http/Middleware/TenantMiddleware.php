<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get tenant from domain or header
        $tenantIdentifier = $this->getTenantIdentifier($request);
        
        if (!$tenantIdentifier) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tenant not identified'
            ], 400);
        }
        
        // Find tenant by domain or ID
        $tenant = \App\Models\Tenant::where('id', $tenantIdentifier)
            ->orWhereHas('domains', function($query) use ($tenantIdentifier) {
                $query->where('domain', $tenantIdentifier);
            })
            ->first();
            
        if (!$tenant) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tenant not found'
            ], 404);
        }
        
        // Check tenant status
        if (!$tenant->isActive()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tenant account is not active'
            ], 403);
        }
        
        // Initialize tenant context
        tenancy()->initialize($tenant);
        
        // Add tenant to request
        $request->merge(['current_tenant' => $tenant]);
        
        return $next($request);
    }
    
    /**
     * Get tenant identifier from request
     */
    private function getTenantIdentifier(Request $request): ?string
    {
        // Try to get tenant from X-Tenant-ID header
        if ($request->hasHeader('X-Tenant-ID')) {
            return $request->header('X-Tenant-ID');
        }
        
        // Try to get tenant from domain
        $host = $request->getHost();
        if ($host) {
            return $host;
        }
        
        // Try to get tenant from subdomain
        $subdomain = $this->getSubdomain($request);
        if ($subdomain) {
            return $subdomain;
        }
        
        return null;
    }
    
    /**
     * Extract subdomain from request
     */
    private function getSubdomain(Request $request): ?string
    {
        $host = $request->getHost();
        $parts = explode('.', $host);
        
        // If we have more than 2 parts, assume the first is subdomain
        if (count($parts) > 2) {
            return $parts[0];
        }
        
        return null;
    }
}
