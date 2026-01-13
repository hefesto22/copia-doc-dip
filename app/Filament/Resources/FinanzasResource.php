<?php

namespace App\Filament\Resources;

use Filament\Resources\Resource;
use App\Filament\Resources\FinanzasResource\Pages;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class FinanzasResource extends Resource
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Finanzas';
    protected static ?string $model = null; // No usamos modelo directo
    protected static ?string $slug = 'finanzas'; // URL amigable

    public static function table(Table $table): Table
    {
        return $table; // No se usa tabla aquí
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\FinanzasOverview::route('/'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
        return $user && in_array($user->role_id, [1, 2]);
    }
}
