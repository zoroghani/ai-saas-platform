<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        // Get current tenant context
        $tenant = auth()->user()->tenant;
        
        // Tenant-specific analytics data
        $data = [
            // Overview metrics
            'overview_metrics' => [
                [
                    'title' => 'Total API Calls',
                    'value' => '47,892',
                    'change' => '+12.5%',
                    'trend' => 'up',
                    'icon' => 'fa-chart-line',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Active Workflows',
                    'value' => '24',
                    'change' => '+3',
                    'trend' => 'up',
                    'icon' => 'fa-project-diagram',
                    'color' => 'green'
                ],
                [
                    'title' => 'Success Rate',
                    'value' => '94.2%',
                    'change' => '+1.8%',
                    'trend' => 'up',
                    'icon' => 'fa-check-circle',
                    'color' => 'emerald'
                ],
                [
                    'title' => 'Avg Response Time',
                    'value' => '124ms',
                    'change' => '-15ms',
                    'trend' => 'up',
                    'icon' => 'fa-clock',
                    'color' => 'purple'
                ],
                [
                    'title' => 'Cost This Month',
                    'value' => '$2,847',
                    'change' => '+$312',
                    'trend' => 'up',
                    'icon' => 'fa-dollar-sign',
                    'color' => 'orange'
                ],
                [
                    'title' => 'Time Saved',
                    'value' => '247h',
                    'change' => '+42h',
                    'trend' => 'up',
                    'icon' => 'fa-hourglass-half',
                    'color' => 'indigo'
                ],
            ],
            
            // Usage by time periods
            'usage_trends' => [
                'daily' => [
                    'labels' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                    'datasets' => [
                        [
                            'label' => 'API Calls',
                            'data' => [2840, 3920, 3580, 4230, 3890, 2940, 2480],
                            'borderColor' => 'rgb(59, 130, 246)',
                            'backgroundColor' => 'rgba(59, 130, 246, 0.1)'
                        ]
                    ]
                ],
                'hourly' => [
                    'labels' => ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00'],
                    'datasets' => [
                        [
                            'label' => 'API Calls',
                            'data' => [120, 80, 450, 680, 520, 280],
                            'borderColor' => 'rgb(16, 185, 129)',
                            'backgroundColor' => 'rgba(16, 185, 129, 0.1)'
                        ]
                    ]
                ]
            ],
            
            // Workflow performance
            'workflow_performance' => [
                [
                    'name' => 'Lead Scoring AI',
                    'calls' => 12847,
                    'success_rate' => 97.2,
                    'avg_response' => '89ms',
                    'cost' => '$842',
                    'trend' => 'up',
                    'status' => 'active'
                ],
                [
                    'name' => 'Content Generator',
                    'calls' => 8493,
                    'success_rate' => 94.8,
                    'avg_response' => '156ms',
                    'cost' => '$621',
                    'trend' => 'up',
                    'status' => 'active'
                ],
                [
                    'name' => 'Email Automation',
                    'calls' => 15632,
                    'success_rate' => 96.4,
                    'avg_response' => '67ms',
                    'cost' => '$934',
                    'trend' => 'down',
                    'status' => 'active'
                ],
                [
                    'name' => 'Data Analysis',
                    'calls' => 6247,
                    'success_rate' => 89.3,
                    'avg_response' => '287ms',
                    'cost' => '$412',
                    'trend' => 'up',
                    'status' => 'warning'
                ]
            ],
            
            // AI Model usage
            'model_usage' => [
                [
                    'name' => 'GPT-4',
                    'usage' => 65,
                    'calls' => 18420,
                    'cost' => '$1,247',
                    'color' => 'blue'
                ],
                [
                    'name' => 'Claude-3',
                    'usage' => 25,
                    'calls' => 7105,
                    'cost' => '$523',
                    'color' => 'purple'
                ],
                [
                    'name' => 'GPT-3.5',
                    'usage' => 8,
                    'calls' => 2267,
                    'cost' => '$89',
                    'color' => 'green'
                ],
                [
                    'name' => 'Custom Models',
                    'usage' => 2,
                    'calls' => 567,
                    'cost' => '$34',
                    'color' => 'orange'
                ]
            ],
            
            // Error analysis
            'error_analysis' => [
                'total_errors' => 247,
                'error_rate' => 5.8,
                'top_errors' => [
                    [
                        'type' => 'Rate Limit Exceeded',
                        'count' => 89,
                        'percentage' => 36,
                        'trend' => 'down'
                    ],
                    [
                        'type' => 'Invalid Input Format',
                        'count' => 67,
                        'percentage' => 27,
                        'trend' => 'up'
                    ],
                    [
                        'type' => 'Model Timeout',
                        'count' => 45,
                        'percentage' => 18,
                        'trend' => 'stable'
                    ],
                    [
                        'type' => 'Authentication Failed',
                        'count' => 28,
                        'percentage' => 11,
                        'trend' => 'down'
                    ],
                    [
                        'type' => 'Server Error',
                        'count' => 18,
                        'percentage' => 8,
                        'trend' => 'stable'
                    ]
                ]
            ],
            
            // Geographic data
            'geographic_data' => [
                [
                    'region' => 'North America',
                    'calls' => 28420,
                    'percentage' => 59.4,
                    'avg_response' => '87ms'
                ],
                [
                    'region' => 'Europe',
                    'calls' => 12847,
                    'percentage' => 26.8,
                    'avg_response' => '124ms'
                ],
                [
                    'region' => 'Asia Pacific',
                    'calls' => 4892,
                    'percentage' => 10.2,
                    'avg_response' => '156ms'
                ],
                [
                    'region' => 'Others',
                    'calls' => 1733,
                    'percentage' => 3.6,
                    'avg_response' => '198ms'
                ]
            ],
            
            // Resource utilization
            'resource_utilization' => [
                'cpu_usage' => 68,
                'memory_usage' => 74,
                'storage_usage' => 45,
                'bandwidth_usage' => 82,
                'monthly_limits' => [
                    'api_calls' => ['used' => 47892, 'limit' => 100000],
                    'storage' => ['used' => 15.7, 'limit' => 50], // GB
                    'bandwidth' => ['used' => 247.3, 'limit' => 500] // GB
                ]
            ],
            
            // Team activity
            'team_activity' => [
                [
                    'user' => 'John Smith',
                    'role' => 'Admin',
                    'workflows_created' => 8,
                    'api_calls' => 12847,
                    'last_activity' => '2 hours ago',
                    'avatar' => 'JS'
                ],
                [
                    'user' => 'Sarah Johnson',
                    'role' => 'Developer',
                    'workflows_created' => 12,
                    'api_calls' => 18293,
                    'last_activity' => '5 minutes ago',
                    'avatar' => 'SJ'
                ],
                [
                    'user' => 'Mike Chen',
                    'role' => 'Analyst',
                    'workflows_created' => 4,
                    'api_calls' => 6847,
                    'last_activity' => '1 hour ago',
                    'avatar' => 'MC'
                ]
            ],
            
            // Cost breakdown
            'cost_breakdown' => [
                [
                    'category' => 'AI Model Usage',
                    'amount' => 1893,
                    'percentage' => 66.5,
                    'change' => '+12.3%'
                ],
                [
                    'category' => 'Data Processing',
                    'amount' => 542,
                    'percentage' => 19.0,
                    'change' => '+5.7%'
                ],
                [
                    'category' => 'Storage & Bandwidth',
                    'amount' => 287,
                    'percentage' => 10.1,
                    'change' => '+2.1%'
                ],
                [
                    'category' => 'Additional Services',
                    'amount' => 125,
                    'percentage' => 4.4,
                    'change' => '-1.2%'
                ]
            ],
            
            // Predictions and insights
            'insights' => [
                [
                    'type' => 'optimization',
                    'title' => 'Optimize Peak Hours',
                    'description' => 'Your API usage peaks at 2PM-4PM. Consider load balancing or caching strategies.',
                    'impact' => 'High',
                    'savings' => '$127/month'
                ],
                [
                    'type' => 'cost',
                    'title' => 'Model Efficiency',
                    'description' => 'GPT-3.5 could handle 30% of your GPT-4 tasks with 70% cost reduction.',
                    'impact' => 'Medium',
                    'savings' => '$89/month'
                ],
                [
                    'type' => 'performance',
                    'title' => 'Error Rate Alert',
                    'description' => 'Data Analysis workflow showing increased error rate. Consider updating input validation.',
                    'impact' => 'Medium',
                    'savings' => 'Reliability'
                ]
            ]
        ];
        
        return view('dashboard.analytics.index', $data);
    }
    
    public function workflows()
    {
        $data = [
            'workflows' => [
                [
                    'id' => 1,
                    'name' => 'Lead Scoring AI',
                    'status' => 'active',
                    'calls_today' => 842,
                    'calls_month' => 12847,
                    'success_rate' => 97.2,
                    'avg_response_time' => 89,
                    'cost_month' => 842.50,
                    'created_at' => '2024-08-15',
                    'last_run' => '2 minutes ago',
                    'triggers' => ['webhook', 'schedule'],
                    'ai_models' => ['GPT-4', 'Custom Classifier']
                ],
                [
                    'id' => 2,
                    'name' => 'Content Generator',
                    'status' => 'active',
                    'calls_today' => 234,
                    'calls_month' => 8493,
                    'success_rate' => 94.8,
                    'avg_response_time' => 156,
                    'cost_month' => 621.30,
                    'created_at' => '2024-07-22',
                    'last_run' => '15 minutes ago',
                    'triggers' => ['api', 'manual'],
                    'ai_models' => ['GPT-4', 'Claude-3']
                ],
                [
                    'id' => 3,
                    'name' => 'Email Automation',
                    'status' => 'active',
                    'calls_today' => 1247,
                    'calls_month' => 15632,
                    'success_rate' => 96.4,
                    'avg_response_time' => 67,
                    'cost_month' => 934.80,
                    'created_at' => '2024-06-10',
                    'last_run' => '1 hour ago',
                    'triggers' => ['webhook', 'schedule', 'event'],
                    'ai_models' => ['GPT-3.5', 'Sentiment Analysis']
                ]
            ]
        ];
        
        return view('dashboard.analytics.workflows', $data);
    }
    
    public function models()
    {
        $data = [
            'model_analytics' => [
                [
                    'name' => 'GPT-4',
                    'provider' => 'OpenAI',
                    'total_calls' => 18420,
                    'success_rate' => 98.7,
                    'avg_response_time' => 1.2,
                    'total_cost' => 1247.80,
                    'cost_per_call' => 0.0677,
                    'usage_trend' => 'up',
                    'popular_use_cases' => ['Text Generation', 'Code Review', 'Analysis']
                ],
                [
                    'name' => 'Claude-3',
                    'provider' => 'Anthropic',
                    'total_calls' => 7105,
                    'success_rate' => 97.3,
                    'avg_response_time' => 0.9,
                    'total_cost' => 523.40,
                    'cost_per_call' => 0.0737,
                    'usage_trend' => 'up',
                    'popular_use_cases' => ['Content Creation', 'Summarization']
                ],
                [
                    'name' => 'GPT-3.5',
                    'provider' => 'OpenAI',
                    'total_calls' => 2267,
                    'success_rate' => 96.1,
                    'avg_response_time' => 0.6,
                    'total_cost' => 89.20,
                    'cost_per_call' => 0.0393,
                    'usage_trend' => 'stable',
                    'popular_use_cases' => ['Simple Queries', 'Classification']
                ]
            ]
        ];
        
        return view('dashboard.analytics.models', $data);
    }
    
    public function costs()
    {
        $data = [
            'cost_summary' => [
                'current_month' => 2847.60,
                'last_month' => 2535.40,
                'change_percentage' => 12.3,
                'projected_month' => 3120.80,
                'budget_limit' => 5000.00,
                'days_remaining' => 14
            ],
            'daily_costs' => [
                'labels' => array_map(function($i) {
                    return Carbon::now()->subDays(30-$i)->format('M j');
                }, range(0, 29)),
                'data' => [
                    89, 92, 87, 95, 103, 98, 85, 91, 96, 102, 
                    108, 94, 89, 97, 105, 112, 98, 91, 88, 94,
                    101, 107, 95, 92, 99, 104, 89, 93, 98, 102
                ]
            ],
            'cost_by_service' => [
                [
                    'service' => 'AI Model Usage',
                    'amount' => 1893.50,
                    'percentage' => 66.5,
                    'change' => '+12.3%',
                    'color' => 'blue'
                ],
                [
                    'service' => 'Data Processing',
                    'amount' => 542.80,
                    'percentage' => 19.0,
                    'change' => '+5.7%',
                    'color' => 'green'
                ],
                [
                    'service' => 'Storage & CDN',
                    'amount' => 287.90,
                    'percentage' => 10.1,
                    'change' => '+2.1%',
                    'color' => 'purple'
                ],
                [
                    'service' => 'Additional Services',
                    'amount' => 123.40,
                    'percentage' => 4.4,
                    'change' => '-1.2%',
                    'color' => 'orange'
                ]
            ]
        ];
        
        return view('dashboard.analytics.costs', $data);
    }
}
