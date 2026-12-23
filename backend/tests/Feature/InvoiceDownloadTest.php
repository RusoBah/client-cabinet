<?php

namespace Tests\Feature;

use App\Models\Order;
use Database\Seeders\DemoOrderSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InvoiceDownloadTest extends TestCase
{
    use RefreshDatabase;

    private const DOWNLOAD_URL =
        '/api/orders/853933/invoices/DEMO-853933/download';

    /**
     * Подготавливает заявку и изолированное хранилище.
     */
    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->seed(DemoOrderSeeder::class);
    }

    /**
     * Проверяет скачивание и содержимое PDF-счёта.
     */
    public function test_invoice_can_be_downloaded(): void
    {
        $response = $this->get(self::DOWNLOAD_URL);

        $response
            ->assertOk()
            ->assertDownload('DEMO-853933.pdf')
            ->assertHeader('Content-Type', 'application/pdf');

        $originalPdf = file_get_contents(
            database_path('seeders/fixtures/invoice-demo.pdf')
        );

        $this->assertSame(
            $originalPdf,
            $response->streamedContent()
        );
    }

    /**
     * Проверяет запрос несуществующего счёта.
     */
    public function test_unknown_invoice_returns_404(): void
    {
        $this->getJson(
            '/api/orders/853933/invoices/UNKNOWN/download'
        )->assertNotFound();
    }

    /**
     * Проверяет поведение API при отсутствии PDF в хранилище.
     */
    public function test_missing_pdf_file_returns_404(): void
    {
        $disk = Storage::disk('local');

        $disk->delete('invoices/invoice-demo.pdf');

        $disk->assertMissing('invoices/invoice-demo.pdf');

        $this->getJson(self::DOWNLOAD_URL)
            ->assertNotFound();
    }

    /**
     * Проверяет принадлежность счёта указанной заявке.
     */
    public function test_invoice_from_another_order_returns_404(): void
    {
        Order::create([
            'number' => '999999',
            'processing_status' => 'received',
            'currency' => 'RUB',
            'payer_name' => 'Тестовый покупатель',
            'payer_inn' => '1111111111',
            'payer_kpp' => '111111111',
            'payer_address' => 'Тестовый адрес',
            'payer_email' => 'test@example.com',
        ]);

        $this->getJson(
            '/api/orders/999999/invoices/DEMO-853933/download'
        )->assertNotFound();
    }
}
