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
        DB::statement(
            'UPDATE viajes '
            .'SET id_ruta = principal.id '
            .'FROM rutas duplicada '
            .'JOIN rutas principal ON principal.id_origen = duplicada.id_origen '
            .'AND principal.id_destino = duplicada.id_destino '
            .'WHERE viajes.id_ruta = duplicada.id '
            .'AND duplicada.id > principal.id',
        );
        DB::statement(
            'DELETE FROM rutas duplicada '
            .'USING rutas principal '
            .'WHERE duplicada.id_origen = principal.id_origen '
            .'AND duplicada.id_destino = principal.id_destino '
            .'AND duplicada.id > principal.id',
        );
        Schema::table('rutas', function (Blueprint $table): void {
            $table->dropColumn('nombre');
            $table->unique(['id_origen', 'id_destino'], 'rutas_origen_destino_unicos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rutas', function (Blueprint $table): void {
            $table->dropUnique('rutas_origen_destino_unicos');
            $table->string('nombre')->nullable();
        });
    }
};
