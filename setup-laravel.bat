@echo off
echo ==========================================
echo   Laravel Multi-Tenant Platform Setup
echo ==========================================
echo.

REM Navigate to project directory
cd /d "%~dp0"

echo [1/6] Checking PHP and Composer...
php --version
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: PHP is not installed or not in PATH.
    echo Please run 'install-php-composer.bat' first.
    pause
    exit /b 1
)

composer --version
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Composer is not installed or not in PATH.
    echo Please run 'install-php-composer.bat' first.
    pause
    exit /b 1
)
echo.

echo [2/6] Installing Laravel dependencies...
composer install --no-interaction --prefer-dist
if %ERRORLEVEL% NEQ 0 (
    echo ERROR: Failed to install composer dependencies.
    pause
    exit /b 1
)
echo.

echo [3/6] Setting up environment configuration...
if not exist ".env" (
    copy ".env.example" ".env"
    echo Environment file created from template.
) else (
    echo Environment file already exists.
)
echo.

echo [4/6] Generating application key...
php artisan key:generate --ansi
echo.

echo [5/6] Setting up storage and cache directories...
if not exist "storage\logs" mkdir "storage\logs"
if not exist "bootstrap\cache" mkdir "bootstrap\cache"
php artisan storage:link
php artisan config:cache
php artisan route:cache
echo.

echo [6/6] Setting up database...
echo Please configure your .env file with database credentials before running migrations.
echo.
echo Next steps:
echo 1. Configure your .env file (database, mail, etc.)
echo 2. Run: php artisan migrate
echo 3. Run: php artisan tenancy:install
echo 4. Start development server: php artisan serve
echo.
echo ==========================================
echo   Setup completed successfully!
echo ==========================================
pause
