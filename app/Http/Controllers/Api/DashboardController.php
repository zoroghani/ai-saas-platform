<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AiAgent;
use App\Models\AiAgentTask;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard data
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            $timeframe = $request->get('timeframe', '7'); // days
            
            // Base statistics
            $stats = [
                'overview' => $this->getOverviewStats($user),
                'ai_agents' => $this->getAiAgentStats($user),
                'tasks' => $this->getTaskStats($user, $timeframe),
                'performance' => $this->getPerformanceStats($timeframe),
                'recent_activity' => $this->getRecentActivity($user),
                'system_health' => $this->getSystemHealth()
            ];
            
            return response()->json([
                'status' => 'success',
                'data' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to load dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get overview statistics
     */
    private function getOverviewStats($user): array
    {
        $query = AiAgent::query();
        
        // Filter by user permissions
        if (!$user->isAdmin()) {
            $query->where('created_by', $user->id);
        }
        
        return [
            'total_agents' => $query->count(),
            'active_agents' => $query->where('status', 'active')->count(),
            'total_users' => $user->isManagerOrAdmin() ? User::count() : null,
            'total_tasks' => $query->sum('total_tasks'),
            'successful_tasks' => $query->sum('successful_tasks'),
            'average_success_rate' => $query->avg('success_rate') ?? 0,
        ];
    }
    
    /**
     * Get AI agent statistics
     */
    private function getAiAgentStats($user): array
    {
        $query = AiAgent::query();
        
        if (!$user->isAdmin()) {
            $query->where('created_by', $user->id);
        }
        
        return [
            'by_type' => $query->selectRaw('type, COUNT(*) as count')
                ->groupBy('type')
                ->get(),
            'by_status' => $query->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            'top_performers' => $query->where('success_rate', '>', 0)
                ->orderBy('success_rate', 'desc')
                ->limit(5)
                ->get(['id', 'name', 'success_rate', 'total_tasks']),
            'recent_agents' => $query->latest()
                ->limit(5)
                ->get(['id', 'name', 'type', 'status', 'created_at'])
        ];
    }
    
    /**
     * Get task statistics
     */
    private function getTaskStats($user, $days): array
    {
        $query = AiAgentTask::with('agent');
        
        if (!$user->isAdmin()) {
            $query->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        $fromDate = now()->subDays($days);
        
        return [
            'total_tasks' => $query->where('created_at', '>=', $fromDate)->count(),
            'completed_tasks' => $query->where('created_at', '>=', $fromDate)
                ->where('status', 'completed')->count(),
            'failed_tasks' => $query->where('created_at', '>=', $fromDate)
                ->where('status', 'failed')->count(),
            'pending_tasks' => $query->where('status', 'pending')->count(),
            'processing_tasks' => $query->where('status', 'processing')->count(),
            'daily_tasks' => $query->where('created_at', '>=', $fromDate)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'task_types' => $query->where('created_at', '>=', $fromDate)
                ->selectRaw('task_type, COUNT(*) as count')
                ->groupBy('task_type')
                ->get()
        ];
    }
    
    /**
     * Get performance statistics
     */
    private function getPerformanceStats($days): array
    {
        $fromDate = now()->subDays($days);
        
        return [
            'success_rate_trend' => AiAgentTask::where('created_at', '>=', $fromDate)
                ->selectRaw('DATE(created_at) as date, 
                           COUNT(*) as total,
                           SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as completed,
                           ROUND(AVG(processing_time)) as avg_processing_time')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            'processing_time_avg' => AiAgentTask::where('created_at', '>=', $fromDate)
                ->whereNotNull('processing_time')
                ->avg('processing_time'),
            'fastest_agents' => AiAgent::select('id', 'name')
                ->withAvg(['tasks as avg_processing_time' => function($q) use ($fromDate) {
                    $q->where('created_at', '>=', $fromDate)
                      ->whereNotNull('processing_time');
                }], 'processing_time')
                ->having('avg_processing_time', '>', 0)
                ->orderBy('avg_processing_time')
                ->limit(5)
                ->get()
        ];
    }
    
    /**
     * Get recent activity
     */
    private function getRecentActivity($user): array
    {
        $activities = [];
        
        // Recent AI agent activities
        $agentQuery = AiAgent::with('creator');
        if (!$user->isAdmin()) {
            $agentQuery->where('created_by', $user->id);
        }
        
        $recentAgents = $agentQuery->latest()->limit(5)->get();
        foreach ($recentAgents as $agent) {
            $activities[] = [
                'type' => 'agent_created',
                'description' => "AI Agent '{$agent->name}' was created",
                'timestamp' => $agent->created_at,
                'user' => $agent->creator->name ?? 'Unknown',
                'metadata' => ['agent_id' => $agent->id, 'agent_type' => $agent->type]
            ];
        }
        
        // Recent task activities
        $taskQuery = AiAgentTask::with(['agent', 'requester']);
        if (!$user->isAdmin()) {
            $taskQuery->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        $recentTasks = $taskQuery->latest()->limit(10)->get();
        foreach ($recentTasks as $task) {
            $activities[] = [
                'type' => 'task_' . $task->status,
                'description' => "Task '{$task->task_type}' {$task->status} for agent '{$task->agent->name}'",
                'timestamp' => $task->updated_at,
                'user' => $task->requester->name ?? 'Unknown',
                'metadata' => ['task_id' => $task->id, 'agent_id' => $task->agent_id]
            ];
        }
        
        // Sort by timestamp and limit
        usort($activities, function($a, $b) {
            return $b['timestamp']->getTimestamp() - $a['timestamp']->getTimestamp();
        });
        
        return array_slice($activities, 0, 20);
    }
    
    /**
     * Get system health metrics
     */
    private function getSystemHealth(): array
    {
        return [
            'database_status' => 'healthy',
            'active_connections' => DB::select('SHOW STATUS LIKE "Threads_connected"')[0]->Value ?? 0,
            'memory_usage' => [
                'used' => memory_get_usage(true),
                'peak' => memory_get_peak_usage(true),
                'limit' => ini_get('memory_limit')
            ],
            'disk_usage' => [
                'total' => disk_total_space('.'),
                'free' => disk_free_space('.'),
                'used_percentage' => round((1 - (disk_free_space('.') / disk_total_space('.'))) * 100, 2)
            ],
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'last_backup' => null, // You can implement backup tracking
            'uptime' => $this->getSystemUptime()
        ];
    }
    
    /**
     * Get system uptime (placeholder)
     */
    private function getSystemUptime(): string
    {
        // This is a placeholder - you can implement actual uptime tracking
        return '7 days, 12 hours';
    }
    
    /**
     * Get user-specific dashboard widgets
     */
    public function widgets(Request $request): JsonResponse
    {
        try {
            $user = $request->user();
            
            $widgets = [
                'my_agents' => [
                    'title' => 'My AI Agents',
                    'count' => AiAgent::where('created_by', $user->id)->count(),
                    'active' => AiAgent::where('created_by', $user->id)->where('status', 'active')->count()
                ],
                'recent_tasks' => [
                    'title' => 'Recent Tasks',
                    'tasks' => AiAgentTask::whereHas('agent', function($q) use ($user) {
                        $q->where('created_by', $user->id);
                    })->with(['agent'])->latest()->limit(5)->get()
                ],
                'performance' => [
                    'title' => 'Performance',
                    'success_rate' => AiAgent::where('created_by', $user->id)->avg('success_rate') ?? 0,
                    'total_tasks' => AiAgent::where('created_by', $user->id)->sum('total_tasks')
                ]
            ];
            
            return response()->json([
                'status' => 'success',
                'data' => $widgets
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to load dashboard widgets',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
