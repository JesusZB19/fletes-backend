<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\EstadoViaje;
use App\Models\Ruta;
use App\Models\Viaje;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Viaje>
 */
class ViajeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_cliente' => Cliente::factory(),
            'id_ruta' => Ruta::factory(),
            'id_estado_viaje' => EstadoViaje::factory(),
            'fecha_solicitud' => now()->toDateString(),
            'fecha_entrega_estimada' => now()->addDays(2)->toDateString(),
            'fecha_inicio' => null,
            'fecha_entrega' => null,
            'fecha_fin' => null,
            'descripcion_carga' => fake()->sentence(),
            'peso_kg' => fake()->randomFloat(2, 100, 10000),
            'volumen_m3' => fake()->randomFloat(2, 1, 50),
        ];
    }
}
