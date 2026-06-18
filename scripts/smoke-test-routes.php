<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = ['/', '/login', '/register'];

foreach ($routes as $uri) {
    $request = Illuminate\Http\Request::create($uri, 'GET');
    $response = $app->handle($request);
    echo "{$uri} => {$response->getStatusCode()}\n";
    $app->instance('request', Illuminate\Http\Request::create('/'));
}
