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
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('gateway'); // PayPal, Stripe, VNPay, Momo, cod, v.v.
            $table->string('gateway_order_id')->nullable()->index(); // Lưu trữ ID đơn hàng từ cổng thanh toán
            $table->string('transaction_id')->nullable()->index(); // Lưu trữ ID giao dịch từ cổng thanh toán
            $table->decimal('amount', 15, 2); // Số tiền thanh toán
            $table->string('status')->default('pending'); // Trạng thái giao dịch: pending, paid, completed, failed, canceled, v.v.
            $table->integer('result_code')->nullable(); // Mã kết quả từ cổng thanh toán
            $table->string('message')->nullable(); // Thông điệp từ cổng thanh toán
            $table->json('request_payload')->nullable(); // Dữ liệu yêu cầu gửi đến cổng thanh toán
            $table->json('response_payload')->nullable(); // Dữ liệu phản hồi từ cổng thanh toán
            $table->timestamp('paid_at')->nullable(); // Thời gian thanh toán thành công
            $table->timestamps();

            $table->unique(['gateway', 'gateway_order_id']); // Mỗi cổng chỉ có 1 giao dịch duy nhất cho mỗi gateway_order_id
            $table->index(['order_id', 'status']); // Tối ưu hoá truy vấn theo order_id và status
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
