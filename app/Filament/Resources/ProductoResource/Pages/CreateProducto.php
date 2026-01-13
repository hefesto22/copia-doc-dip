<?php

namespace App\Filament\Resources\ProductoResource\Pages;

use App\Filament\Resources\ProductoResource;
use App\Models\Producto;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateProducto extends CreateRecord
{
    protected static string $resource = ProductoResource::class;

    public function getTitle(): string
    {
        return 'Nuevo Producto';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar')
                ->action(function () {
                    $data = $this->form->getState();

                    $this->record = Producto::create($data);

                    Notification::make()
                        ->title('Producto creado correctamente')
                        ->success()
                        ->send();

                    $this->redirect(ProductoResource::getUrl('index'));
                }),

            Action::make('save_create_another')
                ->label('Guardar y crear otro')
                ->action(function () {
                    $data = $this->form->getState();

                    Producto::create($data);

                    Notification::make()
                        ->title('Producto creado, puedes registrar otro')
                        ->success()
                        ->send();

                    $this->fillForm();
                }),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(ProductoResource::getUrl('index')),
        ];
    }
}
