<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComputadoraResource\Pages;
use App\Models\Computadora;
use App\Models\Marca;
use App\Models\Categoria;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Helpers\Permisos;
use Illuminate\Support\Facades\Gate;

class ComputadoraResource extends Resource
{
    protected static ?string $model = Computadora::class;

    protected static ?string $navigationIcon = 'heroicon-o-computer-desktop';
    protected static ?string $navigationLabel = 'Computadoras';
    protected static ?string $pluralModelLabel = 'Computadoras';
    protected static ?string $modelLabel = 'Computadora';
    protected static ?string $navigationGroup = 'Inventario';

    public static function form(Form $form): Form
    {
        $auth = Auth::user();

        // Si el usuario fue creado por otro, tomamos ambos IDs
        $creadorId = $auth->created_by;
        $permitidos = $creadorId ? [$auth->id, $creadorId] : [$auth->id]; // solo si tiene creador


        return $form->schema([
            Select::make('categoria_id')
                ->label('Categoría')
                ->required()
                ->options(
                    Categoria::whereIn('user_id', $permitidos)->pluck('nombre', 'id')
                )
                ->searchable()
                ->reactive(),

            Select::make('marca_id')
                ->label('Marca')
                ->required()
                ->options(
                    Marca::whereIn('user_id', $permitidos)->pluck('nombre', 'id')
                )
                ->searchable()
                ->reactive(),

            // los demás campos permanecen igual
            TextInput::make('modelo')
                ->required()
                ->afterStateHydrated(fn($state, callable $set) => $set('modelo', strtoupper($state)))
                ->dehydrateStateUsing(fn($state) => strtoupper($state)),

            TextInput::make('procesador')
                ->label('Procesador')
                ->required()
                ->afterStateHydrated(fn($state, callable $set) => $set('procesador', strtoupper($state)))
                ->dehydrateStateUsing(fn($state) => strtoupper($state)),

            TextInput::make('disco')
                ->label('Disco duro')
                ->required()
                ->afterStateHydrated(fn($state, callable $set) => $set('disco', strtoupper($state)))
                ->dehydrateStateUsing(fn($state) => strtoupper($state)),

            TextInput::make('ram')
                ->label('Memoria RAM')
                ->required()
                ->afterStateHydrated(fn($state, callable $set) => $set('ram', strtoupper($state)))
                ->dehydrateStateUsing(fn($state) => strtoupper($state)),

            TextInput::make('precio')->numeric()->required(),
            TextInput::make('costo')->numeric()->required(),
            TextInput::make('isv')->label('ISV')->numeric(),
            TextInput::make('cantidad')->numeric()->default(0),

            Select::make('estado')
                ->options([
                    'activa' => 'Activa',
                    'inactiva' => 'Inactiva',
                ])
                ->default('activa'),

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
                TextColumn::make('nombre')->searchable()->sortable(),
                TextColumn::make('marca.nombre')->label('Marca'),
                TextColumn::make('modelo')->label('Modelo'),
                TextColumn::make('categoria.nombre')->label('Categoría'),
                TextColumn::make('cantidad')->label('Stock')->sortable(),
                TextColumn::make('precio')->label('Precio')->money('Lps', true),
                TextColumn::make('user.name')->label('Registrado por'),
                IconColumn::make('estado')->label('Activa')->boolean(),
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined()
                    ->visible(function ($record) {
                        $authUser = User::with('subusuarios')->find(Auth::id());
                        return Permisos::puedeGestionar($authUser, $record->user_id);
                    }),

                Tables\Actions\DeleteAction::make()
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->requiresConfirmation()
                    ->modalHeading('¿Eliminar Computadora?')
                    ->modalDescription('Esta acción no se puede deshacer.')
                    ->visible(function ($record) {
                        $authUser = User::with('subusuarios')->find(Auth::id());
                        return Permisos::puedeGestionar($authUser, $record->user_id);
                    }),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Eliminar seleccionadas')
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
            'index' => Pages\ListComputadoras::route('/'),
            'create' => Pages\CreateComputadora::route('/create'),
            'edit' => Pages\EditComputadora::route('/{record}/edit'),
        ];
    }

    public static function canAccess(): bool
    {
        return Auth::check() && Gate::allows('viewAny', static::$model);
    }
}
