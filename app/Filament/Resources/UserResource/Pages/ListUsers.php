<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    // Botón "Nuevo Usuario"
    protected function getHeaderActions(): array
    {
        $user = Auth::user();
    
        if ($user && in_array($user->role_id, [1, 2])) {
            return [
                \Filament\Actions\CreateAction::make()->label('Nuevo Usuario'),
            ];
        }

        return [];
    }

    // Filtra los usuarios según el rol del usuario en sesión
    public function getFilteredTableQuery(): Builder
    {
        $query = parent::getFilteredTableQuery();
        $user = Auth::user();
    
        if ($user->role_id === 1) {
            // Admin ve todos
            return $query;
        }
    
        if ($user->role_id === 2) {
            // Propietario ve a sí mismo y a los usuarios que él creó
            return $query->where(function ($q) use ($user) {
                $q->where('id', $user->id)
                  ->orWhere('created_by', $user->id);
            });
        }
    
        // Usuario normal ve solo a sí mismo
        return $query->where('id', $user->id);
    }
    

    // Botones de acción por fila
    protected function getTableActions(): array
    {
        return [
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(), // Usa policy para control por rol
        ];
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}
