@extends('layouts.app')

@section('title', 'Contact Us - AI SaaS Platform')

@section('content')
<!-- Hero Section -->
<section class="pt-32 pb-20 bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-blue-900 dark:to-purple-900 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.1"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] dark:bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-5xl md:text-6xl font-bold text-gray-900 dark:text-white mb-6">
            Get in 
            <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Touch</span>
        </h1>
        <p class="text-xl text-gray-600 dark:text-gray-300 mb-12 max-w-4xl mx-auto">
            Have questions about our platform? Want to see a demo? Or ready to discuss your AI automation needs? 
            We're here to help you succeed.
        </p>
    </div>
</section>

<!-- Contact Options -->
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- Sales -->
            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Sales</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">Ready to get started? Talk to our sales team about pricing and plans.</p>
                <a href="mailto:sales@aisaas.com" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-semibold">
                    sales@aisaas.com
                </a>
                <div class="mt-2">
                    <a href="tel:+1-555-SALES-01" class="text-gray-600 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                        +1 (555) SALES-01
                    </a>
                </div>
            </div>

            <!-- Support -->
            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Support</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">Need help with your account? Our support team is here for you.</p>
                <a href="mailto:support@aisaas.com" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-semibold">
                    support@aisaas.com
                </a>
                <div class="mt-2">
                    <a href="tel:+1-555-HELP-247" class="text-gray-600 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                        +1 (555) HELP-247
                    </a>
                </div>
            </div>

            <!-- Partnerships -->
            <div class="text-center group">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Partnerships</h3>
                <p class="text-gray-600 dark:text-gray-300 mb-6">Interested in partnering with us? Let's explore opportunities together.</p>
                <a href="mailto:partners@aisaas.com" class="text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-semibold">
                    partners@aisaas.com
                </a>
                <div class="mt-2">
                    <a href="tel:+1-555-PARTNER" class="text-gray-600 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300">
                        +1 (555) PARTNER
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">Send Us a Message</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">
                Fill out the form below and we'll get back to you within 24 hours.
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
            <form class="p-8 lg:p-12" action="{{ route('contact.submit') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="first_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            First Name *
                        </label>
                        <input type="text" id="first_name" name="first_name" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter your first name">
                    </div>
                    <div>
                        <label for="last_name" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Last Name *
                        </label>
                        <input type="text" id="last_name" name="last_name" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter your last name">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Email Address *
                        </label>
                        <input type="email" id="email" name="email" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="your@email.com">
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Phone Number
                        </label>
                        <input type="tel" id="phone" name="phone"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="(555) 123-4567">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="company" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Company
                        </label>
                        <input type="text" id="company" name="company"
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="Your Company Name">
                    </div>
                    <div>
                        <label for="inquiry_type" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                            Inquiry Type *
                        </label>
                        <select id="inquiry_type" name="inquiry_type" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                            <option value="">Select inquiry type</option>
                            <option value="sales">Sales & Pricing</option>
                            <option value="demo">Request Demo</option>
                            <option value="support">Technical Support</option>
                            <option value="partnership">Partnership</option>
                            <option value="general">General Question</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="subject" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Subject *
                    </label>
                    <input type="text" id="subject" name="subject" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                        placeholder="Brief subject line">
                </div>

                <div class="mb-6">
                    <label for="message" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                        Message *
                    </label>
                    <textarea id="message" name="message" rows="6" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-vertical"
                        placeholder="Tell us more about your inquiry or how we can help you..."></textarea>
                </div>

                <!-- Additional Options -->
                <div class="mb-8 space-y-4">
                    <div class="flex items-center">
                        <input type="checkbox" id="newsletter" name="newsletter" value="1"
                            class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="newsletter" class="ml-3 text-gray-700 dark:text-gray-300">
                            Subscribe to our newsletter for product updates and AI insights
                        </label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" id="demo_request" name="demo_request" value="1"
                            class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                        <label for="demo_request" class="ml-3 text-gray-700 dark:text-gray-300">
                            I'd like to schedule a personalized demo
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="text-center">
                    <button type="submit"
                        class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 min-w-[200px]">
                        <span class="flex items-center justify-center">
                            Send Message
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </span>
                    </button>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">
                        We typically respond within 24 hours during business days.
                    </p>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Office Locations -->
