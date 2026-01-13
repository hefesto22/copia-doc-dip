<?php

namespace App\Filament\Resources\ReparacionResource\Pages;

use App\Filament\Resources\ReparacionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListReparacions extends ListRecords
{
    protected static string $resource = ReparacionResource::class;

    protected function getHeaderActions(): array
    {
        // Solo mostrar el botón "Crear" si tiene permiso
        return $this->canCreate() ? [
            Actions\CreateAction::make(),
        ] : [];
    }

    protected function canCreate(): bool
    {
        // Los técnicos (rol 4) no pueden crear
        return Auth::user()?->role_id !== 4;
    }
}
