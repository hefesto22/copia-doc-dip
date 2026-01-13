<?php

namespace App\Filament\Resources\FacturaResource\Pages;

use App\Filament\Resources\FacturaResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListFacturas extends ListRecords
{
    protected static string $resource = FacturaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Nueva Factura'),
        ];
    }

    public function getFilteredTableQuery(): Builder
    {
        $query = parent::getFilteredTableQuery();
        $auth = Auth::user();

        if ($auth->role_id === 1) {
            return $query; // Admin ve todas
        }

        if ($auth->role_id === 2) {
            $subIds = User::where('created_by', $auth->id)->pluck('id')->toArray();
            return $query->whereIn('user_id', array_merge([$auth->id], $subIds));
        }

        return $query->where('user_id', $auth->id); // Usuario normal
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}
