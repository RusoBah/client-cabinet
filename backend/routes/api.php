<?php

use App\Http\Controllers\Api\InvoiceController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

Route::get(
    '/orders/{order:number}',
    [OrderController::class, 'show']
)->name('orders.show');

Route::get(
    '/orders/{order:number}/invoices/{invoiceNumber}/download',
    [InvoiceController::class, 'download']
)->name('orders.invoices.download');