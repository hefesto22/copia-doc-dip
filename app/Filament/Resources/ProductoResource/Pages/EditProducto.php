<?php

namespace App\Filament\Resources\ProductoResource\Pages;

use App\Filament\Resources\ProductoResource;
use Filament\Resources\Pages\EditRecord;

class EditProducto extends EditRecord
{
    protected static string $resource = ProductoResource::class;

    // ❌ Ocultar botón de eliminar
    protected function getHeaderActions(): array
    {
        return [];
    }

    // ✅ Redirigir al index luego de guardar
    protected function afterSave(): void
    {
        $this->redirect(ProductoResource::getUrl('index'));
    }
}
