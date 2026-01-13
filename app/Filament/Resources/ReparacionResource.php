<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReparacionResource\Pages;
use App\Models\Reparacion;
use App\Models\Marca;
use App\Helpers\Permisos;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Hidden;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;


class ReparacionResource extends Resource
{
    protected static ?string $model = Reparacion::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationLabel = 'Reparaciones';
    protected static ?string $pluralModelLabel = 'Reparaciones';
    protected static ?string $modelLabel = 'Reparación';
    protected static ?string $navigationGroup = 'Técnico';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nombre')->required()->maxLength(255),
            TextInput::make('telefono')->required()->maxLength(20),
            TextInput::make('tipo_equipo')->required()->maxLength(100),

            Select::make('marca_id')
                ->label('Marca')
                ->options(function () {
                    $usuario = Auth::user();
                    $creadorId = $usuario->created_by;
                    $permitidos = $creadorId ? [$usuario->id, $creadorId] : [$usuario->id];

                    return \App\Models\Marca::whereIn('user_id', $permitidos)->pluck('nombre', 'id');
                })
                ->searchable()
                ->required(),


            TextInput::make('modelo')->maxLength(100)->nullable(),
            Textarea::make('observaciones')->rows(3)->nullable(),
            TextInput::make('pieza_necesaria')->label('Pieza necesaria')->maxLength(255)->nullable(),

            TextInput::make('costo_piezas')
                ->numeric()
                ->default(0)
                ->reactive()
                ->debounce(3000)
                ->afterStateUpdated(
                    fn($state, callable $set, callable $get) => [
                        $set('total', $state + $get('mano_obra')),
                        $set('restante', ($state + $get('mano_obra')) - $get('anticipo')),
                    ]
                ),

            TextInput::make('mano_obra')
                ->numeric()
                ->default(0)
                ->reactive()
                ->debounce(3000)
                ->afterStateUpdated(
                    fn($state, callable $set, callable $get) => [
                        $set('total', $get('costo_piezas') + $state),
                        $set('restante', ($get('costo_piezas') + $state) - $get('anticipo')),
                    ]
                ),

            TextInput::make('anticipo')
                ->numeric()
                ->default(0)
                ->reactive()
                ->debounce(3000)
                ->afterStateUpdated(
                    fn($state, callable $set, callable $get) =>
                    $set('restante', $get('total') - $state)
                ),

            TextInput::make('total')
                ->numeric()
                ->default(0)
                ->disabled()
                ->dehydrated()
                ->label('Total'),


            // Campo restante visible solo en edición (solo lectura)
            TextInput::make('restante')
                ->numeric()
                ->default(0)
                ->disabled()
                ->dehydrated()
                ->label('Restante')
                ->visibleOn('edit'),

            Hidden::make('restante')
                ->default(0)
                ->dehydrated()
                ->visibleOn('create'),


            // Campo oculto para el create
            Hidden::make('estado')
                ->default('en_proceso')
                ->dehydrated()
                ->visibleOn('create'),

            // Campo visible para el edit
            Select::make('estado')
                ->label('Estado')
                ->options([
                    'pendiente'    => 'Pendiente',
                    'en_proceso'   => 'En proceso',
                    'completado'   => 'Completado',
                    'entregado'    => 'Entregado',
                ])
                ->required()
                ->visibleOn('edit'),


            Hidden::make('fecha_registro')
                ->default(now())
                ->dehydrated()
                ->visibleOn('create'),

            Hidden::make('fecha_retiro')
                ->dehydrated()
                ->visible(false),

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
                TextColumn::make('nombre')->label('Cliente')->searchable()->sortable(),
                TextColumn::make('tipo_equipo')
                    ->label('Equipo')
                    ->formatStateUsing(fn($state) => ucfirst(strtolower($state)))
                    ->sortable(),

                TextColumn::make('marca.nombre')->label('Marca')->sortable(),
                TextColumn::make('modelo')->sortable(),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('HNL')
                    ->sortable()
                    ->visible(fn() => Auth::user()?->role_id !== 4),

