<?php

putenv('APP_ENV=testing');
putenv('DB_CONNECTION=mysql');
putenv('DB_HOST=127.0.0.1');
putenv('DB_PORT=3306');
putenv('DB_DATABASE=ams_test');
putenv('DB_USERNAME=root');
putenv('DB_PASSWORD=');

$_ENV['APP_ENV'] = 'testing';
$_ENV['DB_CONNECTION'] = 'mysql';
$_ENV['DB_HOST'] = '127.0.0.1';
$_ENV['DB_PORT'] = '3306';
$_ENV['DB_DATABASE'] = 'ams_test';
$_ENV['DB_USERNAME'] = 'root';
$_ENV['DB_PASSWORD'] = '';

$_SERVER['APP_ENV'] = 'testing';
$_SERVER['DB_CONNECTION'] = 'mysql';
$_SERVER['DB_HOST'] = '127.0.0.1';
$_SERVER['DB_PORT'] = '3306';
$_SERVER['DB_DATABASE'] = 'ams_test';
$_SERVER['DB_USERNAME'] = 'root';
$_SERVER['DB_PASSWORD'] = '';

require __DIR__.'/../vendor/autoload.php';
