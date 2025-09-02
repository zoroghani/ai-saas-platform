@extends('layouts.app')

@section('title', 'Features - AI SaaS Platform')

@section('content')
<!-- Features Hero -->
<section class="pt-32 pb-20 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-blue-900 dark:to-purple-900 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] dark:bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-gray-900 dark:text-white mb-6">
            Powerful Features for 
            <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Modern Business</span>
        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-12 max-w-4xl mx-auto">
            Discover the comprehensive suite of AI-powered tools designed to transform your workflow, 
            automate complex processes, and drive unprecedented business growth.
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6">
            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                Start Free Trial
            </a>
            <a href="{{ route('pricing') }}" class="border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-blue-500 dark:hover:border-blue-400 hover:text-blue-600 dark:hover:text-blue-400 px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300">
                View Pricing
            </a>
        </div>
    </div>
</section>

<!-- Feature Categories -->
@foreach($features as $categoryIndex => $category)
<section class="py-20 {{ $categoryIndex % 2 == 0 ? 'bg-white dark:bg-gray-800' : 'bg-gray-50 dark:bg-gray-900' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">{{ $category['category'] }}</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($category['items'] as $item)
            <div class="group relative bg-white dark:bg-gray-800 {{ $categoryIndex % 2 != 0 ? 'dark:bg-gray-800' : 'dark:bg-gray-900' }} p-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 dark:border-gray-700 hover:border-blue-200 dark:hover:border-blue-800">
                <!-- Icon -->
                <div class="w-14 h-14 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}" />
                    </svg>
                </div>

                <!-- Content -->
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                    {{ $item['title'] }}
                </h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    {{ $item['description'] }}
                </p>

                <!-- Hover Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-blue-500 to-purple-600 opacity-0 group-hover:opacity-5 rounded-2xl transition-opacity duration-300"></div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endforeach

<!-- Integration Section -->
<section class="py-20 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 relative overflow-hidden">
    <div class="absolute inset-0 bg-black/10"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                Seamlessly Integrate with Your Stack
            </h2>
            <p class="text-xl text-blue-100 mb-12 max-w-3xl mx-auto">
                Connect with your favorite tools and services. Our platform works with the tools you already love.
            </p>
        </div>

        <!-- Integration Logos -->
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center opacity-80">
            @foreach(['Slack', 'Zapier', 'Salesforce', 'HubSpot', 'Stripe', 'Google', 'Microsoft', 'Zoom', 'Trello', 'Asana', 'Shopify', 'WordPress'] as $integration)
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-6 flex items-center justify-center hover:bg-white/20 transition-all duration-300 group">
                <span class="text-white font-semibold group-hover:scale-110 transition-transform">{{ $integration }}</span>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="#" class="inline-flex items-center bg-white hover:bg-gray-100 text-blue-600 px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
                View All Integrations
            </a>
        </div>
    </div>
</section>

<!-- Feature Comparison -->
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">
                Why Choose 
                <span class="bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">Our Platform?</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                See how we compare to traditional automation tools and other AI platforms
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full bg-gray-50 dark:bg-gray-900 rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-800">
                        <th class="text-left p-6 text-gray-900 dark:text-white font-semibold">Features</th>
                        <th class="text-center p-6 text-blue-600 dark:text-blue-400 font-semibold">
                            Our Platform
                            <div class="text-xs text-gray-500 dark:text-gray-400 font-normal mt-1">AI-Powered</div>
                        </th>
                        <th class="text-center p-6 text-gray-600 dark:text-gray-300 font-semibold">
                            Traditional Tools
                            <div class="text-xs text-gray-500 dark:text-gray-400 font-normal mt-1">Legacy Systems</div>
                        </th>
                        <th class="text-center p-6 text-gray-600 dark:text-gray-300 font-semibold">
                            Competitors
                            <div class="text-xs text-gray-500 dark:text-gray-400 font-normal mt-1">Other AI Tools</div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">Setup Time</td>
                        <td class="text-center p-6">
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-green-600 dark:text-green-400 font-semibold">5 minutes</span>
                            </div>
                        </td>
                        <td class="text-center p-6 text-gray-600 dark:text-gray-400">Weeks to months</td>
                        <td class="text-center p-6 text-gray-600 dark:text-gray-400">Days to weeks</td>
                    </tr>
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">Learning Curve</td>
                        <td class="text-center p-6">
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-green-600 dark:text-green-400 font-semibold">Minimal</span>
                            </div>
                        </td>
                        <td class="text-center p-6 text-gray-600 dark:text-gray-400">Steep</td>
                        <td class="text-center p-6 text-gray-600 dark:text-gray-400">Moderate</td>
                    </tr>
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">AI Capabilities</td>
                        <td class="text-center p-6">
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-green-600 dark:text-green-400 font-semibold">Advanced</span>
                            </div>
                        </td>
                        <td class="text-center p-6">
                            <svg class="w-6 h-6 text-red-500 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </td>
                        <td class="text-center p-6 text-yellow-600 dark:text-yellow-400">Limited</td>
                    </tr>
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">Multi-tenant Support</td>
                        <td class="text-center p-6">
                            <div class="flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-green-600 dark:text-green-400 font-semibold">Native</span>
                            </div>
                        </td>
                        <td class="text-center p-6">
                            <svg class="w-6 h-6 text-red-500 mx-auto" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                        </td>
                        <td class="text-center p-6 text-yellow-600 dark:text-yellow-400">Add-on</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">
            Ready to Experience the Future?
        </h2>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-10">
            Join thousands of businesses already transforming their operations with AI automation.
        </p>
        
        <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-6">
            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                Start Free Trial
            </a>
            <a href="{{ route('contact') }}" class="border-2 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:border-blue-500 dark:hover:border-blue-400 hover:text-blue-600 dark:hover:text-blue-400 px-8 py-4 rounded-xl font-semibold text-lg transition-all duration-300">
                Schedule Demo
            </a>
        </div>
        
        <p class="text-gray-500 dark:text-gray-400 text-sm mt-6">
            No credit card required • 14-day free trial • Cancel anytime
        </p>
    </div>
</section>
@endsection
