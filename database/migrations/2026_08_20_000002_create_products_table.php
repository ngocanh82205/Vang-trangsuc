<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade');
            $table->string('sku')->unique()->comment('Mã sản phẩm');
            $table->string('name')->comment('Tên sản phẩm');
            $table->enum('material', ['Vàng 24K', 'Vàng 18K', 'Vàng 14K', 'Vàng 10K', 'Bạc', 'Bạch kim'])
                  ->default('Vàng 18K')
                  ->comment('Chất liệu');
            $table->decimal('weight', 8, 3)->comment('Trọng lượng (chỉ)');
            $table->string('gemstone')->nullable()->comment('Đá quý đính kèm');
            $table->text('description')->nullable();
            $table->decimal('price', 15, 0)->default(0)->comment('Giá bán (VNĐ)');
            $table->integer('stock')->default(0)->comment('Số lượng tồn kho');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
