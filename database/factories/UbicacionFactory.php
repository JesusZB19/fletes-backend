<?php

namespace Database\Factories;

use App\Models\Ubicacion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ubicacion>
 */
class UbicacionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->company(),
            'direccion' => fake()->streetAddress(),
            'referencia' => fake()->optional()->sentence(3),
            'ciudad' => fake()->city(),
            'estado' => fake()->state(),
            'codigo_postal' => fake()->postcode(),
            'pais' => 'México',
            'activo' => true,
        ];
    }
}
