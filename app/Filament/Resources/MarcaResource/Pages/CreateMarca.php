<?php

namespace App\Filament\Resources\MarcaResource\Pages;

use App\Filament\Resources\MarcaResource;
use App\Models\Marca;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateMarca extends CreateRecord
{
    protected static string $resource = MarcaResource::class;

    public function getTitle(): string
    {
        return 'Nueva Marca';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();
                    $this->record = Marca::create($data);

                    Notification::make()
                        ->title('Marca creada correctamente')
                        ->success()
                        ->send();

                    $this->redirect(MarcaResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otra')
                ->action(function () {
                    $data = $this->form->getState();
                    Marca::create($data);

                    Notification::make()
                        ->title('Marca creada, puedes registrar otra')
                        ->success()
                        ->send();

                    $this->fillForm(); // limpia el formulario
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(MarcaResource::getUrl('index')),
        ];
    }
}
