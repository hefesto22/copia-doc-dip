<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductoResource\Pages;
use App\Models\Producto;
use App\Models\User;
use App\Models\Categoria;
use App\Models\Marca;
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
use Illuminate\Support\Facades\Gate;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Productos';
    protected static ?string $pluralModelLabel = 'Productos';
    protected static ?string $modelLabel = 'Producto';
    protected static ?string $navigationGroup = 'Inventario';

    public static function form(Form $form): Form
    {
        $auth = Auth::user();

        // Si el usuario fue creado por otro, incluir ambos IDs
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
                    Rule::unique('productos', 'nombre')
                        ->where('user_id', Auth::id())
                        ->ignore($record?->id),
                ])
                ->validationMessages([
                    'unique' => 'Ya registraste un producto con ese nombre.',
                ]),

            Select::make('categoria_id')
                ->label('Categoría')
                ->options(Categoria::whereIn('user_id', $permitidos)->pluck('nombre', 'id'))
                ->searchable()
                ->required(),

            Select::make('marca_id')
                ->label('Marca')
                ->options(Marca::whereIn('user_id', $permitidos)->pluck('nombre', 'id'))
                ->searchable()
                ->nullable(),


            TextInput::make('precio')
                ->label('Precio')
                ->numeric()
                ->required(),

            TextInput::make('costo')
                ->label('Costo')
                ->numeric()
                ->required(),

            TextInput::make('isv')
                ->label('ISV')
                ->numeric()
                ->default(0),

            TextInput::make('stock')
                ->label('Stock')
                ->numeric()
                ->default(0)
                ->required(),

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
        return $table->columns([
            TextColumn::make('id')->label('#')->sortable(),
            TextColumn::make('nombre')->label('Nombre')->searchable()->sortable(),
            TextColumn::make('categoria.nombre')->label('Categoría')->sortable(),
            TextColumn::make('marca.nombre')->label('Marca')->sortable()->placeholder('Sin marca'),
            TextColumn::make('precio')->label('Precio')->money('Lps', true),
            TextColumn::make('stock')->label('Stock'),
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
                    ->modalHeading('¿Eliminar Producto?')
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductos::route('/'),
            'create' => Pages\CreateProducto::route('/create'),
            'edit' => Pages\EditProducto::route('/{record}/edit'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por producto, registrado por...';
    }

    public static function canAccess(): bool
    {
        return Auth::check() && Gate::allows('viewAny', static::$model);
    }
}
