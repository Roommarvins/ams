# HTU AMS - start dev server with XAMPP PHP (required for pdo_mysql)
Set-Location $PSScriptRoot
Write-Host "Starting HTU AMS at http://127.0.0.1:8000 (Ctrl+C to stop)"
Write-Host "Use XAMPP PHP - system PHP lacks pdo_mysql and causes 500 errors."
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000
