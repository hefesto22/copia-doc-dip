<?php

namespace App\Filament\Resources\FinanzasResource\Pages;

use Filament\Resources\Pages\Page;
use App\Models\Factura;
use App\Models\ProductosFactura;
use App\Models\Reparacion;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FinanzasOverview extends Page
{
    protected static string $resource = \App\Filament\Resources\FinanzasResource::class;
    protected static string $view = 'filament.pages.finanzas-overview';
    protected static ?string $title = 'Resumen de Finanzas';

    public $facturasUltimoMes;
    public float $totalVendido = 0;
    public int $cantidadFacturas = 0;
    public float $totalSubtotal = 0;
    public float $totalCosto = 0;
    public float $gananciaNeta = 0;

    public float $totalReparacionesPiezas = 0;
    public float $totalGananciaManoObra = 0;
    public $reparacionesEntregadas = [];

    public int $facturasPage = 1;
    public int $reparacionesPage = 1;

    public ?string $fechaInicio;
    public ?string $fechaFin;

    public function mount(): void
    {
        $this->fechaInicio = request()->get('fechaInicio', now()->subMonth()->format('Y-m-d'));
        $this->fechaFin = request()->get('fechaFin', now()->format('Y-m-d'));

        $this->actualizarDatos();
    }

    public function updated($property): void
    {
        if (in_array($property, ['fechaInicio', 'fechaFin', 'facturasPage', 'reparacionesPage'])) {
            $this->actualizarDatos();
        }
    }

    public static function canAccessPage(): bool
    {
        $user = Auth::user();
        return in_array($user->role_id, [1, 2]);
    }

    public function actualizarDatos(): void
    {
        $inicio = Carbon::parse($this->fechaInicio)->startOfDay();
        $fin = Carbon::parse($this->fechaFin)->endOfDay();
        $auth = Auth::user();

        if ($auth->role_id === 1) {
            // Admin: todas las facturas
            $consulta = Factura::query();
        } elseif ($auth->role_id === 2) {
            // Propietario: solo sus facturas + empleados que él creó (rol 3)
            $empleados = User::where('created_by', $auth->id)
                ->where('role_id', 3)
                ->pluck('id')
                ->toArray();

            $ids = array_merge([$auth->id], $empleados);

            $consulta = Factura::whereIn('user_id', $ids);
        } else {
            // No autorizado
            $this->facturasUltimoMes = collect();
            $this->totalVendido = 0;
            $this->cantidadFacturas = 0;
            $this->totalSubtotal = 0;
            $this->totalCosto = 0;
            $this->gananciaNeta = 0;
            $this->reparacionesEntregadas = [];
            $this->totalReparacionesPiezas = 0;
            $this->totalGananciaManoObra = 0;
            return;
        }

        $facturas = $consulta
            ->whereBetween('fecha_emision', [$inicio, $fin])
            ->latest()
            ->get();

        $this->facturasUltimoMes = $facturas->forPage($this->facturasPage, 10);
        $this->totalVendido = $facturas->sum('total_final');
        $this->cantidadFacturas = $facturas->count();

        $facturaIds = $facturas->pluck('id');
        $productosVendidos = ProductosFactura::whereIn('factura_id', $facturaIds)->get();

        $this->totalSubtotal = $productosVendidos->sum('subtotal');
        $this->totalCosto = $productosVendidos->sum('costo');
        $this->gananciaNeta = $this->totalSubtotal - $this->totalCosto;

        $this->calcularTotalesReparaciones();
    }

    public function calcularTotalesReparaciones(): void
    {
        $inicio = Carbon::parse($this->fechaInicio)->startOfDay();
        $fin = Carbon::parse($this->fechaFin)->endOfDay();
        $auth = Auth::user();

        $query = Reparacion::where('estado', 'entregado')
            ->whereBetween('fecha_registro', [$inicio, $fin]);

        if ($auth->role_id === 2) {
            // Propietario y sus empleados
            $empleados = User::where('created_by', $auth->id)
                ->where('role_id', 3)
                ->pluck('id')
                ->toArray();

            $ids = array_merge([$auth->id], $empleados);
            $query->whereIn('user_id', $ids);
        }

        $reparaciones = $query->get();

        $this->totalReparacionesPiezas = $reparaciones->sum('costo_piezas');
        $this->totalGananciaManoObra = $reparaciones->sum('mano_obra');
        $this->reparacionesEntregadas = $reparaciones->forPage($this->reparacionesPage, 10);
    }
}
