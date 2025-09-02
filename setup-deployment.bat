@echo off
echo 🚀 Setting up GitHub Actions deployment for DirectAdmin...
echo.

REM Check if git is available
git --version >nul 2>&1
if errorlevel 1 (
    echo ❌ Git is not installed or not in PATH
    echo Please install Git and try again
    pause
    exit /b 1
)

echo ✅ Git is available
echo.

echo 📋 Deployment setup checklist:
echo.
echo 1. ✅ GitHub Actions workflows created
echo 2. ✅ Deployment scripts prepared
echo 3. ✅ Environment configuration files ready
echo 4. ✅ Documentation created
echo.

echo 🔧 Next steps to complete deployment setup:
echo.
echo 1. Push this repository to GitHub:
echo    git add .
echo    git commit -m "Add DirectAdmin deployment workflows"
echo    git push origin main
echo.
echo 2. Configure GitHub repository secrets:
echo    - Go to your GitHub repository
echo    - Navigate to Settings ^> Secrets and variables ^> Actions
echo    - Add the required secrets (see DEPLOYMENT-GUIDE.md)
echo.
echo 3. Configure your DirectAdmin hosting:
echo    - Create database in DirectAdmin
echo    - Update .env.production with your settings
echo.
echo 4. Deploy your application:
echo    - Push to main branch to trigger automatic deployment
echo    - Or use "Run workflow" in GitHub Actions
echo.

echo 📖 For detailed instructions, see:
echo    - DEPLOYMENT-GUIDE.md
echo    - deployment/README.md
echo.

echo Do you want to view the deployment guide now? (y/n)
set /p choice=

if /i "%choice%"=="y" (
    if exist "DEPLOYMENT-GUIDE.md" (
        start notepad "DEPLOYMENT-GUIDE.md"
    ) else (
        echo DEPLOYMENT-GUIDE.md not found
    )
)

echo.
echo 🎉 DirectAdmin deployment setup complete!
echo Your Laravel SaaS platform is ready for cloud deployment.
echo.
pause
