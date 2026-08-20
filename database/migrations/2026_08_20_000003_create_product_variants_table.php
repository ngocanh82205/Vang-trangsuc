<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('size')->comment('Size nhẫn, chiều dài dây chuyền, size vòng tay...');
            $table->string('sku')->nullable()->comment('Mã SKU riêng cho size');
            $table->decimal('price', 15, 0)->nullable()->comment('Giá riêng nếu có');
            $table->integer('stock')->default(0)->comment('Số lượng tồn kho của size');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
