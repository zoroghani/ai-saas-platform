# DirectAdmin Shared Hosting Deployment Configuration

## Required GitHub Secrets

### Production Environment
Set these secrets in your GitHub repository (Settings → Secrets and variables → Actions):

#### FTP/SFTP Configuration
- `FTP_HOST` - Your DirectAdmin server hostname (e.g., server.yourhostingprovider.com)
- `FTP_USERNAME` - Your DirectAdmin username
- `FTP_PASSWORD` - Your DirectAdmin password
- `FTP_PORT` - FTP port (usually 21 for FTP, 22 for SFTP)
- `FTP_PROTOCOL` - Either 'ftp' or 'sftp' (recommended: sftp)
- `FTP_SERVER_DIR` - Path to your domain's directory (e.g., /domains/yourdomain.com/public_html)

#### SSH Configuration (for post-deployment commands)
- `SSH_HOST` - SSH hostname (usually same as FTP_HOST)
- `SSH_USERNAME` - SSH username (usually same as FTP_USERNAME)
- `SSH_PASSWORD` - SSH password (usually same as FTP_PASSWORD)
- `SSH_PORT` - SSH port (usually 22)

#### Domain Configuration
- `DOMAIN_NAME` - Your production domain name (e.g., yourdomain.com)

### Staging Environment (Optional)
If you want a staging environment, also set:
- `STAGING_FTP_HOST`
- `STAGING_FTP_USERNAME` 
- `STAGING_FTP_PASSWORD`
- `STAGING_FTP_PORT`
- `STAGING_FTP_PROTOCOL`
- `STAGING_FTP_SERVER_DIR`
- `STAGING_SSH_HOST`
- `STAGING_SSH_USERNAME`
- `STAGING_SSH_PASSWORD`
- `STAGING_SSH_PORT`

## DirectAdmin Setup Instructions

### 1. Create Subdomain or Directory (Optional)
If you want to deploy to a subdomain or subdirectory:
1. Log into DirectAdmin
2. Go to "Subdomains" and create one (e.g., app.yourdomain.com)
3. Update `FTP_SERVER_DIR` to point to the subdomain directory

### 2. Database Setup
1. In DirectAdmin, go to "MySQL Management"
2. Create a new database and user
3. Note down the database credentials for your .env file

### 3. Environment Configuration
Create a `.env.production` file in your repository root with your production settings:

```env
APP_NAME="AI SaaS Platform"
APP_ENV=production
APP_KEY=base64:your-generated-app-key-here
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=mail.yourdomain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_mail_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="${APP_NAME}"

# Cache & Queue
CACHE_DRIVER=file
QUEUE_CONNECTION=database
SESSION_DRIVER=file

# AI API Keys
OPENAI_API_KEY=sk-your-openai-api-key
ANTHROPIC_API_KEY=sk-ant-your-anthropic-key

# Stripe Configuration
STRIPE_KEY=pk_live_your_stripe_publishable_key
STRIPE_SECRET=sk_live_your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=whsec_your_webhook_secret

# Application URLs
SANCTUM_STATEFUL_DOMAINS=yourdomain.com,www.yourdomain.com
```

## File Structure on Shared Hosting

Your DirectAdmin file structure should look like this:
```
/domains/yourdomain.com/
├── public_html/          # Your Laravel project root
│   ├── public/          # Laravel public directory  
│   │   ├── index.php    # Laravel entry point
│   │   ├── .htaccess    # Web server configuration
│   │   └── storage/     # Symlink to ../storage/app/public
│   ├── app/
│   ├── config/
│   ├── routes/
│   ├── storage/
│   ├── .env             # Environment configuration
│   └── ...other Laravel files
└── private_html/         # Not used for this setup
```

## Deployment Process

1. **Automatic Deployment**: Push to `main` branch triggers production deployment
2. **Manual Deployment**: Use "Run workflow" in GitHub Actions for custom deployments
3. **Staging**: Push to `develop` or `staging` branch deploys to staging environment

## Post-Deployment Checklist

After deployment, verify:
- [ ] Application loads without errors
- [ ] Database connection works
- [ ] File permissions are correct (755 for directories, 644 for files)
- [ ] Storage symlink exists
- [ ] SSL certificate is active
- [ ] Environment variables are set correctly
- [ ] Cron jobs are configured (if needed)

## Troubleshooting

### Common Issues:

1. **500 Internal Server Error**
   - Check storage and bootstrap/cache permissions (775)
   - Verify .env file exists and is readable
   - Check PHP error logs in DirectAdmin

2. **Database Connection Issues**
   - Verify database credentials in .env
   - Ensure database user has proper permissions
   - Check if database server allows connections

3. **File Permission Issues**
   - Run: `find . -type f -exec chmod 644 {} \;`
   - Run: `find . -type d -exec chmod 755 {} \;`
   - Run: `chmod -R 775 storage bootstrap/cache`

4. **Missing Storage Link**
   - SSH into server and run: `php artisan storage:link`
   - Or manually create symlink from public/storage to storage/app/public

## Monitoring

Set up monitoring for:
- Application uptime
- Error logs (check DirectAdmin error logs)
- Database performance
- SSL certificate expiration

## Security Recommendations

1. Keep PHP and server software updated
2. Use strong passwords for all accounts
3. Enable two-factor authentication on DirectAdmin
4. Regularly backup your database and files
5. Monitor access logs for suspicious activity
6. Keep your Laravel application and dependencies updated
