@extends('layouts.app')

@section('title', 'Register - AI SaaS Platform')

@section('content')
<section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-blue-900 dark:to-purple-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-8">
        <!-- Header -->
        <div class="text-center">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                    </svg>
                </div>
            </div>
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Create your account</h2>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Start your 14-day free trial. No credit card required.
            </p>
        </div>

        <!-- Registration Form -->
        <div class="bg-white dark:bg-gray-800 py-8 px-6 shadow-xl rounded-2xl border border-gray-200 dark:border-gray-700">
            <form method="POST" action="{{ route('register') }}" class="space-y-6" x-data="{ selectedPlan: '{{ request('plan', 'premium') }}' }">
                @csrf
                
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Full Name
                    </label>
                    <input id="name" 
                           name="name" 
                           type="text" 
                           autocomplete="name" 
                           required 
                           value="{{ old('name') }}"
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-white dark:bg-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('name') border-red-500 @enderror"
                           placeholder="Enter your full name">
                    @error('name')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Email Address
                    </label>
                    <input id="email" 
                           name="email" 
                           type="email" 
                           autocomplete="email" 
                           required 
                           value="{{ old('email') }}"
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-white dark:bg-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('email') border-red-500 @enderror"
                           placeholder="Enter your email address">
                    @error('email')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Company -->
                <div>
                    <label for="company" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Company Name
                    </label>
                    <input id="company" 
                           name="company" 
                           type="text" 
                           autocomplete="organization" 
                           required 
                           value="{{ old('company') }}"
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-white dark:bg-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('company') border-red-500 @enderror"
                           placeholder="Enter your company name">
                    @error('company')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Password
                    </label>
                    <input id="password" 
                           name="password" 
                           type="password" 
                           autocomplete="new-password" 
                           required
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-white dark:bg-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 @error('password') border-red-500 @enderror"
                           placeholder="Create a strong password">
                    @error('password')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Confirm Password
                    </label>
                    <input id="password_confirmation" 
                           name="password_confirmation" 
                           type="password" 
                           autocomplete="new-password" 
                           required
                           class="appearance-none relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-white dark:bg-gray-700 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                           placeholder="Confirm your password">
                </div>

                <!-- Plan Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
                        Choose Your Plan
                    </label>
                    <div class="grid grid-cols-1 gap-3">
                        <!-- Basic Plan -->
                        <div class="relative">
                            <input type="radio" 
                                   id="plan-basic" 
                                   name="plan" 
                                   value="basic"
                                   x-model="selectedPlan"
                                   class="sr-only">
                            <label for="plan-basic" 
                                   :class="selectedPlan === 'basic' ? 'border-blue-500 ring-2 ring-blue-500' : 'border-gray-300 dark:border-gray-600'"
                                   class="cursor-pointer block w-full p-4 border rounded-xl bg-white dark:bg-gray-700 hover:border-blue-400 transition-all duration-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white">Basic - $29/month</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">5 AI Agents • 1,000 Tasks</div>
                                    </div>
                                    <div :class="selectedPlan === 'basic' ? 'bg-blue-500' : 'bg-gray-300'" 
                                         class="w-4 h-4 rounded-full flex items-center justify-center">
                                        <div x-show="selectedPlan === 'basic'" class="w-2 h-2 bg-white rounded-full"></div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Premium Plan -->
                        <div class="relative">
                            <input type="radio" 
                                   id="plan-premium" 
                                   name="plan" 
                                   value="premium"
                                   x-model="selectedPlan"
                                   class="sr-only">
                            <label for="plan-premium" 
                                   :class="selectedPlan === 'premium' ? 'border-purple-500 ring-2 ring-purple-500 bg-purple-50 dark:bg-purple-900/20' : 'border-gray-300 dark:border-gray-600'"
                                   class="cursor-pointer block w-full p-4 border rounded-xl bg-white dark:bg-gray-700 hover:border-purple-400 transition-all duration-200 relative">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="flex items-center">
                                            <span class="font-semibold text-gray-900 dark:text-white">Premium - $79/month</span>
                                            <span class="ml-2 bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-xs px-2 py-1 rounded-full">Popular</span>
                                        </div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">25 AI Agents • 10,000 Tasks</div>
                                    </div>
                                    <div :class="selectedPlan === 'premium' ? 'bg-purple-500' : 'bg-gray-300'" 
                                         class="w-4 h-4 rounded-full flex items-center justify-center">
                                        <div x-show="selectedPlan === 'premium'" class="w-2 h-2 bg-white rounded-full"></div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        <!-- Enterprise Plan -->
                        <div class="relative">
                            <input type="radio" 
                                   id="plan-enterprise" 
                                   name="plan" 
                                   value="enterprise"
                                   x-model="selectedPlan"
                                   class="sr-only">
                            <label for="plan-enterprise" 
                                   :class="selectedPlan === 'enterprise' ? 'border-green-500 ring-2 ring-green-500' : 'border-gray-300 dark:border-gray-600'"
                                   class="cursor-pointer block w-full p-4 border rounded-xl bg-white dark:bg-gray-700 hover:border-green-400 transition-all duration-200">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-semibold text-gray-900 dark:text-white">Enterprise - $199/month</div>
                                        <div class="text-sm text-gray-600 dark:text-gray-400">Unlimited Everything</div>
                                    </div>
                                    <div :class="selectedPlan === 'enterprise' ? 'bg-green-500' : 'bg-gray-300'" 
                                         class="w-4 h-4 rounded-full flex items-center justify-center">
                                        <div x-show="selectedPlan === 'enterprise'" class="w-2 h-2 bg-white rounded-full"></div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    @error('plan')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Terms & Privacy -->
                <div class="flex items-start">
                    <input id="terms" 
                           name="terms" 
                           type="checkbox" 
                           required
                           class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded bg-white dark:bg-gray-700 mt-1">
                    <label for="terms" class="ml-3 block text-sm text-gray-700 dark:text-gray-300">
                        I agree to the 
                        <a href="#" class="text-blue-600 dark:text-blue-400 hover:text-blue-500 font-medium">Terms of Service</a> 
                        and 
                        <a href="#" class="text-blue-600 dark:text-blue-400 hover:text-blue-500 font-medium">Privacy Policy</a>
                    </label>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-xl text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <svg class="h-5 w-5 text-blue-300 group-hover:text-blue-200" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        Start 14-Day Free Trial
                    </button>
                </div>

                <!-- Features Banner -->
                <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-4">
                    <h3 class="font-semibold text-gray-900 dark:text-white mb-2">What you get with your trial:</h3>
                    <ul class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Full access to all Premium features
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            No credit card required
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Cancel anytime
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            Priority email support
                        </li>
                    </ul>
                </div>
            </form>
        </div>

        <!-- Sign In Link -->
        <div class="text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 transition-colors">
                    Sign in here
                </a>
            </p>
        </div>
    </div>
</section>
@endsection
