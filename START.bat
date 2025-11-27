@echo off
REM Quick Start Script for Symfony Project
REM This script starts PostgreSQL and the Symfony server

echo ========================================
echo Starting Symfony Project
echo ========================================
echo.

REM Step 1: Start PostgreSQL
echo [1/3] Starting PostgreSQL service...
net start postgresql-x64-18 >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo ✅ PostgreSQL started
) else (
    echo ⚠️  PostgreSQL may already be running or needs manual start
)
echo.

REM Step 2: Navigate to project
echo [2/3] Navigating to project directory...
cd /d "C:\Users\ayoub\Desktop\sf7"
if %ERRORLEVEL% NEQ 0 (
    echo ❌ Could not navigate to project directory
    pause
    exit /b 1
)
echo ✅ In project directory
echo.

REM Step 3: Start Symfony server
echo [3/3] Starting Symfony development server...
echo.
echo ========================================
echo Server will be available at:
echo http://localhost:8000
echo ========================================
echo.
echo Press Ctrl+C to stop the server
echo.

C:\xampp\php\php.exe -S localhost:8000 -t public


