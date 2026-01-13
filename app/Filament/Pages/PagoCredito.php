<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Credito;

class PagoCredito extends Page
{
    protected static string $panel = 'admin';
    protected static string $view = 'filament.pages.pago-credito';
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static bool $shouldRegisterNavigation = false;

    public ?Credito $credito        = null;
    public bool     $abono          = false;
    public ?float   $montoAbono     = null;
    public bool     $showAbonoModal = false;
    public bool     $showReporteModal = false;
    public array    $datosCredito   = [];
    public array    $pagos          = [];

    public function mount(): void
    {
        $id = request()->route('record');
        $this->credito = Credito::with(['user', 'imagenes', 'pagosCuotas'])->findOrFail($id);
    }

    public static function getRoutePath(): string
    {
        return 'pago-credito/{record}';
    }

    public function getTitle(): string
    {
        return '';
    }

    public function updatedAbono(bool $value): void
    {
        if ($value) {
            $this->showAbonoModal = true;
        }
    }

    public function closeAbonoModal(): void
    {
        $this->showAbonoModal = false;
        $this->abono      = false;
        $this->montoAbono = null;
    }

    public function confirmAbono(): void
    {
        if (! $this->montoAbono || $this->montoAbono <= 0) {
            Notification::make()
                ->warning()
                ->title('Abono no válido')
                ->body('Debe ingresar un monto de abono mayor que cero.')
                ->send();
            return;
        }

        $this->showAbonoModal = false;
    }

