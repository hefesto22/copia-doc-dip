<?php

namespace App\Filament\Pages;

use App\Models\Computadora;
use App\Models\Categoria;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
//aca es donde estaba 
use Illuminate\Support\Facades\DB;
// aca inicie en facturas 

use App\Models\Factura;
use App\Models\ProductosFactura;
use App\Models\Item;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

/**
 * Clase Dashboard
 * 
 * Esta clase representa la página principal del escritorio en la aplicación Filament.
 * Proporciona funcionalidades como la visualización de productos, la gestión de un carrito de compras,
 * y la generación de facturas.
 * 
 * Funcionalidades principales:
 * - Visualización de productos disponibles (computadoras, consolas, productos).
 * - Gestión de un carrito de compras reactivo.
 * - Cálculo de totales (subtotal, ISV, total final).
 * - Generación de facturas con validaciones de rango y stock.
 * 
 * Métodos destacados:
 * - `getTableQuery`: Define la consulta principal para obtener los productos disponibles según el rol del usuario.
 * - `getTableColumns`: Configura las columnas visibles en la tabla de productos.
 * - `getTableActions`: Define las acciones disponibles en la tabla, como agregar al carrito.
 * - `agregarAlCarrito`: Agrega un producto al carrito de compras.
 * - `modificarCantidad`: Modifica la cantidad de un producto en el carrito.
 * - `imprimirFactura`: Genera una factura basada en los productos del carrito.
 * 
 * Propiedades importantes:
 * - `$carrito`: Almacena los productos seleccionados en el carrito.
 * - `$descuento`: Representa el descuento aplicado al total.
 * - `$listeners`: Define eventos Livewire para refrescar el carrito.
 * 
 * Notas:
 * - La clase utiliza consultas SQL directas para combinar datos de múltiples tablas.
 * - Se implementan validaciones específicas para roles de usuario y stock disponible.
 */
