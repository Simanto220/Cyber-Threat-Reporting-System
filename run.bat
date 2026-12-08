@echo off
title CyberShield SOC - Local PHP Server
cd /d "%~dp0"

where php >nul 2>&1
if errorlevel 1 (
    echo [ERROR] PHP was not found in your system PATH.
    echo Please install PHP or add php.exe to PATH and try again.
    pause
    exit /b 1
)

echo ============================================================
echo   CyberShield SOC - Cyber Threat Reporting System
echo ============================================================
echo   Home / Report Form : http://127.0.0.1:5000
echo   Track Report       : http://127.0.0.1:5000/track.php
echo   Admin Login        : http://127.0.0.1:5000/login.php
echo ============================================================
echo   Press Ctrl + C or close this window to stop the server.
echo.

start "" /b cmd /c "timeout /t 1 /nobreak >nul && start "" http://127.0.0.1:5000"
php -S 127.0.0.1:5000
pause
