<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MarcaResource\Pages;
use App\Models\Marca;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\TernaryFilter;
use Illuminate\Validation\Rule;
use App\Helpers\Permisos;

class MarcaResource extends Resource
{
    protected static ?string $model = Marca::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Marcas';
    protected static ?string $pluralModelLabel = 'Marcas';
    protected static ?string $modelLabel = 'Marca';
    protected static ?string $navigationGroup = 'Datos';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nombre')
                ->label('Nombre')
                ->required()
                ->maxLength(255)
                ->dehydrateStateUsing(fn($state) => strtoupper($state))
                ->live(onBlur: true)
                ->rules(fn($get, $record) => [
                    Rule::unique('marcas', 'nombre')
                        ->where('user_id', Auth::id())
                        ->ignore($record?->id),
                ])
                ->validationMessages([
                    'unique' => 'Ya registraste una marca con ese nombre.',
                ]),

            Forms\Components\Hidden::make('user_id')
                ->default(fn() => Auth::id())
                ->required()
                ->visibleOn('create'),

            Toggle::make('estado')
                ->label('Activo')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('nombre')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('user.name')->label('Registrado por')->sortable()->searchable(),
                IconColumn::make('estado')->label('Activo')->boolean(),
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
            ])
            ->filters([
                TernaryFilter::make('estado')
                    ->label('¿Activa?')
                    ->trueLabel('Sí')
                    ->falseLabel('No'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined()
                    ->visible(fn($record) => Permisos::puedeGestionar(Auth::user(), $record->user_id)),

                Tables\Actions\DeleteAction::make()
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->requiresConfirmation()
                    ->modalHeading('¿Eliminar Marca?')
                    ->modalDescription('Esta acción no se puede deshacer.')
                    ->visible(fn($record) => Permisos::puedeGestionar(Auth::user(), $record->user_id)),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Eliminar seleccionados')
                        ->color('danger')
                        ->requiresConfirmation(),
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
            'index' => Pages\ListMarcas::route('/'),
            'create' => Pages\CreateMarca::route('/create'),
            'edit' => Pages\EditMarca::route('/{record}/edit'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por nombre o registrado por...';
    }
}
