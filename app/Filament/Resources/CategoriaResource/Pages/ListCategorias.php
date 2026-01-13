<?php

namespace App\Filament\Resources\CategoriaResource\Pages;

use App\Filament\Resources\CategoriaResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListCategorias extends ListRecords
{
    protected static string $resource = CategoriaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Nueva Categoría'),
        ];
    }

    public function getFilteredTableQuery(): Builder
    {
        $query = parent::getFilteredTableQuery();
        $auth = Auth::user();

        if ($auth->role_id === 1) {
            // Admin ve todas
            return $query;
        }

        if ($auth->role_id === 2) {
            // Propietario ve sus categorías y las de los encargados que registró
            $subIds = User::where('created_by', $auth->id)->pluck('id')->toArray();
            return $query->whereIn('user_id', array_merge([$auth->id], $subIds));
        }

        // Usuario normal: solo lo suyo
        return $query->where('user_id', $auth->id);
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}
