<?php

define('LARAVEL_START', microtime(true));

require __DIR__.'/../vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

/** @var \Illuminate\Contracts\Http\Kernel $kernel */
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Capture the HTTP request
$request = Illuminate\Http\Request::capture();

// Handle the request through the kernel
$response = $kernel->handle($request);

// Send the response
$response->send();

// Terminate kernel (cleanup)
$kernel->terminate($request, $response);