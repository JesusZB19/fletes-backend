<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AsignarViajeRequest;
use App\Http\Requests\CambiarEstadoViajeRequest;
use App\Http\Requests\StoreViajeRequest;
use App\Http\Requests\UpdateViajeRequest;
use App\Http\Resources\AsignacionViajeResource;
use App\Http\Resources\ViajeResource;
use App\Models\AsignacionViaje;
use App\Models\Chofer;
use App\Models\EstadoViaje;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\Vehiculo;
use App\Models\Viaje;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ViajeController extends Controller
{
    /**
     * @return array<int, string>
     */
    private function relaciones(): array
    {
        return [
            'cliente',
            'ruta.origen',
            'ruta.destino',
            'estado',
            'asignaciones.chofer',
            'asignaciones.vehiculo',
            'asignacionVigente.chofer',
            'asignacionVigente.vehiculo',
        ];
    }

    public function index(): AnonymousResourceCollection
    {
        return ViajeResource::collection(
            Viaje::query()
                ->with($this->relaciones())
                ->latest('fecha_solicitud')
                ->latest('id')
                ->get()
        );
    }

    public function store(StoreViajeRequest $request): JsonResponse
    {
        $datos = $request->validated();
        $datos['fecha_solicitud'] ??= now()->toDateString();
        $datos['id_estado_viaje'] = $this->estado('Solicitado')->id;

        $viaje = Viaje::create($datos);

        return (new ViajeResource($viaje->load($this->relaciones())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Viaje $viaje): ViajeResource
    {
        return new ViajeResource($viaje->load($this->relaciones()));
    }

    public function update(UpdateViajeRequest $request, Viaje $viaje): ViajeResource
    {
        $viaje->update($request->validated());

        return new ViajeResource($viaje->refresh()->load($this->relaciones()));
    }

    public function destroy(Viaje $viaje): Response
    {
        $viaje->delete();

        return response()->noContent();
    }

    public function asignar(AsignarViajeRequest $request, Viaje $viaje): JsonResponse
    {
        if (in_array($viaje->estado->nombre, ['Entregado', 'Cancelado'], true)) {
            throw ValidationException::withMessages([
                'viaje' => 'No se puede asignar un viaje terminado o cancelado.',
            ]);
        }

        $datos = $request->validated();
        $fechaAsignacion = $datos['fecha_asignacion'] ?? now()->toDateString();

        $asignacion = DB::transaction(function () use ($datos, $fechaAsignacion, $viaje): AsignacionViaje {
            $chofer = Chofer::query()->lockForUpdate()->findOrFail($datos['id_chofer']);
            $vehiculo = Vehiculo::query()->lockForUpdate()->findOrFail($datos['id_vehiculo']);

            if ($chofer->estatusChofer?->nombre !== 'Disponible') {
                throw ValidationException::withMessages([
                    'id_chofer' => 'El chofer seleccionado no está disponible.',
                ]);
            }

            if ($vehiculo->estatusVehiculo?->nombre !== 'Disponible') {
                throw ValidationException::withMessages([
                    'id_vehiculo' => 'El vehículo seleccionado no está disponible.',
                ]);
            }

            $asignacionVigente = $viaje->asignacionVigente()->lockForUpdate()->first();

            if ($asignacionVigente !== null) {
                if ($fechaAsignacion < $asignacionVigente->fecha_asignacion->format('Y-m-d')) {
                    throw ValidationException::withMessages([
                        'fecha_asignacion' => 'No puede ser anterior a la asignación vigente.',
                    ]);
                }

                $this->liberarRecursos($asignacionVigente);
                $asignacionVigente->update(['fecha_fin' => $fechaAsignacion]);
            }

            $asignacion = $viaje->asignaciones()->create([
                'id_chofer' => $datos['id_chofer'],
                'id_vehiculo' => $datos['id_vehiculo'],
                'fecha_asignacion' => $fechaAsignacion,
            ]);

            $chofer->update(['id_estatus_chofer' => $this->estatusChofer('En ruta')->id]);
            $vehiculo->update(['id_estatus_vehiculo' => $this->estatusVehiculo('En ruta')->id]);

            if ($viaje->estado->nombre === 'Solicitado') {
                $viaje->update(['id_estado_viaje' => $this->estado('Asignado')->id]);
            }

            return $asignacion;
        });

        return (new AsignacionViajeResource(
            $asignacion->load(['chofer', 'vehiculo'])
        ))->response()->setStatusCode(Response::HTTP_CREATED);
    }

    public function cambiarEstado(
        CambiarEstadoViajeRequest $request,
        Viaje $viaje,
    ): ViajeResource {
        $estadoNuevo = EstadoViaje::query()->findOrFail($request->validated('id_estado_viaje'));
        $estadoActual = $viaje->estado->nombre;

        if (! $this->transicionPermitida($estadoActual, $estadoNuevo->nombre)) {
            throw ValidationException::withMessages([
                'id_estado_viaje' => "No se permite cambiar de {$estadoActual} a {$estadoNuevo->nombre}.",
            ]);
        }

        $datos = [
            'id_estado_viaje' => $estadoNuevo->id,
            'motivo_cancelacion' => $estadoNuevo->nombre === 'Cancelado'
                ? $request->validated('motivo_cancelacion')
                : null,
        ];
        if ($estadoNuevo->nombre === 'En tránsito') {
            $datos['fecha_inicio'] = now()->toDateString();
        }
        if ($estadoNuevo->nombre === 'Entregado') {
            $datos['fecha_entrega'] = now()->toDateString();
        }
        if (in_array($estadoNuevo->nombre, ['Entregado', 'Cancelado'], true)) {
            $datos['fecha_fin'] = now()->toDateString();
        }

        DB::transaction(function () use ($datos, $estadoNuevo, $viaje): void {
            if (in_array($estadoNuevo->nombre, ['Entregado', 'Cancelado'], true)) {
                $asignacionVigente = $viaje->asignacionVigente()->lockForUpdate()->first();

                if ($asignacionVigente !== null) {
                    $this->liberarRecursos($asignacionVigente);
                    $asignacionVigente->update(['fecha_fin' => now()->toDateString()]);
                }
            }

            $viaje->update($datos);
        });

        return new ViajeResource($viaje->refresh()->load($this->relaciones()));
    }

    private function liberarRecursos(AsignacionViaje $asignacion): void
    {
        $chofer = $asignacion->chofer()->lockForUpdate()->first();
        $vehiculo = $asignacion->vehiculo()->lockForUpdate()->first();

        if ($chofer?->estatusChofer?->nombre === 'En ruta') {
            $chofer->update(['id_estatus_chofer' => $this->estatusChofer('Disponible')->id]);
        }

        if ($vehiculo?->estatusVehiculo?->nombre === 'En ruta') {
            $vehiculo->update(['id_estatus_vehiculo' => $this->estatusVehiculo('Disponible')->id]);
        }
    }

    private function estatusChofer(string $nombre): EstatusChofer
    {
        return EstatusChofer::query()->where('nombre', $nombre)->firstOrFail();
    }

    private function estatusVehiculo(string $nombre): EstatusVehiculo
    {
        return EstatusVehiculo::query()->where('nombre', $nombre)->firstOrFail();
    }

    private function estado(string $nombre): EstadoViaje
    {
        return EstadoViaje::query()->where('nombre', $nombre)->firstOrFail();
    }

    private function transicionPermitida(string $actual, string $nuevo): bool
    {
        return match ($actual) {
            'Solicitado' => in_array($nuevo, ['Cancelado'], true),
            'Asignado' => in_array($nuevo, ['En tránsito', 'Cancelado'], true),
            'En tránsito' => in_array($nuevo, ['Entregado', 'Cancelado'], true),
            default => false,
        };
    }
}
