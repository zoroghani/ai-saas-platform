@extends('layouts.app')

@section('title', 'Pricing Plans - AI SaaS Platform')

@section('content')
<!-- Pricing Hero Section -->
<section class="pt-32 pb-20 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-blue-900 dark:to-purple-900 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] dark:bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-gray-900 dark:text-white mb-6">
            Choose Your 
            <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Perfect Plan</span>
        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-12 max-w-3xl mx-auto">
            Scale your AI automation with flexible pricing that grows with your business. 
            Start free, upgrade anytime.
        </p>
        
        <!-- Billing Toggle -->
        <div x-data="{ annual: false }" class="flex items-center justify-center mb-12">
            <span class="text-gray-600 dark:text-gray-300 mr-3">Monthly</span>
            <button @click="annual = !annual" :class="{ 'bg-blue-600': annual, 'bg-gray-300 dark:bg-gray-600': !annual }" class="relative w-14 h-8 rounded-full transition-colors duration-300 focus:outline-none">
                <span :class="{ 'translate-x-6': annual, 'translate-x-1': !annual }" class="inline-block w-6 h-6 bg-white rounded-full shadow transform transition-transform duration-300"></span>
            </button>
            <span class="text-gray-600 dark:text-gray-300 ml-3">Annual</span>
            <span class="ml-2 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-xs px-2 py-1 rounded-full">Save 20%</span>
        </div>
    </div>
</section>

