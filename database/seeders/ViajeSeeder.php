<?php

namespace Database\Seeders;

use App\Models\AsignacionViaje;
use App\Models\Chofer;
use App\Models\Cliente;
use App\Models\DestinoViaje;
use App\Models\EstadoViaje;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\Ruta;
use App\Models\Ubicacion;
use App\Models\Vehiculo;
use App\Models\Viaje;
use Illuminate\Database\Seeder;

class ViajeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->limpiarViajes();

        $estados = EstadoViaje::query()->pluck('id', 'nombre');
        $clientes = Cliente::query()->pluck('id', 'nombre');
        $ubicaciones = Ubicacion::query()->pluck('id', 'nombre');
        $rutas = [
            'Puebla - Ciudad de México' => Ruta::query()
                ->where('id_origen', $ubicaciones['CEDIS Transportes del Centro'])
                ->where('id_destino', $ubicaciones['Centro logístico tercero CDMX'])
                ->value('id'),
            'León - Querétaro' => Ruta::query()
                ->where('id_origen', $ubicaciones['Planta Comercializadora del Bajío'])
                ->where('id_destino', $ubicaciones['Almacén La Región'])
                ->value('id'),
            'Querétaro - San Luis Potosí' => Ruta::query()
                ->where('id_origen', $ubicaciones['Almacén La Región'])
                ->where('id_destino', $ubicaciones['Punto de entrega San Luis'])
                ->value('id'),
        ];
        $choferes = Chofer::query()->pluck('id', 'licencia');
        $vehiculos = Vehiculo::query()->pluck('id', 'placa');

        $viajes = [
            [
                'descripcion_carga' => 'Demo - Solicitud pendiente',
                'id_cliente' => $clientes['Transportes del Centro'],
                'id_ruta' => $rutas['Puebla - Ciudad de México'],
                'id_estado_viaje' => $estados['Solicitado'],
                'fecha_solicitud' => '2026-12-11',
                'fecha_entrega_estimada' => '2026-12-15',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => null,
                'peso_kg' => 1200,
                'volumen_m3' => 8.50,
            ],
            [
                'descripcion_carga' => 'Demo - Viaje asignado',
                'id_cliente' => $clientes['Comercializadora del Bajío'],
                'id_ruta' => $rutas['León - Querétaro'],
                'id_estado_viaje' => $estados['Asignado'],
                'fecha_solicitud' => '2026-12-09',
                'fecha_entrega_estimada' => '2026-12-13',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => null,
                'peso_kg' => 3500,
                'volumen_m3' => 14.00,
                'asignacion' => [
                    'licencia' => 'LIC-DEMO-001',
                    'placa' => 'FLE-01-01',
                    'fecha_asignacion' => '2026-12-10',
                    'fecha_fin' => null,
                    'odometro_inicio' => 120450,
                    'odometro_fin' => null,
                ],
            ],
            [
                'descripcion_carga' => 'Demo - En tránsito',
                'id_cliente' => $clientes['Alimentos La Región'],
                'id_ruta' => $rutas['Querétaro - San Luis Potosí'],
                'id_estado_viaje' => $estados['En tránsito'],
                'fecha_solicitud' => '2026-12-08',
                'fecha_entrega_estimada' => '2026-12-12',
                'fecha_inicio' => '2026-12-10',
                'fecha_entrega' => null,
                'fecha_fin' => null,
                'peso_kg' => 5200,
                'volumen_m3' => 18.75,
                'asignacion' => [
                    'licencia' => 'LIC-DEMO-003',
                    'placa' => 'FLE-03-03',
                    'fecha_asignacion' => '2026-12-09',
                    'fecha_fin' => null,
                    'odometro_inicio' => 84520,
                    'odometro_fin' => null,
                ],
            ],
            [
                'descripcion_carga' => 'Demo - Viaje entregado',
                'id_cliente' => $clientes['Transportes del Centro'],
                'id_ruta' => $rutas['Puebla - Ciudad de México'],
                'id_estado_viaje' => $estados['Entregado'],
                'fecha_solicitud' => '2026-12-03',
                'fecha_entrega_estimada' => '2026-12-08',
                'fecha_inicio' => '2026-12-05',
                'fecha_entrega' => '2026-12-08',
                'fecha_fin' => '2026-12-08',
                'peso_kg' => 800,
                'volumen_m3' => 6.25,
                'asignacion' => [
                    'licencia' => 'LIC-DEMO-002',
                    'placa' => 'FLE-02-02',
                    'fecha_asignacion' => '2026-12-04',
                    'fecha_fin' => '2026-12-08',
                    'odometro_inicio' => 83980,
                    'odometro_fin' => 84520,
                ],
            ],
            [
                'descripcion_carga' => 'Demo - Viaje cancelado',
                'id_cliente' => $clientes['Comercializadora del Bajío'],
                'id_ruta' => $rutas['Querétaro - San Luis Potosí'],
                'id_estado_viaje' => $estados['Cancelado'],
                'fecha_solicitud' => '2026-12-04',
                'fecha_entrega_estimada' => '2026-12-09',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => '2026-12-06',
                'motivo_cancelacion' => 'El cliente solicitó cancelar el servicio.',
                'peso_kg' => 2100,
                'volumen_m3' => 9.00,
            ],
            [
                'descripcion_carga' => 'Demo - Solicitud regional 02',
                'id_cliente' => $clientes['Alimentos La Región'],
                'id_ruta' => $rutas['León - Querétaro'],
                'id_estado_viaje' => $estados['Solicitado'],
                'fecha_solicitud' => '2026-12-10',
                'fecha_entrega_estimada' => '2026-12-14',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => null,
                'peso_kg' => 1750,
                'volumen_m3' => 7.50,
            ],
            [
                'descripcion_carga' => 'Demo - Solicitud regional 03',
                'id_cliente' => $clientes['Transportes del Centro'],
                'id_ruta' => $rutas['Querétaro - San Luis Potosí'],
                'id_estado_viaje' => $estados['Solicitado'],
                'fecha_solicitud' => '2026-12-09',
                'fecha_entrega_estimada' => '2026-12-16',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => null,
                'peso_kg' => 640,
                'volumen_m3' => 4.20,
            ],
            [
                'descripcion_carga' => 'Demo - Solicitud urgente',
                'id_cliente' => $clientes['Comercializadora del Bajío'],
                'id_ruta' => $rutas['Puebla - Ciudad de México'],
                'id_estado_viaje' => $estados['Solicitado'],
                'fecha_solicitud' => '2026-12-08',
                'fecha_entrega_estimada' => '2026-12-11',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => null,
                'peso_kg' => 980,
                'volumen_m3' => 5.80,
            ],
            [
                'descripcion_carga' => 'Demo - Viaje cancelado 02',
                'id_cliente' => $clientes['Alimentos La Región'],
                'id_ruta' => $rutas['León - Querétaro'],
                'id_estado_viaje' => $estados['Cancelado'],
                'fecha_solicitud' => '2026-12-01',
                'fecha_entrega_estimada' => '2026-12-05',
                'fecha_inicio' => null,
                'fecha_entrega' => null,
                'fecha_fin' => '2026-12-03',
                'motivo_cancelacion' => 'La carga dejó de estar disponible.',
                'peso_kg' => 2300,
                'volumen_m3' => 11.25,
            ],
            [
                'descripcion_carga' => 'Demo - Viaje entregado 02',
                'id_cliente' => $clientes['Comercializadora del Bajío'],
                'id_ruta' => $rutas['León - Querétaro'],
                'id_estado_viaje' => $estados['Entregado'],
                'fecha_solicitud' => '2026-11-28',
                'fecha_entrega_estimada' => '2026-12-02',
                'fecha_inicio' => '2026-11-30',
                'fecha_entrega' => '2026-12-02',
                'fecha_fin' => '2026-12-02',
                'peso_kg' => 4100,
                'volumen_m3' => 16.50,
                'asignacion' => [
                    'licencia' => 'LIC-DEMO-002',
                    'placa' => 'FLE-02-02',
                    'fecha_asignacion' => '2026-11-29',
                    'fecha_fin' => '2026-12-02',
                    'odometro_inicio' => 82500,
                    'odometro_fin' => 83110,
                ],
            ],
        ];

        foreach ($viajes as $datosViaje) {
            $datosAsignacion = $datosViaje['asignacion'] ?? null;
            unset($datosViaje['asignacion']);
            $idRuta = $datosViaje['id_ruta'];
            unset($datosViaje['id_ruta']);

            $viaje = Viaje::updateOrCreate(
                ['descripcion_carga' => $datosViaje['descripcion_carga']],
                $datosViaje,
            );

            DestinoViaje::query()->where('id_viaje', $viaje->id)->delete();
            $viaje->destinos()->create([
                'id_ruta' => $idRuta,
                'fecha_asignacion' => $viaje->fecha_solicitud,
            ]);

            if ($datosAsignacion !== null) {
                $datosAsignacion['id_chofer'] = $choferes[$datosAsignacion['licencia']];
                $datosAsignacion['id_vehiculo'] = $vehiculos[$datosAsignacion['placa']];
                unset($datosAsignacion['licencia'], $datosAsignacion['placa']);

                $asignacionVigente = AsignacionViaje::query()
                    ->where('id_viaje', $viaje->id)
                    ->whereNull('fecha_fin')
                    ->first();

                if ($datosAsignacion['fecha_fin'] !== null && $asignacionVigente !== null) {
                    $asignacionVigente->update(['fecha_fin' => $datosAsignacion['fecha_fin']]);
                }

                $asignacion = $asignacionVigente
                    ?? AsignacionViaje::query()->where('id_viaje', $viaje->id)->first()
                    ?? new AsignacionViaje(['id_viaje' => $viaje->id]);
                $asignacion->fill($datosAsignacion);
                $asignacion->save();
            }
        }

        Chofer::query()
            ->whereIn('licencia', ['LIC-DEMO-001', 'LIC-DEMO-003'])
            ->update([
                'id_estatus_chofer' => EstatusChofer::query()->where('nombre', 'En ruta')->value('id'),
            ]);
        Vehiculo::query()
            ->whereIn('placa', ['FLE-01-01', 'FLE-03-03'])
            ->update([
                'id_estatus_vehiculo' => EstatusVehiculo::query()
                    ->where('nombre', 'En ruta')
                    ->value('id'),
            ]);

        $this->sincronizarEstatusRecursos();
    }

    private function limpiarViajes(): void
    {
        Viaje::query()->delete();
    }

    private function sincronizarEstatusRecursos(): void
    {
        $asignacionesVigentes = AsignacionViaje::query()
            ->whereNull('fecha_fin')
            ->get(['id_chofer', 'id_vehiculo']);
        $choferesEnRuta = $asignacionesVigentes->pluck('id_chofer')->unique()->values();
        $vehiculosEnRuta = $asignacionesVigentes->pluck('id_vehiculo')->unique()->values();
        $estatusDisponibleChofer = EstatusChofer::query()
            ->where('nombre', 'Disponible')
            ->value('id');
        $estatusEnRutaChofer = EstatusChofer::query()
            ->where('nombre', 'En ruta')
            ->value('id');
        $estatusDisponibleVehiculo = EstatusVehiculo::query()
            ->where('nombre', 'Disponible')
            ->value('id');
        $estatusEnRutaVehiculo = EstatusVehiculo::query()
            ->where('nombre', 'En ruta')
            ->value('id');

        Chofer::query()
            ->whereIn('id', $choferesEnRuta)
            ->update(['id_estatus_chofer' => $estatusEnRutaChofer]);
        Chofer::query()
            ->where('id_estatus_chofer', $estatusEnRutaChofer)
            ->whereNotIn('id', $choferesEnRuta)
            ->update(['id_estatus_chofer' => $estatusDisponibleChofer]);

        Vehiculo::query()
            ->whereIn('id', $vehiculosEnRuta)
            ->update(['id_estatus_vehiculo' => $estatusEnRutaVehiculo]);
        Vehiculo::query()
            ->where('id_estatus_vehiculo', $estatusEnRutaVehiculo)
            ->whereNotIn('id', $vehiculosEnRuta)
            ->update(['id_estatus_vehiculo' => $estatusDisponibleVehiculo]);
    }
}
