<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConsolaResource\Pages;
use App\Models\Consola;
use App\Models\User;
use App\Helpers\Permisos;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ConsolaResource extends Resource
{
    protected static ?string $model = Consola::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Consolas';
    protected static ?string $pluralModelLabel = 'Consolas';
    protected static ?string $modelLabel = 'Consola';
    protected static ?string $navigationGroup = 'Inventario';

    public static function form(Form $form): Form
    {
        $auth = Auth::user();

        // Permitir categorías y marcas creadas por él mismo y por su creador
        $creadorId = $auth->created_by;
        $permitidos = $creadorId ? [$auth->id, $creadorId] : [$auth->id];

        return $form->schema([
            TextInput::make('nombre')
                ->label('Nombre')
                ->required()
                ->maxLength(255)
                ->dehydrateStateUsing(fn($state) => strtoupper($state))
                ->live(onBlur: true)
                ->rules(fn($get, $record) => [
                    Rule::unique('consolas', 'nombre')
                        ->where('user_id', $auth->id)
                        ->ignore($record?->id),
                ])
                ->validationMessages([
                    'unique' => 'Ya registraste una consola con ese nombre.',
                ]),

            Select::make('categoria_id')
                ->label('Categoría')
                ->options(
                    \App\Models\Categoria::whereIn('user_id', $permitidos)->pluck('nombre', 'id')
                )
                ->searchable()
                ->required(),

            Select::make('marca_id')
                ->label('Marca')
                ->options(
                    \App\Models\Marca::whereIn('user_id', $permitidos)->pluck('nombre', 'id')
                )
                ->searchable()
                ->required(),

            TextInput::make('cantidad_mandos')
                ->label('Cantidad de Mandos')
                ->numeric()
                ->minValue(0)
                ->default(1)
                ->required(),

            TextInput::make('stock')
                ->label('Stock')
                ->numeric()
                ->minValue(0)
                ->default(0)
                ->required(),

            TextInput::make('precio')
                ->numeric()
                ->required()
                ->label('Precio'),

            TextInput::make('costo')
                ->numeric()
                ->required()
                ->label('Costo'),

            TextInput::make('isv')
                ->numeric()
                ->default(15)
                ->label('ISV'),

            Toggle::make('estado')
                ->label('Activo')
                ->default(true),

            Hidden::make('user_id')
                ->default(fn() => Auth::id())
                ->required()
                ->visibleOn('create'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('nombre')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('categoria.nombre')->label('Categoría')->sortable(),
                TextColumn::make('marca.nombre')->label('Marca')->sortable(),
                TextColumn::make('cantidad_mandos')->label('Mandos'),
                TextColumn::make('stock')->label('Stock'),
                TextColumn::make('precio')->label('Precio')->money('Lps', true),
                TextColumn::make('user.name')->label('Registrado por')->sortable(),
                IconColumn::make('estado')->label('Activo')->boolean(),
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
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
                    ->modalHeading('¿Eliminar Consola?')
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
            'index' => Pages\ListConsolas::route('/'),
            'create' => Pages\CreateConsola::route('/create'),
            'edit' => Pages\EditConsola::route('/{record}/edit'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por consola o registrado por...';
    }
}
