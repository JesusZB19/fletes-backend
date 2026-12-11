<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActualizarOdometrosRequest;
use App\Http\Requests\AsignarViajeRequest;
use App\Http\Requests\CambiarDestinoRequest;
use App\Http\Requests\CambiarEstadoViajeRequest;
use App\Http\Requests\StoreViajeRequest;
use App\Http\Requests\UpdateViajeRequest;
use App\Http\Resources\AsignacionViajeResource;
use App\Http\Resources\DestinoViajeResource;
use App\Http\Resources\ViajeResource;
use App\Models\AsignacionViaje;
use App\Models\Chofer;
use App\Models\DestinoViaje;
use App\Models\EstadoViaje;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\Ruta;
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
            'estado',
            'asignaciones.chofer',
            'asignaciones.vehiculo',
            'asignacionVigente.chofer',
            'asignacionVigente.vehiculo',
            'destinos.ruta.origen',
            'destinos.ruta.destino',
            'destinoVigente.ruta.origen',
            'destinoVigente.ruta.destino',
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

        $idRuta = $datos['id_ruta'];
        unset($datos['id_ruta']);
        $viaje = Viaje::create($datos);
        $viaje->destinos()->create([
            'id_ruta' => $idRuta,
            'fecha_asignacion' => $viaje->fecha_solicitud,
        ]);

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
        $datos = $request->validated();
        $viaje->update($datos);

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
            $asignacionVigente = $viaje->asignacionVigente()->lockForUpdate()->first();

            if ($asignacionVigente !== null && array_key_exists('odometro_fin', $datos)) {
                throw ValidationException::withMessages([
                    'odometro_fin' => 'La lectura final de la asignación vigente solo se registra al entregar o cancelar el viaje.',
                ]);
            }

            $esChoferActual = $asignacionVigente?->id_chofer === $chofer->id;
            $esVehiculoActual = $asignacionVigente?->id_vehiculo === $vehiculo->id;

            if ($chofer->estatusChofer?->nombre !== 'Disponible' && ! $esChoferActual) {
                throw ValidationException::withMessages([
                    'id_chofer' => 'El chofer seleccionado no está disponible.',
                ]);
            }

            if ($vehiculo->estatusVehiculo?->nombre !== 'Disponible' && ! $esVehiculoActual) {
                throw ValidationException::withMessages([
                    'id_vehiculo' => 'El vehículo seleccionado no está disponible.',
                ]);
            }

            if ($asignacionVigente !== null) {
                if ($fechaAsignacion < $asignacionVigente->fecha_asignacion->format('Y-m-d')) {
                    throw ValidationException::withMessages([
                        'fecha_asignacion' => 'No puede ser anterior a la asignación vigente.',
                    ]);
                }

                if (($datos['odometro_fin'] ?? null) !== null
                    && $asignacionVigente->odometro_inicio !== null
                    && $datos['odometro_fin'] < $asignacionVigente->odometro_inicio
                ) {
                    throw ValidationException::withMessages([
                        'odometro_fin' => 'La lectura final no puede ser menor que la inicial.',
                    ]);
                }
                $this->liberarRecursos($asignacionVigente);
                $asignacionVigente->odometro_fin = $datos['odometro_fin'] ?? null;
                $asignacionVigente->update(['fecha_fin' => $fechaAsignacion]);
            }

            $asignacion = $viaje->asignaciones()->create([
                'id_chofer' => $datos['id_chofer'],
                'id_vehiculo' => $datos['id_vehiculo'],
                'fecha_asignacion' => $fechaAsignacion,
                'odometro_inicio' => $datos['odometro_inicio'] ?? null,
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

    public function actualizarOdometros(
        ActualizarOdometrosRequest $request,
        Viaje $viaje,
    ): AsignacionViajeResource {
        $asignacion = $viaje->asignacionVigente()->first();

        if ($asignacion === null) {
            throw ValidationException::withMessages([
                'viaje' => 'El viaje no tiene una asignación vigente.',
            ]);
        }

        $asignacion = $this->guardarOdometros(
            $request->validated(),
            $viaje,
            $asignacion,
        );

        return new AsignacionViajeResource($asignacion->load(['chofer', 'vehiculo']));
    }

    public function actualizarOdometrosAsignacion(
        ActualizarOdometrosRequest $request,
        Viaje $viaje,
        AsignacionViaje $asignacion,
    ): AsignacionViajeResource {
        if ($asignacion->id_viaje !== $viaje->id) {
            throw ValidationException::withMessages([
                'asignacion' => 'La asignación no pertenece al viaje indicado.',
            ]);
        }

        $asignacion = $this->guardarOdometros($request->validated(), $viaje, $asignacion);

        return new AsignacionViajeResource($asignacion->load(['chofer', 'vehiculo']));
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

        if ($estadoActual === 'Solicitado'
            && $estadoNuevo->nombre === 'Cancelado'
            && $request->validated('odometro_fin') !== null
        ) {
            throw ValidationException::withMessages([
                'odometro_fin' => 'Un viaje solicitado no puede registrar odómetro final al cancelarse.',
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

        DB::transaction(function () use ($datos, $estadoNuevo, $viaje, $request): void {
            if (in_array($estadoNuevo->nombre, ['Entregado', 'Cancelado'], true)) {
                $asignacionVigente = $viaje->asignacionVigente()->lockForUpdate()->first();

                if ($asignacionVigente !== null) {
                    $this->liberarRecursos($asignacionVigente);
                    if ($request->validated('odometro_fin') !== null
                        && $asignacionVigente->odometro_inicio !== null
                        && $request->validated('odometro_fin') < $asignacionVigente->odometro_inicio
                    ) {
                        throw ValidationException::withMessages([
                            'odometro_fin' => 'La lectura final no puede ser menor que la inicial.',
                        ]);
                    }
                    $asignacionVigente->odometro_fin = $request->validated('odometro_fin');
                    $asignacionVigente->update(['fecha_fin' => now()->toDateString()]);
                }
            }

            $viaje->update($datos);
        });

        return new ViajeResource($viaje->refresh()->load($this->relaciones()));
    }

    public function cambiarDestino(
        CambiarDestinoRequest $request,
        Viaje $viaje,
    ): DestinoViajeResource {
        if (in_array($viaje->estado->nombre, ['Entregado', 'Cancelado'], true)) {
            throw ValidationException::withMessages([
                'viaje' => 'No se puede cambiar el destino de un viaje terminado o cancelado.',
            ]);
        }

        $datos = $request->validated();
        $ruta = $viaje->destinoVigente()->with('ruta')->first()?->ruta;
        if ($ruta === null) {
            throw ValidationException::withMessages([
                'viaje' => 'El viaje no tiene una ruta vigente.',
            ]);
        }
        if ((int) $datos['id_ubicacion_destino'] === $ruta->id_origen) {
            throw ValidationException::withMessages([
                'id_ubicacion_destino' => 'El destino no puede ser igual al origen.',
            ]);
        }
        $idDestinoVigente = $ruta->id_destino;
        if ((int) $datos['id_ubicacion_destino'] === $idDestinoVigente) {
            throw ValidationException::withMessages([
                'id_ubicacion_destino' => 'El destino seleccionado ya está establecido para este viaje.',
            ]);
        }
        $rutaNueva = isset($datos['id_ruta'])
            ? Ruta::query()->findOrFail($datos['id_ruta'])
            : Ruta::query()->firstOrCreate(
                [
                    'id_origen' => $ruta->id_origen,
                    'id_destino' => $datos['id_ubicacion_destino'],
                ],
                ['activo' => true],
            );
        if ((int) $rutaNueva->id_origen !== (int) $ruta->id_origen
            || (int) $rutaNueva->id_destino !== (int) $datos['id_ubicacion_destino']
        ) {
            throw ValidationException::withMessages([
                'id_ruta' => 'No existe una ruta válida para el origen y destino seleccionados.',
            ]);
        }

        $fecha = $datos['fecha_asignacion'] ?? now()->toDateString();
        $destino = DB::transaction(function () use ($fecha, $viaje, $rutaNueva): DestinoViaje {
            $vigente = $viaje->destinoVigente()->lockForUpdate()->first();
            if ($vigente !== null) {
                if ($fecha < $vigente->fecha_asignacion->format('Y-m-d')) {
                    throw ValidationException::withMessages([
                        'fecha_asignacion' => 'No puede ser anterior al destino vigente.',
                    ]);
                }
                $vigente->update(['fecha_fin' => $fecha]);
            }

            return $viaje->destinos()->create([
                'id_ruta' => $rutaNueva->id,
                'fecha_asignacion' => $fecha,
            ]);
        });

        return new DestinoViajeResource($destino->load('ruta.destino'));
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

    /**
     * @param  array<string, mixed>  $datos
     */
    private function guardarOdometros(
        array $datos,
        Viaje $viaje,
        AsignacionViaje $asignacion,
    ): AsignacionViaje {
        return DB::transaction(function () use ($datos, $viaje, $asignacion): AsignacionViaje {
            $asignacion = AsignacionViaje::query()
                ->whereKey($asignacion->id)
                ->lockForUpdate()
                ->firstOrFail();
            $esVigente = $viaje->asignacionVigente()->whereKey($asignacion->id)->exists();

            if ($esVigente && array_key_exists('odometro_fin', $datos)) {
                throw ValidationException::withMessages([
                    'odometro_fin' => 'La lectura final de la asignación vigente solo se registra al entregar o cancelar el viaje.',
                ]);
            }

            $odometroInicio = array_key_exists('odometro_inicio', $datos)
                ? $datos['odometro_inicio']
                : $asignacion->odometro_inicio;
            $odometroFin = array_key_exists('odometro_fin', $datos)
                ? $datos['odometro_fin']
                : $asignacion->odometro_fin;

            if ($odometroInicio !== null
                && $odometroFin !== null
                && $odometroFin < $odometroInicio
            ) {
                throw ValidationException::withMessages([
                    'odometro_fin' => 'La lectura final no puede ser menor que la inicial.',
                ]);
            }

            $asignacion->update([
                'odometro_inicio' => $odometroInicio,
                'odometro_fin' => $odometroFin,
            ]);

            return $asignacion;
        });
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
