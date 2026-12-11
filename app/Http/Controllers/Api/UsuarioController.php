<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CambiarRolUsuarioRequest;
use App\Http\Resources\RolResource;
use App\Http\Resources\UsuarioResource;
use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class UsuarioController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return UsuarioResource::collection(User::query()->with('rol')->orderBy('usuario')->get());
    }

    public function roles(): AnonymousResourceCollection
    {
        return RolResource::collection(Rol::query()->orderBy('id')->get());
    }

    public function actualizarRol(
        CambiarRolUsuarioRequest $request,
        User $usuario,
    ): UsuarioResource {
        $rol = Rol::query()->findOrFail($request->validated('id_rol'));

        if ($usuario->rol?->nombre === 'admin' || $rol->nombre === 'admin') {
            throw ValidationException::withMessages([
                'id_rol' => 'El rol admin está reservado y no se puede modificar desde esta pantalla.',
            ]);
        }

        $usuario->update(['id_rol' => $rol->id]);

        return new UsuarioResource($usuario->refresh()->load('rol'));
    }
}
