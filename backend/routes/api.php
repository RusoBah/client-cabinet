<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InvoiceController;

Route::get('/orders/{order:number}', [OrderController::class, 'show']);
Route::get('/orders/{order:number}/invoices/{invoiceNumber}/download',
    [InvoiceController::class, 'download'],
    )->name('orders.invoices.download');