<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'cabinet')->name('cabinet');

Route::redirect('/cabinet', '/');

