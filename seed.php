<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

DB::statement('CREATE TABLE IF NOT EXISTS orders (number VARCHAR(32) PRIMARY KEY, payload JSON NOT NULL)');
$payload = file_get_contents(base_path('dist/materials/order.json'));
$number = json_decode($payload, true, flags: JSON_THROW_ON_ERROR)['number'];
DB::table('orders')->updateOrInsert(compact('number'), compact('payload'));
