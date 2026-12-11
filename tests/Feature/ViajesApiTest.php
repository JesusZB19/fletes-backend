<?php

namespace Tests\Feature;

use App\Models\Chofer;
use App\Models\Cliente;
use App\Models\EstadoViaje;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\Ruta;
use App\Models\User;
use App\Models\Vehiculo;
use App\Models\Viaje;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ViajesApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_authenticated_user_can_create_and_consult_a_viaje(): void
    {
        $token = $this->token();
        $this->estados();
        $cliente = Cliente::factory()->create();
        $ruta = Ruta::factory()->create();

        $response = $this->withToken($token)
            ->postJson('/api/viajes', [
                'id_cliente' => $cliente->id,
                'id_ruta' => $ruta->id,
                'fecha_solicitud' => '2026-12-11',
                'fecha_entrega_estimada' => '2026-12-13',
                'descripcion_carga' => 'Material de empaque',
                'peso_kg' => 1250.50,
                'volumen_m3' => 8.25,
            ])
            ->assertCreated()
            ->assertJsonPath('data.id_cliente', $cliente->id)
            ->assertJsonPath('data.id_ruta', $ruta->id)
            ->assertJsonPath('data.estado.nombre', 'Solicitado')
            ->assertJsonPath('data.ruta.origen.id', $ruta->id_origen)
            ->assertJsonPath('data.ruta.destino.id', $ruta->id_destino);

        $viaje = Viaje::query()->findOrFail($response->json('data.id'));

        $this->withToken($token)
            ->getJson("/api/viajes/{$viaje->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $viaje->id)
            ->assertJsonPath('data.asignacion_vigente', null);
    }

    public function test_assignment_reassignment_keeps_history_and_changes_state(): void
    {
        $token = $this->token();
        $this->estados();
        $viaje = $this->viaje();
        $choferInicial = Chofer::factory()->create();
        $vehiculoInicial = Vehiculo::factory()->create();
        $choferNuevo = Chofer::factory()->create();
        $vehiculoNuevo = Vehiculo::factory()->create();

        $first = $this->withToken($token)
            ->postJson("/api/viajes/{$viaje->id}/asignacion", [
                'id_chofer' => $choferInicial->id,
                'id_vehiculo' => $vehiculoInicial->id,
                'fecha_asignacion' => '2026-12-11',
            ])
            ->assertCreated()
            ->assertJsonPath('data.id_chofer', $choferInicial->id);

        $this->assertDatabaseHas('viajes', [
            'id' => $viaje->id,
            'id_estado_viaje' => EstadoViaje::where('nombre', 'Asignado')->value('id'),
        ]);
        $this->assertDatabaseHas('choferes', [
            'id' => $choferInicial->id,
            'id_estatus_chofer' => EstatusChofer::where('nombre', 'En ruta')->value('id'),
        ]);
        $this->assertDatabaseHas('vehiculos', [
            'id' => $vehiculoInicial->id,
            'id_estatus_vehiculo' => EstatusVehiculo::where('nombre', 'En ruta')->value('id'),
        ]);

        $this->withToken($token)
            ->putJson("/api/choferes/{$choferInicial->id}", [
                'id_estatus_chofer' => EstatusChofer::where('nombre', 'Inactivo')->value('id'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_estatus_chofer']);

        $this->withToken($token)
            ->putJson("/api/vehiculos/{$vehiculoInicial->id}", [
                'id_estatus_vehiculo' => EstatusVehiculo::where('nombre', 'Mantenimiento')->value('id'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_estatus_vehiculo']);

        $second = $this->withToken($token)
            ->putJson("/api/viajes/{$viaje->id}/asignacion", [
                'id_chofer' => $choferNuevo->id,
                'id_vehiculo' => $vehiculoNuevo->id,
                'fecha_asignacion' => '2026-12-12',
            ])
            ->assertCreated()
            ->assertJsonPath('data.id_chofer', $choferNuevo->id);

        $this->assertDatabaseHas('asignacion_viajes', [
            'id' => $first->json('data.id'),
            'fecha_fin' => '2026-12-12',
        ]);
        $this->assertDatabaseHas('asignacion_viajes', [
            'id' => $second->json('data.id'),
            'fecha_fin' => null,
        ]);
        $this->assertSame(1, $viaje->asignaciones()->whereNull('fecha_fin')->count());
    }

    public function test_unavailable_resources_cannot_be_assigned(): void
    {
        $token = $this->token();
        $this->estados();
        $viaje = $this->viaje();
        $chofer = Chofer::factory()->create([
            'id_estatus_chofer' => EstatusChofer::where('nombre', 'En ruta')->value('id'),
        ]);
        $vehiculo = Vehiculo::factory()->create([
            'id_estatus_vehiculo' => EstatusVehiculo::where('nombre', 'Mantenimiento')->value('id'),
        ]);

        $this->withToken($token)
            ->postJson("/api/viajes/{$viaje->id}/asignacion", [
                'id_chofer' => $chofer->id,
                'id_vehiculo' => $vehiculo->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_chofer']);

        $this->assertDatabaseMissing('asignacion_viajes', [
            'id_viaje' => $viaje->id,
        ]);
    }

    public function test_state_cycle_requires_assignment_and_records_dates(): void
    {
        $token = $this->token();
        $estados = $this->estados();
        $viaje = $this->viaje();
        $enTransito = $estados['En tránsito'];
        $entregado = $estados['Entregado'];

        $this->withToken($token)
            ->patchJson("/api/viajes/{$viaje->id}/estado", [
                'id_estado_viaje' => $enTransito->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_estado_viaje']);

        $this->asignar($token, $viaje);

        $this->withToken($token)
            ->patchJson("/api/viajes/{$viaje->id}/estado", [
                'id_estado_viaje' => $enTransito->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.estado.nombre', 'En tránsito')
            ->assertJsonPath('data.fecha_inicio', now()->toDateString());

        $this->withToken($token)
            ->patchJson("/api/viajes/{$viaje->id}/estado", [
                'id_estado_viaje' => $entregado->id,
            ])
            ->assertOk()
            ->assertJsonPath('data.estado.nombre', 'Entregado')
            ->assertJsonPath('data.fecha_entrega', now()->toDateString())
            ->assertJsonPath('data.fecha_fin', now()->toDateString());
        $this->assertDatabaseHas('choferes', [
            'id' => $viaje->asignaciones()->latest('id')->value('id_chofer'),
            'id_estatus_chofer' => EstatusChofer::where('nombre', 'Disponible')->value('id'),
        ]);
        $this->assertDatabaseHas('vehiculos', [
            'id' => $viaje->asignaciones()->latest('id')->value('id_vehiculo'),
            'id_estatus_vehiculo' => EstatusVehiculo::where('nombre', 'Disponible')->value('id'),
        ]);
    }

    public function test_canceling_a_trip_requires_and_records_the_cancellation_reason(): void
    {
        $token = $this->token();
        $estados = $this->estados();
        $viaje = $this->viaje();

        $this->withToken($token)
            ->patchJson("/api/viajes/{$viaje->id}/estado", [
                'id_estado_viaje' => $estados['Cancelado']->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['motivo_cancelacion']);

        $this->withToken($token)
            ->patchJson("/api/viajes/{$viaje->id}/estado", [
                'id_estado_viaje' => $estados['Cancelado']->id,
                'motivo_cancelacion' => 'El cliente solicitó cancelar el servicio.',
            ])
            ->assertOk()
            ->assertJsonPath(
                'data.motivo_cancelacion',
                'El cliente solicitó cancelar el servicio.'
            );

        $this->assertDatabaseHas('viajes', [
            'id' => $viaje->id,
            'motivo_cancelacion' => 'El cliente solicitó cancelar el servicio.',
        ]);
    }

    /**
     * @return array<string, EstadoViaje>
     */
    private function estados(): array
    {
        $estados = [];
        foreach (['Solicitado', 'Asignado', 'En tránsito', 'Entregado', 'Cancelado'] as $nombre) {
            $estados[$nombre] = EstadoViaje::updateOrCreate(['nombre' => $nombre]);
        }

        return $estados;
    }

    private function viaje(): Viaje
    {
        return Viaje::factory()->create([
            'id_estado_viaje' => EstadoViaje::where('nombre', 'Solicitado')->value('id'),
        ]);
    }

    private function asignar(string $token, Viaje $viaje): void
    {
        $this->withToken($token)
            ->postJson("/api/viajes/{$viaje->id}/asignacion", [
                'id_chofer' => Chofer::factory()->create()->id,
                'id_vehiculo' => Vehiculo::factory()->create()->id,
            ])
            ->assertCreated();
    }

    private function token(): string
    {
        return User::factory()->create()->createToken('api')->plainTextToken;
    }
}
