<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function download(Order $order, string $invoiceNumber): StreamedResponse
    {
        $invoice = $order->invoices()
            ->where('number', $invoiceNumber)
            ->firstOrFail();

        $disk = Storage::disk('local');

        abort_unless($disk->exists($invoice->pdf_path), 404, 'Файл счёта не найден.');

        return $disk->download(
            $invoice->pdf_path,
            $invoice->number.'.pdf',
            ['Content-Type' => 'application/pdf'],
        );
    }
}