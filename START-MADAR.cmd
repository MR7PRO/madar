@echo off
setlocal
cd /d "%~dp0" || exit /b 1
where php >nul 2>&1
if errorlevel 1 if exist "C:\xampp\php\php.exe" set "PATH=C:\xampp\php;%PATH%"
where php >nul 2>&1
if errorlevel 1 (
    echo PHP not found. Add PHP 8.2 or later to PATH or check XAMPP.
    pause
    exit /b 11
)
php start.php
set "RESULT=%ERRORLEVEL%"
if not "%RESULT%"=="0" echo Check docs\installation.md for the first failure.
pause
exit /b %RESULT%
