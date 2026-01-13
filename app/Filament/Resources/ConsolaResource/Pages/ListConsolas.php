<?php

namespace App\Filament\Resources\ConsolaResource\Pages;

use App\Filament\Resources\ConsolaResource;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ListConsolas extends ListRecords
{
    protected static string $resource = ConsolaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getFilteredTableQuery(): Builder
    {
        $query = parent::getFilteredTableQuery();
        $auth = Auth::user();

        if ($auth->role_id === 1) {
            // Admin: puede ver todas las consolas
            return $query;
        }

        if ($auth->role_id === 2) {
            // Propietario: ve sus consolas y las de sus subusuarios
            $subuserIds = User::where('created_by', $auth->id)->pluck('id')->toArray();

            return $query->whereIn('user_id', array_merge([$auth->id], $subuserIds));
        }

        // Usuario normal: solo ve sus propias consolas
        return $query->where('user_id', $auth->id);
    }
}
