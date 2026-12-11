<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinos_viaje', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('id_viaje')->constrained('viajes')->cascadeOnDelete();
            $table->foreignId('id_ubicacion')->constrained('ubicaciones');
            $table->date('fecha_asignacion');
            $table->date('fecha_fin')->nullable();
            $table->timestamps();
        });

        DB::statement(
            'CREATE UNIQUE INDEX destinos_viaje_unico_vigente '
            .'ON destinos_viaje (id_viaje) WHERE fecha_fin IS NULL',
        );

        DB::statement(
            'INSERT INTO destinos_viaje '
            .'(id_viaje, id_ubicacion, fecha_asignacion, created_at, updated_at) '
            .'SELECT viajes.id, rutas.id_destino, viajes.fecha_solicitud, NOW(), NOW() '
            .'FROM viajes INNER JOIN rutas ON rutas.id = viajes.id_ruta',
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('destinos_viaje');
    }
};
