@extends('layouts.dashboard')

@section('title', 'Dashboard - AI SaaS Platform')
@section('page-title', 'Dashboard')

@section('content')
<div class="p-6 space-y-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-blue-500 via-purple-600 to-indigo-600 rounded-2xl p-8 text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="relative z-10">
            <h1 class="text-3xl font-bold mb-2">Welcome back, {{ auth()->user()->name ?? 'User' }}! 👋</h1>
            <p class="text-blue-100 mb-6">Here's what's happening with your AI automation today.</p>
            
            <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="{{ route('dashboard.workflows') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i>
                    Create Workflow
                </a>
                <a href="{{ route('dashboard.ai-models') }}" class="border-2 border-white/30 hover:border-white/50 hover:bg-white/10 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 inline-flex items-center">
                    <i class="fas fa-robot mr-2"></i>
                    Explore AI Models
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($stats as $stat)
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm hover:shadow-md transition-shadow border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">{{ $stat['label'] }}</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $stat['value'] }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-sm {{ $stat['trend'] === 'up' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                            <i class="fas fa-arrow-{{ $stat['trend'] }} mr-1"></i>
                            {{ $stat['change'] }}
                        </span>
                        <span class="text-sm text-gray-500 dark:text-gray-400 ml-2">vs last week</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-{{ $stat['color'] }}-100 dark:bg-{{ $stat['color'] }}-900 rounded-xl flex items-center justify-center">
                    <i class="fas fa-{{ $stat['icon'] }} text-{{ $stat['color'] }}-600 dark:text-{{ $stat['color'] }}-400 text-xl"></i>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Usage Chart -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">API Usage</h3>
                <div class="flex items-center space-x-2">
                    <select class="text-sm border border-gray-300 dark:border-gray-600 rounded-lg px-3 py-1 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option>Last 7 days</option>
                        <option>Last 30 days</option>
                        <option>Last 90 days</option>
                    </select>
                </div>
            </div>
            <div class="h-64">
                <canvas id="usageChart"></canvas>
            </div>
        </div>

        <!-- Workflows Status -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Workflow Status</h3>
                <a href="{{ route('dashboard.workflows') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                    View all
                </a>
            </div>
            
            <div class="space-y-4">
                @foreach($workflows as $workflow)
                <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 rounded-full bg-{{ $workflow['status'] === 'active' ? 'green' : ($workflow['status'] === 'paused' ? 'yellow' : 'red') }}-500"></div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $workflow['name'] }}</p>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $workflow['runs'] }} runs today</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $workflow['success_rate'] }}% success</p>
                        <p class="text-xs text-gray-600 dark:text-gray-400">{{ $workflow['last_run'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Activity -->
        <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                <a href="{{ route('dashboard.analytics') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                    View all
                </a>
            </div>
            
            <div class="space-y-4">
                @foreach($activities as $activity)
                <div class="flex items-start space-x-4">
                    <div class="w-8 h-8 bg-{{ $activity['type'] === 'success' ? 'green' : ($activity['type'] === 'warning' ? 'yellow' : 'blue') }}-100 dark:bg-{{ $activity['type'] === 'success' ? 'green' : ($activity['type'] === 'warning' ? 'yellow' : 'blue') }}-900 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['type'] === 'success' ? 'green' : ($activity['type'] === 'warning' ? 'yellow' : 'blue') }}-600 dark:text-{{ $activity['type'] === 'success' ? 'green' : ($activity['type'] === 'warning' ? 'yellow' : 'blue') }}-400 text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-gray-900 dark:text-white font-medium">{{ $activity['title'] }}</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $activity['description'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $activity['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6">Quick Actions</h3>
            
            <div class="space-y-3">
                <a href="{{ route('dashboard.workflows') }}" class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-lg hover:from-blue-100 hover:to-blue-200 dark:hover:from-blue-800 dark:hover:to-blue-700 transition-all group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-plus text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-blue-900 dark:text-blue-100">New Workflow</p>
                            <p class="text-sm text-blue-600 dark:text-blue-300">Create automation</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-blue-600 dark:text-blue-400 group-hover:translate-x-1 transition-transform"></i>
                </a>

                <a href="{{ route('dashboard.ai-models') }}" class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-lg hover:from-purple-100 hover:to-purple-200 dark:hover:from-purple-800 dark:hover:to-purple-700 transition-all group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-robot text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-purple-900 dark:text-purple-100">AI Models</p>
                            <p class="text-sm text-purple-600 dark:text-purple-300">Browse models</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-purple-600 dark:text-purple-400 group-hover:translate-x-1 transition-transform"></i>
                </a>

                <a href="{{ route('dashboard.integrations') }}" class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 rounded-lg hover:from-green-100 hover:to-green-200 dark:hover:from-green-800 dark:hover:to-green-700 transition-all group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-plug text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-green-900 dark:text-green-100">Integrations</p>
                            <p class="text-sm text-green-600 dark:text-green-300">Connect apps</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-green-600 dark:text-green-400 group-hover:translate-x-1 transition-transform"></i>
                </a>

                <a href="{{ route('dashboard.team') }}" class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-orange-100 dark:from-orange-900 dark:to-orange-800 rounded-lg hover:from-orange-100 hover:to-orange-200 dark:hover:from-orange-800 dark:hover:to-orange-700 transition-all group">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-orange-900 dark:text-orange-100">Invite Team</p>
                            <p class="text-sm text-orange-600 dark:text-orange-300">Add members</p>
                        </div>
                    </div>
                    <i class="fas fa-chevron-right text-orange-600 dark:text-orange-400 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <!-- Usage Progress -->
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Monthly Usage</span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">2,847 / 5,000</span>
                </div>
                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full" style="width: 57%"></div>
                </div>
                <p class="text-xs text-gray-600 dark:text-gray-400 mt-2">43% remaining this month</p>
            </div>
        </div>
    </div>

    <!-- AI Insights Panel -->
    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-brain text-white text-sm"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">AI Insights</h3>
            </div>
            <button class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300">
                Generate Report
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-4 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900 dark:to-blue-800 rounded-xl">
                <div class="text-2xl font-bold text-blue-600 dark:text-blue-400 mb-2">92%</div>
                <div class="text-sm text-blue-700 dark:text-blue-300 font-medium mb-1">Automation Success</div>
                <div class="text-xs text-blue-600 dark:text-blue-400">+5% from last month</div>
            </div>
            
            <div class="text-center p-4 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900 dark:to-green-800 rounded-xl">
                <div class="text-2xl font-bold text-green-600 dark:text-green-400 mb-2">247h</div>
                <div class="text-sm text-green-700 dark:text-green-300 font-medium mb-1">Time Saved</div>
                <div class="text-xs text-green-600 dark:text-green-400">This month</div>
            </div>
            
            <div class="text-center p-4 bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900 dark:to-purple-800 rounded-xl">
                <div class="text-2xl font-bold text-purple-600 dark:text-purple-400 mb-2">$12.5k</div>
                <div class="text-sm text-purple-700 dark:text-purple-300 font-medium mb-1">Cost Savings</div>
                <div class="text-xs text-purple-600 dark:text-purple-400">Estimated value</div>
            </div>
        </div>
        
        <div class="mt-6 p-4 bg-gradient-to-r from-amber-50 to-orange-50 dark:from-amber-900 dark:to-orange-900 rounded-lg border border-amber-200 dark:border-amber-700">
            <div class="flex items-start space-x-3">
                <div class="w-6 h-6 bg-amber-500 rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                    <i class="fas fa-lightbulb text-white text-xs"></i>
                </div>
                <div>
                    <h4 class="font-medium text-amber-800 dark:text-amber-200 mb-1">AI Recommendation</h4>
                    <p class="text-sm text-amber-700 dark:text-amber-300">
                        Your "Lead Scoring" workflow could benefit from the new GPT-4 model. 
                        This could improve accuracy by ~15% based on similar workflows.
                    </p>
                    <button class="mt-2 text-sm text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 font-medium">
                        Apply Recommendation →
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Usage Chart
const ctx = document.getElementById('usageChart').getContext('2d');
const usageChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
            label: 'API Calls',
            data: [420, 680, 550, 920, 840, 720, 680],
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
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(156, 163, 175, 0.1)'
                },
                ticks: {
                    color: 'rgba(156, 163, 175, 0.7)'
                }
            },
            x: {
                grid: {
                    color: 'rgba(156, 163, 175, 0.1)'
                },
                ticks: {
                    color: 'rgba(156, 163, 175, 0.7)'
                }
            }
        }
    }
});

// Update chart colors for dark mode
function updateChartColors() {
    const isDark = document.documentElement.classList.contains('dark');
    const gridColor = isDark ? 'rgba(75, 85, 99, 0.3)' : 'rgba(156, 163, 175, 0.1)';
    const tickColor = isDark ? 'rgba(156, 163, 175, 0.8)' : 'rgba(156, 163, 175, 0.7)';
    
    usageChart.options.scales.y.grid.color = gridColor;
    usageChart.options.scales.y.ticks.color = tickColor;
    usageChart.options.scales.x.grid.color = gridColor;
    usageChart.options.scales.x.ticks.color = tickColor;
    usageChart.update();
}

// Listen for theme changes
const observer = new MutationObserver(function(mutations) {
    mutations.forEach(function(mutation) {
        if (mutation.type === 'attributes' && mutation.attributeName === 'class') {
            updateChartColors();
        }
    });
});

observer.observe(document.documentElement, {
    attributes: true,
    attributeFilter: ['class']
});
</script>
@endpush
