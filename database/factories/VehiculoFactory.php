<?php

namespace Database\Factories;

use App\Models\EstatusVehiculo;
use App\Models\TipoVehiculo;
use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehiculo>
 */
class VehiculoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'placa' => strtoupper(fake()->unique()->bothify('???-##-##')),
            'id_tipo_vehiculo' => TipoVehiculo::query()->where('nombre', 'Camión rabón')->value('id'),
            'capacidad' => fake()->randomFloat(2, 1, 20),
            'id_estatus_vehiculo' => EstatusVehiculo::query()->where('nombre', 'Disponible')->value('id'),
        ];
    }
}
