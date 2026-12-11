<?php

namespace Database\Factories;

use App\Models\Chofer;
use App\Models\EstatusChofer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Chofer>
 */
class ChoferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'licencia' => strtoupper(fake()->unique()->bothify('LIC-########')),
            'telefono' => fake()->numerify('##########'),
            'id_estatus_chofer' => EstatusChofer::query()->where('nombre', 'Disponible')->value('id'),
        ];
    }
}
