<?php

namespace App\Filament\Resources\CategoriaResource\Pages;

use App\Filament\Resources\CategoriaResource;
use App\Models\Categoria;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateCategoria extends CreateRecord
{
    protected static string $resource = CategoriaResource::class;

    public function getTitle(): string
    {
        return 'Nueva Categoría';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState(); // obtener datos del formulario
                    $this->record = Categoria::create($data);

                    Notification::make()
                        ->title('Categoría creada correctamente')
                        ->success()
                        ->send();

                    $this->redirect(CategoriaResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otra')
                ->action(function () {
                    $data = $this->form->getState();
                    Categoria::create($data);

                    Notification::make()
                        ->title('Categoría creada, puedes registrar otra')
                        ->success()
                        ->send();

                    $this->fillForm(); // limpiar el formulario
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(CategoriaResource::getUrl('index')),
        ];
    }
}
