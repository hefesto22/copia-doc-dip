<?php

namespace App\Filament\Resources\ComputadoraResource\Pages;

use App\Filament\Resources\ComputadoraResource;
use App\Models\Categoria;
use App\Models\Marca;
use Filament\Resources\Pages\EditRecord;

class EditComputadora extends EditRecord
{
    protected static string $resource = ComputadoraResource::class;

    // ❌ Ocultar botón de eliminar
    protected function getHeaderActions(): array
    {
        return [];
    }

    // ✅ Regenerar nombre al guardar y redirigir al index
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['nombre'] = $this->generarNombre($data);
        return $data;
    }

    protected function afterSave(): void
    {
        $this->redirect(ComputadoraResource::getUrl('index'));
    }

    private function generarNombre(array $data): string
    {
        $categoria = Categoria::find($data['categoria_id'])?->nombre;
        $marca = Marca::find($data['marca_id'])?->nombre;
        $modelo = $data['modelo'] ?? '';
        $procesador = $data['procesador'] ?? '';
        $disco = $data['disco'] ?? '';
        $ram = $data['ram'] ?? '';

        return collect([$categoria, $marca, $modelo, $procesador, $disco, $ram])
            ->filter()
            ->implode(' - ');
    }
}
