<?php

namespace App\Filament\Resources\DatosEmpresaResource\Pages;

use App\Filament\Resources\DatosEmpresaResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditDatosEmpresa extends EditRecord
{
    protected static string $resource = DatosEmpresaResource::class;

    public function getTitle(): string
    {
        return 'Editar Empresa';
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
                ->url(DatosEmpresaResource::getUrl('index')),
        ];
    }

    protected function afterSave(): void
    {
        $this->redirect(DatosEmpresaResource::getUrl('index'));
    }
}
