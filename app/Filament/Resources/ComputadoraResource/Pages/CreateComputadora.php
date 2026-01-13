<?php

namespace App\Filament\Resources\ComputadoraResource\Pages;

use App\Filament\Resources\ComputadoraResource;
use App\Models\Computadora;
use App\Models\Categoria;
use App\Models\Marca;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateComputadora extends CreateRecord
{
    protected static string $resource = ComputadoraResource::class;

    public function getTitle(): string
    {
        return 'Nueva Computadora';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();
                    $data['nombre'] = $this->generarNombre($data);

                    $this->record = Computadora::create($data);

                    Notification::make()
                        ->title('Computadora creada correctamente')
                        ->success()
                        ->send();

                    $this->redirect(ComputadoraResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otra')
                ->action(function () {
                    $data = $this->form->getState();
                    $data['nombre'] = $this->generarNombre($data);

                    Computadora::create($data);

                    Notification::make()
                        ->title('Computadora creada, puedes registrar otra')
                        ->success()
                        ->send();

                    $this->fillForm(); // Limpia el formulario
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(ComputadoraResource::getUrl('index')),
        ];
    }

    private function generarNombre(array $data): string
    {
        $categoria = Categoria::find($data['categoria_id'])?->nombre;
        $marca = Marca::find($data['marca_id'])?->nombre;
        $modelo = $data['modelo'] ?? '';
        $procesador = $data['procesador'] ?? '';
        $disco = $data['disco'] ?? '';
        $ram = $data['ram'] ?? '';

        return collect([$categoria, $marca, $modelo, $procesador, $disco, $ram])
            ->filter()
            ->implode(' - ');
    }
}
