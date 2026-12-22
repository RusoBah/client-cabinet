<?php

use Illuminate\Http\Request;

if (PHP_SAPI === 'cli-server' && !str_starts_with($_SERVER['REQUEST_URI'], '/api/')) {
    return false;
}

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->handleRequest(Request::capture());
