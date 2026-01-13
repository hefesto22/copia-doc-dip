<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string
    {
        return 'Nuevo Usuario';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();
                    $this->record = User::create($data);

                    Notification::make()
                        ->title('Usuario creado correctamente')
                        ->success()
                        ->send();

                    $this->redirect(UserResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otro')
                ->action(function () {
                    $data = $this->form->getState();
                    User::create($data);

                    Notification::make()
                        ->title('Usuario creado, puedes registrar otro')
                        ->success()
                        ->send();

                    $this->fillForm(); // Limpiar el formulario
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(UserResource::getUrl('index')),
        ];
    }
}