class Dashboard extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $navigationIcon   = 'heroicon-o-home';
    protected static ?string $title            = '';
    protected static ?string $navigationLabel  = 'Escritorio';
    protected static string  $view             = 'filament.pages.dashboard';

    /** 🚀 Hacer el carrito reactivo */
    public array $carrito = [];

    /** 💸 Descuento aplicado */
    public ?float $descuento = null;

    /** 🔄 Listener para refrescar si fuera necesario */
    protected $listeners = [
        'refreshCarrito' => '$refresh',
    ];


    public static function canAccess(): bool
    {
        return Auth::check() && Gate::allows('view', self::class);
    }

    public static function shouldRegisterNavigation(): bool
    {
        return static::canAccess();
    }

    public function mount(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->carrito = session()->get('carrito', []);
    }


    //
    // ────────────────────────────────────────────────────────────────────────────
    //   │  TABLA PRINCIPAL: Query, Columnas, Acciones, Búsqueda y Filtros     │
    // ────────────────────────────────────────────────────────────────────────────
    //



    public function getTableQuery(): Builder
    {
        $auth = Auth::user();

        // Admin ve todo
        if ($auth->role_id === 1) {
            $idsPermitidos = User::pluck('id')->toArray();
        }

        // Propietario ve sus registros y los de sus subusuarios
        elseif ($auth->role_id === 2) {
            $subIds = User::where('created_by', $auth->id)->pluck('id')->toArray();
            $idsPermitidos = array_merge([$auth->id], $subIds);
        }

        // Encargado: ve lo suyo, de su propietario, y de sus compañeros
        elseif ($auth->role_id === 3) {
            $propietarioId = $auth->created_by; // Suponiendo que el encargado fue creado por su propietario
            $companerosIds = User::where('created_by', $propietarioId)
                ->where('id', '!=', $auth->id)
                ->pluck('id')
                ->toArray();

            $idsPermitidos = array_filter([
                $auth->id,
                $propietarioId,
                ...$companerosIds,
            ]);
        }

        // Otros roles: solo lo suyo
        else {
            $idsPermitidos = [$auth->id];
        }

        // Query por tablas
        $computadoras = DB::table('computadoras')
            ->select([
                DB::raw("CONCAT('computadora-', id) as uid"),
                'id',
                'nombre',
                'precio',
                'isv',
                DB::raw('cantidad as cantidad'),
                'categoria_id',
                DB::raw("'computadora' as tipo"),
                'user_id',
            ])
            ->whereIn('user_id', $idsPermitidos)
            ->where('cantidad', '>', 0);

        $consolas = DB::table('consolas')
            ->select([
                DB::raw("CONCAT('consola-', id) as uid"),
                'id',
                'nombre',
                'precio',
                'isv',
                DB::raw('stock as cantidad'),
                'categoria_id',
                DB::raw("'consola' as tipo"),
                'user_id',
            ])
            ->whereIn('user_id', $idsPermitidos)
            ->where('stock', '>', 0);

        $productos = DB::table('productos')
            ->select([
                DB::raw("CONCAT('producto-', id) as uid"),
                'id',
                'nombre',
                'precio',
                'isv',
                DB::raw('stock as cantidad'),
                'categoria_id',
                DB::raw("'producto' as tipo"),
                'user_id',
            ])
            ->whereIn('user_id', $idsPermitidos)
            ->where('stock', '>', 0);

        $union = $computadoras->unionAll($consolas)->unionAll($productos);

        return \App\Models\Item::query()->fromSub($union, 'items');
    }






    public function getTableColumns(): array
    {
        return [
            TextColumn::make('nombre')
                ->label('Nombre')
                ->searchable(),

            TextColumn::make('categoria.nombre')
                ->label('Categoría')
                ->placeholder('Sin categoría'),

            TextColumn::make('precio')
                ->label('Precio')
                ->money('HNL', true),

            TextColumn::make('isv')
                ->label('ISV')
                ->numeric(decimalPlaces: 2)
                ->suffix('%'),

            TextColumn::make('cantidad')
                ->label('Stock disponible')
                ->getStateUsing(
                    fn($record) =>
                    max(0, $record->cantidad - (
                        $this->carrito[$record->uid]['cantidad'] ?? 0
                    ))
                )
                ->color(
                    fn($record) => ($record->cantidad - ($this->carrito[$record->uid]['cantidad'] ?? 0)) > 0
                        ? 'gray'
                        : 'danger'
                ),

        ];
    }

    public function getTableActions(): array
    {
        return [
            Action::make('addToCart')
                ->label('🛒 Agregar')
                ->button()
                ->color('primary')
                ->disabled(
                    fn($record) => ($this->carrito[$record->uid]['cantidad'] ?? 0) >= $record->cantidad
                )

                ->action(fn($record) => $this->agregarAlCarrito($record)),
        ];
    }

    public function getTableSearchColumns(): array
    {
        return ['nombre'];
    }

    public function getTableFilters(): array
    {
        $auth = Auth::user();
        $idsPermitidos = [$auth->id];

        if ($auth->role_id === 2) {
            $subIds = \App\Models\User::where('created_by', $auth->id)
                ->pluck('id')
                ->toArray();
            $idsPermitidos = array_merge($idsPermitidos, $subIds);
        }

        $categorias = Categoria::whereIn('user_id', $idsPermitidos)
            ->pluck('nombre', 'id')
            ->toArray();

        return [
            SelectFilter::make('categoria_id')
                ->label('Categoría')
                ->options($categorias)
                ->placeholder('Todas'),
        ];
    }

    //
    // ────────────────────────────────────────────────────────────────────────────
    //   │  MÉTODOS DEL CARRITO (ahora reactivo)                                 │
    // ────────────────────────────────────────────────────────────────────────────
    //

    public function getCarrito(): array
    {
        return $this->carrito;
    }

    public function agregarAlCarrito($record): void
    {
        $uid = $record->uid;
        $enCarrito = $this->carrito[$uid]['cantidad'] ?? 0;

        if ($enCarrito >= $record->cantidad) {
            Notification::make()
                ->title("No puedes agregar más de {$record->cantidad} unidades de {$record->nombre}")
                ->danger()
                ->send();

            return;
        }

        if ($enCarrito) {
            $this->carrito[$uid]['cantidad']++;
        } else {
            $this->carrito[$uid] = [
                'uid'      => $uid,
                'id'       => $record->id,
                'nombre'   => $record->nombre,
                'precio'   => $record->precio,
                'isv'      => $record->isv,
                'cantidad' => 1,
                'tipo'     => $record->tipo,
            ];
        }

        session()->put('carrito', $this->carrito);

        Notification::make()
            ->title("{$record->nombre} agregada al carrito")
            ->success()
            ->send();
    }



    #[\Livewire\Attributes\On('quitarDelCarrito')]
    public function quitarDelCarrito($uid): void
    {
        unset($this->carrito[$uid]);
        session()->put('carrito', $this->carrito);
    }


    #[\Livewire\Attributes\On('modificarCantidad')]
    public function modificarCantidad($uid, $delta): void
    {
        if (! isset($this->carrito[$uid])) return;

        $item = $this->carrito[$uid];
        $tipo = $item['tipo'] ?? null;
        $idReal = $item['id'] ?? null;

        if (! $tipo || ! $idReal) return;

        $producto = match ($tipo) {
            'computadora' => \App\Models\Computadora::find($idReal),
            'consola'     => \App\Models\Consola::find($idReal),
            'producto'    => \App\Models\Producto::find($idReal),
            default       => null,
        };

        if (! $producto) return;

        $nuevaCantidad = $item['cantidad'] + $delta;

        $stockDisponible = $producto->stock ?? $producto->cantidad ?? 0;

        if ($nuevaCantidad <= 0) {
            unset($this->carrito[$uid]);
        } elseif ($nuevaCantidad > $stockDisponible) {
            Notification::make()
                ->title("Solo hay {$stockDisponible} unidades disponibles de {$producto->nombre}")
                ->danger()
                ->send();
            return;
        } else {
            $this->carrito[$uid]['cantidad'] = $nuevaCantidad;
        }

        session()->put('carrito', $this->carrito);
    }





    // ────────────────────────────────────────────────────────────────────────────
    //   CÁLCULOS DE TOTALES
    // ────────────────────────────────────────────────────────────────────────────

    public function getTotalISVProperty(): float
    {
        return collect($this->carrito)
            ->sum(
                fn($item) => ($item['precio'] * $item['cantidad'])
                    * (($item['isv'] ?? 0) / 100)
            );
    }

    public function getSubtotalSinISVProperty(): float
    {
        return collect($this->carrito)
            ->sum(fn($item) => $item['precio'] * $item['cantidad']);
    }


    public function getTotalFinalProperty(): float
    {
        $bruto     = $this->subtotalSinISV + $this->totalISV;
        $descuento = min($this->descuento ?? 0, $bruto);

        return round($bruto - $descuento, 2);
    }

    // ────────────────────────────────────────────────────────────────────────────
    //   ISV DESGLOSADO (ya sólo acumula 15% y 18%, ignora el resto)
    // ────────────────────────────────────────────────────────────────────────────

    public function getIsvDesglosadoProperty(): array
    {
        $isv15 = 0;
        $isv18 = 0;

        foreach ($this->carrito as $item) {
            $sub  = $item['precio'] * $item['cantidad'];
            $porc = $item['isv'] ?? 0;

            // Sólo 15% y 18% cuentan, el resto (incluido 0) se ignora
            if (! in_array($porc, [15, 18], true)) {
                continue;
            }

            $monto = $sub * ($porc / 100);

            if ($porc === 15) {
                $isv15 += $monto;
            } else { // 18%
                $isv18 += $monto;
            }
        }

        return [
            'isv15' => round($isv15, 2),
            'isv18' => round($isv18, 2),
        ];
    }

    //
    // ────────────────────────────────────────────────────────────────────────────
    //   │  ACCIONES GLOBALES: DESCARTAR & FACTURA                               │
    // ────────────────────────────────────────────────────────────────────────────
    //

    public function descartarVenta(): void
    {
        session()->forget('carrito');
        $this->carrito  = [];
        $this->descuento = 0;
        $this->resetErrorBag();

        // Cierra el modal
        $this->dispatch('closeModal', ['id' => 'carrito-modal']);

        Notification::make()
            ->title('Venta descartada')
            ->success()
            ->send();
    }


    //aca funcionna bien ya

    public $facturaSinCai = false;

    public function imprimirFactura()
    {
        if (empty($this->carrito)) {
            Notification::make()->title('El carrito está vacío')->danger()->send();
            return;
        }

        DB::beginTransaction();

        try {
            $authUser = Auth::user();
            $empresaUserId = $authUser->role_id === 3
                ? $authUser->created_by
                : $authUser->id;

            $empresa = \App\Models\DatosEmpresa::where('user_id', $empresaUserId)->first();
            // Validar que exista una empresa registrada

            if (! $empresa) {
                Notification::make()->title('No hay empresa registrada')->danger()->send();
                return;
            }

            $usarCai = ! $this->facturaSinCai;
            $numeroFactura = '---';
            $cai = '---';

            if ($usarCai) {
                if ($empresa->fecha_limite_emision && now()->gt($empresa->fecha_limite_emision)) {
                    Notification::make()
                        ->title('Vencida la fecha límite de emisión')
                        ->body('No se puede emitir facturas después del ' . $empresa->fecha_limite_emision->format('d/m/Y'))
                        ->danger()
                        ->send();
                    return;
                }

                // Determinar número actual o inicial
                $actual = $empresa->numero_actual ?? $empresa->rango_desde;

                // Separar prefijo y correlativo
                $prefijo = substr($actual, 0, -8);
                $correlativoActual = intval(substr($actual, -8));
                $correlativoNuevo = $correlativoActual + 1;

                $nuevoNumero = $prefijo . str_pad($correlativoNuevo, 8, '0', STR_PAD_LEFT);

                // Validar que no se pase del rango
                if ($nuevoNumero > $empresa->rango_hasta) {
                    Notification::make()
                        ->title('Rango autorizado agotado')
                        ->body('Se ha alcanzado el número máximo autorizado por SAR')
                        ->danger()
                        ->send();
                    return;
                }

                $numeroFactura = $nuevoNumero;
                $cai = $empresa->cai;
            }

            $factura = \App\Models\Factura::create([
                'numero_factura'    => $numeroFactura,
                'cai'               => $cai,
                'fecha_emision'     => now(),
                'cliente_rtn'       => $this->rtn_cliente ?? null,
                'cliente_nombre'    => $this->nombre_cliente ?? null,
                'cliente_direccion' => $this->direccion_cliente ?? null,
                'subtotal_sin_isv'  => round($this->subtotalSinISV, 2),
                'total_isv'         => round($this->totalISV, 2),
                'bruto'             => round($this->subtotalSinISV + $this->totalISV, 2),
                'descuento'         => round($this->descuento ?? 0, 2),
                'total_final'       => round($this->totalFinal, 2),
                'user_id'           => Auth::id(),
                'datos_empresa_id'  => $empresa->id,
            ]);

            if ($usarCai) {
                $empresa->numero_actual = $numeroFactura;
                $empresa->save();
            }

            foreach ($this->carrito as $item) {
                $tipo = $item['tipo'] ?? null;
                $id   = $item['id'] ?? null;

                if (! $tipo || ! $id) continue;

                $modelo = match ($tipo) {
                    'computadora' => \App\Models\Computadora::find($id),
                    'consola'     => \App\Models\Consola::find($id),
                    'producto'    => \App\Models\Producto::find($id),
                    default       => null,
                };

                if (! $modelo) continue;

                $stockActual = $modelo->stock ?? $modelo->cantidad ?? 0;
                $nuevoStock  = max(0, $stockActual - $item['cantidad']);

                if ($modelo->getAttribute('stock') !== null) {
                    $modelo->stock = $nuevoStock;
                } elseif ($modelo->getAttribute('cantidad') !== null) {
                    $modelo->cantidad = $nuevoStock;
                }

                $modelo->save();

                \App\Models\ProductosFactura::create([
                    'factura_id'      => $factura->id,
                    'tipo'            => $tipo,
                    'referencia_id'   => $id,
                    'cantidad'        => $item['cantidad'],
                    'precio_unitario' => $item['precio'],
                    'porcentaje_isv'  => $item['isv'] ?? 0,
                    'total_isv'       => round($item['precio'] * $item['cantidad'] * ($item['isv'] / 100), 2),
                    'subtotal'        => round($item['precio'] * $item['cantidad'], 2),
                    'total'           => round(($item['precio'] * $item['cantidad']) * (1 + ($item['isv'] / 100)), 2),
                    'costo'           => $modelo->costo ?? 0, // 👈 Aquí se guarda el costo automáticamente
                ]);
            }

            DB::commit();

            $this->carrito = [];
            session()->forget('carrito');
            $this->descuento = 0;

            Notification::make()
                ->title('Factura generada correctamente')
                ->success()
                ->send();

            $this->dispatch('closeModal', ['id' => 'carrito-modal']);

            return redirect()->route('filament.admin.pages.ver-factura', ['record' => $factura->id]);
        } catch (\Throwable $e) {
            DB::rollBack();

            Notification::make()
                ->title('Error al generar la factura')
                ->body("Detalles: " . $e->getMessage())
                ->danger()
                ->send();

            return false;
        }
    }



    public $rtn_cliente;
    public $nombre_cliente;
    public $direccion_cliente;
}
