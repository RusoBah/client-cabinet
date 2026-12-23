<?php

namespace Tests\Feature;

use Database\Seeders\DemoOrderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Override;
use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    private const ORDER_URL = '/api/orders/853933';
    /*
        Подготовка данных
    */

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->seed(DemoOrderSeeder::class);
    }

    /**
     * Проверка получения заявки по её номеру.
     */
    public function test_order_can_be_retrieved(): void
    {
        $response = $this->getJson(self::ORDER_URL);

        $response
            ->assertOk()
            ->assertJsonPath('number', '853933')
            ->assertJsonPath('processingStatus', 'partially_matched')
            ->assertJsonPath('currency', 'RUB')
            ->assertJsonPath('invoice.number', 'DEMO-853933')
            ->assertJsonPath('invoice.paymentStatus', 'unpaid')
            ->assertJsonPath(
                'invoice.downloadUrl',
                '/api/orders/853933/invoices/DEMO-853933/download'
            );
    }

    /**
     * Проверяет реквизиты покупателя.
     */
    public function test_order_contains_correct_payer_details(): void
    {
        $response = $this->getJson(self::ORDER_URL);

        $response
            ->assertOk()
            ->assertJsonPath('payer.name', 'ООО Учебный покупатель')
            ->assertJsonPath('payer.inn', '0000000000')
            ->assertJsonPath('payer.kpp', '000000000')
            ->assertJsonPath('payer.address', 'Учебный адрес, дом 0')
            ->assertJsonPath('payer.email', 'buyer@example.com');
    }

    /**
     * Проверяет количество позиций и результаты подбора.
     */
    public function test_order_contains_correct_items(): void
    {
        $response = $this->getJson(self::ORDER_URL);

        $response
            ->assertOk()
            ->assertJsonCount(10, 'items')
            ->assertJsonPath('totalCount', 10)
            ->assertJsonPath('processedCount', 9)
            ->assertJsonPath('items.0.position', 1)
            ->assertJsonPath('items.0.quantity', 8)
            ->assertJsonPath('items.0.unit', 'шт.')
            ->assertJsonPath('items.0.supplierSku', 'DEMO-001')
            ->assertJsonPath('items.0.status', 'matched')
            ->assertJsonPath(
                'items.0.shippingEta',
                '2-3 рабочих дня после оплаты'
            );

        $items = collect($response->json('items'));

        $this->assertSame(
            9,
            $items->where('status', 'matched')->count()
        );

        $this->assertSame(
            1,
            $items->where('status', 'pending')->count()
        );
    }

    /**
     * Проверяет стоимость позиций и общую сумму заявки.
     */
    public function test_order_total_is_calculated_correctly(): void
    {
        $response = $this->getJson(self::ORDER_URL);

        $response
            ->assertOk()
            ->assertJsonPath('items.0.unitPriceKopecks', 203800)
            ->assertJsonPath('items.0.lineTotalKopecks', 1630400)
            ->assertJsonPath('totalKopecks', 13178600)
            ->assertJsonPath('invoice.totalKopecks', 13178600);

        $items = collect($response->json('items'));

        foreach ($items->where('status', 'matched') as $item) {
            $this->assertSame(
                $item['quantity'] * $item['unitPriceKopecks'],
                $item['lineTotalKopecks']
            );
        }

        $this->assertSame(
            13178600,
            $items->sum('lineTotalKopecks')
        );
    }

    /**
     * Проверяет отсутствие цены у неподобранной позиции.
     */
    public function test_pending_item_has_no_price(): void
    {
        $response = $this->getJson(self::ORDER_URL);

        $response
            ->assertOk()
            ->assertJsonPath('items.9.position', 10)
            ->assertJsonPath('items.9.status', 'pending')
            ->assertJsonPath('items.9.quantity', 4)
            ->assertJsonPath(
                'items.9.clientName',
                'Тройник DN160/110 45°'
            )
            ->assertJsonPath('items.9.supplierName', null)
            ->assertJsonPath('items.9.unitPriceKopecks', null)
            ->assertJsonPath('items.9.lineTotalKopecks', null)
            ->assertJsonPath('items.9.shippingEta', null);
    }

    /**
     * Проверяет ответ API при отсутствии заявки.
     */
    public function test_unknown_order_returns_404(): void
    {
        $this->getJson('/api/orders/999999')
            ->assertNotFound();
    }
}
