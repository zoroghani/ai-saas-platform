<?php
/**
 * Multi-Tenant SaaS Platform Installer
 * This script handles the installation process for shared hosting environments
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

class SaaSInstaller
{
    private $basePath;
    private $publicPath;
    private $errors = [];
    private $installSteps = [];
    
    public function __construct()
    {
        $this->basePath = dirname(__DIR__);
        $this->publicPath = $this->basePath . '/public';
        $this->initializeSteps();
    }
    
    private function initializeSteps()
    {
        $this->installSteps = [
            'check_requirements' => 'Checking system requirements',
            'create_env' => 'Creating environment configuration',
            'generate_key' => 'Generating application key',
            'setup_database' => 'Setting up database connection',
            'run_migrations' => 'Running database migrations',
            'create_admin' => 'Creating admin account',
            'configure_permissions' => 'Setting file permissions',
            'finalize' => 'Finalizing installation'
        ];
    }
    
    /**
     * Check system requirements
     */
    public function checkRequirements()
    {
        $requirements = [
            'php_version' => [
                'name' => 'PHP Version (8.1+)',
                'check' => version_compare(PHP_VERSION, '8.1.0', '>='),
                'current' => PHP_VERSION
            ],
            'pdo_mysql' => [
                'name' => 'PDO MySQL Extension',
                'check' => extension_loaded('pdo_mysql'),
                'current' => extension_loaded('pdo_mysql') ? 'Enabled' : 'Disabled'
            ],
            'mbstring' => [
                'name' => 'Mbstring Extension',
                'check' => extension_loaded('mbstring'),
                'current' => extension_loaded('mbstring') ? 'Enabled' : 'Disabled'
            ],
            'openssl' => [
                'name' => 'OpenSSL Extension',
                'check' => extension_loaded('openssl'),
                'current' => extension_loaded('openssl') ? 'Enabled' : 'Disabled'
            ],
            'tokenizer' => [
                'name' => 'Tokenizer Extension',
                'check' => extension_loaded('tokenizer'),
                'current' => extension_loaded('tokenizer') ? 'Enabled' : 'Disabled'
            ],
            'xml' => [
                'name' => 'XML Extension',
                'check' => extension_loaded('xml'),
                'current' => extension_loaded('xml') ? 'Enabled' : 'Disabled'
            ],
            'ctype' => [
                'name' => 'Ctype Extension',
                'check' => extension_loaded('ctype'),
                'current' => extension_loaded('ctype') ? 'Enabled' : 'Disabled'
            ],
            'json' => [
                'name' => 'JSON Extension',
                'check' => extension_loaded('json'),
                'current' => extension_loaded('json') ? 'Enabled' : 'Disabled'
            ],
            'bcmath' => [
                'name' => 'BCMath Extension',
                'check' => extension_loaded('bcmath'),
                'current' => extension_loaded('bcmath') ? 'Enabled' : 'Disabled'
            ],
            'fileinfo' => [
                'name' => 'Fileinfo Extension',
                'check' => extension_loaded('fileinfo'),
                'current' => extension_loaded('fileinfo') ? 'Enabled' : 'Disabled'
            ],
            'storage_writable' => [
                'name' => 'Storage Directory Writable',
                'check' => $this->isWritable($this->basePath . '/storage'),
                'current' => $this->isWritable($this->basePath . '/storage') ? 'Writable' : 'Not Writable'
            ],
            'cache_writable' => [
                'name' => 'Bootstrap Cache Writable',
                'check' => $this->isWritable($this->basePath . '/bootstrap/cache'),
                'current' => $this->isWritable($this->basePath . '/bootstrap/cache') ? 'Writable' : 'Not Writable'
            ]
        ];
        
        return $requirements;
    }
    
    /**
     * Test database connection
     */
    public function testDatabaseConnection($config)
    {
        try {
            $dsn = "mysql:host={$config['host']};port={$config['port']}";
            $pdo = new PDO($dsn, $config['username'], $config['password']);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Try to create database if it doesn't exist
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$config['database']}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            return ['success' => true, 'message' => 'Database connection successful'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()];
        }
    }
    
    /**
     * Create .env file
     */
    public function createEnvironmentFile($config)
    {
        $envTemplate = $this->getEnvironmentTemplate();
        
        $replacements = [
            '{{APP_NAME}}' => $config['app_name'],
            '{{APP_URL}}' => $config['app_url'],
            '{{APP_KEY}}' => $this->generateAppKey(),
            '{{DB_HOST}}' => $config['db_host'],
            '{{DB_PORT}}' => $config['db_port'],
            '{{DB_DATABASE}}' => $config['db_database'],
            '{{DB_USERNAME}}' => $config['db_username'],
            '{{DB_PASSWORD}}' => $config['db_password'],
            '{{ADMIN_EMAIL}}' => $config['admin_email'],
            '{{STRIPE_KEY}}' => $config['stripe_key'] ?? '',
            '{{STRIPE_SECRET}}' => $config['stripe_secret'] ?? '',
            '{{STRIPE_WEBHOOK}}' => $config['stripe_webhook'] ?? '',
            '{{CURRENCY}}' => $config['currency'] ?? 'usd',
        ];
        
        $envContent = str_replace(array_keys($replacements), array_values($replacements), $envTemplate);
        
        $envFile = $this->basePath . '/.env';
        if (file_put_contents($envFile, $envContent) === false) {
            throw new Exception('Could not create .env file');
        }
        
        return true;
    }
    
    /**
     * Run database migrations
     */
    public function runMigrations()
    {
        // This would typically run Laravel's artisan migrate command
        // For shared hosting, we'll create the basic tables manually
        
        $config = $this->getDatabaseConfig();
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']}",
            $config['username'],
            $config['password']
        );
        
        // Create basic tables for multi-tenant setup
        $migrations = $this->getMigrationSql();
        
        foreach ($migrations as $migration) {
            $pdo->exec($migration);
        }
        
        return true;
    }
    
    /**
     * Create admin user
     */
    public function createAdminUser($email, $password)
    {
        $config = $this->getDatabaseConfig();
        $pdo = new PDO(
            "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']}",
            $config['username'],
            $config['password']
        );
        
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $now = date('Y-m-d H:i:s');
        
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, password, email_verified_at, is_admin, created_at, updated_at) 
            VALUES (?, ?, ?, ?, 1, ?, ?)
        ");
        
        return $stmt->execute([
            'Admin User',
            $email,
            $hashedPassword,
            $now,
            $now,
            $now
        ]);
    }
    
    /**
     * Set proper file permissions
     */
    public function setPermissions()
    {
        $directories = [
            $this->basePath . '/storage',
            $this->basePath . '/bootstrap/cache',
        ];
        
        foreach ($directories as $dir) {
            if (is_dir($dir)) {
                $this->setDirectoryPermissions($dir, 0755);
            }
        }
        
        return true;
    }
    
    /**
     * Finalize installation
     */
    public function finalize()
    {
        // Create installation flag
        file_put_contents($this->basePath . '/storage/app/installed', date('Y-m-d H:i:s'));
        
        // Remove installer files for security
        // $this->removeInstallerFiles();
        
        return true;
    }
    
    // Helper methods
    
    private function isWritable($path)
    {
        if (!file_exists($path)) {
            return mkdir($path, 0755, true);
        }
        return is_writable($path);
    }
    
    private function generateAppKey()
    {
        return 'base64:' . base64_encode(random_bytes(32));
    }
    
    private function getDatabaseConfig()
    {
        $envFile = $this->basePath . '/.env';
        if (!file_exists($envFile)) {
            throw new Exception('.env file not found');
        }
        
        $env = parse_ini_file($envFile);
        return [
            'host' => $env['DB_HOST'],
            'port' => $env['DB_PORT'],
            'database' => $env['DB_DATABASE'],
            'username' => $env['DB_USERNAME'],
            'password' => $env['DB_PASSWORD']
        ];
    }
    
    private function setDirectoryPermissions($dir, $permission)
    {
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );
        
        foreach ($iterator as $item) {
            chmod($item, $permission);
        }
    }
    
    private function getEnvironmentTemplate()
    {
        return '
APP_NAME="{{APP_NAME}}"
APP_ENV=production
APP_KEY={{APP_KEY}}
APP_DEBUG=false
APP_URL={{APP_URL}}

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST={{DB_HOST}}
DB_PORT={{DB_PORT}}
DB_DATABASE={{DB_DATABASE}}
DB_USERNAME={{DB_USERNAME}}
DB_PASSWORD={{DB_PASSWORD}}

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=database
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=localhost
MAIL_PORT=587
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@{{APP_URL}}"
MAIL_FROM_NAME="{{APP_NAME}}"

TENANCY_DRIVER=database
TENANCY_DATABASE_AUTO_DELETE=false
TENANCY_DATABASE_AUTO_RENAME=true

STRIPE_KEY={{STRIPE_KEY}}
STRIPE_SECRET={{STRIPE_SECRET}}
STRIPE_WEBHOOK_SECRET={{STRIPE_WEBHOOK}}
CASHIER_CURRENCY={{CURRENCY}}

AI_AGENTS_ENABLED=true
AI_AGENTS_MAX_PER_TENANT=10
AI_AGENTS_RATE_LIMIT=100

API_RATE_LIMIT=60
API_VERSION=v1

ADMIN_EMAIL={{ADMIN_EMAIL}}

SHARED_HOSTING=true
';
    }
    
    private function getMigrationSql()
    {
        return [
            // Users table
            "CREATE TABLE IF NOT EXISTS `users` (
                `id` bigint unsigned NOT NULL AUTO_INCREMENT,
                `name` varchar(255) NOT NULL,
                `email` varchar(255) NOT NULL,
                `email_verified_at` timestamp NULL DEFAULT NULL,
                `password` varchar(255) NOT NULL,
                `is_admin` tinyint(1) NOT NULL DEFAULT '0',
                `remember_token` varchar(100) DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `users_email_unique` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Tenants table
            "CREATE TABLE IF NOT EXISTS `tenants` (
                `id` varchar(255) NOT NULL,
                `name` varchar(255) NOT NULL,
                `domain` varchar(255) DEFAULT NULL,
                `database` varchar(255) NOT NULL,
                `plan` varchar(255) DEFAULT 'basic',
                `status` varchar(255) NOT NULL DEFAULT 'active',
                `trial_ends_at` timestamp NULL DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `tenants_domain_unique` (`domain`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Domains table
            "CREATE TABLE IF NOT EXISTS `domains` (
                `id` bigint unsigned NOT NULL AUTO_INCREMENT,
                `domain` varchar(255) NOT NULL,
                `tenant_id` varchar(255) NOT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `domains_domain_unique` (`domain`),
                KEY `domains_tenant_id_foreign` (`tenant_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Personal access tokens table (for API authentication)
            "CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
                `id` bigint unsigned NOT NULL AUTO_INCREMENT,
                `tokenable_type` varchar(255) NOT NULL,
                `tokenable_id` bigint unsigned NOT NULL,
                `name` varchar(255) NOT NULL,
                `token` varchar(64) NOT NULL,
                `abilities` text,
                `last_used_at` timestamp NULL DEFAULT NULL,
                `expires_at` timestamp NULL DEFAULT NULL,
                `created_at` timestamp NULL DEFAULT NULL,
                `updated_at` timestamp NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
                KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Failed jobs table
            "CREATE TABLE IF NOT EXISTS `failed_jobs` (
                `id` bigint unsigned NOT NULL AUTO_INCREMENT,
                `uuid` varchar(255) NOT NULL,
                `connection` text NOT NULL,
                `queue` text NOT NULL,
                `payload` longtext NOT NULL,
                `exception` longtext NOT NULL,
                `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`),
                UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Jobs table
            "CREATE TABLE IF NOT EXISTS `jobs` (
                `id` bigint unsigned NOT NULL AUTO_INCREMENT,
                `queue` varchar(255) NOT NULL,
                `payload` longtext NOT NULL,
                `attempts` tinyint unsigned NOT NULL,
                `reserved_at` int unsigned DEFAULT NULL,
                `available_at` int unsigned NOT NULL,
                `created_at` int unsigned NOT NULL,
                PRIMARY KEY (`id`),
                KEY `jobs_queue_index` (`queue`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        ];
    }
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $installer = new SaaSInstaller();
    $action = $_POST['action'] ?? '';
    
    try {
        switch ($action) {
            case 'check_requirements':
                echo json_encode([
                    'success' => true,
                    'requirements' => $installer->checkRequirements()
                ]);
                break;
                
            case 'test_database':
                $result = $installer->testDatabaseConnection($_POST);
                echo json_encode($result);
                break;
                
            case 'install':
                // Run installation steps
                $steps = [
                    'create_env' => fn() => $installer->createEnvironmentFile($_POST),
                    'run_migrations' => fn() => $installer->runMigrations(),
                    'create_admin' => fn() => $installer->createAdminUser($_POST['admin_email'], $_POST['admin_password']),
                    'set_permissions' => fn() => $installer->setPermissions(),
                    'finalize' => fn() => $installer->finalize()
                ];
                
                $results = [];
                foreach ($steps as $step => $callback) {
                    try {
                        $callback();
                        $results[$step] = ['success' => true, 'message' => "Step $step completed"];
                    } catch (Exception $e) {
                        $results[$step] = ['success' => false, 'message' => $e->getMessage()];
                        break;
                    }
                }
                
                echo json_encode(['success' => true, 'steps' => $results]);
                break;
                
            default:
                throw new Exception('Invalid action');
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}
?>
