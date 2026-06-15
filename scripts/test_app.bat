@echo off
REM Test Laravel application
cd /d "%~dp0.."
php scripts/test_app.php
echo.
echo Done. Press any key to exit.
pause > nul
