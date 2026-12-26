<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Product prices are expressed in major currency units (for example 4.50).
        // The original BIGINT column silently discarded fractional amounts on MySQL.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('UPDATE products SET price = 0 WHERE price IS NULL');
            DB::statement('ALTER TABLE products MODIFY price DECIMAL(12, 2) NOT NULL DEFAULT 0');
        }
        // SQLite's INTEGER affinity stores fractional numeric values as REAL, so the
        // existing test schema can exercise decimal prices without a table rebuild.
    }

    public function down(): void
    {
        // Intentionally keep DECIMAL precision on rollback: converting back to BIGINT
        // would irreversibly truncate fractional product prices.
    }
};
