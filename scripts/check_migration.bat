@echo off
REM Check migration status
cd /d "%~dp0.."
php artisan migrate:status
pause
