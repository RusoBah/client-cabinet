<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function show(Order $order): JsonResponse
    {
        $items = $order->items;
        $invoice = $order->invoices()->latest('id')->first();

        $positions = $items->map(fn (OrderItem $item) => [
            'position' => $item->position,
            'clientName' => $item->client_name,
            'supplierName' => $item->supplier_name,
            'supplierSku' => $item->supplier_sku,
            'quantity' => $item->quantity,
            'unit' => $item->unit,
            'unitPriceKopecks' => $item->unit_price_kopecks,
            'lineTotalKopecks' => $item->unit_price_kopecks === null
                ? null
                : $item->quantity * $item->unit_price_kopecks,
            'shippingEta' => $item->shipping_eta,
            'status' => $item->status,
        ]);

        return response()->json([
            'number' => $order->number,
            'processingStatus' => $order->processing_status,
            'currency' => $order->currency,
            'processedCount' => $items->where('status', 'matched')->count(),
            'totalCount' => $items->count(),
            'totalKopecks' => $positions->sum('lineTotalKopecks'),
            'payer' => [
                'name' => $order->payer_name,
                'inn' => $order->payer_inn,
                'kpp' => $order->payer_kpp,
                'address' => $order->payer_address,
                'email' => $order->payer_email,
            ],
            'items' => $positions,
            'invoice' => $invoice === null ? null : [
                'number' => $invoice->number,
                'totalKopecks' => $invoice->total_kopecks,
                'currency' => $invoice->currency,
                'paymentStatus' => $invoice->payment_status,
                'downloadUrl' => route('orders.invoices.download', [
                    'order' => $order->number,
                    'invoiceNumber' => $invoice->number,
                ], absolute: false),
            ],
        ]);
    }
}