<!-- Pricing Plans -->
<section class="py-20 bg-white dark:bg-gray-800 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-4">
            @foreach($plans as $plan)
            <div class="relative {{ $plan['popular'] ? 'lg:scale-105 lg:-mt-4' : '' }}">
                <!-- Popular Badge -->
                @if($plan['popular'])
                <div class="absolute -top-4 left-1/2 transform -translate-x-1/2 z-10">
                    <div class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-6 py-2 rounded-full text-sm font-semibold shadow-lg">
                        Most Popular
                    </div>
                </div>
                @endif

                <div class="h-full bg-white dark:bg-gray-900 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border {{ $plan['popular'] ? 'border-purple-200 dark:border-purple-800 ring-2 ring-purple-500/20' : 'border-gray-200 dark:border-gray-700' }} overflow-hidden group">
                    <!-- Plan Header -->
                    <div class="p-8 text-center {{ $plan['popular'] ? 'bg-gradient-to-br from-purple-50 to-pink-50 dark:from-purple-900/20 dark:to-pink-900/20' : 'bg-gray-50 dark:bg-gray-800/50' }}">
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">{{ $plan['name'] }}</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">{{ $plan['description'] }}</p>
                        
                        <!-- Price -->
                        <div class="mb-6">
                            <span class="text-5xl font-bold text-gray-900 dark:text-white">${{ $plan['price'] }}</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ $plan['period'] }}</span>
                        </div>

                        <!-- CTA Button -->
                        <a href="{{ route('register') }}?plan={{ strtolower($plan['name']) }}" 
                           class="w-full inline-block {{ $plan['popular'] ? 'bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white glow-purple' : 'bg-gray-900 dark:bg-white text-white dark:text-gray-900 hover:bg-gray-800 dark:hover:bg-gray-100' }} px-6 py-3 rounded-xl font-semibold transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                            Get Started
                        </a>
                    </div>

                    <!-- Features List -->
                    <div class="p-8">
                        <ul class="space-y-4">
                            @foreach($plan['features'] as $feature)
                            <li class="flex items-center">
                                <svg class="w-5 h-5 text-green-500 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <!-- Usage Limits -->
                        <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
                            <h4 class="font-semibold text-gray-900 dark:text-white mb-4">Usage Limits</h4>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-500 dark:text-gray-400">AI Agents</span>
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $plan['limits']['agents'] }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-500 dark:text-gray-400">Monthly Tasks</span>
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $plan['limits']['tasks'] }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-500 dark:text-gray-400">Storage</span>
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $plan['limits']['storage'] }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-500 dark:text-gray-400">Team Members</span>
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ $plan['limits']['users'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Enterprise Contact -->
        <div class="mt-16 text-center">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Need a Custom Solution?</h3>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                Contact our sales team for enterprise pricing and custom integrations.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                </svg>
                Contact Sales
            </a>
        </div>
    </div>
</section>

<!-- Add-ons Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">
                Power Up with 
                <span class="bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">Add-ons</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Enhance your platform with additional features and services
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($addons as $addon)
            <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">{{ $addon['name'] }}</h3>
                <div class="mb-4">
                    <span class="text-2xl font-bold text-gray-900 dark:text-white">${{ $addon['price'] }}</span>
                    <span class="text-gray-600 dark:text-gray-400">{{ $addon['unit'] }}</span>
                </div>
                <p class="text-gray-600 dark:text-gray-300 text-sm mb-4">{{ $addon['description'] }}</p>
                <button class="w-full bg-gray-900 dark:bg-white text-white dark:text-gray-900 hover:bg-gray-800 dark:hover:bg-gray-100 px-4 py-2 rounded-lg font-medium transition-colors">
                    Add to Plan
                </button>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Comparison Table -->
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">
                Detailed 
                <span class="bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Comparison</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">
                Compare all features across our plans
            </p>
        </div>

        <!-- Mobile Comparison (Hidden on Desktop) -->
        <div class="lg:hidden space-y-8">
            @foreach($plans as $plan)
            <div class="bg-gray-50 dark:bg-gray-900 p-6 rounded-xl">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">{{ $plan['name'] }}</h3>
                <div class="space-y-3">
                    @foreach($plan['features'] as $feature)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-700 dark:text-gray-300">{{ $feature }}</span>
                        <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        <!-- Desktop Comparison Table -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full bg-gray-50 dark:bg-gray-900 rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-800">
                        <th class="text-left p-6 text-gray-900 dark:text-white font-semibold">Features</th>
                        @foreach($plans as $plan)
                        <th class="text-center p-6 text-gray-900 dark:text-white font-semibold">
                            {{ $plan['name'] }}
                            @if($plan['popular'])
                            <span class="block text-xs text-purple-600 dark:text-purple-400 font-normal">Most Popular</span>
                            @endif
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <!-- Sample comparison rows -->
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">AI Agents</td>
                        @foreach($plans as $plan)
                        <td class="text-center p-6 text-gray-900 dark:text-white font-semibold">{{ $plan['limits']['agents'] }}</td>
                        @endforeach
                    </tr>
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">Monthly Tasks</td>
                        @foreach($plans as $plan)
                        <td class="text-center p-6 text-gray-900 dark:text-white font-semibold">{{ $plan['limits']['tasks'] }}</td>
                        @endforeach
                    </tr>
                    <tr class="border-t border-gray-200 dark:border-gray-700">
                        <td class="p-6 text-gray-700 dark:text-gray-300">Storage</td>
                        @foreach($plans as $plan)
                        <td class="text-center p-6 text-gray-900 dark:text-white font-semibold">{{ $plan['limits']['storage'] }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">
                Frequently Asked 
                <span class="bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent">Questions</span>
            </h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">
                Everything you need to know about our pricing
            </p>
        </div>

        <div x-data="{ openFaq: null }" class="space-y-4">
            @foreach($faqs as $index => $faq)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                <button @click="openFaq = openFaq === {{ $index }} ? null : {{ $index }}" 
                        class="w-full p-6 text-left flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $faq['question'] }}</h3>
                    <svg :class="{ 'rotate-180': openFaq === {{ $index }} }" class="w-5 h-5 text-gray-500 transform transition-transform" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </button>
                <div x-show="openFaq === {{ $index }}" x-transition class="px-6 pb-6">
                    <p class="text-gray-600 dark:text-gray-400">{{ $faq['answer'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Final CTA -->
<section class="py-20 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 relative">
    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
            Start Your AI Journey Today
        </h2>
        <p class="text-xl text-blue-100 mb-10">
            Join thousands of businesses already transforming with AI automation
        </p>
        
        <a href="{{ route('register') }}" class="inline-block bg-white hover:bg-gray-100 text-blue-600 px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
            Start Free Trial - No Credit Card Required
        </a>
        
        <p class="text-blue-200 text-sm mt-6">
            14-day free trial • All features included • Cancel anytime
        </p>
    </div>
</section>
@endsection
