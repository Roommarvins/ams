HTU Alumni Management System - how to run locally
=================================================

Windows "php" on PATH (e.g. C:\Program Files\php-8.2.19\php.exe) has no pdo_mysql.
You will see: "could not find driver (Connection: mysql)".

Keep XAMPP MySQL running for database access.

START THE APP (one step):
  Double-click:  serve.bat
  (uses C:\xampp\php\php.exe on port 8000)

OPEN IN BROWSER:
  http://127.0.0.1:8000/

Alternative: start-server.ps1 or:
  C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8000

For artisan commands use:  artisan.bat   (not bare "php artisan")

After first deploy or avatar feature:
  artisan.bat storage:link
  artisan.bat migrate

Avatar uploads are stored in storage/app/public/avatars/
