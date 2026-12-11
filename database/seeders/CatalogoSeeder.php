<?php

namespace Database\Seeders;

use App\Models\Chofer;
use App\Models\Cliente;
use App\Models\Ruta;
use App\Models\Ubicacion;
use App\Models\Vehiculo;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $clientes = $this->sembrarClientes();
        $this->sembrarChoferes();
        $this->sembrarVehiculos();
        $ubicaciones = $this->sembrarUbicaciones($clientes);
        $this->sembrarRutas($ubicaciones);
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
        $datos = [
            ['licencia' => 'LIC-DEMO-001', 'nombre' => 'Carlos Méndez', 'telefono' => '2225551001', 'estatus' => 'Disponible'],
            ['licencia' => 'LIC-DEMO-002', 'nombre' => 'Elena Torres', 'telefono' => '4775551002', 'estatus' => 'Disponible'],
            ['licencia' => 'LIC-DEMO-003', 'nombre' => 'Jorge Castillo', 'telefono' => '4425551003', 'estatus' => 'En ruta'],
            ['licencia' => 'LIC-DEMO-004', 'nombre' => 'Laura Navarro', 'telefono' => '2225551004', 'estatus' => 'Inactivo'],
        ];

        foreach ($datos as $datosChofer) {
            Chofer::updateOrCreate(
                ['licencia' => $datosChofer['licencia']],
                $datosChofer,
            );
        }
    }

    private function sembrarVehiculos(): void
    {
        $datos = [
            ['placa' => 'FLE-01-01', 'tipo' => 'Camión rabón', 'capacidad' => 8.00, 'estatus' => 'Disponible'],
            ['placa' => 'FLE-02-02', 'tipo' => 'Camioneta', 'capacidad' => 1.50, 'estatus' => 'Disponible'],
            ['placa' => 'FLE-03-03', 'tipo' => 'Tractocamión', 'capacidad' => 20.00, 'estatus' => 'En ruta'],
            ['placa' => 'FLE-04-04', 'tipo' => 'Camión torton', 'capacidad' => 15.00, 'estatus' => 'Mantenimiento'],
        ];

        foreach ($datos as $datosVehiculo) {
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
        ];

        foreach ($rutas as $datosRuta) {
            Ruta::updateOrCreate(
                ['nombre' => $datosRuta['nombre']],
                [...$datosRuta, 'activo' => true],
            );
        }
    }
}
