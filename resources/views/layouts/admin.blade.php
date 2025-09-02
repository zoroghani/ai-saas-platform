<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard - AI SaaS Platform')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <script>
        // Theme handling
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>
</head>
<body class="h-full bg-gray-50 dark:bg-gray-900 font-inter">
    <div class="h-full flex">
        <!-- Admin Sidebar -->
        <div class="hidden lg:flex lg:w-80 lg:flex-col">
            <div class="flex flex-col flex-grow bg-white dark:bg-gray-800 pt-5 pb-4 overflow-y-auto border-r border-gray-200 dark:border-gray-700">
                <!-- Logo -->
                <div class="flex items-center flex-shrink-0 px-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-brain text-white text-sm"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-900 dark:text-white">AI SaaS</h1>
                            <p class="text-xs text-red-600 dark:text-red-400 font-semibold">ADMIN</p>
                        </div>
                    </div>
                </div>

                <!-- Admin Profile -->
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-orange-600 rounded-full flex items-center justify-center">
                            <span class="text-white font-semibold">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">System Administrator</p>
                        </div>
                    </div>
                    
                    <!-- Platform Stats -->
                    <div class="mt-4 grid grid-cols-2 gap-4">
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <div class="text-xs text-gray-600 dark:text-gray-400">Total Tenants</div>
                            <div class="text-lg font-bold text-gray-900 dark:text-white">847</div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            <div class="text-xs text-gray-600 dark:text-gray-400">MRR</div>
                            <div class="text-lg font-bold text-gray-900 dark:text-white">$284K</div>
                        </div>
                    </div>
                </div>

                <!-- Admin Navigation -->
                <nav class="flex-1 px-4 py-6 space-y-2">
                    <!-- Main Navigation -->
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-chart-pie mr-3 text-sm {{ request()->routeIs('admin.dashboard') ? 'text-red-500' : 'text-gray-400' }}"></i>
                            Dashboard
                        </a>

                        <a href="{{ route('admin.analytics.index') }}" class="{{ request()->routeIs('admin.analytics*') ? 'bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-chart-bar mr-3 text-sm {{ request()->routeIs('admin.analytics*') ? 'text-red-500' : 'text-gray-400' }}"></i>
                            Analytics
                            <span class="ml-auto bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-xs px-2 py-1 rounded-full">BI</span>
                        </a>

                        <a href="{{ route('admin.tenants') }}" class="{{ request()->routeIs('admin.tenants*') ? 'bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-building mr-3 text-sm {{ request()->routeIs('admin.tenants*') ? 'text-red-500' : 'text-gray-400' }}"></i>
                            Tenants
                            <span class="ml-auto bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full">847</span>
                        </a>

                        <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-users mr-3 text-sm {{ request()->routeIs('admin.users*') ? 'text-red-500' : 'text-gray-400' }}"></i>
                            Users
                        </a>

                        <a href="{{ route('admin.features') }}" class="{{ request()->routeIs('admin.features*') ? 'bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-cogs mr-3 text-sm {{ request()->routeIs('admin.features*') ? 'text-red-500' : 'text-gray-400' }}"></i>
                            Features
                        </a>

                        <a href="{{ route('admin.support') }}" class="{{ request()->routeIs('admin.support*') ? 'bg-red-50 dark:bg-red-900 text-red-700 dark:text-red-300' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700' }} group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-life-ring mr-3 text-sm {{ request()->routeIs('admin.support*') ? 'text-red-500' : 'text-gray-400' }}"></i>
                            Support
                            <span class="ml-auto bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200 text-xs px-2 py-1 rounded-full">23</span>
                        </a>
                    </div>

                    <!-- Separator -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-6">
                        <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">System</p>
                    </div>

                    <!-- System Section -->
                    <div class="space-y-1">
                        <a href="#" class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-server mr-3 text-sm text-gray-400"></i>
                            System Health
                            <div class="ml-auto w-2 h-2 bg-green-500 rounded-full"></div>
                        </a>

                        <a href="#" class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-shield-alt mr-3 text-sm text-gray-400"></i>
                            Security
                        </a>

                        <a href="#" class="text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors">
                            <i class="fas fa-tools mr-3 text-sm text-gray-400"></i>
                            Settings
                        </a>
                    </div>
                </nav>

                <!-- Theme Toggle & Logout -->
                <div class="flex-shrink-0 px-4 pb-4 space-y-2">
                    <button id="theme-toggle" class="w-full flex items-center justify-center px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-moon mr-2 text-sm dark:hidden"></i>
                        <i class="fas fa-sun mr-2 text-sm hidden dark:inline"></i>
                        <span class="dark:hidden">Dark Mode</span>
                        <span class="hidden dark:inline">Light Mode</span>
                    </button>
                    
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center px-3 py-2 text-sm font-medium text-red-700 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900 rounded-lg transition-colors">
                            <i class="fas fa-sign-out-alt mr-2 text-sm"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div x-show="sidebarOpen" x-cloak class="fixed inset-0 flex z-40 lg:hidden" x-data="{ sidebarOpen: false }">
            <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-600 bg-opacity-75"></div>
            
            <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform" x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in-out duration-300 transform" x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full" class="relative flex-1 flex flex-col max-w-xs w-full bg-white dark:bg-gray-800">
                <!-- Mobile sidebar content would go here -->
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <div class="relative z-10 flex-shrink-0 flex h-16 bg-white dark:bg-gray-800 shadow border-b border-gray-200 dark:border-gray-700">
                <!-- Mobile menu button -->
                <button x-on:click="sidebarOpen = true" class="px-4 border-r border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500 lg:hidden">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Page Title & Breadcrumbs -->
                <div class="flex-1 px-4 flex justify-between items-center">
                    <div class="flex-1 flex">
                        <div class="w-full flex items-center">
                            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">@yield('page-title', 'Admin Dashboard')</h1>
                        </div>
                    </div>
                    
                    <!-- Top Right Actions -->
                    <div class="ml-4 flex items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative">
                            <button class="bg-white dark:bg-gray-800 p-1 rounded-full text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-bell"></i>
                                <span class="absolute -top-1 -right-1 block h-2 w-2 bg-red-400 rounded-full"></span>
                            </button>
                        </div>

                        <!-- Quick Actions -->
                        <div class="relative">
                            <button class="bg-white dark:bg-gray-800 p-1 rounded-full text-gray-400 hover:text-gray-500 dark:hover:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <main class="flex-1 relative overflow-y-auto focus:outline-none">
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')

    <script>
        // Theme toggle functionality
        document.addEventListener('DOMContentLoaded', function() {
            const themeToggle = document.getElementById('theme-toggle');
            
            themeToggle?.addEventListener('click', function() {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            });
        });
    </script>
</body>
</html>