<section class="py-20 bg-white dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">Our Offices</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                Visit us at one of our global locations or connect with us virtually from anywhere in the world.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- San Francisco HQ -->
            <div class="bg-gray-50 dark:bg-gray-900 rounded-2xl p-8 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">San Francisco (HQ)</h3>
                <div class="text-gray-600 dark:text-gray-300 space-y-2">
                    <p>123 Innovation Drive</p>
                    <p>San Francisco, CA 94105</p>
                    <p class="font-semibold">+1 (555) 123-4567</p>
                </div>
                <div class="mt-6">
                    <span class="inline-flex items-center bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-sm px-3 py-1 rounded-full">
                        <span class="w-2 h-2 bg-green-400 rounded-full mr-2"></span>
                        Headquarters
                    </span>
                </div>
            </div>

            <!-- New York -->
            <div class="bg-gray-50 dark:bg-gray-900 rounded-2xl p-8 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">New York</h3>
                <div class="text-gray-600 dark:text-gray-300 space-y-2">
                    <p>456 Business Ave</p>
                    <p>New York, NY 10001</p>
                    <p class="font-semibold">+1 (555) 987-6543</p>
                </div>
                <div class="mt-6">
                    <span class="inline-flex items-center bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-sm px-3 py-1 rounded-full">
                        <span class="w-2 h-2 bg-blue-400 rounded-full mr-2"></span>
                        Sales Office
                    </span>
                </div>
            </div>

            <!-- London -->
            <div class="bg-gray-50 dark:bg-gray-900 rounded-2xl p-8 text-center hover:shadow-lg transition-shadow">
                <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-600 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">London</h3>
                <div class="text-gray-600 dark:text-gray-300 space-y-2">
                    <p>789 Tech Street</p>
                    <p>London, EC2A 4DP, UK</p>
                    <p class="font-semibold">+44 20 7946 0958</p>
                </div>
                <div class="mt-6">
                    <span class="inline-flex items-center bg-purple-100 dark:bg-purple-900 text-purple-800 dark:text-purple-200 text-sm px-3 py-1 rounded-full">
                        <span class="w-2 h-2 bg-purple-400 rounded-full mr-2"></span>
                        European Office
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-20 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 dark:text-white mb-6">Frequently Asked Questions</h2>
            <p class="text-xl text-gray-600 dark:text-gray-300">
                Quick answers to common questions about getting in touch with us.
            </p>
        </div>

        <div class="space-y-6">
            <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-gray-900 dark:text-white">What's the best way to contact sales?</span>
                    <svg :class="{ 'transform rotate-180': open }" class="w-5 h-5 text-gray-500 transition-transform">
                        <path fill="currentColor" d="M7.293 4.707a1 1 0 000 1.414L10.586 9.5 7.293 12.793a1 1 0 101.414 1.414l4-4a1 1 0 000-1.414l-4-4a1 1 0 00-1.414 0z"/>
                    </svg>
                </button>
                <div x-show="open" x-collapse class="px-6 pb-4">
                    <p class="text-gray-600 dark:text-gray-300">
                        For sales inquiries, you can email us at sales@aisaas.com or call +1 (555) SALES-01. 
                        We also offer a "Schedule Demo" option on our pricing page for personalized consultations.
                    </p>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-gray-900 dark:text-white">How quickly do you respond to support requests?</span>
                    <svg :class="{ 'transform rotate-180': open }" class="w-5 h-5 text-gray-500 transition-transform">
                        <path fill="currentColor" d="M7.293 4.707a1 1 0 000 1.414L10.586 9.5 7.293 12.793a1 1 0 101.414 1.414l4-4a1 1 0 000-1.414l-4-4a1 1 0 00-1.414 0z"/>
                    </svg>
                </button>
                <div x-show="open" x-collapse class="px-6 pb-4">
                    <p class="text-gray-600 dark:text-gray-300">
                        We aim to respond to all support requests within 24 hours during business days. 
                        For urgent technical issues, premium customers have access to priority support with faster response times.
                    </p>
                </div>
            </div>

            <div x-data="{ open: false }" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <button @click="open = !open" class="w-full px-6 py-4 text-left flex justify-between items-center focus:outline-none">
                    <span class="font-semibold text-gray-900 dark:text-white">Can I schedule a demo before signing up?</span>
                    <svg :class="{ 'transform rotate-180': open }" class="w-5 h-5 text-gray-500 transition-transform">
                        <path fill="currentColor" d="M7.293 4.707a1 1 0 000 1.414L10.586 9.5 7.293 12.793a1 1 0 101.414 1.414l4-4a1 1 0 000-1.414l-4-4a1 1 0 00-1.414 0z"/>
                    </svg>
                </button>
                <div x-show="open" x-collapse class="px-6 pb-4">
                    <p class="text-gray-600 dark:text-gray-300">
                        Absolutely! We offer personalized demos to help you understand how our platform can benefit your specific use case. 
                        You can request a demo through our contact form or by calling our sales team directly.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
