<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    /**
     * Display a listing of tenants
     */
    public function index(): JsonResponse
    {
        $tenants = Tenant::with(['domains'])
            ->paginate(15);
            
        return response()->json([
            'status' => 'success',
            'data' => $tenants
        ]);
    }
    
    /**
     * Store a newly created tenant
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenants',
            'domain' => 'required|string|unique:domains',
            'plan_type' => 'required|in:free,basic,premium,enterprise',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $tenant = Tenant::create([
                'id' => Str::uuid(),
                'name' => $request->name,
                'email' => $request->email,
                'plan_type' => $request->plan_type,
                'company_name' => $request->company_name,
                'phone' => $request->phone,
                'status' => 'trial',
                'trial_ends_at' => now()->addDays(14),
                'data' => []
            ]);
            
            // Create domain
            $tenant->domains()->create([
                'domain' => $request->domain,
                'is_primary' => true
            ]);
            
            // Initialize tenant database
            $tenant->run(function () {
                // Run tenant migrations here
                \Artisan::call('migrate', [
                    '--path' => 'database/migrations/tenant',
                    '--force' => true
                ]);
            });
            
            return response()->json([
                'status' => 'success',
                'message' => 'Tenant created successfully',
                'data' => $tenant->load('domains')
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create tenant',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Display the specified tenant
     */
    public function show(string $id): JsonResponse
    {
        try {
            $tenant = Tenant::with(['domains'])->findOrFail($id);
            
            return response()->json([
                'status' => 'success',
                'data' => $tenant
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tenant not found'
            ], 404);
        }
    }
    
    /**
     * Update the specified tenant
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:tenants,email,' . $id,
            'plan_type' => 'sometimes|in:free,basic,premium,enterprise',
            'status' => 'sometimes|in:trial,active,suspended,cancelled',
            'company_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }
        
        try {
            $tenant = Tenant::findOrFail($id);
            $tenant->update($request->only([
                'name', 'email', 'plan_type', 'status', 
                'company_name', 'phone'
            ]));
            
            return response()->json([
                'status' => 'success',
                'message' => 'Tenant updated successfully',
                'data' => $tenant->fresh(['domains'])
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update tenant',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Remove the specified tenant
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $tenant = Tenant::findOrFail($id);
            
            // Delete tenant database and cleanup
            $tenant->delete();
            
            return response()->json([
                'status' => 'success',
                'message' => 'Tenant deleted successfully'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to delete tenant',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get tenant statistics
     */
    public function stats(string $id): JsonResponse
    {
        try {
            $tenant = Tenant::findOrFail($id);
            
            $stats = $tenant->run(function () {
                return [
                    'users_count' => \App\Models\User::count(),
                    'ai_agents_count' => \App\Models\AiAgent::count(),
                    'active_agents' => \App\Models\AiAgent::where('status', 'active')->count(),
                    'total_tasks' => \App\Models\AiAgent::sum('total_tasks'),
                    'successful_tasks' => \App\Models\AiAgent::sum('successful_tasks'),
                ];
            });
            
            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get tenant statistics',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
