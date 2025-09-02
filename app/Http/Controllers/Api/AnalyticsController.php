<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AiAgent;
use App\Models\AiAgentTask;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Get comprehensive analytics data
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $timeframe = $request->get('timeframe', '30'); // days
            $user = $request->user();
            
            $analytics = [
                'usage_metrics' => $this->getUsageMetrics($user, $timeframe),
                'performance_analytics' => $this->getPerformanceAnalytics($user, $timeframe),
                'agent_insights' => $this->getAgentInsights($user, $timeframe),
                'user_engagement' => $this->getUserEngagement($user, $timeframe),
                'trends' => $this->getTrends($user, $timeframe),
                'comparative_analysis' => $this->getComparativeAnalysis($user)
            ];
            
            return response()->json([
                'status' => 'success',
                'data' => $analytics
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to load analytics data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Get usage metrics
     */
    private function getUsageMetrics($user, $days): array
    {
        $fromDate = now()->subDays($days);
        
        $query = AiAgentTask::query();
        if (!$user->isAdmin()) {
            $query->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        return [
            'total_executions' => $query->where('created_at', '>=', $fromDate)->count(),
            'successful_executions' => $query->where('created_at', '>=', $fromDate)
                ->where('status', 'completed')->count(),
            'failed_executions' => $query->where('created_at', '>=', $fromDate)
                ->where('status', 'failed')->count(),
            'average_daily_usage' => $query->where('created_at', '>=', $fromDate)->count() / $days,
            'peak_usage_day' => $query->where('created_at', '>=', $fromDate)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('count', 'desc')
                ->first(),
            'usage_by_hour' => $query->where('created_at', '>=', $fromDate)
                ->selectRaw('HOUR(created_at) as hour, COUNT(*) as count')
                ->groupBy('hour')
                ->orderBy('hour')
                ->get(),
            'monthly_trend' => $query->where('created_at', '>=', now()->subMonths(12))
                ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get()
        ];
    }
    
    /**
     * Get performance analytics
     */
    private function getPerformanceAnalytics($user, $days): array
    {
        $fromDate = now()->subDays($days);
        
        $query = AiAgentTask::query();
        if (!$user->isAdmin()) {
            $query->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        $completedTasks = $query->where('created_at', '>=', $fromDate)
            ->where('status', 'completed')
            ->whereNotNull('processing_time');
            
        return [
            'average_processing_time' => $completedTasks->avg('processing_time'),
            'median_processing_time' => $this->getMedian($completedTasks->pluck('processing_time')->toArray()),
            'fastest_execution' => $completedTasks->min('processing_time'),
            'slowest_execution' => $completedTasks->max('processing_time'),
            'processing_time_distribution' => [
                'under_1s' => $completedTasks->where('processing_time', '<', 1)->count(),
                '1s_to_5s' => $completedTasks->whereBetween('processing_time', [1, 5])->count(),
                '5s_to_30s' => $completedTasks->whereBetween('processing_time', [5, 30])->count(),
                'over_30s' => $completedTasks->where('processing_time', '>', 30)->count()
            ],
            'error_analysis' => $query->where('created_at', '>=', $fromDate)
                ->where('status', 'failed')
                ->selectRaw('LEFT(error_message, 50) as error_type, COUNT(*) as count')
                ->groupBy('error_type')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
            'performance_trend' => $query->where('created_at', '>=', $fromDate)
                ->selectRaw('DATE(created_at) as date, 
                           AVG(processing_time) as avg_time,
                           COUNT(*) as total_tasks,
                           SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as successful_tasks')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        ];
    }
    
    /**
     * Get agent insights
     */
    private function getAgentInsights($user, $days): array
    {
        $agentQuery = AiAgent::query();
        if (!$user->isAdmin()) {
            $agentQuery->where('created_by', $user->id);
        }
        
        $fromDate = now()->subDays($days);
        
        return [
            'most_active_agents' => $agentQuery->withCount(['tasks' => function($q) use ($fromDate) {
                $q->where('created_at', '>=', $fromDate);
            }])->orderBy('tasks_count', 'desc')->limit(10)->get(),
            
            'best_performing_agents' => $agentQuery->where('total_tasks', '>', 0)
                ->orderBy('success_rate', 'desc')
                ->limit(10)
                ->get(['id', 'name', 'type', 'success_rate', 'total_tasks']),
            
            'agent_type_performance' => $agentQuery->selectRaw('type, 
                AVG(success_rate) as avg_success_rate,
                SUM(total_tasks) as total_tasks,
                COUNT(*) as agent_count')
                ->groupBy('type')
                ->get(),
            
            'underperforming_agents' => $agentQuery->where('total_tasks', '>', 10)
                ->where('success_rate', '<', 70)
                ->orderBy('success_rate')
                ->limit(5)
                ->get(['id', 'name', 'type', 'success_rate', 'total_tasks']),
            
            'agent_utilization' => $agentQuery->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get(),
            
            'task_distribution_by_agent' => AiAgentTask::with('agent')
                ->where('created_at', '>=', $fromDate)
                ->selectRaw('agent_id, COUNT(*) as task_count')
                ->groupBy('agent_id')
                ->orderBy('task_count', 'desc')
                ->limit(20)
                ->get()
        ];
    }
    
    /**
     * Get user engagement analytics
     */
    private function getUserEngagement($user, $days): array
    {
        if (!$user->isManagerOrAdmin()) {
            return ['message' => 'Insufficient permissions for user engagement data'];
        }
        
        $fromDate = now()->subDays($days);
        
        return [
            'active_users' => User::where('last_activity', '>=', $fromDate)->count(),
            'user_activity_trend' => User::where('last_activity', '>=', $fromDate)
                ->selectRaw('DATE(last_activity) as date, COUNT(DISTINCT id) as active_users')
                ->groupBy('date')
                ->orderBy('date')
                ->get(),
            
            'top_users_by_tasks' => AiAgentTask::with('requester')
                ->where('created_at', '>=', $fromDate)
                ->selectRaw('requested_by, COUNT(*) as task_count')
                ->groupBy('requested_by')
                ->orderBy('task_count', 'desc')
                ->limit(10)
                ->get(),
            
            'user_role_distribution' => User::selectRaw('role, COUNT(*) as count')
                ->groupBy('role')
                ->get(),
            
            'new_users' => User::where('created_at', '>=', $fromDate)
                ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
        ];
    }
    
    /**
     * Get trend analysis
     */
    private function getTrends($user, $days): array
    {
        $fromDate = now()->subDays($days);
        $previousPeriodStart = now()->subDays($days * 2);
        
        $query = AiAgentTask::query();
        if (!$user->isAdmin()) {
            $query->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        $currentPeriod = $query->where('created_at', '>=', $fromDate)->count();
        $previousPeriod = $query->whereBetween('created_at', [$previousPeriodStart, $fromDate])->count();
        
        $growth = $previousPeriod > 0 ? (($currentPeriod - $previousPeriod) / $previousPeriod) * 100 : 0;
        
        return [
            'task_growth' => [
                'current_period' => $currentPeriod,
                'previous_period' => $previousPeriod,
                'growth_percentage' => round($growth, 2)
            ],
            'success_rate_trend' => $this->getSuccessRateTrend($user, $days),
            'weekly_patterns' => $query->where('created_at', '>=', $fromDate)
                ->selectRaw('DAYOFWEEK(created_at) as day_of_week, COUNT(*) as count')
                ->groupBy('day_of_week')
                ->orderBy('day_of_week')
                ->get(),
            'seasonal_trends' => $this->getSeasonalTrends($user)
        ];
    }
    
    /**
     * Get comparative analysis
     */
    private function getComparativeAnalysis($user): array
    {
        $query = AiAgent::query();
        if (!$user->isAdmin()) {
            $query->where('created_by', $user->id);
        }
        
        return [
            'agent_type_comparison' => $query->selectRaw('type, 
                AVG(success_rate) as avg_success_rate,
                AVG(total_tasks) as avg_total_tasks,
                COUNT(*) as count')
                ->groupBy('type')
                ->get(),
            
            'performance_benchmarks' => [
                'excellent' => $query->where('success_rate', '>=', 90)->count(),
                'good' => $query->whereBetween('success_rate', [70, 89])->count(),
                'average' => $query->whereBetween('success_rate', [50, 69])->count(),
                'poor' => $query->where('success_rate', '<', 50)->count()
            ],
            
            'productivity_metrics' => $this->getProductivityMetrics($user)
        ];
    }
    
    /**
     * Get success rate trend
     */
    private function getSuccessRateTrend($user, $days): array
    {
        $fromDate = now()->subDays($days);
        
        $query = AiAgentTask::query();
        if (!$user->isAdmin()) {
            $query->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        return $query->where('created_at', '>=', $fromDate)
            ->selectRaw('DATE(created_at) as date, 
                       COUNT(*) as total_tasks,
                       SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) as successful_tasks,
                       ROUND((SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as success_rate')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->toArray();
    }
    
    /**
     * Get seasonal trends
     */
    private function getSeasonalTrends($user): array
    {
        $query = AiAgentTask::query();
        if (!$user->isAdmin()) {
            $query->whereHas('agent', function($q) use ($user) {
                $q->where('created_by', $user->id);
            });
        }
        
        return $query->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->toArray();
    }
    
    /**
     * Get productivity metrics
     */
    private function getProductivityMetrics($user): array
    {
        $agentQuery = AiAgent::query();
        if (!$user->isAdmin()) {
            $agentQuery->where('created_by', $user->id);
        }
        
        $totalAgents = $agentQuery->count();
        $activeAgents = $agentQuery->where('status', 'active')->count();
        $totalTasks = $agentQuery->sum('total_tasks');
        $avgTasksPerAgent = $totalAgents > 0 ? $totalTasks / $totalAgents : 0;
        
        return [
            'agent_utilization_rate' => $totalAgents > 0 ? round(($activeAgents / $totalAgents) * 100, 2) : 0,
            'average_tasks_per_agent' => round($avgTasksPerAgent, 2),
            'productivity_score' => $this->calculateProductivityScore($user),
            'efficiency_rating' => $this->calculateEfficiencyRating($user)
        ];
    }
    
    /**
     * Calculate productivity score
     */
    private function calculateProductivityScore($user): float
    {
        $query = AiAgent::query();
        if (!$user->isAdmin()) {
            $query->where('created_by', $user->id);
        }
        
        $avgSuccessRate = $query->avg('success_rate') ?? 0;
        $avgTasksPerAgent = $query->avg('total_tasks') ?? 0;
        
        // Weighted score: 70% success rate, 30% task volume (normalized)
        $normalizedTaskScore = min($avgTasksPerAgent / 100, 1) * 100; // Cap at 100
        return round(($avgSuccessRate * 0.7) + ($normalizedTaskScore * 0.3), 2);
    }
    
    /**
     * Calculate efficiency rating
     */
    private function calculateEfficiencyRating($user): string
    {
        $score = $this->calculateProductivityScore($user);
        
        if ($score >= 90) return 'Excellent';
        if ($score >= 80) return 'Very Good';
        if ($score >= 70) return 'Good';
        if ($score >= 60) return 'Fair';
        return 'Needs Improvement';
    }
    
    /**
     * Calculate median value
     */
    private function getMedian($array): float
    {
        if (empty($array)) return 0;
        
        sort($array);
        $count = count($array);
        $middle = floor(($count - 1) / 2);
        
        if ($count % 2) {
            return $array[$middle];
        } else {
            return ($array[$middle] + $array[$middle + 1]) / 2;
        }
    }
    
    /**
     * Export analytics data
     */
    public function export(Request $request): JsonResponse
    {
        try {
            $format = $request->get('format', 'json');
            $timeframe = $request->get('timeframe', '30');
            
            $data = $this->index($request)->getData();
            
            // In a real implementation, you would generate CSV/Excel files here
            // For now, return the data with export metadata
            
            return response()->json([
                'status' => 'success',
                'export_format' => $format,
                'generated_at' => now()->toISOString(),
                'timeframe_days' => $timeframe,
                'data' => $data
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to export analytics data',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
