<?php

namespace Database\Factories;

use App\Models\AsignacionViaje;
use App\Models\Chofer;
use App\Models\Vehiculo;
use App\Models\Viaje;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AsignacionViaje>
 */
class AsignacionViajeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_viaje' => Viaje::factory(),
            'id_chofer' => Chofer::factory(),
            'id_vehiculo' => Vehiculo::factory(),
            'fecha_asignacion' => now()->toDateString(),
            'fecha_fin' => null,
        ];
    }
}
