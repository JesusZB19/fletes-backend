<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Autentica al usuario del perfil despacho/administrador y emite un token.
     */
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'usuario.required' => 'El usuario es obligatorio.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $user = User::with('rol')->where('usuario', $credentials['usuario'])->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas.'], 401);
        }

        return response()->json([
            'token' => $user->createToken('api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => $this->userData($user),
        ]);
    }

    /**
     * Devuelve el usuario asociado al token vigente.
     */
    public function me(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        return response()->json(['user' => $this->userData($user)]);
    }

    /**
     * Revoca únicamente el token usado en la petición.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json(['message' => 'Sesión cerrada.']);
    }

    /**
     * @return array{id: int, usuario: string}
     */
    private function userData(User $user): array
    {
        return [
            'id' => $user->id,
            'usuario' => $user->usuario,
            'id_rol' => $user->id_rol,
            'rol' => $user->rol?->nombre ?? 'despacho',
        ];
    }
}
