<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_returns_a_bearer_token(): void
    {
        $user = User::factory()->create([
            'password' => 'secret-password',
        ]);

        $response = $this->postJson('/api/login', [
            'usuario' => $user->usuario,
            'password' => 'secret-password',
        ]);

        $response->assertOk()
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.usuario', $user->usuario)
            ->assertJsonStructure(['token', 'token_type', 'user' => ['id', 'usuario']]);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_type' => User::class,
            'tokenable_id' => $user->id,
            'name' => 'api',
        ]);
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        $user = User::factory()->create([
            'password' => 'secret-password',
        ]);

        $this->postJson('/api/login', [
            'usuario' => $user->usuario,
            'password' => 'incorrecta',
        ])->assertUnauthorized()->assertJsonPath('message', 'Credenciales inválidas.');
    }

    public function test_login_rejects_an_unknown_user(): void
    {
        $this->postJson('/api/login', [
            'usuario' => 'no-existe',
            'password' => 'secret-password',
        ])->assertUnauthorized()->assertJsonPath('message', 'Credenciales inválidas.');
    }

    public function test_login_validates_the_payload(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['usuario', 'password']);
    }

    public function test_seeded_users_can_login(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (['admin', 'despacho'] as $usuario) {
            $this->postJson('/api/login', [
                'usuario' => $usuario,
                'password' => 'password',
            ])->assertOk()->assertJsonPath('user.usuario', $usuario);
        }
    }

    public function test_me_requires_a_token(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
    }

    public function test_me_returns_the_authenticated_user(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.usuario', $user->usuario);
    }

    public function test_logout_revokes_the_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')->assertOk();
        $this->assertDatabaseMissing('personal_access_tokens', [
            'tokenable_type' => User::class,
            'tokenable_id' => $user->id,
        ]);

        Auth::forgetGuards();

        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_health_endpoint_stays_public(): void
    {
        $this->getJson('/api/health')
            ->assertOk()
            ->assertExactJson(['ok' => true]);
    }
}
