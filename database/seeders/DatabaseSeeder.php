<?php

namespace Database\Seeders;

use App\Enums\Rol;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $usuarios = $this->sembrarUsuarios();
        $categorias = $this->sembrarCategorias();
        $productos = $this->sembrarProductos($usuarios, $categorias);
        $this->sembrarVentas($usuarios, $productos);
    }

    /**
     * @return array<string, Usuario>
     */
    private function sembrarUsuarios(): array
    {
        $definiciones = [
            'admin' => ['nombre' => 'Juan', 'apellidos' => 'López Núñez', 'correo' => 'admin@cazfixt.test', 'rol' => Rol::Administrador, 'telefono' => '961 192 4644'],
            'empleado' => ['nombre' => 'Mario', 'apellidos' => 'Sánchez', 'correo' => 'empleado@cazfixt.test', 'rol' => Rol::Empleado, 'telefono' => '961 100 2030'],
            'cliente' => ['nombre' => 'María', 'apellidos' => 'Hernández', 'correo' => 'cliente@cazfixt.test', 'rol' => Rol::Cliente, 'telefono' => '961 200 3040'],
            'maria' => ['nombre' => 'Ana', 'apellidos' => 'Gómez Ruiz', 'correo' => 'maria@cazfixt.test', 'rol' => Rol::Cliente, 'telefono' => '961 300 4050'],
            'pedro' => ['nombre' => 'Pedro', 'apellidos' => 'Martínez', 'correo' => 'pedro@cazfixt.test', 'rol' => Rol::Cliente, 'telefono' => '961 400 5060'],
        ];

        $usuarios = [];

        foreach ($definiciones as $llave => $datos) {
            $usuarios[$llave] = Usuario::firstOrCreate(
                ['correo' => $datos['correo']],
                [
                    'nombre' => $datos['nombre'],
                    'apellidos' => $datos['apellidos'],
                    'password' => 'Password123',
                    'rol' => $datos['rol'],
                    'telefono' => $datos['telefono'],
                ]
            );
        }

        return $usuarios;
    }

    /**
     * @return array<string, Categoria>
     */
    private function sembrarCategorias(): array
    {
        $definiciones = [
            'displays' => ['nombre' => 'Displays y Pantallas', 'descripcion' => 'Módulos completos OLED, AMOLED e Incell para Apple, Samsung, Xiaomi y Motorola.'],
            'baterias' => ['nombre' => 'Baterías de Alta Capacidad', 'descripcion' => 'Baterías internas con chip original, 0 ciclos de carga y protección térmica.'],
            'carga' => ['nombre' => 'Centros de Carga y Flexores', 'descripcion' => 'Módulos sub-placa flex con conector USB-C / Lightning, micrófono y carga rápida.'],
            'soldadura' => ['nombre' => 'Estaciones y Soldadura', 'descripcion' => 'Pistolas de aire caliente, cautines de precisión T12/JBC, fuentes de poder y planchas LCD.'],
            'microscopios' => ['nombre' => 'Microscopios y Diagnóstico', 'descripcion' => 'Microscopios trinoculares estereoscópicos, cámaras HDMI y multímetros de precisión.'],
            'consumibles' => ['nombre' => 'Consumibles y Químicos', 'descripcion' => 'Pegamentos B7000/T7000, estaño en pasta 183°C, flux UV559, alcohol isopropílico y cinta Kapton.'],
            'herramientas' => ['nombre' => 'Herramientas de Precisión', 'descripcion' => 'Kits de destornilladores pentalobe/tri-point, pinzas curvas ESD, espátulas iSesamo y tapetes térmicos.'],
        ];

        $categorias = [];

        foreach ($definiciones as $llave => $datos) {
            $categorias[$llave] = Categoria::firstOrCreate(['nombre' => $datos['nombre']], ['descripcion' => $datos['descripcion']]);
        }

        return $categorias;
    }

    /**
     * @param  array<string, Usuario>  $usuarios
     * @param  array<string, Categoria>  $categorias
     * @return array<int, Producto>
     */
    private function sembrarProductos(array $usuarios, array $categorias): array
    {
        $definiciones = [
            ['nombre' => 'Pantalla OLED Calidad Original iPhone 13 Pro', 'descripcion' => 'Módulo display Super Retina XDR 120Hz ProMotion con soporte TrueTone, táctil capacitivo multitouch y marco reforzado.', 'precio' => 2850.00, 'existencia' => 12, 'vendedor' => 'admin', 'categorias' => ['displays']],
            ['nombre' => 'Pantalla Dynamic AMOLED 2X Samsung Galaxy S23 Ultra', 'descripcion' => 'Display con marco original Service Pack, resolución QHD+, lector ultrasónico compatible y calibración de fábrica.', 'precio' => 4600.00, 'existencia' => 6, 'vendedor' => 'admin', 'categorias' => ['displays']],
            ['nombre' => 'Pantalla LCD Incell Xiaomi Redmi Note 12 4G / 5G', 'descripcion' => 'Refacción calidad Incell de alta tasa de refresco, brillo nítido y ajuste exacto al chasis del equipo.', 'precio' => 580.00, 'existencia' => 25, 'vendedor' => 'empleado', 'categorias' => ['displays']],
            ['nombre' => 'Batería de Reemplazo Premium iPhone 12 / 12 Pro 2815mAh', 'descripcion' => 'Celda de polímero de litio con chip de control TI, 0 ciclos de carga y protección de sobrevoltaje.', 'precio' => 450.00, 'existencia' => 30, 'vendedor' => 'admin', 'categorias' => ['baterias']],
            ['nombre' => 'Batería Original Service Pack Samsung A54 5G (EB-BA546ABY)', 'descripcion' => 'Capacidad nominal 5000mAh, incluye cinta adhesiva térmica de montaje para chasis y etiqueta de autenticidad.', 'precio' => 520.00, 'existencia' => 18, 'vendedor' => 'empleado', 'categorias' => ['baterias']],
            ['nombre' => 'Sub-Placa Centro de Carga USB-C Moto G60 con Micrófono', 'descripcion' => 'Módulo flex conector tipo C compatible con carga rápida TurboPower 30W y componentes IC integrados.', 'precio' => 220.00, 'existencia' => 20, 'vendedor' => 'empleado', 'categorias' => ['carga']],
            ['nombre' => 'Flex de Interconexión Main a Sub-Board Xiaomi Poco X3 Pro', 'descripcion' => 'Flex FPC de transmisión de datos y alimentación para carga rápida 33W, con blindaje y conectores reforzados.', 'precio' => 180.00, 'existencia' => 15, 'vendedor' => 'admin', 'categorias' => ['carga']],
            ['nombre' => 'Estación de Calor 2 en 1 Sugon 8620DX Pro 1000W', 'descripcion' => 'Estación profesional con control digital de temperatura, flujo de aire ciclónico y apagado magnético del mango.', 'precio' => 3750.00, 'existencia' => 5, 'vendedor' => 'admin', 'categorias' => ['soldadura', 'herramientas']],
            ['nombre' => 'Plancha Separadora de Pantallas LCD Mechanic 968 con Bomba de Vacío', 'descripcion' => 'Placa de aluminio con control PID de calentamiento constante hasta 120°C y succión integrada para displays.', 'precio' => 1450.00, 'existencia' => 8, 'vendedor' => 'admin', 'categorias' => ['soldadura', 'displays']],
            ['nombre' => 'Microscopio Trinocular Estereoscópico Relife RL-M3T con Luz LED', 'descripcion' => 'Zoom continuo de 7X a 45X, distancia de trabajo amplia para microelectrónica y reparación de placas.', 'precio' => 5900.00, 'existencia' => 4, 'vendedor' => 'admin', 'categorias' => ['microscopios', 'herramientas']],
            ['nombre' => 'Pegamento Negro T7000 Profesional 110ml para Pantallas', 'descripcion' => 'Adhesivo epóxico de alta elasticidad color negro, sellado impermeable ideal para pantallas oscuras.', 'precio' => 135.00, 'existencia' => 45, 'vendedor' => 'empleado', 'categorias' => ['consumibles', 'displays']],
            ['nombre' => 'Estaño en Pasta Mechanic 183°C Sn63/Pb37 35g', 'descripcion' => 'Soldadura en pasta especial para reballing de circuitos integrados BGA y conectores FPC de precisión.', 'precio' => 190.00, 'existencia' => 40, 'vendedor' => 'empleado', 'categorias' => ['consumibles', 'soldadura']],
            ['nombre' => 'Kit de Destornilladores de Precisión 2D Mechanic King Pro', 'descripcion' => 'Aleación de magnesio y silicio, cabeza con rodamiento silencioso y puntas magnetizadas antideslizantes.', 'precio' => 650.00, 'existencia' => 22, 'vendedor' => 'empleado', 'categorias' => ['herramientas']],
            ['nombre' => 'Juego de Pinzas de Titanio Ultradelgadas Relife RT-11C / 15C', 'descripcion' => 'Pinzas no magnéticas de 0.15mm de punta para colocación de puentes (jumper) y microcomponentes 0201.', 'precio' => 340.00, 'existencia' => 18, 'vendedor' => 'empleado', 'categorias' => ['herramientas']],
        ];

        $productos = [];

        foreach ($definiciones as $datos) {
            $producto = Producto::firstOrCreate(
                ['nombre' => $datos['nombre']],
                [
                    'usuario_id' => $usuarios[$datos['vendedor']]->id,
                    'descripcion' => $datos['descripcion'],
                    'precio' => $datos['precio'],
                    'existencia' => $datos['existencia'],
                    'activo' => true,
                ]
            );

            $producto->categorias()->syncWithoutDetaching(
                collect($datos['categorias'])->map(fn (string $llave) => $categorias[$llave]->id)->all()
            );

            $productos[] = $producto;
        }

        return $productos;
    }

    /**
     * Ventas distribuidas en los últimos seis meses para alimentar Chart.js.
     *
     * @param  array<string, Usuario>  $usuarios
     * @param  array<int, Producto>  $productos
     */
    private function sembrarVentas(array $usuarios, array $productos): void
    {
        if (Venta::query()->exists()) {
            return;
        }

        $clientes = [$usuarios['cliente'], $usuarios['maria'], $usuarios['pedro']];

        foreach (range(5, 0) as $mesAtras) {
            foreach (range(0, 3) as $indice) {
                $producto = $productos[($mesAtras + $indice * 3) % count($productos)];
                $cantidad = 1 + (($mesAtras + $indice) % 2);
                $precio = (float) $producto->precio;

                Venta::create([
                    'producto_id' => $producto->id,
                    'vendedor_id' => $producto->usuario_id,
                    'cliente_id' => $clientes[$indice % count($clientes)]->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'total' => round($precio * $cantidad, 2),
                    'fecha' => now()->startOfMonth()->subMonthsNoOverflow($mesAtras)->addDays(3 + $indice * 6)->setTime(11 + $indice, 30),
                ]);

                $producto->decrement('existencia', $cantidad);
            }
        }
    }
}
