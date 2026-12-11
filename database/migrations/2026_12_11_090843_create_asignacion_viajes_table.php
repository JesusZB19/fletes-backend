<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('asignacion_viajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_viaje')->constrained('viajes')->cascadeOnDelete();
            $table->foreignId('id_chofer')->constrained('choferes');
            $table->foreignId('id_vehiculo')->constrained('vehiculos');
            $table->date('fecha_asignacion');
            $table->date('fecha_fin')->nullable();
            $table->timestamps();
        });

        DB::statement(
            'CREATE UNIQUE INDEX asignacion_viajes_una_vigente '
            .'ON asignacion_viajes (id_viaje) WHERE fecha_fin IS NULL',
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignacion_viajes');
    }
};
