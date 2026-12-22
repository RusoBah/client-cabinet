<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   /**
     * Создаёт таблицу заявок покупателей.
     *
     * id служит внутренним ключом для связи с позициями и счетами.
     * number хранит уникальный номер заявки в виде строки, сохраняя ведущие нули.
     * processing_status хранит этап обработки. Начальное значение received
     * означает, что заявка принята.
     * currency хранит трёхбуквенный код валюты. По умолчанию используется RUB.
     *
     * Поля payer_* сохраняют реквизиты плательщика на момент оформления заявки.
     * ИНН и КПП хранятся строками. Если у плательщика нет КПП, поле содержит NULL.
     * created_at и updated_at фиксируют время создания и обновления записи.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('numbers', 32)->unique();
            $table->string('processing_status', 32)->default('received');
            $table->char('currnecy', 3)->default('RUB');

            $table->string('payer_name');
            $table->string('payer_inn', 12);
            $table->string('payer_kpp', 9)->nullable();
            $table->text('payer_address');
            $table->string('payer_email');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
