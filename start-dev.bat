@echo off
echo Starting SaaS Platform Development Server...
echo.

REM Check if composer is installed
where composer >nul 2>nul
if %errorlevel% neq 0 (
    echo Error: Composer not found. Please install Composer first.
    pause
    exit /b 1
)

REM Check if PHP is installed
where php >nul 2>nul
if %errorlevel% neq 0 (
    echo Error: PHP not found. Please install PHP first.
    pause
    exit /b 1
)

REM Install dependencies if vendor folder doesn't exist
if not exist "vendor" (
    echo Installing Composer dependencies...
    composer install --no-dev --optimize-autoloader
    echo.
)

REM Generate app key if not exists
if not exist ".env" (
    echo Creating environment file...
    copy .env.example .env
    php artisan key:generate
    echo.
)

REM Clear any existing installation lock
if exist "storage\app\installed.lock" (
    echo Removing existing installation lock for development...
    del "storage\app\installed.lock"
    echo.
)

REM Start the development server
echo Starting Laravel development server on http://localhost:8000
echo Visit http://localhost:8000/onboarding to start the setup wizard
echo.
echo Press Ctrl+C to stop the server
echo.

php artisan serve --host=0.0.0.0 --port=8000
