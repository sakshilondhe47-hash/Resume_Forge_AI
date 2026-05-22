# ResumeForge AI - Windows Quick Start
# Run this batch file to set up the project

@echo off
color 0A
cls

echo.
echo ============================================
echo  ResumeForge AI - Quick Setup (Windows)
echo ============================================
echo.

echo [1/5] Checking PHP...
php -v >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] PHP is installed
) else (
    echo [ERROR] PHP not found. Please install PHP 8.0+
    goto :end
)

echo [2/5] Creating directories...
mkdir generated 2>nul
mkdir latex\generated 2>nul
mkdir logs 2>nul
echo [OK] Directories created

echo [3/5] Checking MySQL...
mysql --version >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] MySQL is installed
) else (
    echo [WARNING] MySQL not found. Ensure it's in PATH
)

echo [4/5] Checking XeLaTeX...
xelatex --version >nul 2>&1
if %errorlevel% equ 0 (
    echo [OK] XeLaTeX is installed
) else (
    echo [WARNING] XeLaTeX not found. Download from https://miktex.org
)

echo [5/5] Configuration...
echo [INFO] Edit includes/config.php with your database credentials:
echo        DB_HOST = localhost
echo        DB_USER = root
echo        DB_PASS = (your password)
echo        DB_NAME = resumeforge_ai

echo.
echo ============================================
echo  Setup Complete!
echo ============================================
echo.
echo Next Steps:
echo 1. Import database.sql into MySQL:
echo    - Open phpMyAdmin (http://localhost/phpmyadmin)
echo    - Create database: resumeforge_ai
echo    - Import: database.sql
echo.
echo 2. Run setup wizard:
echo    http://localhost/resume/setup.php
echo.
echo 3. Start building:
echo    http://localhost/resume/
echo.
echo Documentation:
echo    - README.md (Complete guide)
echo    - PROJECT_SUMMARY.md (Feature list)
echo    - database.sql (Database schema)
echo.

:end
pause
