<?php

namespace Tests\Feature;

use App\Models\Chofer;
use App\Models\Cliente;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\Ruta;
use App\Models\TipoVehiculo;
use App\Models\Ubicacion;
use App\Models\User;
use App\Models\Vehiculo;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CatalogosApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_catalogos_require_authentication(): void
    {
        foreach (['choferes', 'vehiculos', 'ubicaciones', 'rutas'] as $catalogo) {
            $this->getJson("/api/{$catalogo}")->assertUnauthorized();
        }
    }

    public function test_authenticated_user_can_manage_choferes(): void
    {
        $token = $this->token();

        $response = $this->withToken($token)
            ->postJson('/api/choferes', [
                'nombre' => 'Ana Conductora',
                'licencia' => 'LIC-12345678',
                'telefono' => '5555555555',
                'id_estatus_chofer' => EstatusChofer::where('nombre', 'Disponible')->value('id'),
            ])
            ->assertCreated()
            ->assertJsonPath('data.nombre', 'Ana Conductora');

        $chofer = Chofer::query()->findOrFail($response->json('data.id'));

        $this->withToken($token)
            ->getJson('/api/choferes')
            ->assertOk()
            ->assertJsonFragment(['id' => $chofer->id]);

        $this->withToken($token)
            ->putJson("/api/choferes/{$chofer->id}", [
                'id_estatus_chofer' => EstatusChofer::where('nombre', 'Inactivo')->value('id'),
            ])
            ->assertOk()
            ->assertJsonPath('data.estatus', 'Inactivo');

        $this->withToken($token)
            ->deleteJson("/api/choferes/{$chofer->id}")
            ->assertNoContent();
    }

    public function test_authenticated_user_can_manage_vehiculos(): void
    {
        $token = $this->token();

        $response = $this->withToken($token)
            ->postJson('/api/vehiculos', [
                'placa' => 'ABC-12-34',
                'id_tipo_vehiculo' => TipoVehiculo::where('nombre', 'Camión rabón')->value('id'),
                'capacidad' => 10.00,
                'id_estatus_vehiculo' => EstatusVehiculo::where('nombre', 'Disponible')->value('id'),
            ])
            ->assertCreated()
            ->assertJsonPath('data.placa', 'ABC-12-34');

        $vehiculo = Vehiculo::query()->findOrFail($response->json('data.id'));

        $this->withToken($token)
            ->getJson('/api/vehiculos')
            ->assertOk()
            ->assertJsonFragment(['id' => $vehiculo->id]);

        $this->withToken($token)
            ->patchJson("/api/vehiculos/{$vehiculo->id}", ['capacidad' => 12.50])
            ->assertOk()
            ->assertJsonPath('data.capacidad', 12.5);

        $this->withToken($token)
            ->deleteJson("/api/vehiculos/{$vehiculo->id}")
            ->assertNoContent();
    }

    public function test_ubicacion_requires_address_and_accepts_third_party_point(): void
    {
        $token = $this->token();

        $this->withToken($token)
            ->postJson('/api/ubicaciones', [
                'nombre' => 'Bodega de tercero',
                'ciudad' => 'Puebla',
                'estado' => 'Puebla',
                'codigo_postal' => '72000',
                'pais' => 'México',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['direccion']);

        $cliente = Cliente::factory()->create();
        $response = $this->withToken($token)
            ->postJson('/api/ubicaciones', [
                'id_cliente' => $cliente->id,
                'nombre' => 'Centro de carga',
                'direccion' => 'Av. Central 100',
                'referencia' => 'Portón azul',
                'ciudad' => 'Puebla',
                'estado' => 'Puebla',
                'codigo_postal' => '72000',
                'pais' => 'México',
            ])
            ->assertCreated()
            ->assertJsonPath('data.id_cliente', $cliente->id);

        $ubicacion = Ubicacion::query()->findOrFail($response->json('data.id'));
        $this->assertDatabaseHas('ubicaciones', ['id' => $ubicacion->id, 'direccion' => 'Av. Central 100']);

        $this->withToken($token)
            ->putJson("/api/ubicaciones/{$ubicacion->id}", ['direccion' => 'Av. Central 200'])
            ->assertOk()
            ->assertJsonPath('data.direccion', 'Av. Central 200');
    }

    public function test_ruta_requires_different_existing_locations_and_includes_them(): void
    {
        $token = $this->token();
        $origen = Ubicacion::factory()->create();
        $destino = Ubicacion::factory()->create();
        $inactiva = Ubicacion::factory()->create(['activo' => false]);

        $this->withToken($token)
            ->postJson('/api/rutas', [
                'nombre' => 'Ruta inválida',
                'id_origen' => $origen->id,
                'id_destino' => $origen->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_origen', 'id_destino']);

        $this->withToken($token)
            ->postJson('/api/rutas', [
                'nombre' => 'Ruta con ubicación inactiva',
                'id_origen' => $inactiva->id,
                'id_destino' => $destino->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['id_origen']);

        $response = $this->withToken($token)
            ->postJson('/api/rutas', [
                'nombre' => 'Puebla - Querétaro',
                'id_origen' => $origen->id,
                'id_destino' => $destino->id,
            ])
            ->assertCreated()
            ->assertJsonPath('data.id_origen', $origen->id)
            ->assertJsonPath('data.id_destino', $destino->id)
            ->assertJsonPath('data.origen.id', $origen->id)
            ->assertJsonPath('data.destino.id', $destino->id);

        $ruta = Ruta::query()->findOrFail($response->json('data.id'));
        $this->withToken($token)
            ->getJson("/api/rutas/{$ruta->id}")
            ->assertOk()
            ->assertJsonPath('data.origen.id', $origen->id);

        $this->withToken($token)
            ->deleteJson("/api/rutas/{$ruta->id}")
            ->assertNoContent();
    }

    public function test_licenses_and_plates_are_unique(): void
    {
        $token = $this->token();
        Chofer::factory()->create(['licencia' => 'LIC-REPETIDA']);
        Vehiculo::factory()->create(['placa' => 'REP-12-34']);

        $this->withToken($token)
            ->postJson('/api/choferes', [
                'nombre' => 'Otro chofer',
                'licencia' => 'LIC-REPETIDA',
                'telefono' => '5555555555',
                'id_estatus_chofer' => EstatusChofer::where('nombre', 'Disponible')->value('id'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['licencia']);

        $this->withToken($token)
            ->postJson('/api/vehiculos', [
                'placa' => 'REP-12-34',
                'id_tipo_vehiculo' => TipoVehiculo::where('nombre', 'Camión rabón')->value('id'),
                'capacidad' => 5.00,
                'id_estatus_vehiculo' => EstatusVehiculo::where('nombre', 'Disponible')->value('id'),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['placa']);
    }

    private function token(): string
    {
        return User::factory()->create()->createToken('api')->plainTextToken;
    }
}
