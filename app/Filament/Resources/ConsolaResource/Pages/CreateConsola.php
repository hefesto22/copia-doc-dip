<?php

namespace App\Filament\Resources\ConsolaResource\Pages;

use App\Filament\Resources\ConsolaResource;
use App\Models\Consola;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateConsola extends CreateRecord
{
    protected static string $resource = ConsolaResource::class;

    public function getTitle(): string
    {
        return 'Nueva Consola';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();

                    $this->record = Consola::create($data);

                    Notification::make()
                        ->title('Consola creada correctamente')
                        ->success()
                        ->send();

                    $this->redirect(ConsolaResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otra')
                ->action(function () {
                    $data = $this->form->getState();

                    Consola::create($data);

                    Notification::make()
                        ->title('Consola creada, puedes registrar otra')
                        ->success()
                        ->send();

                    $this->fillForm();
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(ConsolaResource::getUrl('index')),
        ];
    }
}
