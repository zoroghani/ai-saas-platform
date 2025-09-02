<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - Setup Wizard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen" x-data="onboardingWizard()">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                <i class="fas fa-rocket text-blue-600"></i>
                {{ config('app.name') }}
            </h1>
            <p class="text-gray-600 text-lg">Welcome! Let's get your SaaS platform up and running.</p>
        </div>

        <!-- Progress Bar -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <template x-for="(step, index) in steps" :key="index">
                        <div class="flex items-center">
                            <div 
                                class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-medium transition-all duration-300"
                                :class="index < currentStepIndex ? 'bg-green-500 text-white' : 
                                       index === currentStepIndex ? 'bg-blue-600 text-white' : 
                                       'bg-gray-200 text-gray-600'"
                            >
                                <i x-show="index < currentStepIndex" class="fas fa-check"></i>
                                <span x-show="index >= currentStepIndex" x-text="index + 1"></span>
                            </div>
                            <div x-show="index < steps.length - 1" class="w-16 h-1 mx-2 bg-gray-200">
                                <div 
                                    class="h-full bg-blue-600 transition-all duration-300"
                                    :style="'width: ' + (index < currentStepIndex ? '100%' : '0%')"
                                ></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            <div class="flex justify-between mt-2 text-sm text-gray-600">
                <template x-for="(step, index) in steps" :key="index">
                    <span 
                        class="font-medium"
                        :class="index === currentStepIndex ? 'text-blue-600' : ''"
                        x-text="step.name"
                    ></span>
                </template>
            </div>
        </div>

        <!-- Main Content -->
        <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Welcome Step -->
            <div x-show="currentStep === 'welcome'" class="p-8 text-center">
                <div class="mb-6">
                    <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-magic text-3xl text-blue-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Welcome to Your SaaS Platform!</h2>
                    <p class="text-gray-600 mb-6">
                        This setup wizard will help you configure your multi-tenant SaaS platform in just a few steps.
                        We'll set up your database, create an admin account, and configure your first tenant.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="text-center p-4 border rounded-lg">
                        <i class="fas fa-database text-2xl text-blue-600 mb-2"></i>
                        <h3 class="font-semibold text-gray-900">Database Setup</h3>
                        <p class="text-sm text-gray-600">Configure your MySQL database connection</p>
                    </div>
                    <div class="text-center p-4 border rounded-lg">
                        <i class="fas fa-user-shield text-2xl text-green-600 mb-2"></i>
                        <h3 class="font-semibold text-gray-900">Admin Account</h3>
                        <p class="text-sm text-gray-600">Create your system administrator</p>
                    </div>
                    <div class="text-center p-4 border rounded-lg">
                        <i class="fas fa-building text-2xl text-purple-600 mb-2"></i>
                        <h3 class="font-semibold text-gray-900">First Tenant</h3>
                        <p class="text-sm text-gray-600">Set up your first tenant organization</p>
                    </div>
                </div>

                <button 
                    @click="nextStep()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-medium transition-colors"
                >
                    Let's Get Started! <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>

            <!-- Database Configuration Step -->
            <div x-show="currentStep === 'database'" class="p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Database Configuration</h2>
                    <p class="text-gray-600">Configure your MySQL database connection settings.</p>
                </div>

                <form @submit.prevent="configureDatabase">
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Host</label>
                                <input 
                                    type="text" 
                                    x-model="databaseForm.host"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="127.0.0.1"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Port</label>
                                <input 
                                    type="number" 
                                    x-model="databaseForm.port"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="3306"
                                    required
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Database Name</label>
                            <input 
                                type="text" 
                                x-model="databaseForm.database"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="saas_platform"
                                required
                            >
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                                <input 
                                    type="text" 
                                    x-model="databaseForm.username"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="root"
                                    required
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <input 
                                    type="password" 
                                    x-model="databaseForm.password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Enter password (optional)"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-8">
                        <button 
                            type="button" 
                            @click="testDatabase"
                            :disabled="loading"
                            class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg font-medium transition-colors disabled:opacity-50"
                        >
                            <i class="fas fa-plug mr-2"></i>Test Connection
                        </button>
                        
                        <div class="flex space-x-4">
                            <button 
                                type="button" 
                                @click="previousStep()"
                                class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
                            >
                                Back
                            </button>
                            <button 
                                type="submit"
                                :disabled="loading"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors disabled:opacity-50"
                            >
                                <span x-show="!loading">Configure Database</span>
                                <span x-show="loading">
                                    <i class="fas fa-spinner fa-spin mr-2"></i>Configuring...
                                </span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Admin Creation Step -->
            <div x-show="currentStep === 'admin'" class="p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Create System Administrator</h2>
                    <p class="text-gray-600">Create your system administrator account to manage the platform.</p>
                </div>

                <form @submit.prevent="createAdmin">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input 
                                type="text" 
                                x-model="adminForm.name"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="System Administrator"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input 
                                type="email" 
                                x-model="adminForm.email"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                placeholder="admin@yourcompany.com"
                                required
                            >
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                <input 
                                    type="password" 
                                    x-model="adminForm.password"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Minimum 8 characters"
                                    required
                                    minlength="8"
                                >
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                                <input 
                                    type="password" 
                                    x-model="adminForm.password_confirmation"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Confirm password"
                                    required
                                    minlength="8"
                                >
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Timezone</label>
                            <select 
                                x-model="adminForm.timezone"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                required
                            >
                                <option value="">Select Timezone</option>
                                <option value="UTC">UTC</option>
                                <option value="America/New_York">Eastern Time</option>
                                <option value="America/Chicago">Central Time</option>
                                <option value="America/Denver">Mountain Time</option>
                                <option value="America/Los_Angeles">Pacific Time</option>
                                <option value="Europe/London">London</option>
                                <option value="Europe/Paris">Paris</option>
                                <option value="Asia/Tokyo">Tokyo</option>
                                <option value="Asia/Shanghai">Shanghai</option>
                                <option value="Australia/Sydney">Sydney</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-between mt-8">
                        <button 
                            type="button" 
                            @click="previousStep()"
                            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
                        >
                            Back
                        </button>
                        <button 
                            type="submit"
                            :disabled="loading"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors disabled:opacity-50"
                        >
                            <span x-show="!loading">Create Administrator</span>
                            <span x-show="loading">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Creating...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tenant Creation Step -->
            <div x-show="currentStep === 'tenant'" class="p-8">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Create Your First Tenant</h2>
                    <p class="text-gray-600">Set up your first tenant organization and admin user.</p>
                </div>

                <form @submit.prevent="createTenant">
                    <div class="space-y-6">
                        <!-- Tenant Information -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Organization Details</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Company Name</label>
                                    <input 
                                        type="text" 
                                        x-model="tenantForm.company_name"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Your Company Name"
                                        required
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Subdomain</label>
                                    <div class="flex">
                                        <input 
                                            type="text" 
                                            x-model="tenantForm.subdomain"
                                            class="flex-1 px-3 py-2 border border-gray-300 rounded-l-lg focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="yourcompany"
                                            pattern="[a-z0-9-]+"
                                            required
                                        >
                                        <span class="bg-gray-100 border border-l-0 border-gray-300 px-3 py-2 rounded-r-lg text-gray-600">
                                            .localhost:8000
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">Only lowercase letters, numbers, and hyphens allowed</p>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Plan</label>
                                    <select 
                                        x-model="tenantForm.plan"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                        required
                                    >
                                        <option value="">Select Plan</option>
                                        <option value="starter">Starter (5 users, 512MB, 2 AI agents)</option>
                                        <option value="basic">Basic (10 users, 1GB, 5 AI agents)</option>
                                        <option value="pro">Pro (50 users, 10GB, 20 AI agents)</option>
                                        <option value="enterprise">Enterprise (999 users, 100GB, 100 AI agents)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Tenant Admin Information -->
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tenant Administrator</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Admin Name</label>
                                    <input 
                                        type="text" 
                                        x-model="tenantForm.admin_name"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Tenant Administrator"
                                        required
                                    >
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Admin Email</label>
                                    <input 
                                        type="email" 
                                        x-model="tenantForm.admin_email"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="admin@yourcompany.com"
                                        required
                                    >
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Admin Password</label>
                                        <input 
                                            type="password" 
                                            x-model="tenantForm.admin_password"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Minimum 8 characters"
                                            required
                                            minlength="8"
                                        >
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                                        <input 
                                            type="password" 
                                            x-model="tenantForm.admin_password_confirmation"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Confirm password"
                                            required
                                            minlength="8"
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between mt-8">
                        <button 
                            type="button" 
                            @click="previousStep()"
                            class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
                        >
                            Back
                        </button>
                        <button 
                            type="submit"
                            :disabled="loading"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors disabled:opacity-50"
                        >
                            <span x-show="!loading">Create Tenant</span>
                            <span x-show="loading">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Creating...
                            </span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Complete Step -->
            <div x-show="currentStep === 'complete'" class="p-8 text-center">
                <div class="mb-6">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-check text-3xl text-green-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Setup Complete!</h2>
                    <p class="text-gray-600 mb-6">
                        Congratulations! Your multi-tenant SaaS platform has been successfully configured and is ready to use.
                    </p>
                </div>

                <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-semibold text-green-900 mb-2">What's been configured:</h3>
                    <ul class="text-sm text-green-700 space-y-1">
                        <li><i class="fas fa-check-circle mr-2"></i>Database connection and tables</li>
                        <li><i class="fas fa-check-circle mr-2"></i>System administrator account</li>
                        <li><i class="fas fa-check-circle mr-2"></i>First tenant organization</li>
                        <li><i class="fas fa-check-circle mr-2"></i>Report templates and feature flags</li>
                        <li><i class="fas fa-check-circle mr-2"></i>Multi-tenant security configuration</li>
                    </ul>
                </div>

                <button 
                    @click="completeSetup()" 
                    :disabled="loading"
                    class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg font-medium transition-colors disabled:opacity-50"
                >
                    <span x-show="!loading">
                        <i class="fas fa-rocket mr-2"></i>Launch Platform
                    </span>
                    <span x-show="loading">
                        <i class="fas fa-spinner fa-spin mr-2"></i>Launching...
                    </span>
                </button>
            </div>
        </div>

        <!-- Alerts -->
        <div x-show="alert.show" x-transition class="fixed top-4 right-4 z-50">
            <div 
                class="px-6 py-4 rounded-lg shadow-lg max-w-md"
                :class="alert.type === 'success' ? 'bg-green-500 text-white' : 
                       alert.type === 'error' ? 'bg-red-500 text-white' : 
                       'bg-blue-500 text-white'"
            >
                <div class="flex items-center">
                    <i 
                        class="mr-3"
                        :class="alert.type === 'success' ? 'fas fa-check-circle' : 
                               alert.type === 'error' ? 'fas fa-exclamation-circle' : 
                               'fas fa-info-circle'"
                    ></i>
                    <p x-text="alert.message"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
        function onboardingWizard() {
            return {
                loading: false,
                currentStep: 'welcome',
                currentStepIndex: 0,
                steps: [
                    { name: 'Welcome', key: 'welcome' },
                    { name: 'Database', key: 'database' },
                    { name: 'Admin', key: 'admin' },
                    { name: 'Tenant', key: 'tenant' },
                    { name: 'Complete', key: 'complete' }
                ],
                
                databaseForm: {
                    host: '127.0.0.1',
                    port: 3306,
                    database: 'saas_platform',
                    username: 'root',
                    password: ''
                },
                
                adminForm: {
                    name: '',
                    email: '',
                    password: '',
                    password_confirmation: '',
                    timezone: 'UTC'
                },
                
                tenantForm: {
                    company_name: '',
                    subdomain: '',
                    admin_name: '',
                    admin_email: '',
                    admin_password: '',
                    admin_password_confirmation: '',
                    plan: 'pro'
                },
                
                alert: {
                    show: false,
                    type: 'info',
                    message: ''
                },

                init() {
                    this.getStep();
                },

                async getStep() {
                    try {
                        const response = await fetch('/onboarding/step');
                        const data = await response.json();
                        this.setStep(data.current_step);
                    } catch (error) {
                        console.error('Failed to get current step:', error);
                    }
                },

                setStep(step) {
                    this.currentStep = step;
                    this.currentStepIndex = this.steps.findIndex(s => s.key === step);
                },

                nextStep() {
                    if (this.currentStepIndex < this.steps.length - 1) {
                        this.currentStepIndex++;
                        this.currentStep = this.steps[this.currentStepIndex].key;
                    }
                },

                previousStep() {
                    if (this.currentStepIndex > 0) {
                        this.currentStepIndex--;
                        this.currentStep = this.steps[this.currentStepIndex].key;
                    }
                },

                async testDatabase() {
                    this.loading = true;
                    try {
                        const response = await fetch('/onboarding/test-database', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.databaseForm)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showAlert('success', data.message);
                        } else {
                            this.showAlert('error', data.message);
                        }
                    } catch (error) {
                        this.showAlert('error', 'Failed to test database connection');
                    }
                    this.loading = false;
                },

                async configureDatabase() {
                    this.loading = true;
                    try {
                        const response = await fetch('/onboarding/configure-database', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.databaseForm)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showAlert('success', data.message);
                            setTimeout(() => this.nextStep(), 1500);
                        } else {
                            this.showAlert('error', data.message);
                        }
                    } catch (error) {
                        this.showAlert('error', 'Failed to configure database');
                    }
                    this.loading = false;
                },

                async createAdmin() {
                    if (this.adminForm.password !== this.adminForm.password_confirmation) {
                        this.showAlert('error', 'Passwords do not match');
                        return;
                    }

                    this.loading = true;
                    try {
                        const response = await fetch('/onboarding/create-admin', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.adminForm)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showAlert('success', data.message);
                            setTimeout(() => this.nextStep(), 1500);
                        } else {
                            this.showAlert('error', data.message);
                        }
                    } catch (error) {
                        this.showAlert('error', 'Failed to create administrator');
                    }
                    this.loading = false;
                },

                async createTenant() {
                    if (this.tenantForm.admin_password !== this.tenantForm.admin_password_confirmation) {
                        this.showAlert('error', 'Admin passwords do not match');
                        return;
                    }

                    this.loading = true;
                    try {
                        const response = await fetch('/onboarding/create-tenant', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify(this.tenantForm)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showAlert('success', data.message);
                            setTimeout(() => this.nextStep(), 1500);
                        } else {
                            this.showAlert('error', data.message);
                        }
                    } catch (error) {
                        this.showAlert('error', 'Failed to create tenant');
                    }
                    this.loading = false;
                },

                async completeSetup() {
                    this.loading = true;
                    try {
                        const response = await fetch('/onboarding/complete', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            }
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showAlert('success', data.message);
                            setTimeout(() => {
                                window.location.href = data.redirect_url || '/';
                            }, 2000);
                        } else {
                            this.showAlert('error', data.message);
                        }
                    } catch (error) {
                        this.showAlert('error', 'Failed to complete setup');
                    }
                    this.loading = false;
                },

                showAlert(type, message) {
                    this.alert = { show: true, type, message };
                    setTimeout(() => {
                        this.alert.show = false;
                    }, 5000);
                }
            }
        }
    </script>
</body>
</html>
