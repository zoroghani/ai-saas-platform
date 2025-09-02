@extends('layouts.admin')

@section('title', 'Platform Analytics - AI SaaS Admin')
@section('page-title', 'Platform Analytics & Business Intelligence')

@section('content')
<div class="p-6 space-y-6">
    <!-- Admin Analytics Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Platform Analytics</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-1">Comprehensive business intelligence and platform metrics</p>
        </div>
        
        <div class="flex items-center space-x-3 mt-4 lg:mt-0">
            <select class="border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500">
                <option>Last 30 days</option>
                <option>Last 7 days</option>
                <option>Last 90 days</option>
                <option>This quarter</option>
                <option>This year</option>
            </select>
            
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-file-export mr-2"></i>
                Export Analytics
            </button>
            
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                <i class="fas fa-chart-pie mr-2"></i>
                Executive Report
            </button>
        </div>
    </div>

    <!-- Platform Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6">
        @foreach($platform_metrics as $metric)
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-{{ $metric['color'] }}-100 dark:bg-{{ $metric['color'] }}-900 rounded-xl flex items-center justify-center">
                    <i class="fas {{ $metric['icon'] }} text-{{ $metric['color'] }}-600 dark:text-{{ $metric['color'] }}-400 text-lg"></i>
                </div>
                <div class="flex items-center text-sm {{ $metric['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : ($metric['trend'] === 'down' ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400') }}">
                    @if($metric['trend'] !== 'stable')
                        <i class="fas fa-arrow-{{ $metric['trend'] }} mr-1"></i>
                    @endif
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

    <!-- Revenue Analytics & Top Tenants -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Revenue Analytics -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Revenue Analytics</h3>
                <div class="text-right">
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">${{ number_format($revenue_analytics['mrr']) }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">MRR</p>
                </div>
            </div>
            
            <!-- Revenue Chart -->
            <div class="h-64 mb-6">
                <canvas id="revenueChart"></canvas>
            </div>
            
            <!-- Plan Distribution -->
            <div class="space-y-4">
                <h4 class="font-semibold text-gray-900 dark:text-white">Plan Distribution</h4>
                @foreach($revenue_analytics['plan_distribution'] as $plan)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-4 h-4 rounded-full bg-{{ $plan['color'] }}-500"></div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $plan['name'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $plan['customers'] }} customers</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">${{ number_format($plan['revenue']) }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $plan['percentage'] }}%</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Top Performing Tenants -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Top Performing Tenants</h3>
                <a href="{{ route('admin.tenants') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                    View All Tenants →
                </a>
            </div>

            <div class="space-y-4">
                @foreach($top_tenants as $tenant)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-gradient-to-r from-{{ $tenant['color'] }}-500 to-{{ $tenant['color'] }}-600 rounded-xl flex items-center justify-center">
                            <span class="text-white font-semibold text-sm">{{ $tenant['avatar'] }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $tenant['name'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $tenant['plan'] }} • {{ $tenant['users'] }} users</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">${{ number_format($tenant['revenue']) }}/mo</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ number_format($tenant['api_calls']) }} calls</p>
                        <div class="flex items-center justify-end mt-1">
                            <div class="w-2 h-2 rounded-full mr-2 {{ $tenant['health'] === 'excellent' ? 'bg-green-500' : ($tenant['health'] === 'good' ? 'bg-blue-500' : 'bg-yellow-500') }}"></div>
                            <span class="text-xs text-gray-600 dark:text-gray-400 capitalize">{{ $tenant['health'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Platform Usage & System Performance -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Platform Usage Trends -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Platform Usage Trends</h3>
                <div class="flex space-x-2">
                    <button class="px-3 py-1 text-sm bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-400 rounded-lg">API Calls</button>
                    <button class="px-3 py-1 text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">New Signups</button>
                </div>
            </div>
            <div class="h-64">
                <canvas id="platformUsageChart"></canvas>
            </div>
            
            <!-- Usage Stats -->
            <div class="grid grid-cols-3 gap-4 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ number_format($usage_trends['total_api_calls']) }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total API Calls</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $usage_trends['new_signups'] }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">New Signups</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $usage_trends['churn_rate'] }}%</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Churn Rate</p>
                </div>
            </div>
        </div>

        <!-- System Performance -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">System Performance</h3>
                <div class="flex items-center space-x-2">
                    <div class="w-3 h-3 rounded-full {{ $system_performance['overall_health'] === 'healthy' ? 'bg-green-500' : ($system_performance['overall_health'] === 'warning' ? 'bg-yellow-500' : 'bg-red-500') }}"></div>
                    <span class="text-sm font-medium text-gray-900 dark:text-white capitalize">{{ $system_performance['overall_health'] }}</span>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="space-y-6">
                <!-- Response Times -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Average Response Time</span>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $system_performance['avg_response_time'] }}ms</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 85%"></div>
                    </div>
                </div>

                <!-- Error Rate -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Error Rate</span>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $system_performance['error_rate'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: 95%"></div>
                    </div>
                </div>

                <!-- Uptime -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Uptime</span>
                        <span class="text-sm text-gray-600 dark:text-gray-400">{{ $system_performance['uptime'] }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 99.5%"></div>
                    </div>
                </div>

                <!-- Infrastructure Health -->
                <div class="grid grid-cols-3 gap-4 pt-4">
                    @foreach($system_performance['infrastructure'] as $key => $value)
                    <div class="text-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $value }}%</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400 capitalize">{{ str_replace('_', ' ', $key) }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- AI Model Usage & Geographic Distribution -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Platform AI Model Usage -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">AI Model Usage</h3>
                <div class="text-right">
                    <p class="text-xl font-bold text-gray-900 dark:text-white">${{ number_format($platform_ai_usage['total_cost']) }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Monthly AI Costs</p>
                </div>
            </div>

            <div class="h-48 mb-6">
                <canvas id="aiUsageChart"></canvas>
            </div>

            <div class="space-y-3">
                @foreach($platform_ai_usage['models'] as $model)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-4 h-4 rounded-full bg-{{ $model['color'] }}-500"></div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $model['name'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ number_format($model['calls']) }} calls</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-gray-900 dark:text-white">${{ number_format($model['cost']) }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $model['percentage'] }}%</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Geographic Distribution -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Global Distribution</h3>
                <button class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    View Heat Map →
                </button>
            </div>

            <div class="space-y-4">
                @foreach($geographic_data as $region)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $region['region'] }}</p>
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ $region['percentage'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2 mb-2">
                            <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full" style="width: {{ $region['percentage'] }}%"></div>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                            <span>{{ $region['tenants'] }} tenants</span>
                            <span>{{ number_format($region['api_calls']) }} calls</span>
                            <span>${{ number_format($region['revenue']) }}/mo</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Feature Adoption & Support Metrics -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Feature Adoption -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Feature Adoption</h3>
                <a href="{{ route('admin.features') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    Manage Features →
                </a>
            </div>

            <div class="space-y-6">
                @foreach($feature_adoption as $feature)
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-{{ $feature['color'] }}-100 dark:bg-{{ $feature['color'] }}-900 rounded-lg flex items-center justify-center">
                                <i class="fas {{ $feature['icon'] }} text-{{ $feature['color'] }}-600 dark:text-{{ $feature['color'] }}-400"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 dark:text-white">{{ $feature['name'] }}</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400">{{ $feature['active_users'] }} active users</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $feature['adoption_rate'] }}%</p>
                            <div class="flex items-center text-sm {{ $feature['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : ($feature['trend'] === 'down' ? 'text-red-600 dark:text-red-400' : 'text-gray-600 dark:text-gray-400') }}">
                                @if($feature['trend'] !== 'stable')
                                    <i class="fas fa-arrow-{{ $feature['trend'] }} mr-1"></i>
                                @endif
                                {{ $feature['growth'] }}
                            </div>
                        </div>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-gradient-to-r from-{{ $feature['color'] }}-400 to-{{ $feature['color'] }}-600 h-2 rounded-full" 
                             style="width: {{ $feature['adoption_rate'] }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Support Metrics -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Support Metrics</h3>
                <a href="{{ route('admin.support') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 text-sm font-medium">
                    Support Dashboard →
                </a>
            </div>

            <!-- Support Stats -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="text-center p-4 bg-blue-50 dark:bg-blue-900 rounded-lg">
                    <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $support_metrics['total_tickets'] }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Total Tickets</p>
                </div>
                <div class="text-center p-4 bg-green-50 dark:bg-green-900 rounded-lg">
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $support_metrics['avg_resolution_time'] }}h</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Avg Resolution</p>
                </div>
            </div>

            <!-- Ticket Categories -->
            <div class="space-y-4">
                @foreach($support_metrics['ticket_categories'] as $category)
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-2">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $category['category'] }}</p>
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ $category['count'] }} tickets</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $category['percentage'] }}%"></div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Support Satisfaction -->
            <div class="mt-6 p-4 bg-gradient-to-r from-yellow-50 to-orange-50 dark:from-yellow-900 dark:to-orange-900 rounded-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-900 dark:text-white">Customer Satisfaction</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Based on post-resolution surveys</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $support_metrics['satisfaction_score'] }}%</p>
                        <div class="flex text-orange-400">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star{{ $i <= 4 ? '' : '-half-alt' }}"></i>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Insights Panel -->
    <div class="bg-gradient-to-r from-purple-50 to-blue-50 dark:from-purple-900 dark:to-blue-900 rounded-xl p-6 border border-purple-200 dark:border-purple-800">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-brain text-white text-lg"></i>
                </div>
                <div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white">Strategic Insights</h3>
                    <p class="text-sm text-purple-600 dark:text-purple-400">AI-powered business intelligence recommendations</p>
                </div>
            </div>
            <button class="bg-white dark:bg-gray-800 text-purple-600 dark:text-purple-400 px-4 py-2 rounded-lg font-medium hover:bg-purple-50 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-magic mr-2"></i>
                Generate Strategic Report
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($admin_insights as $insight)
            <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm">
                <div class="flex items-start space-x-3">
                    <div class="w-10 h-10 bg-{{ $insight['type'] === 'growth' ? 'green' : ($insight['type'] === 'revenue' ? 'blue' : 'orange') }}-100 dark:bg-{{ $insight['type'] === 'growth' ? 'green' : ($insight['type'] === 'revenue' ? 'blue' : 'orange') }}-900 rounded-lg flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $insight['type'] === 'growth' ? 'chart-line' : ($insight['type'] === 'revenue' ? 'dollar-sign' : 'cog') }} text-{{ $insight['type'] === 'growth' ? 'green' : ($insight['type'] === 'revenue' ? 'blue' : 'orange') }}-600 dark:text-{{ $insight['type'] === 'growth' ? 'green' : ($insight['type'] === 'revenue' ? 'blue' : 'orange') }}-400"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">{{ $insight['title'] }}</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">{{ $insight['description'] }}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs px-3 py-1 bg-{{ $insight['priority'] === 'High' ? 'red' : ($insight['priority'] === 'Medium' ? 'yellow' : 'green') }}-100 dark:bg-{{ $insight['priority'] === 'High' ? 'red' : ($insight['priority'] === 'Medium' ? 'yellow' : 'green') }}-900 text-{{ $insight['priority'] === 'High' ? 'red' : ($insight['priority'] === 'Medium' ? 'yellow' : 'green') }}-800 dark:text-{{ $insight['priority'] === 'High' ? 'red' : ($insight['priority'] === 'Medium' ? 'yellow' : 'green') }}-200 rounded-full">
                                {{ $insight['priority'] }} Priority
                            </span>
                            @if(isset($insight['potential']))
                                <span class="text-sm font-medium text-green-600 dark:text-green-400">{{ $insight['potential'] }}</span>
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
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($revenue_analytics['monthly_labels']) !!},
        datasets: [{
            label: 'Revenue',
            data: {!! json_encode($revenue_analytics['monthly_revenue']) !!},
            borderColor: 'rgb(34, 197, 94)',
            backgroundColor: 'rgba(34, 197, 94, 0.1)',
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
                ticks: { 
                    color: 'rgba(156, 163, 175, 0.7)',
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            },
            x: {
                grid: { color: 'rgba(156, 163, 175, 0.1)' },
                ticks: { color: 'rgba(156, 163, 175, 0.7)' }
            }
        }
    }
});

