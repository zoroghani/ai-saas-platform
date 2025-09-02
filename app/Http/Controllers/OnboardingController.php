<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Exception;

class OnboardingController extends Controller
{
    /**
     * Show the onboarding wizard
     */
    public function index()
    {
        // Check if system is already configured
        if ($this->isSystemConfigured()) {
            return redirect('/')->with('error', 'System is already configured.');
        }

        return view('onboarding.index');
    }

    /**
     * Get current onboarding step
     */
    public function getStep()
    {
        $steps = [
            'welcome' => 1,
            'database' => 2,
            'admin' => 3,
            'tenant' => 4,
            'complete' => 5
        ];

        $currentStep = 'welcome';

        // Check if database is configured
        if ($this->isDatabaseConfigured()) {
            $currentStep = 'admin';
        }

        // Check if admin exists
        if ($this->isAdminCreated()) {
            $currentStep = 'tenant';
        }

        // Check if default tenant exists
        if ($this->isDefaultTenantCreated()) {
            $currentStep = 'complete';
        }

        return response()->json([
            'current_step' => $currentStep,
            'step_number' => $steps[$currentStep] ?? 1,
            'total_steps' => count($steps)
        ]);
    }

    /**
     * Test database connection
     */
    public function testDatabase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'host' => 'required|string',
            'port' => 'required|integer|min:1|max:65535',
            'database' => 'required|string|max:64',
            'username' => 'required|string|max:32',
            'password' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Test database connection
            $pdo = new \PDO(
                "mysql:host={$request->host};port={$request->port};dbname={$request->database}",
                $request->username,
                $request->password,
                [
                    \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
                    \PDO::ATTR_TIMEOUT => 5
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Database connection successful!'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database connection failed: ' . $e->getMessage()
            ], 400);
        }
    }

    /**
     * Configure database
     */
    public function configureDatabase(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'host' => 'required|string',
            'port' => 'required|integer|min:1|max:65535',
            'database' => 'required|string|max:64',
            'username' => 'required|string|max:32',
            'password' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Test connection first
            $pdo = new \PDO(
                "mysql:host={$request->host};port={$request->port};dbname={$request->database}",
                $request->username,
                $request->password,
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );

            // Update .env file
            $this->updateEnvFile([
                'DB_HOST' => $request->host,
                'DB_PORT' => $request->port,
                'DB_DATABASE' => $request->database,
                'DB_USERNAME' => $request->username,
                'DB_PASSWORD' => $request->password
            ]);

            // Clear config cache
            Artisan::call('config:clear');

            // Run migrations
            Artisan::call('migrate', ['--force' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Database configured and tables created successfully!'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Database configuration failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create system admin
     */
    public function createAdmin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'timezone' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Create system admin user
            $admin = User::create([
                'tenant_id' => null, // System admin has no tenant
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'admin',
                'timezone' => $request->timezone,
                'email_verified_at' => now(),
                'is_active' => true
            ]);

            // Update .env file with admin details
            $this->updateEnvFile([
                'ADMIN_EMAIL' => $request->email,
                'ADMIN_PASSWORD' => 'configured' // Don't store actual password
            ]);

            return response()->json([
                'success' => true,
                'message' => 'System administrator created successfully!',
                'admin' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email
                ]
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create admin: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create default tenant
     */
    public function createTenant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'subdomain' => 'required|string|max:63|regex:/^[a-z0-9-]+$/|unique:tenants,subdomain',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255|unique:users,email',
            'admin_password' => 'required|string|min:8|confirmed',
            'plan' => 'required|in:starter,basic,pro,enterprise'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            // Create tenant
            $tenant = Tenant::create([
                'name' => $request->company_name,
                'slug' => \Illuminate\Support\Str::slug($request->company_name),
                'email' => $request->admin_email,
                'subdomain' => $request->subdomain,
                'status' => 'active',
                'plan' => $request->plan,
                'trial_ends_at' => now()->addDays(30)
            ]);

            // Create tenant admin user
            $tenantAdmin = User::create([
                'tenant_id' => $tenant->id,
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'role' => 'tenant_admin',
                'email_verified_at' => now(),
                'is_active' => true
            ]);

            // Seed default report templates if not exist
            $this->seedReportTemplates();

            // Seed default feature flags if not exist
            $this->seedFeatureFlags();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Default tenant and admin created successfully!',
                'tenant' => [
                    'id' => $tenant->id,
                    'name' => $tenant->name,
                    'subdomain' => $tenant->subdomain,
                    'url' => "http://{$tenant->subdomain}.localhost:8000"
                ],
                'tenant_admin' => [
                    'id' => $tenantAdmin->id,
                    'name' => $tenantAdmin->name,
                    'email' => $tenantAdmin->email
                ]
            ]);
        } catch (Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create tenant: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Complete onboarding
     */
    public function complete()
    {
        try {
            // Create onboarding completion flag
            $this->updateEnvFile([
                'ONBOARDING_COMPLETED' => 'true'
            ]);

            // Clear all caches
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');

            // Generate application key if not set
            if (empty(config('app.key'))) {
                Artisan::call('key:generate');
            }

            return response()->json([
                'success' => true,
                'message' => 'Onboarding completed successfully! Your SaaS platform is ready.',
                'redirect_url' => '/'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to complete onboarding: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system status
     */
    public function getStatus()
    {
        return response()->json([
            'database_configured' => $this->isDatabaseConfigured(),
            'admin_created' => $this->isAdminCreated(),
            'default_tenant_created' => $this->isDefaultTenantCreated(),
            'system_configured' => $this->isSystemConfigured(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database_connection' => $this->testCurrentDatabaseConnection()
        ]);
    }

    /**
     * Check if system is configured
     */
    private function isSystemConfigured()
    {
        return env('ONBOARDING_COMPLETED', false) === 'true';
    }

    /**
     * Check if database is configured
     */
    private function isDatabaseConfigured()
    {
        try {
            DB::connection()->getPdo();
            return DB::connection()->getSchemaBuilder()->hasTable('users');
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Check if admin is created
     */
    private function isAdminCreated()
    {
        try {
            return User::where('role', 'admin')->whereNull('tenant_id')->exists();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Check if default tenant is created
     */
    private function isDefaultTenantCreated()
    {
        try {
            return Tenant::exists();
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Test current database connection
     */
    private function testCurrentDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Update .env file
     */
    private function updateEnvFile($data)
    {
        $envFile = base_path('.env');
        $envContent = File::get($envFile);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*$/m";
            $replacement = "{$key}={$value}";

            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, $replacement, $envContent);
            } else {
                $envContent .= "\n{$replacement}";
            }
        }

        File::put($envFile, $envContent);
    }

    /**
     * Seed report templates
     */
    private function seedReportTemplates()
    {
        $templates = [
            [
                'name' => 'User Activity Report',
                'type' => 'user_activity',
                'description' => 'Comprehensive report of user activities and engagement',
                'config' => [
                    'chart_types' => ['bar', 'line', 'pie'],
                    'time_periods' => ['daily', 'weekly', 'monthly']
                ],
                'fields' => [
                    'user_name', 'login_count', 'last_login', 'actions_performed', 'time_spent'
                ],
                'default_filters' => [
                    'time_period' => 'monthly',
                    'status' => 'active'
                ],
                'is_active' => true,
            ],
            [
                'name' => 'AI Agent Usage Report',
                'type' => 'ai_agent_usage',
                'description' => 'Report showing AI agent usage statistics and performance',
                'config' => [
                    'chart_types' => ['bar', 'line'],
                    'metrics' => ['usage_count', 'success_rate', 'response_time']
                ],
                'fields' => [
                    'agent_name', 'usage_count', 'success_rate', 'avg_response_time', 'user_satisfaction'
                ],
                'default_filters' => [
                    'time_period' => 'monthly',
                    'min_usage' => 1
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Storage Usage Report',
                'type' => 'storage_usage',
                'description' => 'Report showing file storage usage and trends',
                'config' => [
                    'chart_types' => ['pie', 'bar'],
                    'size_units' => ['MB', 'GB']
                ],
                'fields' => [
                    'file_type', 'total_size', 'file_count', 'upload_trend', 'user_uploads'
                ],
                'default_filters' => [
                    'time_period' => 'monthly',
                    'min_size' => 1
                ],
                'is_active' => true,
            ]
        ];

        foreach ($templates as $template) {
            \App\Models\ReportTemplate::firstOrCreate(
                ['type' => $template['type']],
                $template
            );
        }
    }

    /**
     * Seed feature flags
     */
    private function seedFeatureFlags()
    {
        $flags = [
            [
                'key' => 'advanced_analytics',
                'name' => 'Advanced Analytics',
                'description' => 'Enable advanced analytics and reporting features',
                'is_active' => true,
                'conditions' => [
                    'plans' => ['pro', 'enterprise']
                ],
            ],
            [
                'key' => 'ai_agent_collaboration',
                'name' => 'AI Agent Collaboration',
                'description' => 'Enable AI agents to collaborate with each other',
                'is_active' => false,
                'conditions' => [
                    'plans' => ['enterprise']
                ],
                'rollout_percentage' => [
                    'enterprise' => 50
                ],
            ],
            [
                'key' => 'custom_integrations',
                'name' => 'Custom Integrations',
                'description' => 'Allow users to create custom integrations',
                'is_active' => true,
                'conditions' => [
                    'plans' => ['pro', 'enterprise'],
                    'user_roles' => ['tenant_admin', 'manager']
                ],
            ]
        ];

        foreach ($flags as $flag) {
            \App\Models\FeatureFlag::firstOrCreate(
                ['key' => $flag['key']],
                $flag
            );
        }
    }
}
