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
        Schema::create('stoc_transactions', function (Blueprint $table) {
            $table->id();    // ربط الحركة بالمنتج
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained();
            // 'add' (إدخال) أو 'subtract' (سحب)
            $table->enum('type', ['add', 'subtract']);

            // الكمية التي تحركت
            $table->unsignedInteger('amount');

            // يمكن استخدامها لتسجيل مرجع للعملية (مثل رقم فاتورة، أو طلب بيع/شراء)
            $table->string('notes')->nullable();

            // كمية المنتج بعد إجراء هذه الحركة
            $table->unsignedInteger('current_stock_after');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stoc_transactions');
    }
};
