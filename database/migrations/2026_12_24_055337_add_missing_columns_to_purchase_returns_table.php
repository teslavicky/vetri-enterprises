<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_returns', function (Blueprint $table) {
            $table->foreignId('purchase_id')->nullable()->constrained('purchases');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers');
            $table->string('return_number')->nullable()->unique();
            $table->date('return_date')->nullable();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->text('reason')->nullable();
            $table->string('status')->default('completed');
        });
    }

    public function down(): void
    {
        Schema::table('purchase_returns', function (Blueprint $table) {
            $table->dropConstrainedForeignId('purchase_id');
            $table->dropConstrainedForeignId('supplier_id');
            $table->dropUnique(['return_number']);
            $table->dropColumn([
                'return_number',
                'return_date',
                'subtotal',
                'tax_amount',
                'grand_total',
                'reason',
                'status',
            ]);
        });
    }
};