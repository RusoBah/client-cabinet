<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $fixtures = database_path('seeders/fixtures');
        $data = json_decode(
            file_get_contents($fixtures.'/order.json'),
            true,
            flags: JSON_THROW_ON_ERROR,
        );

        $payer = $data['payer'];
        $invoice = $data['invoice'];
        $pdfPath = 'invoices/'.$invoice['filename'];

        $pdf = file_get_contents($fixtures.'/'.$invoice['filename']);

        if ($pdf === false || ! Storage::disk('local')->put($pdfPath, $pdf)) {
            throw new RuntimeException('Не удалось сохранить учебный PDF-счёт.');
        }

        DB::transaction(function () use ($data, $payer, $invoice, $pdfPath): void {
            $order = Order::updateOrCreate(
                ['number' => $data['number']],
                [
                    'processing_status' => 'partially_matched',
                    'currency' => $data['currency'],
                    'payer_name' => $payer['name'],
                    'payer_inn' => $payer['inn'],
                    'payer_kpp' => $payer['kpp'],
                    'payer_address' => $payer['address'],
                    'payer_email' => $payer['email'],
                ],
            );

            foreach ($data['items'] as $item) {
                $order->items()->updateOrCreate(
                    ['position' => $item['id']],
                    [
                        'client_name' => $item['clientName'],
                        'supplier_name' => $item['supplierName'],
                        'supplier_sku' => $item['supplierSku'],
                        'quantity' => $item['quantity'],
                        'unit' => $item['unit'],
                        'unit_price_kopecks' => $item['unitPriceKopecks'],
                        'shipping_eta' => $item['shippingEta'],
                        'status' => $item['status'],
                    ],
                );
            }

            $order->invoices()->updateOrCreate(
                ['number' => $invoice['number']],
                [
                    'total_kopecks' => $data['totalKopecks'],
                    'currency' => $data['currency'],
                    'payment_status' => $data['paymentStatus'],
                    'pdf_path' => $pdfPath,
                ],
            );
        });
    }
}