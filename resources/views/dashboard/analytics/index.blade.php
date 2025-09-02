@extends('layouts.dashboard')

@section('title', 'Analytics - AI SaaS Platform')
@section('page-title', 'Analytics & Insights')

@section('content')
<div class="p-6 space-y-6">
    <!-- Analytics Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Analytics Dashboard</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Track your AI automation performance and insights</p>
        </div>
        
        <div class="flex items-center space-x-3 mt-4 sm:mt-0">
            <select class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                <option>Last 30 days</option>
                <option>Last 7 days</option>
                <option>Last 90 days</option>
                <option>Custom range</option>
            </select>
            
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-download mr-2"></i>
                Export Report
            </button>
        </div>
    </div>

    <!-- Overview Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6">
        @foreach($overview_metrics as $metric)
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-{{ $metric['color'] }}-100 dark:bg-{{ $metric['color'] }}-900 rounded-xl flex items-center justify-center">
                    <i class="fas {{ $metric['icon'] }} text-{{ $metric['color'] }}-600 dark:text-{{ $metric['color'] }}-400 text-lg"></i>
                </div>
                <div class="flex items-center text-sm {{ $metric['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                    <i class="fas fa-arrow-{{ $metric['trend'] }} mr-1"></i>
                    {{ $metric['change'] }}
                </div>
            </div>
            <div>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mb-1">{{ $metric['value'] }}</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $metric['title'] }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Usage Trends -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">API Usage Trends</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg">Daily</button>
                    <button class="px-3 py-1 text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">Hourly</button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="usageTrendsChart"></canvas>
            </div>
        </div>

        <!-- AI Model Usage -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">AI Model Distribution</h3>
                <a href="{{ route('dashboard.analytics.models') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    View Details →
                </a>
            </div>
            <div class="h-64">
                <canvas id="modelUsageChart"></canvas>
            </div>
            
            <!-- Model Usage Stats -->
            <div class="mt-6 space-y-3">
                @foreach($model_usage as $model)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-4 h-4 rounded-full bg-{{ $model['color'] }}-500"></div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $model['name'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ number_format($model['calls']) }} calls</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $model['usage'] }}%</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">${{ $model['cost'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Workflow Performance -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Workflow Performance</h3>
            <a href="{{ route('dashboard.analytics.workflows') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                View All Workflows →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left border-b border-gray-200 dark:border-gray-700">
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">Workflow</th>
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">API Calls</th>
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">Success Rate</th>
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">Avg Response</th>
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">Cost</th>
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                        <th class="pb-3 text-sm font-semibold text-gray-900 dark:text-white">Trend</th>
                    </tr>
                </thead>
                <tbody class="space-y-3">
                    @foreach($workflow_performance as $workflow)
                    <tr class="border-b border-gray-100 dark:border-gray-700">
                        <td class="py-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-3 h-3 rounded-full bg-{{ $workflow['status'] === 'active' ? 'green' : ($workflow['status'] === 'warning' ? 'yellow' : 'red') }}-500"></div>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $workflow['name'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 text-gray-600 dark:text-gray-400">{{ number_format($workflow['calls']) }}</td>
                        <td class="py-4">
                            <div class="flex items-center space-x-2">
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-green-500 h-2 rounded-full" style="width: {{ $workflow['success_rate'] }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $workflow['success_rate'] }}%</span>
                            </div>
                        </td>
                        <td class="py-4 text-gray-600 dark:text-gray-400">{{ $workflow['avg_response'] }}</td>
                        <td class="py-4 text-gray-600 dark:text-gray-400">${{ $workflow['cost'] }}</td>
                        <td class="py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                {{ $workflow['status'] === 'active' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 
                                   ($workflow['status'] === 'warning' ? 'bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200' : 
                                    'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200') }}">
                                {{ ucfirst($workflow['status']) }}
                            </span>
                        </td>
                        <td class="py-4">
                            <div class="flex items-center {{ $workflow['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                <i class="fas fa-arrow-{{ $workflow['trend'] }} mr-1 text-sm"></i>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Error Analysis & Geographic Data -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Error Analysis -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Error Analysis</h3>
                <div class="text-right">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $error_analysis['total_errors'] }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $error_analysis['error_rate'] }}% error rate</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach($error_analysis['top_errors'] as $error)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 dark:text-white">{{ $error['type'] }}</p>
                        <div class="flex items-center mt-2">
                            <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mr-3">
                                <div class="bg-red-500 h-2 rounded-full" style="width: {{ $error['percentage'] }}%"></div>
                            </div>
                            <span class="text-sm text-gray-600 dark:text-gray-400 min-w-0">{{ $error['percentage'] }}%</span>
                        </div>
                    </div>
                    <div class="ml-4 text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $error['count'] }}</p>
                        <div class="flex items-center text-sm {{ $error['trend'] === 'up' ? 'text-red-600 dark:text-red-400' : ($error['trend'] === 'down' ? 'text-green-600 dark:text-green-400' : 'text-gray-600 dark:text-gray-400') }}">
                            @if($error['trend'] !== 'stable')
                                <i class="fas fa-arrow-{{ $error['trend'] }} mr-1"></i>
                            @endif
                            {{ ucfirst($error['trend']) }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Geographic Distribution -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Geographic Distribution</h3>
                <button class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    View Map →
                </button>
            </div>

            <div class="space-y-4">
                @foreach($geographic_data as $region)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex-1">
                        <p class="font-medium text-gray-900 dark:text-white">{{ $region['region'] }}</p>
                        <div class="flex items-center mt-2">
                            <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mr-3">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $region['percentage'] }}%"></div>
                            </div>
                            <span class="text-sm text-gray-600 dark:text-gray-400 min-w-0">{{ $region['percentage'] }}%</span>
                        </div>
                    </div>
                    <div class="ml-4 text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ number_format($region['calls']) }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $region['avg_response'] }} avg</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Resource Utilization & Team Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Resource Utilization -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Resource Utilization</h3>
                <a href="{{ route('dashboard.analytics.costs') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    View Costs →
                </a>
            </div>

            <!-- Usage Gauges -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="text-center">
                    <div class="relative w-24 h-24 mx-auto mb-2">
                        <svg class="w-24 h-24 transform -rotate-90">
                            <circle cx="48" cy="48" r="40" stroke="currentColor" stroke-width="8" fill="transparent" class="text-gray-200 dark:text-gray-700"/>
                            <circle cx="48" cy="48" r="40" stroke="currentColor" stroke-width="8" fill="transparent" stroke-dasharray="{{ $resource_utilization['cpu_usage'] * 2.51 }} 251" class="text-blue-500"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $resource_utilization['cpu_usage'] }}%</span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">CPU Usage</p>
                </div>
                
                <div class="text-center">
                    <div class="relative w-24 h-24 mx-auto mb-2">
                        <svg class="w-24 h-24 transform -rotate-90">
                            <circle cx="48" cy="48" r="40" stroke="currentColor" stroke-width="8" fill="transparent" class="text-gray-200 dark:text-gray-700"/>
                            <circle cx="48" cy="48" r="40" stroke="currentColor" stroke-width="8" fill="transparent" stroke-dasharray="{{ $resource_utilization['memory_usage'] * 2.51 }} 251" class="text-purple-500"/>
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $resource_utilization['memory_usage'] }}%</span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Memory Usage</p>
                </div>
            </div>

            <!-- Monthly Limits -->
            <div class="space-y-4">
                @foreach($resource_utilization['monthly_limits'] as $key => $limit)
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ ucfirst(str_replace('_', ' ', $key)) }}</span>
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            @if($key === 'api_calls')
                                {{ number_format($limit['used']) }} / {{ number_format($limit['limit']) }}
                            @else
                                {{ $limit['used'] }}GB / {{ $limit['limit'] }}GB
                            @endif
                        </span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full" 
                             style="width: {{ ($limit['used'] / $limit['limit']) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Team Activity -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Team Activity</h3>
                <a href="{{ route('dashboard.team') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    Manage Team →
                </a>
            </div>

            <div class="space-y-4">
                @foreach($team_activity as $member)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">{{ $member['avatar'] }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $member['user'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $member['role'] }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">{{ number_format($member['api_calls']) }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $member['workflows_created'] }} workflows</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $member['last_activity'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- AI Insights Panel -->
    <div class="bg-gradient-to-r from-blue-50 to-purple-50 dark:from-blue-900 dark:to-purple-900 rounded-xl p-6 border border-blue-200 dark:border-blue-800">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-brain text-white"></i>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">AI-Powered Insights</h3>
                    <p class="text-sm text-blue-600 dark:text-blue-400">Recommendations based on your usage patterns</p>
                </div>
            </div>
            <button class="bg-white dark:bg-gray-800 text-blue-600 dark:text-blue-400 px-4 py-2 rounded-lg font-medium hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors">
                Generate Report
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($insights as $insight)
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 bg-{{ $insight['type'] === 'optimization' ? 'blue' : ($insight['type'] === 'cost' ? 'green' : 'orange') }}-100 dark:bg-{{ $insight['type'] === 'optimization' ? 'blue' : ($insight['type'] === 'cost' ? 'green' : 'orange') }}-900 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $insight['type'] === 'optimization' ? 'chart-line' : ($insight['type'] === 'cost' ? 'dollar-sign' : 'exclamation-triangle') }} text-{{ $insight['type'] === 'optimization' ? 'blue' : ($insight['type'] === 'cost' ? 'green' : 'orange') }}-600 dark:text-{{ $insight['type'] === 'optimization' ? 'blue' : ($insight['type'] === 'cost' ? 'green' : 'orange') }}-400"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{ $insight['title'] }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $insight['description'] }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs px-2 py-1 bg-{{ $insight['impact'] === 'High' ? 'red' : ($insight['impact'] === 'Medium' ? 'yellow' : 'green') }}-100 dark:bg-{{ $insight['impact'] === 'High' ? 'red' : ($insight['impact'] === 'Medium' ? 'yellow' : 'green') }}-900 text-{{ $insight['impact'] === 'High' ? 'red' : ($insight['impact'] === 'Medium' ? 'yellow' : 'green') }}-800 dark:text-{{ $insight['impact'] === 'High' ? 'red' : ($insight['impact'] === 'Medium' ? 'yellow' : 'green') }}-200 rounded-full">
                                {{ $insight['impact'] }} Impact
                            </span>
                            @if(isset($insight['savings']))
                                <span class="text-sm font-medium text-green-600 dark:text-green-400">{{ $insight['savings'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Usage Trends Chart
const usageTrendsCtx = document.getElementById('usageTrendsChart').getContext('2d');
const usageTrendsChart = new Chart(usageTrendsCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($usage_trends['daily']['labels']) !!},
        datasets: [{
            label: 'API Calls',
            data: {!! json_encode($usage_trends['daily']['datasets'][0]['data']) !!},
            borderColor: 'rgb(59, 130, 246)',
            backgroundColor: 'rgba(59, 130, 246, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(156, 163, 175, 0.1)' },
                ticks: { color: 'rgba(156, 163, 175, 0.7)' }
            },
            x: {
                grid: { color: 'rgba(156, 163, 175, 0.1)' },
                ticks: { color: 'rgba(156, 163, 175, 0.7)' }
            }
        }
    }
});