// Platform Usage Chart
const platformUsageCtx = document.getElementById('platformUsageChart').getContext('2d');
const platformUsageChart = new Chart(platformUsageCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($usage_trends['labels']) !!},
        datasets: [{
            label: 'API Calls',
            data: {!! json_encode($usage_trends['api_calls_data']) !!},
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

// AI Usage Chart
const aiUsageCtx = document.getElementById('aiUsageChart').getContext('2d');
const aiUsageChart = new Chart(aiUsageCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(collect($platform_ai_usage['models'])->pluck('name')->toArray()) !!},
        datasets: [{
            label: 'Cost',
            data: {!! json_encode(collect($platform_ai_usage['models'])->pluck('cost')->toArray()) !!},
            backgroundColor: [
                'rgba(59, 130, 246, 0.8)',
                'rgba(139, 92, 246, 0.8)',
                'rgba(16, 185, 129, 0.8)'
            ],
            borderColor: [
                'rgb(59, 130, 246)',
                'rgb(139, 92, 246)',
                'rgb(16, 185, 129)'
            ],
            borderWidth: 1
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
                ticks: { 
                    color: 'rgba(156, 163, 175, 0.7)',
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            },
            x: {
                grid: { color: 'rgba(156, 163, 175, 0.1)' },
                ticks: { color: 'rgba(156, 163, 175, 0.7)' }
            }
        }
    }
});

// Update chart colors for dark mode
function updateAdminAnalyticsChartColors() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(75, 85, 99, 0.3)' : 'rgba(156, 163, 175, 0.1)';
    const tickColor = isDark ? 'rgba(156, 163, 175, 0.8)' : 'rgba(156, 163, 175, 0.7)';
    
    // Update all charts
    [revenueChart, platformUsageChart, aiUsageChart].forEach(chart => {
        chart.options.scales.y.grid.color = gridColor;
        chart.options.scales.y.ticks.color = tickColor;
        chart.options.scales.x.grid.color = gridColor;
        chart.options.scales.x.ticks.color = tickColor;
        chart.update();
    });
}

// Listen for theme changes
const adminAnalyticsObserver = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            updateAdminAnalyticsChartColors();
        }
    });
});

adminAnalyticsObserver.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
});
</script>
@endpush
