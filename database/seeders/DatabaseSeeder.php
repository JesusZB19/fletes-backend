<?php

namespace Database\Seeders;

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

        foreach (['admin', 'despacho'] as $usuario) {
            User::updateOrCreate(
                ['usuario' => $usuario],
                ['password' => $password],
            );
        }

        $this->call(CatalogoSeeder::class);
        $this->call(ViajeSeeder::class);
    }
}