// Model Usage Chart
const modelUsageCtx = document.getElementById('modelUsageChart').getContext('2d');
const modelUsageChart = new Chart(modelUsageCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(collect($model_usage)->pluck('name')->toArray()) !!},
        datasets: [{
            data: {!! json_encode(collect($model_usage)->pluck('usage')->toArray()) !!},
            backgroundColor: [
                'rgb(59, 130, 246)',
                'rgb(139, 92, 246)',
                'rgb(16, 185, 129)',
                'rgb(245, 158, 11)'
            ],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        }
    }
});

// Update chart colors for dark mode
function updateAnalyticsChartColors() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(75, 85, 99, 0.3)' : 'rgba(156, 163, 175, 0.1)';
    const tickColor = isDark ? 'rgba(156, 163, 175, 0.8)' : 'rgba(156, 163, 175, 0.7)';
    
    usageTrendsChart.options.scales.y.grid.color = gridColor;
    usageTrendsChart.options.scales.y.ticks.color = tickColor;
    usageTrendsChart.options.scales.x.grid.color = gridColor;
    usageTrendsChart.options.scales.x.ticks.color = tickColor;
    usageTrendsChart.update();
}

// Listen for theme changes
const analyticsObserver = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            updateAnalyticsChartColors();
        }
    });
});

analyticsObserver.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
});
</script>
@endpush
