<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('viajes', function (Blueprint $table): void {
            $table->decimal('importe_cliente_mxn', 12, 2)->nullable()->after('motivo_cancelacion');
        });

        Schema::table('asignacion_viajes', function (Blueprint $table): void {
            $table->decimal('odometro_inicio', 12, 2)->nullable()->after('fecha_asignacion');
            $table->decimal('odometro_fin', 12, 2)->nullable()->after('odometro_inicio');
        });
    }

    public function down(): void
    {
        Schema::table('asignacion_viajes', function (Blueprint $table): void {
            $table->dropColumn(['odometro_inicio', 'odometro_fin']);
        });
        Schema::table('viajes', function (Blueprint $table): void {
            $table->dropColumn('importe_cliente_mxn');
        });
    }
};