    public function pagar(): void
    {
        $auth = Auth::user();

        // 1) Validar que exista una cuota calculada
        if (is_null($this->credito->cuota)) {
            Notification::make()->warning()
                ->title('Cuota no calculada')
                ->body('Primero debe calcular la cuota al crear el crédito.')
                ->send();
            return;
        }

        // Refrescar modelo
        $this->credito->refresh();

        // ──────── FLUJO ABONO ────────
        if ($this->abono) {
            $pagosNormales = $this->credito->pagosCuotas()
                ->where('es_cuota_normal', true)
                ->count();

            if ($pagosNormales === 0) {
                Notification::make()->warning()
                    ->title('No permitido')
                    ->body('Debe pagar primero una cuota normal antes de abonar.')
                    ->send();
                $this->reset(['abono', 'montoAbono']);
                return;
            }

            if (is_null($this->credito->antes_de_abono)) {
                $this->credito->update([
                    'antes_de_abono' => $this->credito->saldo_actual,
                ]);
            }

            $abono = min($this->montoAbono, $this->credito->saldo_actual);
            $this->credito->pagosCuotas()->create([
                'user_id'         => $auth->id,
                'monto_pagado'    => $abono,
                'fecha_pago'      => now()->toDateString(),
                'es_cuota_normal' => false,
            ]);

            $this->credito->decrement('saldo_actual', $abono);
            $this->credito->refresh();

            Notification::make()->success()
                ->title('Abono registrado')
                ->body("Se abonó L. {$abono}. Saldo restante: L. {$this->credito->saldo_actual}.")
                ->send();

            $this->reset(['abono', 'montoAbono']);
            return;
        }

        // ──────── FLUJO CUOTA NORMAL ────────

        $baseParaCalculo = $this->credito->antes_de_abono
            ?? $this->credito->saldo_actual;

        $proximaFecha = Carbon::parse($this->credito->fecha_pago);

        // 2) Calcular tasa por período según periodicidad
        $tasaMensual = $this->credito->tasa_interes / 100;

        $tasaPorPeriodo = match ($this->credito->periodicidad_pago) {
            'mensual'   => pow(1 + $tasaMensual, 1) - 1,
            'quincenal' => 0.05,
            'semanal'   => 0.025,
            default     => $tasaMensual,
        };

        $interes = round($baseParaCalculo * $tasaPorPeriodo, 2);

        // 👉 Verificar si esta es la última cuota por saldo
        $cuotaSiguienteSuperaSaldo = $this->credito->cuota >= $this->credito->saldo_actual;

        if ($cuotaSiguienteSuperaSaldo) {
            $montoCuota   = round($baseParaCalculo + $interes, 2); // Liquidación
            $amortizacion = $baseParaCalculo;
        } else {
            $montoCuota   = $this->credito->cuota;
            $amortizacion = round($montoCuota - $interes, 2);
        }


        // 4) Registrar pago
        $this->credito->pagosCuotas()->create([
            'user_id'         => $auth->id,
            'monto_pagado'    => $montoCuota,
            'fecha_pago'      => now()->toDateString(),
            'es_cuota_normal' => true,
        ]);

        $this->credito->decrement('saldo_actual', $amortizacion);
        $this->credito->refresh();

        // 5) Verificar si está pagado completamente
        $saldoRestante = round($this->credito->saldo_actual, 2);
        $tolerancia = 0.01;

        if ($saldoRestante <= $tolerancia) {
            $this->credito->update([
                'saldo_actual'      => 0,
                'cuota'             => 0,
                'estado'            => 'pagado',
                'fecha_ultimo_pago' => now(),
                'fecha_pago'        => now()->toDateString(),
            ]);

            Notification::make()->success()
                ->title('Crédito liquidado')
                ->body('¡Felicitaciones! Ha pagado la última cuota y el saldo ahora es L. 0.00.')
                ->send();

            $this->abono = false;
            $this->montoAbono = null;
            return;
        }

        // 6) Limpiar antes_de_abono
        if (!is_null($this->credito->antes_de_abono)) {
            $this->credito->update(['antes_de_abono' => null]);
        }

        // 7) Avanzar fecha de pago correctamente
        $proximaFecha = match ($this->credito->periodicidad_pago) {
            'semanal'   => $proximaFecha->addWeek(),
            'quincenal' => $proximaFecha->addDays(15),
            default     => $proximaFecha->addMonth(),
        };

        // 8) Recalcular última cuota si queda solo una
        $this->credito->refresh();
        $this->credito->recalcularUltimaCuota();

        // 9) Actualizar estado y fecha de pago
        $nuevoSaldo = $this->credito->saldo_actual;
        $this->credito->update([
            'fecha_ultimo_pago' => now(),
            'estado'            => $nuevoSaldo <= 0 ? 'pagado' : 'pagando',
            'fecha_pago'        => $nuevoSaldo <= 0
                ? now()->toDateString()
                : $proximaFecha->toDateString(),
        ]);

        // 10) Notificación
        Notification::make()->success()
            ->title('Cuota registrada')
            ->body(
                "Se pagó L. {$montoCuota} (int.: L. {$interes}). " .
                    "Saldo restante: L. {$nuevoSaldo}."
            )
            ->send();

        // 11) Refrescar
        $this->credito->refresh();
    }

    public function generarReporte(): void
    {
        if ($this->credito->estado !== 'pagado') {
            Notification::make()
                ->warning()
                ->title('Reporte no disponible')
                ->body('El crédito aún no está pagado completamente, no se puede generar el reporte.')
                ->send();
            return;
        }

        // Datos del crédito para mostrar en el reporte
        $this->datosCredito = [
            'Nombre' => $this->credito->user->name,
            'Cédula' => $this->credito->cedula,
            'Monto' => number_format($this->credito->monto, 2, '.', ','), // 10,000.00
            'Tasa de Interés' => number_format($this->credito->tasa_interes, 2, '.', ',') . '%',
            'Periodicidad de Pago' => $this->credito->periodicidad_pago,
            'Fecha de Creación' => $this->credito->created_at->toDateString(),
            'Fecha de Último Pago' => $this->credito->fecha_ultimo_pago,
            'Estado' => $this->credito->estado,
        ];


        // Pagos relacionados
        $this->pagos = $this->credito->pagosCuotas->map(function ($pago) {
            return [
                'Fecha de Pago' => $pago->fecha_pago,
                'Monto Pagado' => number_format($pago->monto_pagado, 2, '.', ','), // 2,637.97
                'Es Cuota Normal' => $pago->es_cuota_normal ? 'Sí' : 'No',
            ];
        })->toArray();

        // Mostrar el modal
        $this->showReporteModal = true;
    }
}
