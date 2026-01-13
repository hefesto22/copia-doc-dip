<?php

namespace App\Filament\Resources\CreditoResource\Pages;

use App\Filament\Resources\CreditoResource;
use App\Models\CreditoImagen;
use App\Models\Credito;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateCredito extends CreateRecord
{
    protected static string $resource = CreditoResource::class;

    protected $cedulaImg;
    protected $contratoImg;
    protected $garantiaImg;

    protected $nombreCredito;
    protected $cedulaCredito;

    public function getTitle(): string
    {
        return 'Nuevo Crédito';
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Guardar imágenes para su posterior procesamiento
        $this->cedulaImg   = $data['cedula_img']   ?? null;
        $this->contratoImg = $data['contrato_img'] ?? null;
        $this->garantiaImg = $data['garantia_img'] ?? null;

        $this->nombreCredito = $data['nombre'] ?? 'credito';
        $this->cedulaCredito = $data['cedula'] ?? 'sin_cedula';

        // Eliminar del array los archivos
        unset($data['cedula_img'], $data['contrato_img'], $data['garantia_img']);

        // ──────── Parámetros del crédito ────────
        $monto        = floatval($data['monto']);
        $tasaInteres  = floatval($data['tasa_interes'] ?? 0); // Tasa mensual en %
        $meses        = intval($data['meses']);
        $periodicidad = $data['periodicidad_pago']; // mensual, quincenal o semanal

        // 1) Cuotas por mes según periodicidad
        $pagosPorMes = match ($periodicidad) {
            'mensual'   => 1,
            'quincenal' => 2,
            'semanal'   => 4,
            default     => 1,
        };

        $pagosTotales = $meses * $pagosPorMes;

        // 2) Calcular tasa efectiva por período (interés compuesto)
        $tasaMensual = $tasaInteres / 100;

        $tasaPorPeriodo = match ($periodicidad) {
            'mensual'   => pow(1 + $tasaMensual, 1) - 1,
            'quincenal' => pow(1 + $tasaMensual, 1 / 2) - 1,
            'semanal'   => pow(1 + $tasaMensual, 1 / 4) - 1,
        };

        // 🎯 Redondear si es quincenal o semanal
        if (in_array($periodicidad, ['quincenal', 'semanal'])) {
            $tasaPorPeriodo = match ($periodicidad) {
                'quincenal' => 0.05,
                'semanal'   => 0.025,
            };
        }

        // 3) Cálculo de cuota con sistema francés
        if ($tasaPorPeriodo > 0) {
            $cuota = ($monto * $tasaPorPeriodo) / (1 - pow(1 + $tasaPorPeriodo, -$pagosTotales));
        } else {
            $cuota = $monto / $pagosTotales;
        }

        // 4) Redondear y guardar
        $cuotaCalculada = round($cuota, 2);

        $data['cuota']          = $cuotaCalculada;
        $data['cuota_original'] = $cuotaCalculada;
        $data['saldo_actual']   = round($monto, 2);

        return $data;
    }

    protected function afterCreate(): void
    {
        $carpeta = 'creditos/' . str_replace(' ', '_', $this->nombreCredito) . '_' . str_replace(' ', '_', $this->cedulaCredito);

        $rutaCedula = null;
        $rutaContrato = null;
        $rutaGarantia = null;

        if ($this->cedulaImg) {
            $nuevoNombre = basename($this->cedulaImg);
            Storage::disk('public')->move($this->cedulaImg, "$carpeta/$nuevoNombre");
            $rutaCedula = "$carpeta/$nuevoNombre";
        }

        if ($this->contratoImg) {
            $nuevoNombre = basename($this->contratoImg);
            Storage::disk('public')->move($this->contratoImg, "$carpeta/$nuevoNombre");
            $rutaContrato = "$carpeta/$nuevoNombre";
        }

        if ($this->garantiaImg) {
            $nuevoNombre = basename($this->garantiaImg);
            Storage::disk('public')->move($this->garantiaImg, "$carpeta/$nuevoNombre");
            $rutaGarantia = "$carpeta/$nuevoNombre";
        }

        CreditoImagen::create([
            'credito_id'     => $this->record->id,
            'ruta_cedula'    => $rutaCedula,
            'ruta_contrato'  => $rutaContrato,
            'ruta_garantia'  => $rutaGarantia,
        ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();
                    $cedula = $data['cedula'] ?? null;

                    if ($cedula) {
                        $existe = \App\Models\Credito::where('cedula', $cedula)
                            ->where('estado', 'pagando')
                            ->exists();

                        if ($existe) {
                            Notification::make()
                                ->title('Ya existe un crédito activo')
                                ->body('Esta cédula ya tiene un crédito en estado "pagando". No se puede registrar otro.')
                                ->danger()
                                ->persistent()
                                ->send();

                            return; // Detener creación
                        }
                    }

                    $this->record = \App\Models\Credito::create($this->mutateFormDataBeforeCreate($data));
                    $this->afterCreate();

                    Notification::make()
                        ->title('Crédito creado correctamente')
                        ->success()
                        ->send();

                    $this->redirect(\App\Filament\Resources\CreditoResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otro')
                ->action(function () {
                    $data = $this->form->getState();
                    $cedula = $data['cedula'] ?? null;

                    if ($cedula) {
                        $existe = \App\Models\Credito::where('cedula', $cedula)
                            ->where('estado', 'pagando')
                            ->exists();

                        if ($existe) {
                            Notification::make()
                                ->title('Ya existe un crédito activo')
                                ->body('Esta cédula ya tiene un crédito en estado "pagando". No se puede registrar otro.')
                                ->danger()
                                ->persistent()
                                ->send();

                            return; // Detener creación
                        }
                    }

                    $this->record = \App\Models\Credito::create($this->mutateFormDataBeforeCreate($data));
                    $this->afterCreate();

                    Notification::make()
                        ->title('Crédito creado, puedes registrar otro')
                        ->success()
                        ->send();

                    $this->fillForm();
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(\App\Filament\Resources\CreditoResource::getUrl('index')),
        ];
    }
}
