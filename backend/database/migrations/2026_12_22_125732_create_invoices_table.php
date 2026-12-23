<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Создаёт таблицу счетов по заявкам.
     *
     * Сумма и валюта фиксируются на момент выпуска счёта.
     * Статус оплаты относится к конкретному счёту.
     */
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->string('number', 64)->unique();

            $table->unsignedBigInteger('total_kopecks');
            $table->char('currency', 3);
            $table->string('payment_status', 32)->default('unpaid');
            $table->string('pdf_path');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
