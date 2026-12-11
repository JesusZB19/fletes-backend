<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('nombre', 30)->unique();
            $table->timestamps();
        });

        $ahora = now();
        DB::table('roles')->insert([
            ['nombre' => 'admin', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'despacho', 'created_at' => $ahora, 'updated_at' => $ahora],
            ['nombre' => 'solo consulta', 'created_at' => $ahora, 'updated_at' => $ahora],
        ]);

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('id_rol')->nullable()->after('password')->constrained('roles');
        });

        DB::table('users')
            ->where('usuario', 'admin')
            ->update(['id_rol' => DB::table('roles')->where('nombre', 'admin')->value('id')]);
        DB::table('users')
            ->where('usuario', '<>', 'admin')
            ->update(['id_rol' => DB::table('roles')->where('nombre', 'despacho')->value('id')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['id_rol']);
            $table->dropColumn('id_rol');
        });
        Schema::dropIfExists('roles');
    }
};
