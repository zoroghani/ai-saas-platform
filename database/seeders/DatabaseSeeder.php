<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use App\Models\ReportTemplate;
use App\Models\FeatureFlag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create system admin user (no tenant)
        User::create([
            'tenant_id' => null,
            'name' => 'System Administrator',
            'email' => 'admin@saas-platform.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Create sample tenant
        $tenant = Tenant::create([
            'name' => 'Demo Company',
            'slug' => 'demo-company',
            'email' => 'admin@demo-company.com',
            'subdomain' => 'demo',
            'status' => 'active',
            'plan' => 'pro',
            'max_users' => 50,
            'max_storage' => 10240,
            'max_ai_agents' => 20,
            'trial_ends_at' => now()->addDays(30),
        ]);

        // Create tenant admin user
        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Tenant Administrator',
            'email' => 'admin@demo-company.com',
            'password' => Hash::make('password'),
            'role' => 'tenant_admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Create sample users for the tenant
        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'John Doe',
            'email' => 'john@demo-company.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Jane Smith',
            'email' => 'jane@demo-company.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Create report templates
        ReportTemplate::create([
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
        ]);

        ReportTemplate::create([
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
        ]);

        ReportTemplate::create([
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
        ]);

        // Create feature flags
        FeatureFlag::create([
            'key' => 'advanced_analytics',
            'name' => 'Advanced Analytics',
            'description' => 'Enable advanced analytics and reporting features',
            'is_active' => true,
            'conditions' => [
                'plans' => ['pro', 'enterprise']
            ],
        ]);

        FeatureFlag::create([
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
        ]);

        FeatureFlag::create([
            'key' => 'custom_integrations',
            'name' => 'Custom Integrations',
            'description' => 'Allow users to create custom integrations',
            'is_active' => true,
            'conditions' => [
                'plans' => ['pro', 'enterprise'],
                'user_roles' => ['tenant_admin', 'manager']
            ],
        ]);
    }
}
