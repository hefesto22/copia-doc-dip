<?php

namespace App\Filament\Resources\CreditoResource\Pages;

use App\Filament\Resources\CreditoResource;
use App\Models\Credito;
use App\Models\User;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;

class ListCreditos extends ListRecords
{
    protected static string $resource = CreditoResource::class;

    protected function getHeaderActions(): array
    {
        $actions = [
            Actions\CreateAction::make()
                ->label('Nuevo Crédito'),
        ];

        // Créditos con fecha de pago a 3 días o menos
        $dueCredits = Credito::query()
            ->where('estado', 'pagando')
            ->whereDate('fecha_pago', '<=', now()->addDays(3))
            ->orderBy('fecha_pago')
            ->get();
        $dueCount = $dueCredits->count();

        if ($dueCount > 0) {
            // Generar lista HTML para el modal
            $html = '<ul class="space-y-2">';
            foreach ($dueCredits as $credito) {
                $url = route('filament.admin.pages.pago-credito', ['record' => $credito->id]);
                $html .= sprintf(
                    '<li class="flex justify-between items-center">'
                    . '<span>%s — %s</span>'
                    . '<a href="%s" class="inline-block px-2 py-1 bg-primary-600 hover:bg-primary-500 text-white rounded">Pagar</a>'
                    . '</li>',
                    e($credito->nombre),
                    $credito->fecha_pago->format('d/m/Y'),
                    $url
                );
            }
            $html .= '</ul>';

            $actions[] = Actions\Action::make('vencimientos')
                ->label('Vencimientos')
                ->icon('heroicon-o-bell')
                ->badge($dueCount)
                ->modalHeading('Créditos por vencer')
                ->modalWidth('lg')
                ->modalContent(fn (): HtmlString => new HtmlString($html))
                ->modalFooterActions([]); // <- Remueve botones Send/Cancel
        }

        return $actions;
    }

    public function getFilteredTableQuery(): Builder
    {
        $query = parent::getFilteredTableQuery();
        $auth = Auth::user();
    
        // Admin ve todo
        if ($auth->role_id === 1) {
            return $query;
        }
    
        // Propietario ve sus propios créditos + los de usuarios que él creó
        if ($auth->role_id === 2) {
            $subIds = User::where('created_by', $auth->id)->pluck('id')->toArray();
            return $query->whereIn('user_id', array_merge([$auth->id], $subIds));
        }
    
        // Encargado ve créditos creados por usuarios con role_id 2 o 3
        if ($auth->role_id === 3) {
            $allowedUserIds = User::whereIn('role_id', [2, 3])->pluck('id')->toArray();
            return $query->whereIn('user_id', $allowedUserIds);
        }
    
        // Otros usuarios (si existieran roles adicionales): solo sus créditos
        return $query->where('user_id', $auth->id);
    }
    

    public function getBreadcrumbs(): array
    {
        return [];
    }
}
