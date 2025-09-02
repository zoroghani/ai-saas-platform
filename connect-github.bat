@echo off
echo Connecting to GitHub Repository...
echo.

REM Replace 'yourusername' and 'repository-name' with your actual details
set /p GITHUB_USERNAME="Enter your GitHub username: "
set /p REPO_NAME="Enter repository name (default: ai-saas-platform): "

if "%REPO_NAME%"=="" set REPO_NAME=ai-saas-platform

echo.
echo Connecting to: https://github.com/%GITHUB_USERNAME%/%REPO_NAME%.git
echo.

REM Add GitHub as remote origin
git remote add origin https://github.com/%GITHUB_USERNAME%/%REPO_NAME%.git

REM Rename master branch to main (GitHub standard)
git branch -M main

REM Push to GitHub
echo Pushing to GitHub...
git push -u origin main

echo.
echo ✅ Successfully connected to GitHub!
echo Repository URL: https://github.com/%GITHUB_USERNAME%/%REPO_NAME%
echo.
pause
