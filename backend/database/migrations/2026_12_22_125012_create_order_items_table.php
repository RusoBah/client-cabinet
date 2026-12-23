<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   /**
     * Создаёт таблицу товарных позиций заявки.
     *
     * Номер строки уникален в пределах заявки.
     * Цена хранится в копейках. До оценки позиции она содержит NULL. (чтобы считать деньги целыми числами без погрешностей float)
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->unsignedInteger('position');

            $table->string('client_name');
            $table->string('supplier_name')->nullable();
            $table->string('supplier_sku', 64)->nullable();

            $table->unsignedInteger('quantity');
            $table->string('unit', 16);
            $table->unsignedBigInteger('unit_price_kopecks')->nullable();
            $table->string('shipping_eta')->nullable();
            $table->string('status', 32)->default('pending');

            $table->timestamps();

            $table->unique(['order_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
