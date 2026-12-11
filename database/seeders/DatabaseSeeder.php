<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = env('USUARIO_PASSWORD', 'password');

        $roles = Rol::query()->pluck('id', 'nombre');
        foreach (['admin' => 'admin', 'despacho' => 'despacho', 'consulta' => 'solo consulta'] as $usuario => $rol) {
            User::updateOrCreate(
                ['usuario' => $usuario],
                ['password' => $password, 'id_rol' => $roles[$rol]],
            );
        }

        $this->call(CatalogoSeeder::class);
        $this->call(ViajeSeeder::class);
    }
}
