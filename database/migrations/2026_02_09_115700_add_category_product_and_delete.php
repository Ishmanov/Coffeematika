<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Создаем промежуточную таблицу (Pivot)
        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });

        // 2. Удаляем старый столбец из таблицы products
        Schema::table('products', function (Blueprint $table) {
            // Сначала удаляем внешний ключ, если он есть (название может отличаться, обычно products_category_id_foreign)
            // Проверьте точное имя ключа в БД, если возникнет ошибка.
            // Здесь предполагаем стандартное имя или просто удаляем колонку, если драйвер позволяет.
            $table->dropForeign(['category_id']); 
            $table->dropColumn('category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('category_product');

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
        });
    }
};