                TextColumn::make('estado')->badge()->sortable(),
                IconColumn::make('estado')->boolean()->label('Estado booleano'), // opcional
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
            ])

            ->filters([
                Tables\Filters\Filter::make('otros_equipos')
                    ->label('Solo Consolas y Otros')
                    ->query(
                        fn(Builder $query) => $query
                            ->whereNotIn('tipo_equipo', ['COMPUTADORA', 'LAPTOP'])
                    ),

                Tables\Filters\Filter::make('solo_computadoras')
                    ->label('Solo Laptops y Computadoras')
                    ->query(
                        fn(Builder $query) => $query
                            ->whereIn('tipo_equipo', ['COMPUTADORA', 'LAPTOP'])
                    ),
            ])


            ->actions([
                Tables\Actions\Action::make('imprimir')
                    ->label('Imprimir')
                    ->icon('heroicon-m-printer')
                    ->color('gray')
                    ->button()
                    ->outlined()
                    ->visible(fn($record) => $record->estado !== 'entregado')
                    ->url(
                        fn($record) =>
                        \App\Filament\Resources\ReparacionResource::getUrl('recibo', ['record' => $record->id])
                    ),

                Tables\Actions\Action::make('cambiar_estado')
                    ->label(fn($record) => match ($record->estado) {
                        'en_proceso' => 'Marcar como Completado',
                        'completado' => 'Marcar como Entregado',
                        'entregado'  => 'Ver Recibo',
                        default      => 'Cambiar Estado',
                    })
                    ->button()
                    ->icon(fn($record) => match ($record->estado) {
                        'en_proceso' => 'heroicon-m-arrow-path',
                        'completado' => 'heroicon-m-check-badge',
                        'entregado'  => 'heroicon-m-document-text',
                        default      => 'heroicon-m-adjustments-horizontal',
                    })
                    ->color(fn($record) => match ($record->estado) {
                        'en_proceso' => 'warning',
                        'entregado'  => 'success',
                        default      => null,
                    })
                    ->extraAttributes(fn($record) => $record->estado === 'completado'
                        ? ['style' => 'background-color: #8F00FF; color: white;']
                        : [])
                    ->visible(function ($record) {
                        $user = Auth::user();

                        // Rol 4: solo si está en proceso
                        if ($user->role_id === 4) {
                            return $record->estado === 'en_proceso';
                        }

                        // Otros roles con permiso
                        return Permisos::puedeGestionar($user, $record->user_id);
                    })
                    ->url(
                        fn($record) =>
                        $record->estado === 'entregado'
                            ? \App\Filament\Resources\ReparacionResource::getUrl('recibo', ['record' => $record->id])
                            : null
                    )
                    ->action(function ($record) {
                        $user = Auth::user();

                        if ($record->estado === 'en_proceso') {
                            $record->update(['estado' => 'completado']);
                        } elseif ($record->estado === 'completado' && $user->role_id !== 4) {
                            $record->update([
                                'estado' => 'entregado',
                                'restante' => 0,
                                'fecha_retiro' => now(),
                            ]);
                        }
                    })
                    ->requiresConfirmation(fn($record) => $record->estado !== 'entregado'),




                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined()
                    ->visible(
                        fn($record) =>
                        $record->estado !== 'entregado' &&
                            (
                                Auth::user()->role_id === 4 ||
                                Permisos::puedeGestionar(Auth::user(), $record->user_id)
                            )
                    ),


                Tables\Actions\DeleteAction::make()
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->requiresConfirmation()
                    ->modalHeading('¿Eliminar reparación?')
                    ->modalDescription('Esta acción no se puede deshacer.')
                    ->visible(
                        fn($record) =>
                        Permisos::puedeGestionar(Auth::user(), $record->user_id)
                            && $record->estado !== 'entregado'
                    ),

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
            'index' => Pages\ListReparacions::route('/'),
            'create' => Pages\CreateReparacion::route('/create'),
            'edit' => Pages\EditReparacion::route('/{record}/edit'),
            'recibo' => Pages\ReciboReparacion::route('/{record}/recibo'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por cliente, equipo o marca...';
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->orderByRaw("
            CASE
                WHEN estado = 'entregado' THEN 1
                ELSE 0
            END ASC
        ")
            ->orderByDesc('created_at');
    }
    public static function getNavigationBadge(): ?string
    {
        $user = Auth::user();

        if (!$user) return null;

        return match ($user->role_id) {
            4 => Reparacion::where('estado', 'en_proceso')->count(),
            default => Reparacion::where('estado', 'completado')->count(),
        };
    }
}
