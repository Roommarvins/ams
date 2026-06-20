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

First-time setup (after creating ams_db in phpMyAdmin):
  artisan.bat migrate
  artisan.bat db:seed

TEST DATABASE (PHPUnit):
  Create database in phpMyAdmin:  CREATE DATABASE ams_test;
  phpunit.xml uses DB_DATABASE=ams_test (see .env.testing or phpunit.xml).
  Run migrations against test DB:
    set APP_ENV=testing
    artisan.bat migrate
  Or:  C:\xampp\php\php.exe vendor\bin\phpunit

Demo logins (password for all: password):
  admin@htu.edu.gh
  alumni@htu.edu.gh
  0325060001@htu.edu.gh   (student; use this email on the login form)

After first deploy or avatar feature:
  artisan.bat storage:link
  artisan.bat migrate

Avatar uploads are stored in storage/app/public/avatars/
