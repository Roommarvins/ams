@echo off
cd /d "%~dp0"
REM HTU AMS: use XAMPP PHP (pdo_sqlite / pdo_mysql). Matches APP_URL port 8000.
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000 %*
