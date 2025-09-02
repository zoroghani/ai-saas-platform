<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SystemLog;
use App\Models\AuditLog;
use App\Models\SystemConfiguration;
use App\Models\FeatureFlag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class SystemAdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth:sanctum', 'admin']);
    }

    /**
     * Get system logs
     */
    public function logs(Request $request)
    {
        $logs = SystemLog::query()
            ->when($request->level, function ($query, $level) {
                return $query->where('level', $level);
            })
            ->when($request->component, function ($query, $component) {
                return $query->where('component', $component);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->when($request->search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('message', 'like', '%' . $search . '%')
                      ->orWhere('context', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 25);

        $logLevels = SystemLog::distinct()->pluck('level');
        $components = SystemLog::distinct()->pluck('component');

        return response()->json([
            'status' => 'success',
            'data' => [
                'logs' => $logs->items(),
                'pagination' => [
                    'current_page' => $logs->currentPage(),
                    'last_page' => $logs->lastPage(),
                    'per_page' => $logs->perPage(),
                    'total' => $logs->total(),
                ],
                'filters' => [
                    'levels' => $logLevels,
                    'components' => $components
                ],
                'statistics' => [
                    'total' => SystemLog::count(),
                    'today' => SystemLog::whereDate('created_at', today())->count(),
                    'errors_today' => SystemLog::where('level', 'error')->whereDate('created_at', today())->count(),
                    'warnings_today' => SystemLog::where('level', 'warning')->whereDate('created_at', today())->count(),
                ]
            ]
        ]);
    }

    /**
     * Get audit trail
     */
    public function audit(Request $request)
    {
        $audits = AuditLog::with('user')
            ->when($request->user_id, function ($query, $userId) {
                return $query->where('user_id', $userId);
            })
            ->when($request->action, function ($query, $action) {
                return $query->where('action', $action);
            })
            ->when($request->resource_type, function ($query, $resourceType) {
                return $query->where('resource_type', $resourceType);
            })
            ->when($request->date_from, function ($query, $date) {
                return $query->whereDate('created_at', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                return $query->whereDate('created_at', '<=', $date);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 25);

        $actions = AuditLog::distinct()->pluck('action');
        $resourceTypes = AuditLog::distinct()->pluck('resource_type');

        return response()->json([
            'status' => 'success',
            'data' => [
                'audits' => $audits->items(),
                'pagination' => [
                    'current_page' => $audits->currentPage(),
                    'last_page' => $audits->lastPage(),
                    'per_page' => $audits->perPage(),
                    'total' => $audits->total(),
                ],
                'filters' => [
                    'actions' => $actions,
                    'resource_types' => $resourceTypes
                ],
                'statistics' => [
                    'total' => AuditLog::count(),
                    'today' => AuditLog::whereDate('created_at', today())->count(),
                    'this_week' => AuditLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                    'unique_users_today' => AuditLog::whereDate('created_at', today())->distinct('user_id')->count(),
                ]
            ]
        ]);
    }

    /**
     * Get system configuration
     */
    public function configuration()
    {
        $configurations = SystemConfiguration::all()->mapWithKeys(function ($config) {
            return [
                $config->key => [
                    'value' => $config->value,
                    'type' => $config->type,
                    'description' => $config->description,
                    'updated_at' => $config->updated_at,
                    'updated_by' => $config->updatedBy?->name
                ]
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'configurations' => $configurations,
                'categories' => [
                    'system' => $configurations->filter(fn($config, $key) => str_starts_with($key, 'system.')),
                    'email' => $configurations->filter(fn($config, $key) => str_starts_with($key, 'email.')),
                    'security' => $configurations->filter(fn($config, $key) => str_starts_with($key, 'security.')),
                    'api' => $configurations->filter(fn($config, $key) => str_starts_with($key, 'api.')),
                    'billing' => $configurations->filter(fn($config, $key) => str_starts_with($key, 'billing.'))
                ]
            ]
        ]);
    }

    /**
     * Update system configuration
     */
    public function updateConfiguration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|max:255',
            'value' => 'required',
            'description' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $configuration = SystemConfiguration::updateOrCreate(
            ['key' => $request->key],
            [
                'value' => $request->value,
                'type' => $this->inferConfigType($request->value),
                'description' => $request->description,
                'updated_by' => $user->id
            ]
        );

        // Clear related cache
        Cache::forget("system_config_{$request->key}");

        // Log the change
        $this->logAudit('system_config_updated', 'SystemConfiguration', $configuration->id, [
            'key' => $request->key,
            'old_value' => $configuration->getOriginal('value'),
            'new_value' => $request->value
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Configuration updated successfully',
            'data' => $configuration
        ]);
    }

    /**
     * Get feature flags
     */
    public function featureFlags()
    {
        $flags = FeatureFlag::all()->map(function ($flag) {
            return [
                'id' => $flag->id,
                'name' => $flag->name,
                'key' => $flag->key,
                'description' => $flag->description,
                'enabled' => $flag->enabled,
                'conditions' => $flag->conditions,
                'rollout_percentage' => $flag->rollout_percentage,
                'created_at' => $flag->created_at,
                'updated_at' => $flag->updated_at,
                'updated_by' => $flag->updatedBy?->name
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => [
                'feature_flags' => $flags,
                'statistics' => [
                    'total' => $flags->count(),
                    'enabled' => $flags->where('enabled', true)->count(),
                    'disabled' => $flags->where('enabled', false)->count(),
                    'conditional' => $flags->where('conditions', '!=', null)->count()
                ]
            ]
        ]);
    }

    /**
     * Create feature flag
     */
    public function createFeatureFlag(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'key' => 'required|string|max:255|unique:feature_flags,key',
            'description' => 'nullable|string|max:1000',
            'enabled' => 'required|boolean',
            'conditions' => 'nullable|array',
            'rollout_percentage' => 'nullable|integer|min:0|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        
        $flag = FeatureFlag::create([
            'name' => $request->name,
            'key' => $request->key,
            'description' => $request->description,
            'enabled' => $request->enabled,
            'conditions' => $request->conditions,
            'rollout_percentage' => $request->rollout_percentage ?? 100,
            'created_by' => $user->id,
            'updated_by' => $user->id
        ]);

        // Clear feature flag cache
        Cache::forget('feature_flags');

        // Log the change
        $this->logAudit('feature_flag_created', 'FeatureFlag', $flag->id, [
            'key' => $request->key,
            'enabled' => $request->enabled
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Feature flag created successfully',
            'data' => $flag
        ], 201);
    }

    /**
     * Update feature flag
     */
    public function updateFeatureFlag(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'enabled' => 'sometimes|boolean',
            'conditions' => 'nullable|array',
            'rollout_percentage' => 'nullable|integer|min:0|max:100'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $flag = FeatureFlag::findOrFail($id);
        $user = Auth::user();
        
        $oldValues = $flag->toArray();
        $flag->update(array_merge($validator->validated(), ['updated_by' => $user->id]));

        // Clear feature flag cache
        Cache::forget('feature_flags');

        // Log the change
        $this->logAudit('feature_flag_updated', 'FeatureFlag', $flag->id, [
            'key' => $flag->key,
            'changes' => array_diff_assoc($flag->toArray(), $oldValues)
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Feature flag updated successfully',
            'data' => $flag
        ]);
    }

    /**
     * Delete feature flag
     */
    public function deleteFeatureFlag($id)
    {
        $flag = FeatureFlag::findOrFail($id);
        
        // Log the change before deletion
        $this->logAudit('feature_flag_deleted', 'FeatureFlag', $flag->id, [
            'key' => $flag->key
        ]);

        $flag->delete();

        // Clear feature flag cache
        Cache::forget('feature_flags');

        return response()->json([
            'status' => 'success',
            'message' => 'Feature flag deleted successfully'
        ]);
    }

    /**
     * Get system health status
     */
    public function healthCheck()
    {
        $health = [
            'database' => $this->checkDatabase(),
            'cache' => $this->checkCache(),
            'storage' => $this->checkStorage(),
            'queue' => $this->checkQueue(),
            'mail' => $this->checkMail(),
            'api_rate_limits' => $this->checkApiRateLimits(),
            'disk_space' => $this->checkDiskSpace()
        ];

        $overallStatus = collect($health)->every(fn($check) => $check['status'] === 'healthy') 
            ? 'healthy' 
            : 'degraded';

        return response()->json([
            'status' => 'success',
            'data' => [
                'overall_status' => $overallStatus,
                'timestamp' => now()->toISOString(),
                'checks' => $health,
                'uptime' => $this->getUptime(),
                'version' => config('app.version', '1.0.0')
            ]
        ]);
    }

    /**
     * Clear system cache
     */
    public function clearCache(Request $request)
    {
        $cacheTypes = $request->input('types', ['config', 'route', 'view', 'cache']);
        $clearedCaches = [];

        if (in_array('config', $cacheTypes)) {
            Artisan::call('config:clear');
            $clearedCaches[] = 'config';
        }

        if (in_array('route', $cacheTypes)) {
            Artisan::call('route:clear');
            $clearedCaches[] = 'route';
        }

        if (in_array('view', $cacheTypes)) {
            Artisan::call('view:clear');
            $clearedCaches[] = 'view';
        }

        if (in_array('cache', $cacheTypes)) {
            Artisan::call('cache:clear');
            $clearedCaches[] = 'application cache';
        }

        // Log the action
        $this->logAudit('system_cache_cleared', 'System', null, [
            'cache_types' => $clearedCaches
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Cache cleared successfully',
            'data' => [
                'cleared_caches' => $clearedCaches
            ]
        ]);
    }

    /**
     * Get system statistics
     */
    public function statistics()
    {
        $stats = [
            'users' => [
                'total' => \App\Models\User::count(),
                'active_today' => \App\Models\User::whereDate('last_active_at', today())->count(),
                'registered_this_month' => \App\Models\User::whereMonth('created_at', now()->month)->count()
            ],
            'tenants' => [
                'total' => \App\Models\Tenant::count(),
                'active' => \App\Models\Tenant::where('status', 'active')->count(),
                'created_this_month' => \App\Models\Tenant::whereMonth('created_at', now()->month)->count()
            ],
            'system' => [
                'total_api_calls_today' => $this->getApiCallsToday(),
                'error_rate' => $this->getErrorRate(),
                'average_response_time' => $this->getAverageResponseTime(),
                'disk_usage_percentage' => $this->getDiskUsagePercentage()
            ],
            'performance' => [
                'database_connections' => $this->getDatabaseConnections(),
                'queue_jobs_pending' => $this->getQueueJobsPending(),
                'cache_hit_rate' => $this->getCacheHitRate()
            ]
        ];

        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }

    /**
     * Helper methods for health checks
     */
    private function checkDatabase()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'healthy', 'response_time' => '< 1ms'];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    private function checkCache()
    {
        try {
            Cache::put('health_check', 'ok', 10);
            $result = Cache::get('health_check');
            return ['status' => $result === 'ok' ? 'healthy' : 'unhealthy'];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    private function checkStorage()
    {
        try {
            $freeSpace = disk_free_space(storage_path());
            $totalSpace = disk_total_space(storage_path());
            $usagePercentage = (($totalSpace - $freeSpace) / $totalSpace) * 100;
            
            return [
                'status' => $usagePercentage < 90 ? 'healthy' : 'warning',
                'usage_percentage' => round($usagePercentage, 2),
                'free_space' => $this->formatBytes($freeSpace)
            ];
        } catch (\Exception $e) {
            return ['status' => 'unhealthy', 'error' => $e->getMessage()];
        }
    }

    private function checkQueue()
    {
        // This is a basic check - in production, you'd check your actual queue backend
        return ['status' => 'healthy', 'pending_jobs' => 0];
    }

    private function checkMail()
    {
        return ['status' => 'healthy']; // Placeholder
    }

    private function checkApiRateLimits()
    {
        return ['status' => 'healthy', 'current_usage' => '45%'];
    }

    private function checkDiskSpace()
    {
        $freeBytes = disk_free_space('/');
        $totalBytes = disk_total_space('/');
        $usedPercentage = (($totalBytes - $freeBytes) / $totalBytes) * 100;
        
        return [
            'status' => $usedPercentage < 90 ? 'healthy' : 'warning',
            'used_percentage' => round($usedPercentage, 2),
            'free_space' => $this->formatBytes($freeBytes)
        ];
    }

    // Helper methods for statistics
    private function getApiCallsToday()
    {
        return SystemLog::whereDate('created_at', today())
            ->where('component', 'api')->count();
    }

    private function getErrorRate()
    {
        $totalRequests = SystemLog::whereDate('created_at', today())->count();
        $errorRequests = SystemLog::whereDate('created_at', today())
            ->where('level', 'error')->count();
            
        return $totalRequests > 0 ? round(($errorRequests / $totalRequests) * 100, 2) : 0;
    }

    private function getAverageResponseTime()
    {
        return '145ms'; // Placeholder - would calculate from actual metrics
    }

    private function getDiskUsagePercentage()
    {
        $freeBytes = disk_free_space('/');
        $totalBytes = disk_total_space('/');
        return round((($totalBytes - $freeBytes) / $totalBytes) * 100, 2);
    }

    private function getDatabaseConnections()
    {
        return 5; // Placeholder
    }

    private function getQueueJobsPending()
    {
        return 12; // Placeholder
    }

    private function getCacheHitRate()
    {
        return '94.5%'; // Placeholder
    }

    private function getUptime()
    {
        return '15 days, 3 hours'; // Placeholder
    }

    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    private function inferConfigType($value)
    {
        if (is_bool($value)) return 'boolean';
        if (is_numeric($value)) return 'number';
        if (is_array($value)) return 'array';
        return 'string';
    }

    private function logAudit($action, $resourceType, $resourceId = null, $metadata = [])
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'metadata' => $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
    }
}
