<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('destinos_viaje', function (Blueprint $table): void {
            $table->foreignId('id_ruta')->nullable()->after('id_viaje')->constrained('rutas');
        });

        DB::statement(
            'UPDATE destinos_viaje SET id_ruta = viajes.id_ruta '
            .'FROM viajes WHERE viajes.id = destinos_viaje.id_viaje',
        );

        Schema::table('destinos_viaje', function (Blueprint $table): void {
            $table->foreignId('id_ruta')->nullable(false)->change();
            $table->dropForeign(['id_ubicacion']);
            $table->dropColumn('id_ubicacion');
        });

        Schema::table('viajes', function (Blueprint $table): void {
            $table->dropForeign(['id_ruta']);
            $table->dropColumn('id_ruta');
        });
    }

    public function down(): void
    {
        Schema::table('viajes', function (Blueprint $table): void {
            $table->foreignId('id_ruta')->nullable()->after('id_cliente')->constrained('rutas');
        });

        DB::statement(
            'UPDATE viajes SET id_ruta = destinos_viaje.id_ruta '
            .'FROM destinos_viaje WHERE destinos_viaje.id_viaje = viajes.id '
            .'AND destinos_viaje.fecha_fin IS NULL',
        );

        Schema::table('viajes', function (Blueprint $table): void {
            $table->foreignId('id_ruta')->nullable(false)->change();
        });

        Schema::table('destinos_viaje', function (Blueprint $table): void {
            $table->foreignId('id_ubicacion')->nullable()->after('id_viaje')->constrained('ubicaciones');
        });

        DB::statement(
            'UPDATE destinos_viaje SET id_ubicacion = rutas.id_destino '
            .'FROM rutas WHERE rutas.id = destinos_viaje.id_ruta',
        );

        Schema::table('destinos_viaje', function (Blueprint $table): void {
            $table->foreignId('id_ubicacion')->nullable(false)->change();
            $table->dropForeign(['id_ruta']);
            $table->dropColumn('id_ruta');
        });
    }
};
