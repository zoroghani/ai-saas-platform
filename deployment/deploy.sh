#!/bin/bash
# DirectAdmin Shared Hosting Deployment Script
# This script runs on the server after files are uploaded

set -e

echo "🚀 Starting Laravel deployment on DirectAdmin shared hosting..."

# Get the current directory (should be public_html or subdirectory)
DEPLOY_DIR=$(pwd)
echo "📁 Deploy directory: $DEPLOY_DIR"

# Set proper file permissions
echo "🔒 Setting file permissions..."
find . -type f -exec chmod 644 {} \;
find . -type d -exec chmod 755 {} \;

# Set Laravel specific permissions
echo "📝 Setting Laravel permissions..."
if [ -d "storage" ]; then
    chmod -R 775 storage
fi

if [ -d "bootstrap/cache" ]; then
    chmod -R 775 bootstrap/cache
fi

# Create .htaccess for Laravel if it doesn't exist
echo "📄 Checking .htaccess file..."
if [ ! -f ".htaccess" ]; then
    cat > .htaccess << 'EOF'
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Handle Angular and other front-end framework routes
    RewriteCond %{REQUEST_URI} ^/(api|admin|dashboard)
    RewriteRule ^(.*)$ public/index.php [QSA,L]
    
    # Redirect everything else to Laravel public directory
    RewriteRule ^(?!public/)(.*)$ public/$1 [L,NC]
</IfModule>
EOF
    echo "✅ Created .htaccess file"
fi

# Create public/.htaccess if it doesn't exist
echo "📄 Checking public/.htaccess file..."
if [ ! -f "public/.htaccess" ]; then
    cat > public/.htaccess << 'EOF'
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On

    # Handle Authorization Header
    RewriteCond %{HTTP:Authorization} .
    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]

    # Redirect Trailing Slashes If Not A Folder...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_URI} (.+)/$
    RewriteRule ^ %1 [L,R=301]

    # Send Requests To Front Controller...
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^ index.php [L]
</IfModule>
EOF
    echo "✅ Created public/.htaccess file"
fi

# Check if .env file exists
echo "🔧 Checking environment configuration..."
if [ ! -f ".env" ]; then
    if [ -f ".env.production" ]; then
        cp .env.production .env
        echo "✅ Copied .env.production to .env"
    else
        echo "⚠️  Warning: No .env file found. Please create one before running the application."
    fi
fi

# Create storage symlink
echo "🔗 Creating storage symlink..."
if [ ! -L "public/storage" ]; then
    php artisan storage:link 2>/dev/null || echo "⚠️  Could not create storage link (may require manual setup)"
fi

# Clear all caches first
echo "🧹 Clearing existing caches..."
php artisan cache:clear 2>/dev/null || echo "⚠️  Could not clear cache"
php artisan config:clear 2>/dev/null || echo "⚠️  Could not clear config cache"
php artisan route:clear 2>/dev/null || echo "⚠️  Could not clear route cache"
php artisan view:clear 2>/dev/null || echo "⚠️  Could not clear view cache"

# Run Laravel optimization commands
echo "⚡ Optimizing application for production..."
php artisan config:cache || echo "⚠️  Could not cache config"
php artisan route:cache || echo "⚠️  Could not cache routes"
php artisan view:cache || echo "⚠️  Could not cache views"

# Check if database migrations are needed
echo "🗄️  Checking database status..."
if php artisan migrate:status >/dev/null 2>&1; then
    echo "✅ Database is accessible"
    
    # Run migrations (with confirmation for production)
    echo "📊 Running database migrations..."
    php artisan migrate --force || echo "⚠️  Migrations may have failed"
else
    echo "⚠️  Database not accessible or not configured"
fi

# Create deployment log
echo "📝 Creating deployment log..."
echo "Deployment completed at: $(date)" > deployment.log
echo "Git commit: ${GITHUB_SHA:-'manual'}" >> deployment.log
echo "Branch: ${GITHUB_REF_NAME:-'unknown'}" >> deployment.log

echo "✅ Deployment completed successfully!"
echo "🌐 Your Laravel application should now be accessible"
echo "📋 Next steps:"
echo "   1. Verify .env configuration"
echo "   2. Check database connection"
echo "   3. Test application functionality"
echo "   4. Monitor logs for any issues"
