<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminAnalyticsController extends Controller
{
    public function index()
    {
        // Platform-wide analytics for admin
        $data = [
            // Platform overview
            'platform_metrics' => [
                [
                    'title' => 'Total Tenants',
                    'value' => '1,247',
                    'change' => '+89 this month',
                    'trend' => 'up',
                    'icon' => 'fa-building',
                    'color' => 'blue'
                ],
                [
                    'title' => 'Active Users',
                    'value' => '8,942',
                    'change' => '+12.5%',
                    'trend' => 'up',
                    'icon' => 'fa-users',
                    'color' => 'green'
                ],
                [
                    'title' => 'Total API Calls',
                    'value' => '2.4M',
                    'change' => '+18.3%',
                    'trend' => 'up',
                    'icon' => 'fa-chart-line',
                    'color' => 'purple'
                ],
                [
                    'title' => 'Platform Revenue',
                    'value' => '$284,720',
                    'change' => '+24.1%',
                    'trend' => 'up',
                    'icon' => 'fa-dollar-sign',
                    'color' => 'emerald'
                ],
                [
                    'title' => 'System Uptime',
                    'value' => '99.97%',
                    'change' => '+0.02%',
                    'trend' => 'up',
                    'icon' => 'fa-server',
                    'color' => 'indigo'
                ],
                [
                    'title' => 'Support Tickets',
                    'value' => '142',
                    'change' => '-8.2%',
                    'trend' => 'up',
                    'icon' => 'fa-life-ring',
                    'color' => 'orange'
                ]
            ],
            
            // Revenue analytics
            'revenue_analytics' => [
                'monthly_recurring_revenue' => 284720,
                'annual_recurring_revenue' => 3416640,
                'average_revenue_per_user' => 31.85,
                'customer_lifetime_value' => 892.40,
                'churn_rate' => 2.8,
                'growth_rate' => 24.1,
                'plan_distribution' => [
                    ['plan' => 'Basic', 'count' => 847, 'percentage' => 67.9, 'revenue' => 24563],
                    ['plan' => 'Premium', 'count' => 321, 'percentage' => 25.7, 'revenue' => 25367],
                    ['plan' => 'Enterprise', 'count' => 79, 'percentage' => 6.4, 'revenue' => 15731]
                ]
            ],
            
            // Top performing tenants
            'top_tenants' => [
                [
                    'name' => 'TechCorp Solutions',
                    'plan' => 'Enterprise',
                    'api_calls' => 147892,
                    'revenue' => 4980,
                    'users' => 45,
                    'health_score' => 95,
                    'growth' => '+23%'
                ],
                [
                    'name' => 'StartupHub',
                    'plan' => 'Premium',
                    'api_calls' => 89247,
                    'revenue' => 790,
                    'users' => 12,
                    'health_score' => 87,
                    'growth' => '+45%'
                ],
                [
                    'name' => 'DataMining Inc',
                    'plan' => 'Enterprise',
                    'api_calls' => 234891,
                    'revenue' => 4980,
                    'users' => 67,
                    'health_score' => 92,
                    'growth' => '+18%'
                ],
                [
                    'name' => 'AI Innovations',
                    'plan' => 'Premium',
                    'api_calls' => 67342,
                    'revenue' => 790,
                    'users' => 8,
                    'health_score' => 89,
                    'growth' => '+67%'
                ]
            ],
            
            // Platform usage trends
            'usage_trends' => [
                'api_calls_daily' => [
                    'labels' => array_map(function($i) {
                        return Carbon::now()->subDays(30-$i)->format('M j');
                    }, range(0, 29)),
                    'data' => array_map(function() {
                        return rand(75000, 95000);
                    }, range(0, 29))
                ],
                'new_signups' => [
                    'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
                    'data' => [67, 89, 123, 156, 189, 234, 267, 298, 89]
                ]
            ],
            
            // System performance
            'system_performance' => [
                'response_times' => [
                    'p50' => 89,
                    'p95' => 245,
                    'p99' => 567,
                    'avg' => 124
                ],
                'error_rates' => [
                    'total_errors' => 1247,
                    'error_rate' => 0.052,
                    'by_type' => [
                        ['type' => '5xx Server Errors', 'count' => 423, 'percentage' => 33.9],
                        ['type' => '4xx Client Errors', 'count' => 589, 'percentage' => 47.2],
                        ['type' => 'Timeout Errors', 'count' => 156, 'percentage' => 12.5],
                        ['type' => 'Rate Limit Errors', 'count' => 79, 'percentage' => 6.4]
                    ]
                ],
                'infrastructure_health' => [
                    'cpu_usage' => 68.4,
                    'memory_usage' => 74.2,
                    'disk_usage' => 45.7,
                    'network_usage' => 82.1
                ]
            ],
            
            // AI model usage across platform
            'platform_ai_usage' => [
                [
                    'model' => 'GPT-4',
                    'total_calls' => 1247890,
                    'total_cost' => 84567.80,
                    'avg_cost_per_call' => 0.0678,
                    'success_rate' => 98.4,
                    'tenants_using' => 892
                ],
                [
                    'model' => 'Claude-3',
                    'total_calls' => 567342,
                    'total_cost' => 41823.70,
                    'avg_cost_per_call' => 0.0737,
                    'success_rate' => 97.1,
                    'tenants_using' => 623
                ],
                [
                    'model' => 'GPT-3.5',
                    'total_calls' => 2134567,
                    'total_cost' => 83891.20,
                    'avg_cost_per_call' => 0.0393,
                    'success_rate' => 95.8,
                    'tenants_using' => 1134
                ]
            ],
            
            // Geographic distribution
            'geographic_data' => [
                [
                    'region' => 'North America',
                    'tenants' => 743,
                    'percentage' => 59.6,
                    'revenue' => 169735,
                    'avg_response_time' => 87
                ],
                [
                    'region' => 'Europe',
                    'tenants' => 321,
                    'percentage' => 25.7,
                    'revenue' => 78234,
                    'avg_response_time' => 124
                ],
                [
                    'region' => 'Asia Pacific',
                    'tenants' => 134,
                    'percentage' => 10.7,
                    'revenue' => 28947,
                    'avg_response_time' => 156
                ],
                [
                    'region' => 'Others',
                    'tenants' => 49,
                    'percentage' => 4.0,
                    'revenue' => 7804,
                    'avg_response_time' => 198
                ]
            ],
            
            // Feature adoption
            'feature_adoption' => [
                [
                    'feature' => 'AI Workflows',
                    'adoption_rate' => 89.4,
                    'active_tenants' => 1115,
                    'avg_usage' => 24.7
                ],
                [
                    'feature' => 'API Integration',
                    'adoption_rate' => 76.3,
                    'active_tenants' => 952,
                    'avg_usage' => 18.9
                ],
                [
                    'feature' => 'Team Collaboration',
                    'adoption_rate' => 67.8,
                    'active_tenants' => 846,
                    'avg_usage' => 12.3
                ],
                [
                    'feature' => 'Custom Models',
                    'adoption_rate' => 23.4,
                    'active_tenants' => 292,
                    'avg_usage' => 8.7
                ]
            ],
            
            // Support metrics
            'support_metrics' => [
                'total_tickets' => 142,
                'avg_response_time' => 2.4, // hours
                'resolution_time' => 18.7, // hours
                'satisfaction_score' => 4.6,
                'ticket_categories' => [
                    ['category' => 'Technical Issues', 'count' => 67, 'percentage' => 47.2],
                    ['category' => 'Billing Questions', 'count' => 34, 'percentage' => 23.9],
                    ['category' => 'Feature Requests', 'count' => 28, 'percentage' => 19.7],
                    ['category' => 'Account Management', 'count' => 13, 'percentage' => 9.2]
                ]
            ],
            
            // Predictions and insights
            'admin_insights' => [
                [
                    'type' => 'growth',
                    'title' => 'Revenue Projection',
                    'description' => 'Based on current growth rate, expect to reach $350K MRR by end of year.',
                    'confidence' => 85,
                    'impact' => 'High'
                ],
                [
                    'type' => 'infrastructure',
                    'title' => 'Scale Infrastructure',
                    'description' => 'CPU usage trending up. Consider adding capacity before reaching 80%.',
                    'confidence' => 92,
                    'impact' => 'Critical'
                ],
                [
                    'type' => 'customer',
                    'title' => 'Churn Risk Alert',
                    'description' => '23 Enterprise tenants showing reduced activity. Proactive outreach recommended.',
                    'confidence' => 78,
                    'impact' => 'High'
                ]
            ]
        ];
        
        return view('admin.analytics.index', $data);
    }
    
    public function tenants()
    {
        $data = [
            'tenant_analytics' => [
                [
                    'id' => 1,
                    'name' => 'TechCorp Solutions',
                    'domain' => 'techcorp.example.com',
                    'plan' => 'Enterprise',
                    'users' => 45,
                    'api_calls_month' => 147892,
                    'revenue_month' => 4980,
                    'health_score' => 95,
                    'last_activity' => '2 minutes ago',
                    'created_at' => '2024-03-15',
                    'status' => 'active',
                    'growth_rate' => 23.4
                ],
                [
                    'id' => 2,
                    'name' => 'StartupHub',
                    'domain' => 'startuphub.example.com',
                    'plan' => 'Premium',
                    'users' => 12,
                    'api_calls_month' => 89247,
                    'revenue_month' => 790,
                    'health_score' => 87,
                    'last_activity' => '15 minutes ago',
                    'created_at' => '2024-06-22',
                    'status' => 'active',
                    'growth_rate' => 45.7
                ],
                // Add more tenant data...
            ]
        ];
        
        return view('admin.analytics.tenants', $data);
    }
    
    public function revenue()
    {
        $data = [
            'revenue_data' => [
                'mrr' => 284720,
                'arr' => 3416640,
                'growth_rate' => 24.1,
                'churn_rate' => 2.8,
                'expansion_revenue' => 42380,
                'new_business_revenue' => 67890
            ]
        ];
        
        return view('admin.analytics.revenue', $data);
    }
    
    public function system()
    {
        $data = [
            'system_health' => [
                'uptime' => 99.97,
                'avg_response_time' => 124,
                'error_rate' => 0.052,
                'throughput' => 2847.6
            ]
        ];
        
        return view('admin.analytics.system', $data);
    }
}
