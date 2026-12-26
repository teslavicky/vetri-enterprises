
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF');

        try {
            DB::statement("
                CREATE TABLE product_prices_new (
                    id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL,
                    product_id INTEGER NOT NULL,
                    price_type VARCHAR NOT NULL
                        CHECK (price_type IN ('purchase', 'retail', 'wholesale')),
                    min_quantity INTEGER NOT NULL DEFAULT 1,
                    max_quantity INTEGER NULL,
                    unit_price NUMERIC NOT NULL,
                    is_active INTEGER NOT NULL DEFAULT 1,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL,
                    FOREIGN KEY (product_id)
                        REFERENCES products(id) ON DELETE CASCADE
                )
            ");

            DB::statement("
                INSERT INTO product_prices_new
                (id, product_id, price_type, min_quantity, max_quantity,
                 unit_price, is_active, created_at, updated_at)
                SELECT id, product_id, price_type, min_quantity, max_quantity,
                       unit_price, is_active, created_at, updated_at
                FROM product_prices
            ");

            DB::statement("DROP TABLE product_prices");

            DB::statement("
                ALTER TABLE product_prices_new
                RENAME TO product_prices
            ");

            DB::statement("
                CREATE INDEX product_prices_lookup_index
                ON product_prices (product_id, price_type, min_quantity)
            ");
        } finally {
            DB::statement('PRAGMA foreign_keys = ON');
        }
    }

    public function down(): void
    {
        throw new RuntimeException(
            'Automatic rollback is disabled for this data-preserving migration.'
        );
    }
};
