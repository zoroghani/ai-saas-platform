#!/bin/bash
# Shared Hosting Pre-deployment Script
# Run this script to prepare your codebase for shared hosting deployment

echo "🚀 Preparing Laravel project for shared hosting deployment..."

# Create necessary directories if they don't exist
echo "📁 Creating required directories..."
mkdir -p storage/app/public
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions  
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

# Set initial permissions
echo "🔒 Setting initial permissions..."
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# Create .htaccess files for shared hosting
echo "📄 Creating .htaccess files..."

# Root .htaccess (redirects to public directory)
cat > .htaccess << 'EOF'
# Laravel Shared Hosting Configuration
<IfModule mod_rewrite.c>
    RewriteEngine On
    
    # Redirect to public directory
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>

# Deny access to sensitive files
<FilesMatch "(^#.*#|\.(bak|conf|dist|fla|in[ci]|log|psd|sh|sql|sw[op])|~)$">
    Order allow,deny
    Deny from all
    Satisfy All
</FilesMatch>

# Deny access to Laravel directories
RedirectMatch 403 ^/(.*/)?\.
RedirectMatch 403 ^/(app|bootstrap|config|database|resources|routes|storage|tests|vendor)/.*$
EOF

# Public directory .htaccess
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

# Security Headers
<IfModule mod_headers.c>
    Header always set X-Frame-Options DENY
    Header always set X-Content-Type-Options nosniff
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Deny access to sensitive files
<Files .env>
    Order allow,deny
    Deny from all
</Files>
EOF

# Create index.php for shared hosting (in case public directory routing doesn't work)
cat > index.php << 'EOF'
<?php
/**
 * Laravel - A PHP Framework For Web Artisans
 * Shared Hosting Entry Point
 */

// Check if we're in the public directory already
if (basename(__DIR__) === 'public' || file_exists(__DIR__ . '/public/index.php')) {
    // We're in the root, redirect to public
    if (!file_exists(__DIR__ . '/public/index.php')) {
        die('Laravel installation not found. Please ensure all files are uploaded correctly.');
    }
    
    // Include the actual Laravel entry point
    require_once __DIR__ . '/public/index.php';
} else {
    die('Please access the application through the public directory.');
}
EOF

# Create a deployment checklist
cat > DEPLOYMENT-CHECKLIST.md << 'EOF'
# Deployment Checklist for DirectAdmin Shared Hosting

## Before Deployment
- [ ] Set up database in DirectAdmin
- [ ] Configure GitHub repository secrets
- [ ] Update .env.production with correct values
- [ ] Test the application locally

## During Deployment
- [ ] Push code to main branch (triggers deployment)
- [ ] Monitor GitHub Actions for deployment status
- [ ] Check deployment logs for errors

## After Deployment
- [ ] Verify application loads without errors
- [ ] Test user registration and login
- [ ] Verify database connectivity
- [ ] Check file permissions (755 dirs, 644 files)
- [ ] Ensure storage symlink exists
- [ ] Test AI agent functionality
- [ ] Verify Stripe integration (if applicable)
- [ ] Check email functionality
- [ ] Monitor error logs

## Troubleshooting
If you encounter issues:
1. Check DirectAdmin error logs
2. Verify .env file settings
3. Ensure file permissions are correct
4. Check database connectivity
5. Verify PHP version compatibility (8.1+)

## Support
For deployment issues, check:
- GitHub Actions logs
- DirectAdmin error logs
- Laravel logs in storage/logs/
EOF

echo "✅ Shared hosting preparation completed!"
echo ""
echo "📋 Next steps:"
echo "1. Configure your GitHub repository secrets"
echo "2. Update .env.production with your settings"  
echo "3. Push to main branch to trigger deployment"
echo "4. Follow the deployment checklist"
