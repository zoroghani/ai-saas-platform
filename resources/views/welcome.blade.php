<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen">
    <div class="container mx-auto px-4 py-16">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Logo/Brand -->
            <div class="mb-8">
                <h1 class="text-6xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-rocket text-blue-600"></i>
                    {{ config('app.name') }}
                </h1>
                <p class="text-xl text-gray-600">Multi-Tenant SaaS Platform</p>
            </div>

            <!-- Welcome Message -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Welcome to Your Platform!</h2>
                <p class="text-lg text-gray-600 mb-6">
                    Your multi-tenant SaaS platform has been successfully installed and configured. 
                    You can now start managing tenants, users, and all the powerful features included.
                </p>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="text-center p-6 bg-blue-50 rounded-lg">
                        <i class="fas fa-users text-3xl text-blue-600 mb-3"></i>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Multi-Tenant</h3>
                        <p class="text-sm text-gray-600">Manage multiple organizations with complete isolation</p>
                    </div>
                    <div class="text-center p-6 bg-green-50 rounded-lg">
                        <i class="fas fa-robot text-3xl text-green-600 mb-3"></i>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">AI Agents</h3>
                        <p class="text-sm text-gray-600">Powerful AI capabilities for your tenants</p>
                    </div>
                    <div class="text-center p-6 bg-purple-50 rounded-lg">
                        <i class="fas fa-chart-bar text-3xl text-purple-600 mb-3"></i>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Analytics</h3>
                        <p class="text-sm text-gray-600">Comprehensive reporting and insights</p>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row gap-4 justify-center">
                    <a href="/admin" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        <i class="fas fa-cog mr-2"></i>Admin Dashboard
                    </a>
                    <a href="/login" class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        <i class="fas fa-sign-in-alt mr-2"></i>User Login
                    </a>
                    <a href="/register" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>Register Tenant
                    </a>
                </div>
            </div>

            <!-- Quick Start Guide -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Quick Start Guide</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-left">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">
                            <i class="fas fa-user-shield text-blue-600 mr-2"></i>
                            For System Administrators
                        </h4>
                        <ul class="space-y-2 text-gray-600">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Access the admin dashboard to manage tenants</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Monitor system performance and usage</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Configure global settings and features</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Review analytics and reports</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900 mb-3">
                            <i class="fas fa-building text-purple-600 mr-2"></i>
                            For Tenant Administrators
                        </h4>
                        <ul class="space-y-2 text-gray-600">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Log in to your tenant dashboard</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Manage your team members and roles</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Configure AI agents and workflows</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Access your tenant's analytics</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center text-gray-500">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Built with Laravel.</p>
            </div>
        </div>
    </div>
</body>
</html>
