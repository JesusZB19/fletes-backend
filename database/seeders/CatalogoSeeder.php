<?php

namespace Database\Seeders;

use App\Models\Chofer;
use App\Models\Cliente;
use App\Models\EstadoViaje;
use App\Models\EstatusChofer;
use App\Models\EstatusVehiculo;
use App\Models\Ruta;
use App\Models\TipoVehiculo;
use App\Models\Ubicacion;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $this->sembrarEstadosViaje();
        $clientes = $this->sembrarClientes();
        $this->sembrarChoferes();
        $this->sembrarVehiculos();
        $ubicaciones = $this->sembrarUbicaciones($clientes);
        $this->sembrarRutas($ubicaciones);
    }

    private function sembrarEstadosViaje(): void
    {
        foreach (['Solicitado', 'Asignado', 'En tránsito', 'Entregado', 'Cancelado'] as $nombre) {
            EstadoViaje::updateOrCreate(['nombre' => $nombre]);
        }
    }

    /**
     * @return array<string, Cliente>
     */
    private function sembrarClientes(): array
    {
        $datos = [
            [
                'nombre' => 'Transportes del Centro',
                'rfc' => 'TCE010203AB1',
                'contacto' => 'Ana López',
                'telefono' => '2225550101',
                'correo' => 'ana.lopez@transportes-centro.test',
            ],
            [
                'nombre' => 'Comercializadora del Bajío',
                'rfc' => 'CBA040506CD2',
                'contacto' => 'Marco Hernández',
                'telefono' => '4775550102',
                'correo' => 'marco.hernandez@comercializadora-bajio.test',
            ],
            [
                'nombre' => 'Alimentos La Región',
                'rfc' => 'ALR070809EF3',
                'contacto' => 'Sofía Ramírez',
                'telefono' => '4425550103',
                'correo' => 'sofia.ramirez@alimentos-region.test',
            ],
            [
                'nombre' => 'Logística Sierra',
                'rfc' => 'LSI101112GH4',
                'contacto' => 'Daniela Cruz',
                'telefono' => '7225550104',
                'correo' => 'daniela.cruz@logistica-sierra.test',
            ],
            [
                'nombre' => 'Manufacturas del Altiplano',
                'rfc' => 'MAL131415IJ5',
                'contacto' => 'Roberto Salgado',
                'telefono' => '4495550105',
                'correo' => 'roberto.salgado@manufacturas-altiplano.test',
            ],
        ];

        $clientes = [];
        foreach ($datos as $datosCliente) {
            $cliente = Cliente::updateOrCreate(
                ['nombre' => $datosCliente['nombre']],
                $datosCliente,
            );
            $clientes[$cliente->nombre] = $cliente;
        }

        return $clientes;
    }

    private function sembrarChoferes(): void
    {
        $estatus = EstatusChofer::query()->pluck('id', 'nombre');
        $datos = [
            ['licencia' => 'LIC-DEMO-001', 'nombre' => 'Carlos Méndez', 'telefono' => '2225551001', 'estatus' => 'Disponible'],
            ['licencia' => 'LIC-DEMO-002', 'nombre' => 'Elena Torres', 'telefono' => '4775551002', 'estatus' => 'Disponible'],
            ['licencia' => 'LIC-DEMO-003', 'nombre' => 'Jorge Castillo', 'telefono' => '4425551003', 'estatus' => 'En ruta'],
            ['licencia' => 'LIC-DEMO-004', 'nombre' => 'Laura Navarro', 'telefono' => '2225551004', 'estatus' => 'Inactivo'],
            ['licencia' => 'LIC-DEMO-005', 'nombre' => 'Miguel Ríos', 'telefono' => '7225551005', 'estatus' => 'Disponible'],
            ['licencia' => 'LIC-DEMO-006', 'nombre' => 'Patricia Gómez', 'telefono' => '4495551006', 'estatus' => 'Disponible'],
            ['licencia' => 'LIC-DEMO-007', 'nombre' => 'Andrés Vázquez', 'telefono' => '8185551007', 'estatus' => 'Disponible'],
        ];

        foreach ($datos as $datosChofer) {
            $datosChofer['id_estatus_chofer'] = $estatus[$datosChofer['estatus']];
            unset($datosChofer['estatus']);
            Chofer::updateOrCreate(
                ['licencia' => $datosChofer['licencia']],
                $datosChofer,
            );
        }
    }

    private function sembrarVehiculos(): void
    {
        $estatus = EstatusVehiculo::query()->pluck('id', 'nombre');
        $tipos = TipoVehiculo::query()->pluck('id', 'nombre');
        $datos = [
            ['placa' => 'FLE-01-01', 'tipo' => 'Camión rabón', 'capacidad' => 8.00, 'estatus' => 'Disponible'],
            ['placa' => 'FLE-02-02', 'tipo' => 'Camioneta', 'capacidad' => 1.50, 'estatus' => 'Disponible'],
            ['placa' => 'FLE-03-03', 'tipo' => 'Tractocamión', 'capacidad' => 20.00, 'estatus' => 'En ruta'],
            ['placa' => 'FLE-04-04', 'tipo' => 'Camión torton', 'capacidad' => 15.00, 'estatus' => 'Mantenimiento'],
            ['placa' => 'FLE-05-05', 'tipo' => 'Caja seca', 'capacidad' => 10.00, 'estatus' => 'Disponible'],
            ['placa' => 'FLE-06-06', 'tipo' => 'Camión rabón', 'capacidad' => 8.00, 'estatus' => 'Disponible'],
            ['placa' => 'FLE-07-07', 'tipo' => 'Camioneta', 'capacidad' => 2.00, 'estatus' => 'Disponible'],
        ];

        foreach ($datos as $datosVehiculo) {
            $datosVehiculo['id_estatus_vehiculo'] = $estatus[$datosVehiculo['estatus']];
            $datosVehiculo['id_tipo_vehiculo'] = $tipos[$datosVehiculo['tipo']];
            unset($datosVehiculo['estatus'], $datosVehiculo['tipo']);
            Vehiculo::updateOrCreate(
                ['placa' => $datosVehiculo['placa']],
                $datosVehiculo,
            );
        }
    }

    /**
     * @param  array<string, Cliente>  $clientes
     * @return array<string, Ubicacion>
     */
    private function sembrarUbicaciones(array $clientes): array
    {
        $datos = [
            [
                'nombre' => 'CEDIS Transportes del Centro',
                'direccion' => 'Av. Industrial 1200',
                'referencia' => 'Entrada por el portón norte',
                'ciudad' => 'Puebla',
                'estado' => 'Puebla',
                'codigo_postal' => '72000',
                'pais' => 'México',
                'id_cliente' => $clientes['Transportes del Centro']->id,
            ],
            [
                'nombre' => 'Planta Comercializadora del Bajío',
                'direccion' => 'Carretera León-Silao km 8',
                'referencia' => 'Andén 4',
                'ciudad' => 'León',
                'estado' => 'Guanajuato',
                'codigo_postal' => '37290',
                'pais' => 'México',
                'id_cliente' => $clientes['Comercializadora del Bajío']->id,
            ],
            [
                'nombre' => 'Almacén La Región',
                'direccion' => 'Blvd. Bernardo Quintana 500',
                'referencia' => 'Recepción de mercancía',
                'ciudad' => 'Querétaro',
                'estado' => 'Querétaro',
                'codigo_postal' => '76000',
                'pais' => 'México',
                'id_cliente' => $clientes['Alimentos La Región']->id,
            ],
            [
                'nombre' => 'Centro logístico tercero CDMX',
                'direccion' => 'Av. Central 850',
                'referencia' => 'Patio B, acceso para carga pesada',
                'ciudad' => 'Ciudad de México',
                'estado' => 'Ciudad de México',
                'codigo_postal' => '09040',
                'pais' => 'México',
                'id_cliente' => null,
            ],
            [
                'nombre' => 'Punto de entrega San Luis',
                'direccion' => 'Eje 102 340',
                'referencia' => 'Frente al parque industrial',
                'ciudad' => 'San Luis Potosí',
                'estado' => 'San Luis Potosí',
                'codigo_postal' => '78395',
                'pais' => 'México',
                'id_cliente' => null,
            ],
            [
                'nombre' => 'Centro logístico Sierra Toluca',
                'direccion' => 'Av. Alfredo del Mazo 1800',
                'referencia' => 'Andén de distribución norte',
                'ciudad' => 'Toluca',
                'estado' => 'Estado de México',
                'codigo_postal' => '50010',
                'pais' => 'México',
                'id_cliente' => $clientes['Logística Sierra']->id,
            ],
            [
                'nombre' => 'Planta Manufacturas Aguascalientes',
                'direccion' => 'Av. Siglo XXI 2400',
                'referencia' => 'Acceso por patio de proveedores',
                'ciudad' => 'Aguascalientes',
                'estado' => 'Aguascalientes',
                'codigo_postal' => '20290',
                'pais' => 'México',
                'id_cliente' => $clientes['Manufacturas del Altiplano']->id,
            ],
            [
                'nombre' => 'Patio tercero Monterrey',
                'direccion' => 'Carretera Miguel Alemán km 14',
                'referencia' => 'Puerta 3, patio de carga',
                'ciudad' => 'Monterrey',
                'estado' => 'Nuevo León',
                'codigo_postal' => '66600',
                'pais' => 'México',
                'id_cliente' => null,
            ],
            [
                'nombre' => 'Centro de distribución Veracruz',
                'direccion' => 'Av. Rafael Cuervo 920',
                'referencia' => 'Muelle de carga principal',
                'ciudad' => 'Veracruz',
                'estado' => 'Veracruz',
                'codigo_postal' => '91800',
                'pais' => 'México',
                'id_cliente' => null,
            ],
        ];

        $ubicaciones = [];
        foreach ($datos as $datosUbicacion) {
            $ubicacion = Ubicacion::updateOrCreate(
                ['nombre' => $datosUbicacion['nombre']],
                [...$datosUbicacion, 'activo' => true],
            );
            $ubicaciones[$ubicacion->nombre] = $ubicacion;
        }

        return $ubicaciones;
    }

    /**
     * @param  array<string, Ubicacion>  $ubicaciones
     */
    private function sembrarRutas(array $ubicaciones): void
    {
        $rutas = [
            [
                'nombre' => 'Puebla - Ciudad de México',
                'id_origen' => $ubicaciones['CEDIS Transportes del Centro']->id,
                'id_destino' => $ubicaciones['Centro logístico tercero CDMX']->id,
            ],
            [
                'nombre' => 'León - Querétaro',
                'id_origen' => $ubicaciones['Planta Comercializadora del Bajío']->id,
                'id_destino' => $ubicaciones['Almacén La Región']->id,
            ],
            [
                'nombre' => 'Querétaro - San Luis Potosí',
                'id_origen' => $ubicaciones['Almacén La Región']->id,
                'id_destino' => $ubicaciones['Punto de entrega San Luis']->id,
            ],
            [
                'nombre' => 'Toluca - Aguascalientes',
                'id_origen' => $ubicaciones['Centro logístico Sierra Toluca']->id,
                'id_destino' => $ubicaciones['Planta Manufacturas Aguascalientes']->id,
            ],
            [
                'nombre' => 'Aguascalientes - Monterrey',
                'id_origen' => $ubicaciones['Planta Manufacturas Aguascalientes']->id,
                'id_destino' => $ubicaciones['Patio tercero Monterrey']->id,
            ],
            [
                'nombre' => 'Monterrey - Veracruz',
                'id_origen' => $ubicaciones['Patio tercero Monterrey']->id,
                'id_destino' => $ubicaciones['Centro de distribución Veracruz']->id,
            ],
        ];

        foreach ($rutas as $datosRuta) {
            Ruta::updateOrCreate(
                ['nombre' => $datosRuta['nombre']],
                [...$datosRuta, 'activo' => true],
            );
        }
    }
}
