# 🚀 Setup Guide - AI SaaS Platform

This comprehensive guide will help you set up the AI SaaS Platform from development to production deployment.

## 📋 **Table of Contents**

- [System Requirements](#-system-requirements)
- [Quick Start](#-quick-start)
- [Environment Configuration](#-environment-configuration)
- [Database Setup](#-database-setup)
- [Frontend Setup](#-frontend-setup)
- [Analytics Configuration](#-analytics-configuration)
- [API Setup](#-api-setup)
- [Testing](#-testing)
- [Production Deployment](#-production-deployment)
- [Troubleshooting](#-troubleshooting)

---

## 💻 **System Requirements**

### **Minimum Requirements**
- **PHP**: 8.1+ with extensions: BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML, GD
- **Database**: MySQL 8.0+ or PostgreSQL 13+
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **Memory**: 2GB RAM minimum
- **Storage**: 10GB available space
- **Node.js**: 16+ (for frontend asset compilation)

### **Recommended Requirements**
- **PHP**: 8.2 with OPcache enabled
- **Database**: MySQL 8.0+ with InnoDB storage engine
- **Memory**: 4GB+ RAM
- **Storage**: 50GB+ SSD storage
- **Web Server**: Nginx with PHP-FPM
- **Cache**: Redis 6.0+

---

## ⚡ **Quick Start**

### **1. Clone Repository**
```bash
git clone https://github.com/yourcompany/ai-saas-platform.git
cd ai-saas-platform
```

### **2. Install Dependencies**
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Copy environment file
cp .env.example .env
```

### **3. Configure Basic Environment**
```bash
# Generate application key
php artisan key:generate

# Set basic configuration in .env
APP_NAME="AI SaaS Platform"
APP_ENV=local
APP_DEBUG=true
DB_DATABASE=ai_saas_platform
```

### **4. Setup Database**
```bash
# Create database (MySQL example)
mysql -u root -p
CREATE DATABASE ai_saas_platform CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed
```

### **5. Build Frontend Assets**
```bash
# Development build
npm run dev

# Or for production
npm run build
```

### **6. Start Development Server**
```bash
php artisan serve
```

🎉 **Access your application at**: `http://localhost:8000`

---

## 🌍 **Environment Configuration**

### **Complete .env Configuration**

```env
# =============================================================================
# APPLICATION SETTINGS
# =============================================================================
APP_NAME="AI SaaS Platform"
APP_ENV=local
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
APP_DEBUG=true
APP_URL=http://localhost:8000

# =============================================================================
# DATABASE CONFIGURATION
# =============================================================================
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_saas_platform
DB_USERNAME=your_username
DB_PASSWORD=your_password

# =============================================================================
# CACHE & SESSION CONFIGURATION
# =============================================================================
BROADCAST_DRIVER=log
CACHE_DRIVER=redis
FILESYSTEM_DISK=local
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis
SESSION_LIFETIME=120

# =============================================================================
# REDIS CONFIGURATION
# =============================================================================
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# =============================================================================
# AI MODEL CONFIGURATION
# =============================================================================
OPENAI_API_KEY=sk-your-openai-api-key
OPENAI_ORGANIZATION=org-your-organization-id
ANTHROPIC_API_KEY=sk-ant-your-anthropic-key

# Default AI model settings
AI_DEFAULT_MODEL=gpt-4
AI_MAX_TOKENS=4096
AI_TEMPERATURE=0.7

# =============================================================================
# STRIPE PAYMENT CONFIGURATION
# =============================================================================
STRIPE_KEY=pk_test_your_stripe_publishable_key
STRIPE_SECRET=sk_test_your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret

# =============================================================================
# EMAIL CONFIGURATION
# =============================================================================
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@yourdomain.com"
MAIL_FROM_NAME="${APP_NAME}"

# =============================================================================
# ANALYTICS CONFIGURATION
# =============================================================================
ANALYTICS_ENABLED=true
ANALYTICS_CACHE_TTL=3600
ANALYTICS_RETENTION_DAYS=365

# =============================================================================
# API CONFIGURATION
# =============================================================================
API_RATE_LIMIT_PER_MINUTE=60
API_RATE_LIMIT_BURST=10
JWT_SECRET=your-jwt-secret-key
JWT_TTL=1440

# =============================================================================
# THEME & UI CONFIGURATION
# =============================================================================
THEME_DEFAULT=light
UI_ANIMATIONS_ENABLED=true
CHARTS_THEME_SYNC=true

# =============================================================================
# WEBHOOK CONFIGURATION
# =============================================================================
WEBHOOK_TIMEOUT=30
WEBHOOK_MAX_RETRIES=3
WEBHOOK_RETRY_DELAY=5
```

---

## 🗄️ **Database Setup**

### **MySQL Setup**

#### **Create Database**
```sql
-- Connect to MySQL
mysql -u root -p

-- Create database
CREATE DATABASE ai_saas_platform 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Create dedicated user (recommended)
CREATE USER 'saas_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON ai_saas_platform.* TO 'saas_user'@'localhost';
FLUSH PRIVILEGES;
```

### **Run Migrations**

```bash
# Check migration status
php artisan migrate:status

# Run all migrations
php artisan migrate

# Run with sample data
php artisan migrate --seed
```

---

## 🎨 **Frontend Setup**

### **Modern UI Features**
This platform includes a completely redesigned frontend with:

- **Dark/Light Theme System**: Complete theme toggle with localStorage persistence
- **Responsive Design**: Mobile-first approach using Tailwind CSS 3.x
- **Interactive Charts**: Chart.js integration with real-time analytics
- **Alpine.js Components**: Reactive components without complex build processes
- **Professional Landing Pages**: Home, about, contact, features, pricing
- **Modern Authentication**: Beautiful login, register, and password reset forms

### **Asset Compilation**

#### **Development Mode**
```bash
# Watch for changes and auto-compile
npm run dev
```

#### **Production Mode**
```bash
# Build optimized assets
npm run build
```

### **Theme Configuration**
The theme system automatically:
- Saves user preference in localStorage
- Applies theme to charts and visualizations
- Provides smooth transitions between themes
- Works across all pages and components

---

## 📊 **Analytics Configuration**

### **Comprehensive Analytics System**
The platform includes dual-layer analytics:

#### **Tenant Analytics** (`AnalyticsController`)
- **Overview Metrics**: API calls, success rates, costs, active agents
- **Usage Trends**: Time-series data with interactive charts
- **Workflow Performance**: Success rates and execution times
- **AI Model Usage**: Distribution across GPT-4, Claude-3, GPT-3.5
- **Error Analysis**: Categorized errors with troubleshooting insights
- **Geographic Data**: Global usage distribution mapping
- **Resource Utilization**: CPU, memory, storage monitoring
- **Team Activity**: User engagement and collaboration metrics
- **Cost Breakdown**: Detailed cost analysis by feature/model
- **AI Insights**: Automated recommendations and optimizations

#### **Admin Analytics** (`AdminAnalyticsController`)
- **Platform Overview**: Total tenants, MRR, growth metrics
- **Tenant Metrics**: Performance rankings with health scores
- **Revenue Analytics**: MRR trends with forecasting capabilities
- **Top Tenants**: Revenue rankings and usage patterns
- **System Performance**: Response times, uptime monitoring
- **AI Usage Costs**: Platform-wide AI spending analysis
- **Geographic Distribution**: Global tenant distribution
- **Feature Adoption**: Usage rates across the platform
- **Support Metrics**: Ticket volume and resolution trends
- **Strategic Insights**: Business intelligence recommendations

### **Interactive Dashboards**
- **Real-time Updates**: Charts update automatically
- **Theme Integration**: Colors adapt to light/dark themes
- **Mobile Responsive**: Optimized for all screen sizes
- **Export Capabilities**: PDF, Excel, CSV export options

### **Analytics Automation**
```bash
# Add to crontab for automated processing
*/5 * * * * cd /path/to/project && php artisan analytics:process-realtime
0 * * * * cd /path/to/project && php artisan analytics:aggregate-hourly
0 0 * * * cd /path/to/project && php artisan analytics:aggregate-daily
```

---

## 🔌 **API Setup**

### **Comprehensive REST API**
The platform provides a complete REST API with:

#### **Authentication Methods**
- **JWT Bearer Tokens**: For application integrations
- **API Keys**: For server-to-server communication
- **Session-based**: For web interface interactions

#### **Core API Endpoints**
```bash
# Authentication
POST   /api/v1/auth/login         # User authentication
POST   /api/v1/auth/logout        # Session termination
POST   /api/v1/auth/refresh       # Token refresh

# AI Agents
GET    /api/v1/agents             # List AI agents
POST   /api/v1/agents             # Create AI agent
GET    /api/v1/agents/{id}        # Get agent details
PUT    /api/v1/agents/{id}        # Update agent
DELETE /api/v1/agents/{id}        # Delete agent
POST   /api/v1/agents/{id}/execute # Execute agent task

# Analytics
GET    /api/v1/analytics          # Tenant analytics
GET    /api/v1/admin/analytics    # Admin analytics (admin only)

# User Management
GET    /api/v1/users/profile      # Get user profile
PUT    /api/v1/users/profile      # Update profile
POST   /api/v1/users/avatar       # Upload avatar

# Billing & Subscriptions
GET    /api/v1/billing/subscription    # Get subscription status
POST   /api/v1/billing/subscribe       # Create subscription
PUT    /api/v1/billing/subscription    # Update subscription
DELETE /api/v1/billing/subscription    # Cancel subscription

# System
GET    /api/v1/health             # Health check
GET    /api/v1/status             # System status
```

### **API Authentication Setup**
```bash
# Generate JWT secret
php artisan jwt:secret

# Create API keys for users
php artisan tinker
$user = User::find(1);
$apiKey = $user->createApiKey('My Application');
```

### **Rate Limiting**
Rate limits by subscription tier:
- **Starter**: 60 requests/minute
- **Pro**: 200 requests/minute  
- **Enterprise**: 1000 requests/minute

### **API Testing**
```bash
# Test health endpoint
curl -X GET http://localhost:8000/api/v1/health

# Test authenticated endpoint
curl -X GET http://localhost:8000/api/v1/agents \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Accept: application/json"

# Execute AI agent
curl -X POST http://localhost:8000/api/v1/agents/1/execute \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "input": {
      "message": "Hello, world!",
      "context": {"user_id": "123"}
    }
  }'
```

---

## 🧪 **Testing**

### **Comprehensive Test Suite**

#### **Run All Tests**
```bash
# Run complete test suite
php artisan test

# Run with coverage report
php artisan test --coverage

# Run specific test categories
php artisan test --testsuite=Unit
php artisan test --testsuite=Feature
```

#### **Frontend Testing**
```bash
# Run JavaScript tests
npm run test

# Run with watch mode
npm run test:watch
```

#### **API Testing**
```bash
# Test API endpoints specifically
php artisan test --filter=Api
```

### **Test Categories**

#### **Unit Tests** - Individual component testing
- Model validation and relationships
- Service class functionality
- Utility function accuracy

#### **Feature Tests** - Full workflow testing
- User registration and authentication
- AI agent creation and execution
- Analytics data processing
- Payment processing workflows

#### **API Tests** - Endpoint validation
- Authentication and authorization
- Request/response validation
- Error handling verification
- Rate limiting functionality

---

## 🚀 **Production Deployment**

### **Pre-Deployment Checklist**
- [ ] Production `.env` file configured with secure values
- [ ] SSL certificate installed and configured
- [ ] Database credentials secured and tested
- [ ] Dependencies installed (`composer install --no-dev --optimize-autoloader`)
- [ ] Frontend assets built (`npm run build`)
- [ ] Application optimized (`php artisan optimize`)
- [ ] Database migrated (`php artisan migrate --force`)
- [ ] File permissions set correctly
- [ ] Queue workers configured
- [ ] Scheduled tasks configured in crontab

### **Server Configuration**

#### **Nginx Configuration** (Recommended)
```nginx
server {
    listen 443 ssl http2;
    server_name yourdomain.com;
    root /var/www/ai-saas-platform/public;
    index index.php;

    # SSL Configuration
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    # Security Headers
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header X-Content-Type-Options "nosniff" always;

    # PHP Processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Static Assets
    location ~* \.(css|js|png|jpg|jpeg|gif|ico|svg|webp|woff|woff2)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # Laravel Routes
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

### **Production Optimization**
```bash
# Production optimization sequence
composer install --no-dev --optimize-autoloader
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### **Queue Workers Setup**
```bash
# Install supervisor
sudo apt install supervisor

# Configure worker
sudo vim /etc/supervisor/conf.d/laravel-worker.conf

[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ai-saas-platform/artisan queue:work redis --sleep=3 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=4
```

### **Scheduled Tasks**
```bash
# Add to system crontab
sudo crontab -e

# Laravel scheduler
* * * * * cd /var/www/ai-saas-platform && php artisan schedule:run >> /dev/null 2>&1
```

### **Monitoring & Logging**
```bash
# Setup log rotation
sudo vim /etc/logrotate.d/laravel

/var/www/ai-saas-platform/storage/logs/*.log {
    daily
    rotate 14
    compress
    missingok
    notifempty
}
```

---

## 🔧 **Troubleshooting**

### **Common Issues & Solutions**

#### **Permission Issues**
```bash
# Fix file permissions
sudo chown -R www-data:www-data /var/www/ai-saas-platform
sudo chmod -R 755 /var/www/ai-saas-platform
sudo chmod -R 775 /var/www/ai-saas-platform/storage
sudo chmod -R 775 /var/www/ai-saas-platform/bootstrap/cache
```

#### **Cache Issues**
```bash
# Clear all application caches
php artisan optimize:clear
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Clear Redis cache (if using Redis)
redis-cli FLUSHALL
```

#### **Database Connection Issues**
```bash
# Test database connection
php artisan tinker
DB::connection()->getPdo();

# Check MySQL service
sudo systemctl status mysql
sudo systemctl restart mysql
```

#### **Frontend Asset Issues**
```bash
# Clear npm cache
npm cache clean --force

# Reinstall dependencies
rm -rf node_modules package-lock.json
npm install

# Rebuild assets
npm run build
```

#### **Queue Worker Issues**
```bash
# Restart queue workers
sudo supervisorctl restart laravel-worker:*

# Check queue status
php artisan queue:monitor

# Clear failed jobs
php artisan queue:flush
```

### **Performance Debugging**

#### **Slow Database Queries**
```bash
# Enable query logging in .env
DB_LOG_QUERIES=true

# Check logs
tail -f storage/logs/laravel.log | grep "Query"
```

#### **Memory Usage**
```bash
# Check PHP memory limit
php -i | grep memory_limit

# Monitor application memory
php artisan tinker
echo memory_get_usage(true);
```

#### **Application Logs**
```bash
# View latest logs
tail -f storage/logs/laravel.log

# Search for specific errors
grep "ERROR" storage/logs/laravel.log

# View analytics-specific logs
grep "Analytics" storage/logs/laravel.log
```

---

## 📞 **Support & Resources**

### **Documentation**
- **API Reference**: [docs/api/API_DOCUMENTATION.md](docs/api/API_DOCUMENTATION.md)
- **Project Status**: [PROJECT-STATUS.md](PROJECT-STATUS.md)
- **Changelog**: [CHANGELOG.md](CHANGELOG.md)

### **Key Features Overview**
- ✅ **Modern Frontend**: Professional UI with dark/light themes
- ✅ **Advanced Analytics**: Comprehensive business intelligence
- ✅ **Complete API**: REST API with detailed documentation
- ✅ **Multi-tenant Architecture**: Secure tenant isolation
- ✅ **AI Integration**: Multiple AI model support
- ✅ **Payment Processing**: Stripe integration with subscriptions
- ✅ **Real-time Dashboard**: Live analytics and monitoring

### **Useful Commands Reference**
```bash
# Development
php artisan serve                # Start development server
npm run dev                      # Watch and compile assets
php artisan tinker              # Interactive PHP shell

# Database
php artisan migrate             # Run migrations
php artisan migrate:rollback    # Rollback migrations
php artisan db:seed            # Seed database

# Cache Management
php artisan cache:clear        # Clear application cache
php artisan optimize           # Optimize for production
php artisan optimize:clear     # Clear all optimizations

# Queue Management
php artisan queue:work         # Start queue worker
php artisan queue:restart      # Restart queue workers
php artisan queue:monitor      # Monitor queues

# Analytics
php artisan analytics:process  # Process analytics data
php artisan analytics:report   # Generate analytics report

# Testing
php artisan test              # Run test suite
npm run test                  # Run frontend tests
```

---

**🎉 Congratulations! Your AI SaaS Platform is now ready for production use.**

*This modern, feature-rich platform includes everything needed for a professional SaaS business: beautiful UI, comprehensive analytics, complete API integration, and enterprise-grade security.*
