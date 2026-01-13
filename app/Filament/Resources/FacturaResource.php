<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FacturaResource\Pages;
use App\Models\Factura;
use App\Helpers\Permisos;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;


class FacturaResource extends Resource
{
    protected static ?string $model = Factura::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Facturas';
    protected static ?string $pluralModelLabel = 'Facturas';
    protected static ?string $modelLabel = 'Factura';
    protected static ?string $navigationGroup = 'Finanzas';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // Puedes agregar edición futura si se necesita
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero_factura')->label('N° Factura')->sortable()->searchable(),
                TextColumn::make('cliente_nombre')->label('Cliente')->sortable()->searchable(),
                TextColumn::make('cliente_rtn')->label('RTN Cliente')->searchable(),
                TextColumn::make('subtotal_sin_isv')->label('Subtotal')->money('HNL'),
                TextColumn::make('total_isv')->label('ISV')->money('HNL'),
                TextColumn::make('total_final')->label('Total')->money('HNL')->sortable(),
                TextColumn::make('fecha_emision')->label('Fecha de emisión')->date('d/m/Y')->sortable(),
            ])
            ->filters([
                Filter::make('fecha_emision')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('Desde'),
                        Forms\Components\DatePicker::make('until')->label('Hasta'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['from'], fn($q) => $q->whereDate('fecha_emision', '>=', $data['from']))
                            ->when($data['until'], fn($q) => $q->whereDate('fecha_emision', '<=', $data['until']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Ver Factura')
                    ->color('success')
                    ->button()
                    ->outlined()
            ])
            
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFacturas::route('/'),
            'view' => Pages\ViewFactura::route('/{record}'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por cliente o número de factura...';
    }
}
