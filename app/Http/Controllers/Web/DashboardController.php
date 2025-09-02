<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AiAgent;
use App\Models\User;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        $stats = [
            'agents' => AiAgent::where('tenant_id', $tenant->id)->count(),
            'active_agents' => AiAgent::where('tenant_id', $tenant->id)->where('is_active', true)->count(),
            'total_tasks' => rand(1250, 5000), // This would come from actual task execution logs
            'success_rate' => rand(92, 98) . '%'
        ];

        $recentAgents = AiAgent::where('tenant_id', $tenant->id)
            ->latest()
            ->take(5)
            ->get();

        $activityLog = [
            ['action' => 'Agent "Customer Support Bot" completed 23 tasks', 'time' => '2 minutes ago'],
            ['action' => 'New user invitation sent to sarah@company.com', 'time' => '15 minutes ago'],
            ['action' => 'Analytics report generated successfully', 'time' => '1 hour ago'],
            ['action' => 'Agent "Data Analyzer" created', 'time' => '2 hours ago'],
            ['action' => 'Subscription upgraded to Premium plan', 'time' => '1 day ago'],
        ];

        return view('dashboard.index', compact('stats', 'recentAgents', 'activityLog'));
    }

    public function agents()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        $agents = AiAgent::where('tenant_id', $tenant->id)
            ->paginate(12);

        $agentTypes = [
            'chatbot' => 'Chatbot',
            'automation' => 'Automation',
            'analytics' => 'Analytics',
            'workflow' => 'Workflow'
        ];

        return view('dashboard.agents', compact('agents', 'agentTypes'));
    }

    public function analytics()
    {
        $user = Auth::user();
        
        // Mock analytics data - in production this would come from actual analytics service
        $analytics = [
            'usage_metrics' => [
                'total_requests' => rand(10000, 50000),
                'successful_requests' => rand(9000, 45000),
                'failed_requests' => rand(100, 1000),
                'average_response_time' => rand(150, 300) . 'ms'
            ],
            'performance_data' => [
                'cpu_usage' => rand(15, 35) . '%',
                'memory_usage' => rand(40, 70) . '%',
                'disk_usage' => rand(20, 50) . '%',
                'network_io' => rand(100, 500) . 'MB/s'
            ],
            'agent_performance' => [
                'most_active' => 'Customer Support Bot',
                'highest_success_rate' => 'Data Analyzer (98%)',
                'fastest_response' => 'Quick Responder (120ms)',
                'most_tasks_completed' => 'Workflow Manager (1,247)'
            ]
        ];

        return view('dashboard.analytics', compact('analytics'));
    }

    public function billing()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        $subscription = [
            'plan' => ucfirst($tenant->plan_type),
            'status' => 'Active',
            'next_billing' => now()->addMonth()->format('M j, Y'),
            'amount' => $this->getPlanPrice($tenant->plan_type),
        ];

        $usage = [
            'agents_used' => AiAgent::where('tenant_id', $tenant->id)->count(),
            'agents_limit' => $this->getPlanLimit($tenant->plan_type, 'agents'),
            'tasks_used' => rand(500, 2000),
            'tasks_limit' => $this->getPlanLimit($tenant->plan_type, 'tasks'),
        ];

        $invoices = [
            ['id' => 'INV-2024-001', 'date' => '2024-08-01', 'amount' => '$79.00', 'status' => 'Paid'],
            ['id' => 'INV-2024-002', 'date' => '2024-07-01', 'amount' => '$79.00', 'status' => 'Paid'],
            ['id' => 'INV-2024-003', 'date' => '2024-06-01', 'amount' => '$29.00', 'status' => 'Paid'],
        ];

        return view('dashboard.billing', compact('subscription', 'usage', 'invoices'));
    }

    public function settings()
    {
        $user = Auth::user();
        $tenant = $user->tenant;

        return view('dashboard.settings', compact('user', 'tenant'));
    }

    private function getPlanPrice($plan)
    {
        return match($plan) {
            'basic' => '$29.00',
            'premium' => '$79.00',
            'enterprise' => '$199.00',
            default => '$0.00'
        };
    }

    private function getPlanLimit($plan, $type)
    {
        $limits = [
            'basic' => ['agents' => 5, 'tasks' => 1000],
            'premium' => ['agents' => 25, 'tasks' => 10000],
            'enterprise' => ['agents' => 'Unlimited', 'tasks' => 'Unlimited'],
        ];

        return $limits[$plan][$type] ?? 0;
    }
}
