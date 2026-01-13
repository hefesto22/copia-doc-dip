<?php

namespace App\Filament\Resources\CategoriaResource\Pages;

use App\Filament\Resources\CategoriaResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditCategoria extends EditRecord
{
    protected static string $resource = CategoriaResource::class;

    public function getTitle(): string
    {
        return 'Editar Categoría';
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
                ->url(CategoriaResource::getUrl('index')),
        ];
    }

    // Eliminamos getHeaderActions()
    
    protected function afterSave(): void
    {
        $this->redirect(CategoriaResource::getUrl('index'));
    }
}
