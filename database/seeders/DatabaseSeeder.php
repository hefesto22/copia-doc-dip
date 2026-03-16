<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\Computadora;
use App\Models\Consola;
use App\Models\DatosEmpresa;
use App\Models\Factura;
use App\Models\ProductosFactura;
use App\Models\Credito;
use App\Models\CreditoImagen;
use App\Models\PagoCuota;
use App\Models\Reparacion;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ╔══════════════════════════════════════════════════════════╗
        // ║                      1. ROLES                           ║
        // ╚══════════════════════════════════════════════════════════╝

        $adminRoleId       = DB::table('roles')->insertGetId(['name' => 'admin',       'created_at' => now(), 'updated_at' => now()]);
        $propietarioRoleId = DB::table('roles')->insertGetId(['name' => 'propietario', 'created_at' => now(), 'updated_at' => now()]);
        $encargadoRoleId   = DB::table('roles')->insertGetId(['name' => 'encargado',   'created_at' => now(), 'updated_at' => now()]);
        $tecnicoRoleId     = DB::table('roles')->insertGetId(['name' => 'tecnico',     'created_at' => now(), 'updated_at' => now()]);

        // ╔══════════════════════════════════════════════════════════╗
        // ║                     2. USUARIOS                         ║
        // ╚══════════════════════════════════════════════════════════╝

        $password = Hash::make('12345678');

        // Admin principal
        $admin = User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@gmail.com',
            'password' => $password,
            'role_id'  => $adminRoleId,
        ]);

        // Propietario 1 - Tienda de tecnología
        $propietario1 = User::create([
            'name'     => 'Carlos Mendoza',
            'email'    => 'carlos@gmail.com',
            'password' => $password,
            'role_id'  => $propietarioRoleId,
        ]);

        // Propietario 2 - Tienda de reparaciones
        $propietario2 = User::create([
            'name'     => 'María López',
            'email'    => 'maria@gmail.com',
            'password' => $password,
            'role_id'  => $propietarioRoleId,
        ]);

        // Encargado creado por Propietario 1
        $encargado1 = User::create([
            'name'       => 'José Hernández',
            'email'      => 'jose@gmail.com',
            'password'   => $password,
            'role_id'    => $encargadoRoleId,
            'created_by' => $propietario1->id,
        ]);

        // Encargado creado por Propietario 2
        $encargado2 = User::create([
            'name'       => 'Ana Martínez',
            'email'      => 'ana@gmail.com',
            'password'   => $password,
            'role_id'    => $encargadoRoleId,
            'created_by' => $propietario2->id,
        ]);

        // Técnico creado por Propietario 1
        $tecnico1 = User::create([
            'name'       => 'Pedro García',
            'email'      => 'pedro@gmail.com',
            'password'   => $password,
            'role_id'    => $tecnicoRoleId,
            'created_by' => $propietario1->id,
        ]);

        // Técnico creado por Propietario 2
        $tecnico2 = User::create([
            'name'       => 'Luis Rodríguez',
            'email'      => 'luis@gmail.com',
            'password'   => $password,
            'role_id'    => $tecnicoRoleId,
            'created_by' => $propietario2->id,
        ]);

        // ╔══════════════════════════════════════════════════════════╗
        // ║                    3. CATEGORÍAS                        ║
        // ╚══════════════════════════════════════════════════════════╝

        $categoriasData = [
            ['nombre' => 'Laptops',      'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Desktops',     'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Accesorios',   'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Componentes',  'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Periféricos',  'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Consolas',     'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Redes',        'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Celulares',    'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Tablets',      'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Audio',        'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Impresoras',   'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Software',     'user_id' => $propietario2->id, 'estado' => false],
        ];

        $categorias = [];
        foreach ($categoriasData as $cat) {
            $categorias[] = Categoria::create($cat);
        }

        // ╔══════════════════════════════════════════════════════════╗
        // ║                      4. MARCAS                          ║
        // ╚══════════════════════════════════════════════════════════╝

        $marcasData = [
            ['nombre' => 'HP',        'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Dell',      'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Lenovo',    'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Asus',      'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Acer',      'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Apple',     'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Sony',      'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Microsoft', 'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Nintendo',  'user_id' => $propietario1->id, 'estado' => true],
            ['nombre' => 'Samsung',   'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'LG',        'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Xiaomi',    'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Huawei',    'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Epson',     'user_id' => $propietario2->id, 'estado' => true],
            ['nombre' => 'Canon',     'user_id' => $propietario2->id, 'estado' => false],
        ];

        $marcas = [];
        foreach ($marcasData as $marca) {
            $marcas[] = Marca::create($marca);
        }

        // Indexar marcas por nombre para fácil acceso
        $marcasPorNombre = collect($marcas)->keyBy('nombre');

        // Indexar categorías por nombre
        $categoriasPorNombre = collect($categorias)->keyBy('nombre');

        // ╔══════════════════════════════════════════════════════════╗
        // ║                    5. PRODUCTOS                         ║
        // ╚══════════════════════════════════════════════════════════╝

        $productosData = [
            // Productos del Propietario 1
            ['nombre' => 'Mouse Inalámbrico Logitech M185',  'categoria_id' => $categoriasPorNombre['Periféricos']->id, 'marca_id' => $marcasPorNombre['HP']->id,       'user_id' => $propietario1->id, 'precio' => 450.00,   'costo' => 280.00,   'isv' => 15.00, 'stock' => 50, 'estado' => 'activo'],
            ['nombre' => 'Teclado Mecánico RGB',             'categoria_id' => $categoriasPorNombre['Periféricos']->id, 'marca_id' => $marcasPorNombre['Asus']->id,      'user_id' => $propietario1->id, 'precio' => 1200.00,  'costo' => 750.00,   'isv' => 15.00, 'stock' => 30, 'estado' => 'activo'],
            ['nombre' => 'Cable HDMI 2.0 - 3 metros',       'categoria_id' => $categoriasPorNombre['Accesorios']->id,  'marca_id' => $marcasPorNombre['Dell']->id,      'user_id' => $propietario1->id, 'precio' => 180.00,   'costo' => 90.00,    'isv' => 15.00, 'stock' => 100,'estado' => 'activo'],
            ['nombre' => 'SSD Kingston 480GB',               'categoria_id' => $categoriasPorNombre['Componentes']->id, 'marca_id' => $marcasPorNombre['HP']->id,        'user_id' => $propietario1->id, 'precio' => 1500.00,  'costo' => 900.00,   'isv' => 15.00, 'stock' => 25, 'estado' => 'activo'],
            ['nombre' => 'Memoria RAM DDR4 8GB',             'categoria_id' => $categoriasPorNombre['Componentes']->id, 'marca_id' => $marcasPorNombre['HP']->id,        'user_id' => $propietario1->id, 'precio' => 850.00,   'costo' => 500.00,   'isv' => 15.00, 'stock' => 40, 'estado' => 'activo'],
            ['nombre' => 'Router WiFi TP-Link AC1200',       'categoria_id' => $categoriasPorNombre['Redes']->id,       'marca_id' => $marcasPorNombre['HP']->id,        'user_id' => $propietario1->id, 'precio' => 1100.00,  'costo' => 650.00,   'isv' => 15.00, 'stock' => 15, 'estado' => 'activo'],
            ['nombre' => 'Webcam HD 1080p',                  'categoria_id' => $categoriasPorNombre['Periféricos']->id, 'marca_id' => $marcasPorNombre['Lenovo']->id,    'user_id' => $propietario1->id, 'precio' => 750.00,   'costo' => 420.00,   'isv' => 15.00, 'stock' => 20, 'estado' => 'activo'],
            ['nombre' => 'Audífonos Gaming HyperX',          'categoria_id' => $categoriasPorNombre['Periféricos']->id, 'marca_id' => $marcasPorNombre['HP']->id,        'user_id' => $propietario1->id, 'precio' => 1350.00,  'costo' => 800.00,   'isv' => 15.00, 'stock' => 18, 'estado' => 'activo'],
            // Productos del Propietario 2
            ['nombre' => 'Cargador Universal USB-C',         'categoria_id' => $categoriasPorNombre['Celulares']->id,   'marca_id' => $marcasPorNombre['Samsung']->id,   'user_id' => $propietario2->id, 'precio' => 350.00,   'costo' => 180.00,   'isv' => 15.00, 'stock' => 60, 'estado' => 'activo'],
            ['nombre' => 'Funda Protectora Samsung S24',     'categoria_id' => $categoriasPorNombre['Celulares']->id,   'marca_id' => $marcasPorNombre['Samsung']->id,   'user_id' => $propietario2->id, 'precio' => 280.00,   'costo' => 120.00,   'isv' => 15.00, 'stock' => 80, 'estado' => 'activo'],
            ['nombre' => 'Tinta Epson 544 Negro',            'categoria_id' => $categoriasPorNombre['Impresoras']->id,  'marca_id' => $marcasPorNombre['Epson']->id,     'user_id' => $propietario2->id, 'precio' => 250.00,   'costo' => 150.00,   'isv' => 15.00, 'stock' => 45, 'estado' => 'activo'],
            ['nombre' => 'Parlante Bluetooth JBL Go 3',      'categoria_id' => $categoriasPorNombre['Audio']->id,       'marca_id' => $marcasPorNombre['LG']->id,        'user_id' => $propietario2->id, 'precio' => 950.00,   'costo' => 550.00,   'isv' => 15.00, 'stock' => 22, 'estado' => 'activo'],
            ['nombre' => 'Mica de Vidrio Templado Universal','categoria_id' => $categoriasPorNombre['Celulares']->id,   'marca_id' => $marcasPorNombre['Xiaomi']->id,    'user_id' => $propietario2->id, 'precio' => 100.00,   'costo' => 30.00,    'isv' => 15.00, 'stock' => 200,'estado' => 'activo'],
            ['nombre' => 'Cable USB Tipo C 1m',              'categoria_id' => $categoriasPorNombre['Celulares']->id,   'marca_id' => $marcasPorNombre['Huawei']->id,    'user_id' => $propietario2->id, 'precio' => 120.00,   'costo' => 50.00,    'isv' => 15.00, 'stock' => 150,'estado' => 'activo'],
        ];

        $productos = [];
        foreach ($productosData as $prod) {
            $productos[] = Producto::create($prod);
        }

        // ╔══════════════════════════════════════════════════════════╗
        // ║                   6. COMPUTADORAS                       ║
        // ╚══════════════════════════════════════════════════════════╝

        $computadorasData = [
            // Propietario 1
            ['nombre' => 'HP Pavilion 15',       'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['HP']->id,     'user_id' => $propietario1->id, 'modelo' => 'Pavilion 15-eg3001',  'procesador' => 'Intel Core i5-1335U',    'disco' => 'SSD 512GB NVMe',     'ram' => '8GB DDR4',    'precio' => 18500.00, 'costo' => 14000.00, 'isv' => 15.00, 'cantidad' => 5, 'estado' => 'activa'],
            ['nombre' => 'Dell Inspiron 14',     'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['Dell']->id,   'user_id' => $propietario1->id, 'modelo' => 'Inspiron 14 5430',    'procesador' => 'Intel Core i7-1355U',    'disco' => 'SSD 1TB NVMe',       'ram' => '16GB DDR5',   'precio' => 24500.00, 'costo' => 19000.00, 'isv' => 15.00, 'cantidad' => 3, 'estado' => 'activa'],
            ['nombre' => 'Lenovo IdeaPad 3',     'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['Lenovo']->id, 'user_id' => $propietario1->id, 'modelo' => 'IdeaPad 3 15IAU7',    'procesador' => 'Intel Core i3-1215U',    'disco' => 'SSD 256GB',          'ram' => '8GB DDR4',    'precio' => 12500.00, 'costo' => 9500.00,  'isv' => 15.00, 'cantidad' => 8, 'estado' => 'activa'],
            ['nombre' => 'Asus VivoBook 15',     'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['Asus']->id,   'user_id' => $propietario1->id, 'modelo' => 'X1504VA',             'procesador' => 'Intel Core i5-1335U',    'disco' => 'SSD 512GB',          'ram' => '8GB DDR4',    'precio' => 16800.00, 'costo' => 12500.00, 'isv' => 15.00, 'cantidad' => 4, 'estado' => 'activa'],
            ['nombre' => 'HP Desktop Pro G9',    'categoria_id' => $categoriasPorNombre['Desktops']->id, 'marca_id' => $marcasPorNombre['HP']->id,     'user_id' => $propietario1->id, 'modelo' => 'Pro Tower G9',        'procesador' => 'Intel Core i5-12500',    'disco' => 'HDD 1TB + SSD 256GB','ram' => '16GB DDR4',   'precio' => 19800.00, 'costo' => 15000.00, 'isv' => 15.00, 'cantidad' => 3, 'estado' => 'activa'],
            ['nombre' => 'MacBook Air M2',       'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['Apple']->id,  'user_id' => $propietario1->id, 'modelo' => 'MacBook Air 13 M2',   'procesador' => 'Apple M2',               'disco' => 'SSD 256GB',          'ram' => '8GB Unificada','precio' => 32000.00, 'costo' => 26000.00, 'isv' => 15.00, 'cantidad' => 2, 'estado' => 'activa'],
            // Propietario 2
            ['nombre' => 'Lenovo ThinkPad E14',  'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['Lenovo']->id, 'user_id' => $propietario2->id, 'modelo' => 'ThinkPad E14 Gen 5',  'procesador' => 'AMD Ryzen 5 7530U',     'disco' => 'SSD 512GB NVMe',     'ram' => '16GB DDR4',   'precio' => 21000.00, 'costo' => 16500.00, 'isv' => 15.00, 'cantidad' => 4, 'estado' => 'activa'],
            ['nombre' => 'Acer Aspire 5',        'categoria_id' => $categoriasPorNombre['Laptops']->id,  'marca_id' => $marcasPorNombre['Acer']->id,   'user_id' => $propietario2->id, 'modelo' => 'A515-57',             'procesador' => 'Intel Core i5-1235U',    'disco' => 'SSD 512GB',          'ram' => '8GB DDR4',    'precio' => 15500.00, 'costo' => 11500.00, 'isv' => 15.00, 'cantidad' => 6, 'estado' => 'activa'],
        ];

        $computadoras = [];
        foreach ($computadorasData as $comp) {
            $computadoras[] = Computadora::create($comp);
        }

        // ╔══════════════════════════════════════════════════════════╗
        // ║                     7. CONSOLAS                         ║
        // ╚══════════════════════════════════════════════════════════╝

        $consolasData = [
            ['nombre' => 'PlayStation 5 Standard',  'categoria_id' => $categoriasPorNombre['Consolas']->id, 'marca_id' => $marcasPorNombre['Sony']->id,      'user_id' => $propietario1->id, 'cantidad_mandos' => 2, 'stock' => 4,  'precio' => 15500.00, 'costo' => 12500.00, 'isv' => 15.00, 'estado' => 'activo'],
            ['nombre' => 'PlayStation 5 Digital',   'categoria_id' => $categoriasPorNombre['Consolas']->id, 'marca_id' => $marcasPorNombre['Sony']->id,      'user_id' => $propietario1->id, 'cantidad_mandos' => 1, 'stock' => 3,  'precio' => 12000.00, 'costo' => 9500.00,  'isv' => 15.00, 'estado' => 'activo'],
            ['nombre' => 'Xbox Series X',           'categoria_id' => $categoriasPorNombre['Consolas']->id, 'marca_id' => $marcasPorNombre['Microsoft']->id, 'user_id' => $propietario1->id, 'cantidad_mandos' => 1, 'stock' => 5,  'precio' => 14000.00, 'costo' => 11000.00, 'isv' => 15.00, 'estado' => 'activo'],
            ['nombre' => 'Xbox Series S',           'categoria_id' => $categoriasPorNombre['Consolas']->id, 'marca_id' => $marcasPorNombre['Microsoft']->id, 'user_id' => $propietario1->id, 'cantidad_mandos' => 1, 'stock' => 7,  'precio' => 8500.00,  'costo' => 6500.00,  'isv' => 15.00, 'estado' => 'activo'],
            ['nombre' => 'Nintendo Switch OLED',    'categoria_id' => $categoriasPorNombre['Consolas']->id, 'marca_id' => $marcasPorNombre['Nintendo']->id,  'user_id' => $propietario1->id, 'cantidad_mandos' => 2, 'stock' => 6,  'precio' => 9800.00,  'costo' => 7500.00,  'isv' => 15.00, 'estado' => 'activo'],
            ['nombre' => 'Nintendo Switch Lite',    'categoria_id' => $categoriasPorNombre['Consolas']->id, 'marca_id' => $marcasPorNombre['Nintendo']->id,  'user_id' => $propietario1->id, 'cantidad_mandos' => 0, 'stock' => 10, 'precio' => 5500.00,  'costo' => 4000.00,  'isv' => 15.00, 'estado' => 'activo'],
        ];

        $consolas = [];
        foreach ($consolasData as $cons) {
            $consolas[] = Consola::create($cons);
        }

        // ╔══════════════════════════════════════════════════════════╗
        // ║                 8. DATOS DE EMPRESA                     ║
        // ╚══════════════════════════════════════════════════════════╝

        $empresa1 = DatosEmpresa::create([
            'nombre'               => 'TechStore Honduras',
            'rtn'                  => '0801-1990-00123',
            'cai'                  => 'A1B2C3-D4E5F6-G7H8I9-J0K1L2-M3N4O5-P6',
            'telefono'             => '9999-8888',
            'direccion'            => 'Barrio El Centro, Tegucigalpa, Francisco Morazán',
            'email'                => 'ventas@techstore.hn',
            'lema'                 => 'Tu tecnología, nuestro compromiso',
            'rango_desde'          => '000-001-01-00000001',
            'rango_hasta'          => '000-001-01-00001000',
            'numero_actual'        => '000-001-01-00000005',
            'fecha_limite_emision' => Carbon::now()->addMonths(10)->toDateString(),
            'user_id'              => $propietario1->id,
        ]);

        $empresa2 = DatosEmpresa::create([
            'nombre'               => 'Reparaciones Express',
            'rtn'                  => '0801-1985-00456',
            'cai'                  => 'X9Y8Z7-W6V5U4-T3S2R1-Q0P9O8-N7M6L5-K4',
            'telefono'             => '3333-4444',
            'direccion'            => 'Colonia Kennedy, San Pedro Sula, Cortés',
            'email'                => 'info@reparacionesexpress.hn',
            'lema'                 => 'Reparamos lo que sea, cuando sea',
            'rango_desde'          => '000-002-01-00000001',
            'rango_hasta'          => '000-002-01-00000500',
            'numero_actual'        => '000-002-01-00000003',
            'fecha_limite_emision' => Carbon::now()->addMonths(8)->toDateString(),
            'user_id'              => $propietario2->id,
        ]);

        // ╔══════════════════════════════════════════════════════════╗
        // ║                    9. FACTURAS                          ║
        // ╚══════════════════════════════════════════════════════════╝

        // --- Factura 1: Propietario 1 ---
        $factura1 = Factura::create([
            'numero_factura'    => '000-001-01-00000001',
            'cai'               => $empresa1->cai,
            'fecha_emision'     => Carbon::now()->subDays(15),
            'cliente_rtn'       => '0801-2000-00789',
            'cliente_nombre'    => 'Juan Pérez',
            'cliente_direccion' => 'Colonia Palmira, Tegucigalpa',
            'subtotal_sin_isv'  => 20950.00,
            'total_isv'         => 3142.50,
            'bruto'             => 24092.50,
            'descuento'         => 0.00,
            'total_final'       => 24092.50,
            'datos_empresa_id'  => $empresa1->id,
            'user_id'           => $propietario1->id,
        ]);

        // Detalle: 1 HP Pavilion 15 + 2 Mouse Inalámbrico
        ProductosFactura::create([
            'factura_id'      => $factura1->id,
            'tipo'            => 'computadora',
            'referencia_id'   => $computadoras[0]->id, // HP Pavilion 15
            'cantidad'        => 1,
            'precio_unitario' => 18500.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 2775.00,
            'subtotal'        => 18500.00,
            'total'           => 21275.00,
            'costo'           => 14000.00,
        ]);
        ProductosFactura::create([
            'factura_id'      => $factura1->id,
            'tipo'            => 'producto',
            'referencia_id'   => $productos[0]->id, // Mouse Inalámbrico
            'cantidad'        => 2,
            'precio_unitario' => 450.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 135.00,
            'subtotal'        => 900.00,
            'total'           => 1035.00,
            'costo'           => 560.00,
        ]);

        // --- Factura 2: Propietario 1 ---
        $factura2 = Factura::create([
            'numero_factura'    => '000-001-01-00000002',
            'cai'               => $empresa1->cai,
            'fecha_emision'     => Carbon::now()->subDays(10),
            'cliente_rtn'       => null,
            'cliente_nombre'    => 'Consumidor Final',
            'cliente_direccion' => null,
            'subtotal_sin_isv'  => 15500.00,
            'total_isv'         => 2325.00,
            'bruto'             => 17825.00,
            'descuento'         => 500.00,
            'total_final'       => 17325.00,
            'datos_empresa_id'  => $empresa1->id,
            'user_id'           => $encargado1->id,
        ]);

        ProductosFactura::create([
            'factura_id'      => $factura2->id,
            'tipo'            => 'consola',
            'referencia_id'   => $consolas[0]->id, // PS5 Standard
            'cantidad'        => 1,
            'precio_unitario' => 15500.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 2325.00,
            'subtotal'        => 15500.00,
            'total'           => 17825.00,
            'costo'           => 12500.00,
        ]);

        // --- Factura 3: Propietario 1 ---
        $factura3 = Factura::create([
            'numero_factura'    => '000-001-01-00000003',
            'cai'               => $empresa1->cai,
            'fecha_emision'     => Carbon::now()->subDays(5),
            'cliente_rtn'       => '0801-1995-00321',
            'cliente_nombre'    => 'Roberto Castillo',
            'cliente_direccion' => 'Barrio Guamilito, SPS',
            'subtotal_sin_isv'  => 3550.00,
            'total_isv'         => 532.50,
            'bruto'             => 4082.50,
            'descuento'         => 0.00,
            'total_final'       => 4082.50,
            'datos_empresa_id'  => $empresa1->id,
            'user_id'           => $propietario1->id,
        ]);

        ProductosFactura::create([
            'factura_id'      => $factura3->id,
            'tipo'            => 'producto',
            'referencia_id'   => $productos[1]->id, // Teclado Mecánico
            'cantidad'        => 1,
            'precio_unitario' => 1200.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 180.00,
            'subtotal'        => 1200.00,
            'total'           => 1380.00,
            'costo'           => 750.00,
        ]);
        ProductosFactura::create([
            'factura_id'      => $factura3->id,
            'tipo'            => 'producto',
            'referencia_id'   => $productos[3]->id, // SSD Kingston
            'cantidad'        => 1,
            'precio_unitario' => 1500.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 225.00,
            'subtotal'        => 1500.00,
            'total'           => 1725.00,
            'costo'           => 900.00,
        ]);
        ProductosFactura::create([
            'factura_id'      => $factura3->id,
            'tipo'            => 'producto',
            'referencia_id'   => $productos[4]->id, // RAM DDR4
            'cantidad'        => 1,
            'precio_unitario' => 850.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 127.50,
            'subtotal'        => 850.00,
            'total'           => 977.50,
            'costo'           => 500.00,
        ]);

        // --- Factura 4: Propietario 2 ---
        $factura4 = Factura::create([
            'numero_factura'    => '000-002-01-00000001',
            'cai'               => $empresa2->cai,
            'fecha_emision'     => Carbon::now()->subDays(8),
            'cliente_rtn'       => '0801-1998-00654',
            'cliente_nombre'    => 'Sandra Rivera',
            'cliente_direccion' => 'Residencial Los Laureles, Tegucigalpa',
            'subtotal_sin_isv'  => 1580.00,
            'total_isv'         => 237.00,
            'bruto'             => 1817.00,
            'descuento'         => 0.00,
            'total_final'       => 1817.00,
            'datos_empresa_id'  => $empresa2->id,
            'user_id'           => $propietario2->id,
        ]);

        ProductosFactura::create([
            'factura_id'      => $factura4->id,
            'tipo'            => 'producto',
            'referencia_id'   => $productos[8]->id, // Cargador USB-C
            'cantidad'        => 2,
            'precio_unitario' => 350.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 105.00,
            'subtotal'        => 700.00,
            'total'           => 805.00,
            'costo'           => 360.00,
        ]);
        ProductosFactura::create([
            'factura_id'      => $factura4->id,
            'tipo'            => 'producto',
            'referencia_id'   => $productos[11]->id, // Parlante Bluetooth
            'cantidad'        => 1,
            'precio_unitario' => 950.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 142.50,
            'subtotal'        => 950.00,
            'total'           => 1092.50,
            'costo'           => 550.00,
        ]);

        // --- Factura 5: Propietario 2 ---
        $factura5 = Factura::create([
            'numero_factura'    => '000-002-01-00000002',
            'cai'               => $empresa2->cai,
            'fecha_emision'     => Carbon::now()->subDays(3),
            'cliente_rtn'       => null,
            'cliente_nombre'    => 'Consumidor Final',
            'cliente_direccion' => null,
            'subtotal_sin_isv'  => 21000.00,
            'total_isv'         => 3150.00,
            'bruto'             => 24150.00,
            'descuento'         => 1000.00,
            'total_final'       => 23150.00,
            'datos_empresa_id'  => $empresa2->id,
            'user_id'           => $encargado2->id,
        ]);

        ProductosFactura::create([
            'factura_id'      => $factura5->id,
            'tipo'            => 'computadora',
            'referencia_id'   => $computadoras[6]->id, // Lenovo ThinkPad E14
            'cantidad'        => 1,
            'precio_unitario' => 21000.00,
            'porcentaje_isv'  => 15.00,
            'total_isv'       => 3150.00,
            'subtotal'        => 21000.00,
            'total'           => 24150.00,
            'costo'           => 16500.00,
        ]);

        // ╔══════════════════════════════════════════════════════════╗
        // ║                     10. CRÉDITOS                        ║
        // ╚══════════════════════════════════════════════════════════╝

        // Crédito 1 - Mensual, pagando
        $credito1 = Credito::create([
            'user_id'            => $propietario1->id,
            'nombre'             => 'Juan Pérez',
            'periodicidad_pago'  => 'mensual',
            'fecha_pago'         => Carbon::now()->subMonths(2)->day(15),
            'tasa_interes'       => 10.00,
            'cedula'             => '0801-2000-00789',
            'monto'              => 18500.00,
            'meses'              => 12,
            'saldo_actual'       => 15416.67,
            'antes_de_abono'     => 18500.00,
            'cuota'              => 1541.67,
            'cuota_original'     => 1541.67,
            'fecha_ultimo_pago'  => Carbon::now()->subMonth(),
            'estado'             => 'pagando',
            'garantia'           => 'Laptop HP Pavilion 15 como garantía',
            'fecha_registro'     => Carbon::now()->subMonths(2),
        ]);

        // Crédito 2 - Quincenal, pagando
        $credito2 = Credito::create([
            'user_id'            => $propietario1->id,
            'nombre'             => 'Roberto Castillo',
            'periodicidad_pago'  => 'quincenal',
            'fecha_pago'         => Carbon::now()->subMonths(1)->day(1),
            'tasa_interes'       => 5.00,
            'cedula'             => '0801-1995-00321',
            'monto'              => 9800.00,
            'meses'              => 6,
            'saldo_actual'       => 8166.67,
            'antes_de_abono'     => 9800.00,
            'cuota'              => 816.67,
            'cuota_original'     => 816.67,
            'fecha_ultimo_pago'  => Carbon::now()->subWeeks(2),
            'estado'             => 'pagando',
            'garantia'           => 'Nintendo Switch OLED',
            'fecha_registro'     => Carbon::now()->subMonths(1),
        ]);

        // Crédito 3 - Semanal, pagando (Propietario 2)
        $credito3 = Credito::create([
            'user_id'            => $propietario2->id,
            'nombre'             => 'Sandra Rivera',
            'periodicidad_pago'  => 'semanal',
            'fecha_pago'         => Carbon::now()->subWeeks(3),
            'tasa_interes'       => 2.50,
            'cedula'             => '0801-1998-00654',
            'monto'              => 5000.00,
            'meses'              => 3,
            'saldo_actual'       => 3750.00,
            'antes_de_abono'     => 5000.00,
            'cuota'              => 416.67,
            'cuota_original'     => 416.67,
            'fecha_ultimo_pago'  => Carbon::now()->subWeek(),
            'estado'             => 'pagando',
            'garantia'           => 'Celular Samsung Galaxy S24',
            'fecha_registro'     => Carbon::now()->subWeeks(3),
        ]);

        // Crédito 4 - Pagado
        $credito4 = Credito::create([
            'user_id'            => $propietario2->id,
            'nombre'             => 'Miguel Ángel Torres',
            'periodicidad_pago'  => 'mensual',
            'fecha_pago'         => Carbon::now()->subMonths(7),
            'tasa_interes'       => 8.00,
            'cedula'             => '0801-1992-00111',
            'monto'              => 3500.00,
            'meses'              => 6,
            'saldo_actual'       => 0.00,
            'antes_de_abono'     => 583.33,
            'cuota'              => 583.33,
            'cuota_original'     => 583.33,
            'fecha_ultimo_pago'  => Carbon::now()->subMonth(),
            'estado'             => 'pagado',
            'garantia'           => 'Impresora Epson L3250',
            'fecha_registro'     => Carbon::now()->subMonths(7),
        ]);

        // ╔══════════════════════════════════════════════════════════╗
        // ║                11. PAGOS DE CUOTAS                      ║
        // ╚══════════════════════════════════════════════════════════╝

        // Pagos del Crédito 1 (2 cuotas pagadas)
        PagoCuota::create([
            'credito_id'     => $credito1->id,
            'user_id'        => $propietario1->id,
            'monto_pagado'   => 1541.67,
            'fecha_pago'     => Carbon::now()->subMonths(2)->day(15),
            'es_cuota_normal'=> true,
        ]);
        PagoCuota::create([
            'credito_id'     => $credito1->id,
            'user_id'        => $encargado1->id,
            'monto_pagado'   => 1541.67,
            'fecha_pago'     => Carbon::now()->subMonth()->day(15),
            'es_cuota_normal'=> true,
        ]);

        // Pagos del Crédito 2 (2 cuotas pagadas)
        PagoCuota::create([
            'credito_id'     => $credito2->id,
            'user_id'        => $propietario1->id,
            'monto_pagado'   => 816.67,
            'fecha_pago'     => Carbon::now()->subMonths(1)->day(1),
            'es_cuota_normal'=> true,
        ]);
        PagoCuota::create([
            'credito_id'     => $credito2->id,
            'user_id'        => $propietario1->id,
            'monto_pagado'   => 816.67,
            'fecha_pago'     => Carbon::now()->subWeeks(2),
            'es_cuota_normal'=> true,
        ]);

        // Pagos del Crédito 3 (3 cuotas pagadas)
        PagoCuota::create([
            'credito_id'     => $credito3->id,
            'user_id'        => $propietario2->id,
            'monto_pagado'   => 416.67,
            'fecha_pago'     => Carbon::now()->subWeeks(3),
            'es_cuota_normal'=> true,
        ]);
        PagoCuota::create([
            'credito_id'     => $credito3->id,
            'user_id'        => $encargado2->id,
            'monto_pagado'   => 416.67,
            'fecha_pago'     => Carbon::now()->subWeeks(2),
            'es_cuota_normal'=> true,
        ]);
        PagoCuota::create([
            'credito_id'     => $credito3->id,
            'user_id'        => $propietario2->id,
            'monto_pagado'   => 416.67,
            'fecha_pago'     => Carbon::now()->subWeek(),
            'es_cuota_normal'=> true,
        ]);

        // Pagos del Crédito 4 (todas las cuotas - pagado)
        for ($i = 6; $i >= 1; $i--) {
            PagoCuota::create([
                'credito_id'     => $credito4->id,
                'user_id'        => $propietario2->id,
                'monto_pagado'   => 583.33,
                'fecha_pago'     => Carbon::now()->subMonths($i),
                'es_cuota_normal'=> true,
            ]);
        }

        // ╔══════════════════════════════════════════════════════════╗
        // ║                  12. REPARACIONES                       ║
        // ╚══════════════════════════════════════════════════════════╝

        // Reparación 1 - Pendiente
        Reparacion::create([
            'user_id'          => $propietario1->id,
            'telefono'         => '9999-1111',
            'nombre'           => 'Fernando Reyes',
            'tipo_equipo'      => 'LAPTOP',
            'marca_id'         => $marcasPorNombre['HP']->id,
            'modelo'           => 'Pavilion x360',
            'observaciones'    => 'No enciende, posible problema con la placa madre. El cliente dice que se mojó con lluvia.',
            'pieza_necesaria'  => 'Placa madre HP Pavilion x360',
            'costo_piezas'     => 3500.00,
            'mano_obra'        => 800.00,
            'anticipo'         => 1500.00,
            'fecha_registro'   => Carbon::now()->subDays(3),
            'fecha_retiro'     => null,
            'estado'           => 'pendiente',
        ]);

        // Reparación 2 - En proceso
        Reparacion::create([
            'user_id'          => $propietario1->id,
            'telefono'         => '8888-2222',
            'nombre'           => 'Gabriela Mejía',
            'tipo_equipo'      => 'DESKTOP',
            'marca_id'         => $marcasPorNombre['Dell']->id,
            'modelo'           => 'OptiPlex 7080',
            'observaciones'    => 'Pantalla azul constante, se reinicia solo. Posible falla en disco duro.',
            'pieza_necesaria'  => 'SSD 512GB NVMe',
            'costo_piezas'     => 1200.00,
            'mano_obra'        => 500.00,
            'anticipo'         => 500.00,
            'fecha_registro'   => Carbon::now()->subDays(5),
            'fecha_retiro'     => null,
            'estado'           => 'en_proceso',
        ]);

        // Reparación 3 - Completado
        Reparacion::create([
            'user_id'          => $propietario1->id,
            'telefono'         => '7777-3333',
            'nombre'           => 'Patricia Soto',
            'tipo_equipo'      => 'LAPTOP',
            'marca_id'         => $marcasPorNombre['Lenovo']->id,
            'modelo'           => 'ThinkPad T480',
            'observaciones'    => 'Teclado dañado, varias teclas no responden. Se reemplazó teclado completo.',
            'pieza_necesaria'  => 'Teclado Lenovo ThinkPad T480',
            'costo_piezas'     => 850.00,
            'mano_obra'        => 300.00,
            'anticipo'         => 400.00,
            'fecha_registro'   => Carbon::now()->subDays(10),
            'fecha_retiro'     => null,
            'estado'           => 'completado',
        ]);

        // Reparación 4 - Entregado
        Reparacion::create([
            'user_id'          => $propietario1->id,
            'telefono'         => '6666-4444',
            'nombre'           => 'Diego Romero',
            'tipo_equipo'      => 'CONSOLA',
            'marca_id'         => $marcasPorNombre['Sony']->id,
            'modelo'           => 'PlayStation 5',
            'observaciones'    => 'No lee discos. Se limpió el lente láser y se calibró.',
            'pieza_necesaria'  => null,
            'costo_piezas'     => 0.00,
            'mano_obra'        => 600.00,
            'anticipo'         => 300.00,
            'fecha_registro'   => Carbon::now()->subDays(15),
            'fecha_retiro'     => Carbon::now()->subDays(12),
            'estado'           => 'entregado',
        ]);

        // Reparación 5 - Pendiente (Propietario 2)
        Reparacion::create([
            'user_id'          => $propietario2->id,
            'telefono'         => '5555-6666',
            'nombre'           => 'Andrea Paz',
            'tipo_equipo'      => 'CELULAR',
            'marca_id'         => $marcasPorNombre['Samsung']->id,
            'modelo'           => 'Galaxy S23 Ultra',
            'observaciones'    => 'Pantalla rota, necesita cambio de display AMOLED completo.',
            'pieza_necesaria'  => 'Display AMOLED Samsung S23 Ultra',
            'costo_piezas'     => 4500.00,
            'mano_obra'        => 700.00,
            'anticipo'         => 2000.00,
            'fecha_registro'   => Carbon::now()->subDays(2),
            'fecha_retiro'     => null,
            'estado'           => 'pendiente',
        ]);

        // Reparación 6 - En proceso (Propietario 2)
        Reparacion::create([
            'user_id'          => $propietario2->id,
            'telefono'         => '4444-7777',
            'nombre'           => 'Carlos Pineda',
            'tipo_equipo'      => 'TABLET',
            'marca_id'         => $marcasPorNombre['Apple']->id,
            'modelo'           => 'iPad Air 5',
            'observaciones'    => 'No carga. Se revisó el puerto y necesita reemplazo del flex de carga.',
            'pieza_necesaria'  => 'Flex de carga iPad Air 5',
            'costo_piezas'     => 1800.00,
            'mano_obra'        => 500.00,
            'anticipo'         => 800.00,
            'fecha_registro'   => Carbon::now()->subDays(4),
            'fecha_retiro'     => null,
            'estado'           => 'en_proceso',
        ]);

        // Reparación 7 - Entregado (Propietario 2)
        Reparacion::create([
            'user_id'          => $propietario2->id,
            'telefono'         => '3333-8888',
            'nombre'           => 'Sofía Barahona',
            'tipo_equipo'      => 'CELULAR',
            'marca_id'         => $marcasPorNombre['Xiaomi']->id,
            'modelo'           => 'Redmi Note 13 Pro',
            'observaciones'    => 'Batería inflada. Se reemplazó batería original.',
            'pieza_necesaria'  => 'Batería Redmi Note 13 Pro',
            'costo_piezas'     => 450.00,
            'mano_obra'        => 250.00,
            'anticipo'         => 350.00,
            'fecha_registro'   => Carbon::now()->subDays(8),
            'fecha_retiro'     => Carbon::now()->subDays(6),
            'estado'           => 'entregado',
        ]);

        // Reparación 8 - Completado (Propietario 2)
        Reparacion::create([
            'user_id'          => $propietario2->id,
            'telefono'         => '2222-9999',
            'nombre'           => 'Raúl Hernández',
            'tipo_equipo'      => 'IMPRESORA',
            'marca_id'         => $marcasPorNombre['Epson']->id,
            'modelo'           => 'EcoTank L3250',
            'observaciones'    => 'Atascos constantes de papel. Se limpiaron rodillos y se calibró sensor.',
            'pieza_necesaria'  => null,
            'costo_piezas'     => 0.00,
            'mano_obra'        => 400.00,
            'anticipo'         => 200.00,
            'fecha_registro'   => Carbon::now()->subDays(6),
            'fecha_retiro'     => null,
            'estado'           => 'completado',
        ]);
    }
}
