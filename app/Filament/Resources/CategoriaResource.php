<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoriaResource\Pages;
use App\Models\Categoria;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Validation\Rule;
use App\Helpers\Permisos;

class CategoriaResource extends Resource
{
    protected static ?string $model = Categoria::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Categoría';
    protected static ?string $pluralModelLabel = 'Categorías';
    protected static ?string $modelLabel = 'Categoría';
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
                    Rule::unique('categorias', 'nombre')
                        ->where('user_id', Auth::id())
                        ->ignore($record?->id),
                ])
                ->validationMessages([
                    'unique' => 'Ya registraste una categoría con ese nombre.',
                ]),

            Hidden::make('user_id')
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
                    ->modalHeading('¿Eliminar Categoría?')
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
            'index' => Pages\ListCategorias::route('/'),
            'create' => Pages\CreateCategoria::route('/create'),
            'edit' => Pages\EditCategoria::route('/{record}/edit'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por nombre o registrado por...';
    }
    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();

        if ($user->rol === 3) {
            // Mostrar categorías creadas por él o por el usuario que lo creó
            return $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('user_id', $user->created_by);
            });
        }

        return $query;
    }
}
