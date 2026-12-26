
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_prices_new', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->enum('price_type', [
                'purchase',
                'retail',
                'wholesale'
            ]);

            $table->unsignedInteger('min_quantity')->default(1);
            $table->unsignedInteger('max_quantity')->nullable();
            $table->decimal('unit_price', 12, 2);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::statement("
            INSERT INTO product_prices_new
            (id, product_id, price_type, min_quantity,
             max_quantity, unit_price, is_active, created_at, updated_at)
            SELECT id, product_id, price_type, min_quantity,
                   max_quantity, unit_price, is_active, created_at, updated_at
            FROM product_prices
        ");

        Schema::drop('product_prices');

        Schema::rename('product_prices_new', 'product_prices');

        Schema::table('product_prices', function (Blueprint $table) {
            $table->index([
                'product_id',
                'price_type',
                'min_quantity'
            ], 'product_prices_lookup_index');
        });
    }

    public function down(): void
    {
        throw new RuntimeException(
            'This migration cannot be safely reversed automatically.'
        );
    }
};
cd C:\Users\Admin\Downloads\vetri-enterprises
Copy-Item database\database.sqlite database\database_backup_before_price_type.sqlite
