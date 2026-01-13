<?php

namespace App\Filament\Resources\ReparacionResource\Pages;

use App\Filament\Resources\ReparacionResource;
use App\Models\Reparacion;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateReparacion extends CreateRecord
{
    protected static string $resource = ReparacionResource::class;

    public function getTitle(): string
    {
        return 'Nueva Reparación';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();
                    $this->record = Reparacion::create($data);

                    Notification::make()
                        ->title('Reparación registrada correctamente')
                        ->success()
                        ->send();

                    $this->redirect(ReparacionResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otra')
                ->action(function () {
                    $data = $this->form->getState();
                    Reparacion::create($data);

                    Notification::make()
                        ->title('Reparación creada, puedes registrar otra')
                        ->success()
                        ->send();

                    $this->fillForm();
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(ReparacionResource::getUrl('index')),
        ];
    }
}
