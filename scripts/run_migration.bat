@echo off
REM Run Laravel migrations
cd /d "%~dp0.."
php artisan migrate
pause
