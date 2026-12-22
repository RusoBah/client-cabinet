<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/order', function () {
    $payload = DB::table('orders')->where('number', '853933')->value('payload');
    abort_if($payload === null, 404);

    return response($payload, 200, ['Content-Type' => 'application/json']);
});
