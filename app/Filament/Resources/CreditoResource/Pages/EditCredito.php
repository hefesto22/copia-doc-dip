<?php

namespace App\Filament\Resources\CreditoResource\Pages;

use App\Filament\Resources\CreditoResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditCredito extends EditRecord
{
    protected static string $resource = CreditoResource::class;

    public function getTitle(): string
    {
        return 'Editar Crédito';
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
                ->url(CreditoResource::getUrl('index')),
        ];
    }

    protected function afterSave(): void
    {
        $this->redirect(CreditoResource::getUrl('index'));
    }
}
