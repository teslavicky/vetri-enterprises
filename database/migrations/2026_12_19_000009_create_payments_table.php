<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('payments', function (Blueprint $table) {
        $table->id(); $table->foreignId('order_id')->constrained()->cascadeOnDelete(); $table->string('gateway')->default('razorpay');
        $table->string('gateway_order_id')->nullable()->unique(); $table->string('gateway_payment_id')->nullable()->unique();
        $table->string('gateway_signature')->nullable(); $table->decimal('amount', 12, 2); $table->string('currency', 3)->default('INR');
        $table->enum('status', ['created', 'authorized', 'captured', 'failed', 'refunded'])->default('created');
        $table->string('event_id')->nullable()->unique(); $table->json('gateway_payload')->nullable(); $table->timestamp('paid_at')->nullable(); $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('payments'); }
};
