<?php

namespace Tests\Feature;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RolesApiTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_change_dispatch_role_to_read_only(): void
    {
        $admin = User::factory()->create([
            'id_rol' => Rol::query()->where('nombre', 'admin')->value('id'),
        ]);
        $despacho = User::factory()->create([
            'id_rol' => Rol::query()->where('nombre', 'despacho')->value('id'),
        ]);

        $this->withToken($admin->createToken('api')->plainTextToken)
            ->putJson("/api/usuarios/{$despacho->id}/rol", [
                'id_rol' => Rol::query()->where('nombre', 'solo consulta')->value('id'),
            ])
            ->assertOk()
            ->assertJsonPath('data.rol', 'solo consulta');
    }

    public function test_read_only_user_cannot_create_a_trip(): void
    {
        $usuario = User::factory()->create([
            'id_rol' => Rol::query()->where('nombre', 'solo consulta')->value('id'),
        ]);

        $this->withToken($usuario->createToken('api')->plainTextToken)
            ->postJson('/api/viajes', [])
            ->assertForbidden();
    }
}
