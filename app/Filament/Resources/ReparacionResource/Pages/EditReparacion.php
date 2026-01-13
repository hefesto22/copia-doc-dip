<?php

namespace App\Filament\Resources\ReparacionResource\Pages;

use App\Filament\Resources\ReparacionResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditReparacion extends EditRecord
{
    protected static string $resource = ReparacionResource::class;

    public function getTitle(): string
    {
        return 'Editar Reparación';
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
                ->url(ReparacionResource::getUrl('index')),
        ];
    }

    protected function afterSave(): void
    {
        $this->redirect(ReparacionResource::getUrl('index'));
    }

    protected function getHeaderActions(): array
    {
        return [
           
        ];
    }
}
