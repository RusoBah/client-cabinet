<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;


Route::get('/', function () {
    return view('welcome');
});
Route::view('/cabinet', 'cabinet');

Route::get('/orders/{order:number}', [OrderController::class, 'show']);