<?php

namespace Tests\Feature;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ClienteApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_clientes_require_authentication(): void
    {
        $this->getJson('/api/clientes')->assertUnauthorized();
    }

    public function test_authenticated_user_can_list_clientes(): void
    {
        $user = User::factory()->create();
        $clientes = Cliente::factory()->count(2)->create();

        $this->withToken($user->createToken('api')->plainTextToken)
            ->getJson('/api/clientes')
            ->assertOk()
            ->assertJsonFragment(['id' => $clientes[0]->id])
            ->assertJsonFragment(['id' => $clientes[1]->id]);
    }

    public function test_authenticated_user_can_create_a_cliente(): void
    {
        $user = User::factory()->create();

        $this->withToken($user->createToken('api')->plainTextToken)
            ->postJson('/api/clientes', [
                'nombre' => 'Transportes del Centro',
                'rfc' => 'TCE010203AB1',
                'contacto' => 'Ana López',
                'telefono' => '5555555555',
                'correo' => 'ana@example.com',
            ])
            ->assertCreated()
            ->assertJsonPath('data.nombre', 'Transportes del Centro')
            ->assertJsonPath('data.rfc', 'TCE010203AB1');

        $this->assertDatabaseHas('clientes', [
            'nombre' => 'Transportes del Centro',
            'correo' => 'ana@example.com',
        ]);
    }

    public function test_create_cliente_validates_required_and_formatted_fields(): void
    {
        $user = User::factory()->create();

        $this->withToken($user->createToken('api')->plainTextToken)
            ->postJson('/api/clientes', [
                'correo' => 'correo-invalido',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['nombre', 'correo']);
    }

    public function test_authenticated_user_can_show_update_and_delete_a_cliente(): void
    {
        $user = User::factory()->create();
        $cliente = Cliente::factory()->create(['nombre' => 'Nombre original']);
        $token = $user->createToken('api')->plainTextToken;

        $this->withToken($token)
            ->getJson("/api/clientes/{$cliente->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $cliente->id);

        $this->withToken($token)
            ->putJson("/api/clientes/{$cliente->id}", ['nombre' => 'Nombre actualizado'])
            ->assertOk()
            ->assertJsonPath('data.nombre', 'Nombre actualizado');

        $this->assertDatabaseHas('clientes', ['id' => $cliente->id, 'nombre' => 'Nombre actualizado']);

        $this->withToken($token)
            ->deleteJson("/api/clientes/{$cliente->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('clientes', ['id' => $cliente->id]);
    }

    public function test_unknown_cliente_returns_not_found(): void
    {
        $user = User::factory()->create();

        $this->withToken($user->createToken('api')->plainTextToken)
            ->getJson('/api/clientes/999999')
            ->assertNotFound();
    }
}
