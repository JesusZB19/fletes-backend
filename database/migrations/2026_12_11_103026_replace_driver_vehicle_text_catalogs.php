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
        $ahora = now();
        DB::table('estatus_choferes')->insert([
            ['nombre' => 'Disponible', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'En ruta', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Descanso', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Incapacitado', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Inactivo', 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);
        DB::table('estatus_vehiculos')->insert([
            ['nombre' => 'Disponible', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'En ruta', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Mantenimiento', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Inactivo', 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);
        DB::table('tipos_vehiculo')->insert([
            ['nombre' => 'Camioneta', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Camión rabón', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Camión torton', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Tractocamión', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'Caja seca', 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);

        Schema::table('choferes', function (Blueprint $table): void {
            $table->foreignId('id_estatus_chofer')->nullable()->constrained('estatus_choferes');
        });
        Schema::table('vehiculos', function (Blueprint $table): void {
            $table->foreignId('id_estatus_vehiculo')->nullable()->constrained('estatus_vehiculos');
            $table->foreignId('id_tipo_vehiculo')->nullable()->constrained('tipos_vehiculo');
        });

        foreach (DB::table('estatus_choferes')->get() as $estatus) {
            DB::table('choferes')
                ->where('estatus', $estatus->nombre)
                ->update(['id_estatus_chofer' => $estatus->id]);
        }
        foreach (DB::table('estatus_vehiculos')->get() as $estatus) {
            DB::table('vehiculos')
                ->where('estatus', $estatus->nombre)
                ->update(['id_estatus_vehiculo' => $estatus->id]);
        }
        foreach (DB::table('tipos_vehiculo')->get() as $tipo) {
            DB::table('vehiculos')
                ->where('tipo', $tipo->nombre)
                ->update(['id_tipo_vehiculo' => $tipo->id]);
        }

        Schema::table('choferes', function (Blueprint $table): void {
            $table->dropColumn('estatus');
        });
        Schema::table('vehiculos', function (Blueprint $table): void {
            $table->dropColumn(['estatus', 'tipo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('choferes', function (Blueprint $table): void {
            $table->string('estatus', 30)->nullable();
        });
        Schema::table('vehiculos', function (Blueprint $table): void {
            $table->string('tipo', 255)->nullable();
            $table->string('estatus', 30)->nullable();
        });

        DB::table('choferes')
            ->join('estatus_choferes', 'choferes.id_estatus_chofer', '=', 'estatus_choferes.id')
            ->update(['choferes.estatus' => DB::raw('estatus_choferes.nombre')]);
        DB::table('vehiculos')
            ->join('tipos_vehiculo', 'vehiculos.id_tipo_vehiculo', '=', 'tipos_vehiculo.id')
            ->update(['vehiculos.tipo' => DB::raw('tipos_vehiculo.nombre')]);
        DB::table('vehiculos')
            ->join('estatus_vehiculos', 'vehiculos.id_estatus_vehiculo', '=', 'estatus_vehiculos.id')
            ->update(['vehiculos.estatus' => DB::raw('estatus_vehiculos.nombre')]);

        Schema::table('choferes', function (Blueprint $table): void {
            $table->dropForeign(['id_estatus_chofer']);
            $table->dropColumn('id_estatus_chofer');
        });
        Schema::table('vehiculos', function (Blueprint $table): void {
            $table->dropForeign(['id_estatus_vehiculo']);
            $table->dropForeign(['id_tipo_vehiculo']);
            $table->dropColumn(['id_estatus_vehiculo', 'id_tipo_vehiculo']);
        });
        Schema::dropIfExists('tipos_vehiculo');
        Schema::dropIfExists('estatus_vehiculos');
        Schema::dropIfExists('estatus_choferes');
    }
};
