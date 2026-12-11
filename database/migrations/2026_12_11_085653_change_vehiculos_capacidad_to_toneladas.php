<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE vehiculos ALTER COLUMN capacidad TYPE NUMERIC(8, 2) '
            .'USING (capacidad / 1000.0)',
        );
        DB::statement("COMMENT ON COLUMN vehiculos.capacidad IS 'Capacidad de carga en toneladas'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement(
            'ALTER TABLE vehiculos ALTER COLUMN capacidad TYPE INTEGER '
            .'USING ROUND(capacidad * 1000)::INTEGER',
        );
    }
};
