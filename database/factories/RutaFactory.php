<?php

namespace Database\Factories;

use App\Models\Ruta;
use App\Models\Ubicacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ruta>
 */
class RutaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->city().' - '.fake()->city(),
            'id_origen' => Ubicacion::factory(),
            'id_destino' => Ubicacion::factory(),
            'activo' => true,
        ];
    }
}
