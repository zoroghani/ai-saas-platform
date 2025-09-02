@echo off
echo ==========================================
echo   Multi-Tenant SaaS Platform Setup
echo   Development Environment Installation
echo ==========================================
echo.

echo [1/4] Checking system requirements...
echo.

REM Check if Chocolatey is installed
where choco >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    echo Installing Chocolatey package manager...
    powershell -NoProfile -InputFormat None -ExecutionPolicy Bypass -Command "iex ((New-Object System.Net.WebClient).DownloadString('https://chocolatey.org/install.ps1'))" && SET "PATH=%PATH%;%ALLUSERSPROFILE%\chocolatey\bin"
    echo Chocolatey installed successfully!
    echo.
) else (
    echo Chocolatey is already installed.
    echo.
)

echo [2/4] Installing PHP 8.1+...
choco install php --version=8.1.29 -y
echo PHP installation completed.
echo.

echo [3/4] Installing Composer...
choco install composer -y
echo Composer installation completed.
echo.

echo [4/4] Installing Git (if not present)...
where git >nul 2>nul
if %ERRORLEVEL% NEQ 0 (
    choco install git -y
    echo Git installation completed.
) else (
    echo Git is already installed.
)
echo.

echo ==========================================
echo   Refreshing Environment Variables
echo ==========================================
echo Please close this terminal and open a new one after installation.
echo Then run 'setup-laravel.bat' to continue with Laravel setup.
echo.
pause
