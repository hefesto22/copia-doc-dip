<?php

namespace App\Filament\Resources\ConsolaResource\Pages;

use App\Filament\Resources\ConsolaResource;
use Filament\Resources\Pages\EditRecord;

class EditConsola extends EditRecord
{
    protected static string $resource = ConsolaResource::class;

    // ❌ Ocultar botón de eliminar
    protected function getHeaderActions(): array
    {
        return [];
    }

    // ✅ Redirigir al index luego de guardar
    protected function afterSave(): void
    {
        $this->redirect(ConsolaResource::getUrl('index'));
    }
}
