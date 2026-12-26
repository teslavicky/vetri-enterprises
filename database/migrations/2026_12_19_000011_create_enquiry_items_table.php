<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('enquiry_items', function (Blueprint $table) {
        $table->id(); $table->foreignId('wholesale_enquiry_id')->constrained()->cascadeOnDelete(); $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
        $table->string('product_name'); $table->unsignedInteger('quantity')->default(1); $table->string('unit', 30)->default('piece'); $table->text('notes')->nullable(); $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('enquiry_items'); }
};
