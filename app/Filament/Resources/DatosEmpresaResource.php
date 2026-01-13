<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DatosEmpresaResource\Pages;
use App\Models\DatosEmpresa;
use App\Helpers\Permisos;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;

class DatosEmpresaResource extends Resource
{
    protected static ?string $model = DatosEmpresa::class;
    protected static ?string $policy = \App\Policies\DatosEmpresaPolicy::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Datos de Empresa';
    protected static ?string $pluralModelLabel = 'Datos de Empresas';
    protected static ?string $modelLabel = 'Datos de Empresa';
    protected static ?string $navigationGroup = 'Configuración';

    // 🔥 Ahora usando $user = Auth::user();
    public static function shouldRegisterNavigation(): bool
    {
        $user = Auth::user();
    
        if ($user && $user->role_id === 3) {
            return false;
        }
    
        return true;
    }
    

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nombre')->label('Nombre')->required()->maxLength(255),
            TextInput::make('rtn')->label('RTN')->maxLength(50),
            TextInput::make('cai')->label('CAI')->maxLength(50),
            TextInput::make('telefono')->label('Teléfono')->maxLength(50),
            TextInput::make('direccion')->label('Dirección')->maxLength(255),
            TextInput::make('email')->label('Correo Electrónico')->email()->maxLength(255),
            TextInput::make('lema')->label('Lema o Descripción')->maxLength(255),

            TextInput::make('rango_desde')
                ->label('Rango desde')
                ->maxLength(25)
                ->required(),

            TextInput::make('rango_hasta')
                ->label('Rango hasta')
                ->maxLength(25)
                ->required(),

            TextInput::make('numero_actual')
                ->label('Último número emitido')
                ->maxLength(25)
                ->default(null)
                ->helperText('Ej: 053-001-01-00000009'),

            DatePicker::make('fecha_limite_emision')
                ->label('Fecha límite de emisión')
                ->required(),

            Hidden::make('user_id')
                ->default(fn () => Auth::id())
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
                TextColumn::make('rtn')->label('RTN'),
                TextColumn::make('cai')->label('CAI'),
                TextColumn::make('telefono')->label('Teléfono'),
                TextColumn::make('email')->label('Correo')->sortable()->searchable(),
                TextColumn::make('rango_desde')->label('Desde'),
                TextColumn::make('rango_hasta')->label('Hasta'),
                TextColumn::make('numero_actual')->label('Último N°'),
                TextColumn::make('fecha_limite_emision')->label('Límite emisión')->date(),
                TextColumn::make('user.name')->label('Registrado por')->sortable()->searchable(),
                TextColumn::make('created_at')->label('Creado')->dateTime('d/m/Y H:i'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined()
                    ->visible(fn ($record) => Permisos::puedeGestionar(Auth::user(), $record->user_id)),

                Tables\Actions\DeleteAction::make()
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->requiresConfirmation()
                    ->modalHeading('¿Eliminar registro?')
                    ->modalDescription('Esta acción no se puede deshacer.')
                    ->visible(fn ($record) => Permisos::puedeGestionar(Auth::user(), $record->user_id)),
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
            'index' => Pages\ListDatosEmpresas::route('/'),
            'create' => Pages\CreateDatosEmpresa::route('/create'),
            'edit' => Pages\EditDatosEmpresa::route('/{record}/edit'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por nombre o correo...';
    }
}
