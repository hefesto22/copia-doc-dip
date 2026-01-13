<?php

namespace App\Filament\Resources\MarcaResource\Pages;

use App\Filament\Resources\MarcaResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditMarca extends EditRecord
{
    protected static string $resource = MarcaResource::class;

    public function getTitle(): string
    {
        return 'Editar Marca';
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Guardar cambios')
                ->submit('save'),

            Action::make('cancel')
                ->label('Cancelar')
                ->color('gray')
                ->url(MarcaResource::getUrl('index')),
        ];
    }

    protected function afterSave(): void
    {
        $this->redirect(MarcaResource::getUrl('index'));
    }
}
