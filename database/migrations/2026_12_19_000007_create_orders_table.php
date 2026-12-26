<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('orders', function (Blueprint $table) {
        $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('order_number')->unique();
        $table->enum('order_status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled', 'refunded'])->default('pending');
        $table->enum('payment_status', ['unpaid', 'pending', 'paid', 'failed', 'partially_refunded', 'refunded'])->default('unpaid');
        $table->string('customer_name'); $table->string('customer_email')->nullable(); $table->string('customer_phone', 30);
        $table->string('billing_gstin', 20)->nullable(); $table->json('billing_address'); $table->json('shipping_address')->nullable();
        $table->string('place_of_supply', 100)->nullable(); $table->decimal('subtotal', 12, 2); $table->decimal('discount_total', 12, 2)->default(0);
        $table->decimal('tax_total', 12, 2)->default(0); $table->decimal('shipping_total', 12, 2)->default(0); $table->decimal('grand_total', 12, 2);
        $table->string('currency', 3)->default('INR'); $table->text('customer_note')->nullable(); $table->timestamps();
        $table->index(['order_status', 'payment_status']);
    }); }
    public function down(): void { Schema::dropIfExists('orders'); }
};
