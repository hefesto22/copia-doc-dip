<?php

namespace App\Filament\Resources\DatosEmpresaResource\Pages;

use App\Filament\Resources\DatosEmpresaResource;
use App\Models\DatosEmpresa;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateDatosEmpresa extends CreateRecord
{
    protected static string $resource = DatosEmpresaResource::class;

    public function getTitle(): string
    {
        return 'Registrar Empresa';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();
                    $this->record = DatosEmpresa::create($data);

                    Notification::make()
                        ->title('Empresa registrada correctamente')
                        ->success()
                        ->send();

                    $this->redirect(DatosEmpresaResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otra')
                ->action(function () {
                    $data = $this->form->getState();
                    DatosEmpresa::create($data);

                    Notification::make()
                        ->title('Empresa registrada, puedes ingresar otra')
                        ->success()
                        ->send();

                    $this->fillForm(); // Limpia el formulario
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(DatosEmpresaResource::getUrl('index')),
        ];
    }
}
