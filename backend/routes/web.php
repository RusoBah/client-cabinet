<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\OrderController;


Route::view('/', 'cabinet')->name('cabinet');

Route::redirect('/cabinet', '/');

