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
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Placeholder;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;

class DatosEmpresaResource extends Resource
{
    protected static ?string $model = DatosEmpresa::class;
    protected static ?string $policy = \App\Policies\DatosEmpresaPolicy::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'Datos de Empresa';
    protected static ?string $pluralModelLabel = 'Datos de Empresas';
    protected static ?string $modelLabel = 'Datos de Empresa';
    protected static ?string $navigationGroup = 'Configuración';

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
        $user = Auth::user();
        $esEncargado = $user && $user->role_id === 3;

        return $form->schema([
            // Sección de información general
            Section::make('Información de la Empresa')
                ->description('Datos generales de la empresa')
                ->schema([
                    TextInput::make('nombre')
                        ->label('Nombre')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),
                    
                    TextInput::make('rtn')
                        ->label('RTN')
                        ->maxLength(50)
                        ->columnSpan(1),
                    
                    TextInput::make('telefono')
                        ->label('Teléfono')
                        ->maxLength(50)
                        ->columnSpan(1),
                    
                    TextInput::make('email')
                        ->label('Correo Electrónico')
                        ->email()
                        ->maxLength(255)
                        ->columnSpan(1),
                    
                    TextInput::make('direccion')
                        ->label('Dirección')
                        ->maxLength(255)
                        ->columnSpan(2),
                    
                    TextInput::make('lema')
                        ->label('Lema o Descripción')
                        ->maxLength(255)
                        ->columnSpan(2),
                ])
                ->columns(2),

            // Sección de datos fiscales SAR
            Section::make('Datos Fiscales (SAR)')
                ->description($esEncargado 
                    ? '⚠️ Solo el propietario o administrador puede modificar estos datos. Contacte a su supervisor si necesita actualizar el CAI o los rangos.'
                    : 'Configuración del CAI y rangos autorizados por la SAR')
                ->schema([
                    // Alerta para encargados
                    Placeholder::make('alerta_encargado')
                        ->label('')
                        ->content('🔒 No tiene permisos para modificar los datos fiscales. Contacte al administrador o propietario de la cuenta.')
                        ->visible($esEncargado),

                    TextInput::make('cai')
                        ->label('CAI')
                        ->maxLength(50)
                        ->required()
                        ->disabled($esEncargado)
                        ->helperText('Código de Autorización de Impresión emitido por la SAR')
                        ->columnSpan(2),

                    TextInput::make('rango_desde')
                        ->label('Rango desde')
                        ->maxLength(25)
                        ->required()
                        ->disabled($esEncargado)
                        ->placeholder('000-001-01-00000001')
                        ->helperText('Número inicial del rango autorizado')
                        ->columnSpan(1),

                    TextInput::make('rango_hasta')
                        ->label('Rango hasta')
                        ->maxLength(25)
                        ->required()
                        ->disabled($esEncargado)
                        ->placeholder('000-001-01-00001000')
                        ->helperText('Número final del rango autorizado')
                        ->columnSpan(1),

                    TextInput::make('numero_actual')
                        ->label('Último número emitido')
                        ->maxLength(25)
                        ->default(null)
                        ->disabled($esEncargado)
                        ->helperText('Se actualiza automáticamente. Déjelo vacío para iniciar desde el rango inicial.')
                        ->columnSpan(1),

                    DatePicker::make('fecha_limite_emision')
                        ->label('Fecha límite de emisión')
                        ->required()
                        ->disabled($esEncargado)
                        ->helperText('Fecha máxima para emitir facturas con este CAI')
                        ->columnSpan(1),

                    // Información de facturas restantes (solo en edición)
                    Placeholder::make('facturas_restantes_info')
                        ->label('📊 Estado del Rango')
                        ->content(function ($record) {
                            if (!$record || !$record->rango_hasta) {
                                return 'Guarde el registro para ver el estado.';
                            }

                            $actual = $record->numero_actual ?? $record->rango_desde;
                            
                            if (!$actual) {
                                return 'Configure el rango para ver el estado.';
                            }

                            $correlativoActual = intval(substr($actual, -8));
                            $correlativoHasta = intval(substr($record->rango_hasta, -8));
                            $restantes = $correlativoHasta - $correlativoActual;

                            if ($restantes <= 0) {
                                return "🚫 Rango agotado. Debe solicitar un nuevo CAI a la SAR.";
                            } elseif ($restantes <= 15) {
                                return "⚠️ Quedan {$restantes} facturas disponibles. Solicite un nuevo rango pronto.";
                            } else {
                                return "✅ {$restantes} facturas disponibles en el rango actual.";
                            }
                        })
                        ->visibleOn('edit')
                        ->columnSpan(2),
                ])
                ->columns(2),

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
                TextColumn::make('cai')
                    ->label('CAI')
                    ->limit(20)
                    ->tooltip(fn ($record) => $record->cai),
                TextColumn::make('telefono')->label('Teléfono'),
                TextColumn::make('rango_desde')->label('Desde'),
                TextColumn::make('rango_hasta')->label('Hasta'),
                TextColumn::make('numero_actual')
                    ->label('Último N°')
                    ->placeholder('Sin emitir'),
                
                // Columna de facturas restantes
                TextColumn::make('facturas_restantes')
                    ->label('Restantes')
                    ->getStateUsing(function ($record) {
                        if (!$record->rango_hasta) return '—';
                        
                        $actual = $record->numero_actual ?? $record->rango_desde;
                        if (!$actual) return '—';
                        
                        $correlativoActual = intval(substr($actual, -8));
                        $correlativoHasta = intval(substr($record->rango_hasta, -8));
                        
                        return $correlativoHasta - $correlativoActual;
                    })
                    ->badge()
                    ->color(function ($record) {
                        if (!$record->rango_hasta) return 'gray';
                        
                        $actual = $record->numero_actual ?? $record->rango_desde;
                        if (!$actual) return 'gray';
                        
                        $correlativoActual = intval(substr($actual, -8));
                        $correlativoHasta = intval(substr($record->rango_hasta, -8));
                        $restantes = $correlativoHasta - $correlativoActual;
                        
                        if ($restantes <= 0) return 'danger';
                        if ($restantes <= 15) return 'warning';
                        return 'success';
                    }),
                
                TextColumn::make('fecha_limite_emision')
                    ->label('Límite')
                    ->date('d/m/Y')
                    ->color(fn ($record) => $record->fecha_limite_emision && now()->gt($record->fecha_limite_emision) ? 'danger' : null),
                
                TextColumn::make('user.name')
                    ->label('Registrado por')
                    ->sortable()
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined()
                    ->visible(fn ($record) => Permisos::puedeGestionar(Auth::user(), $record->user_id)),

                // Acción rápida para renovar CAI
                Tables\Actions\Action::make('renovar_cai')
                    ->label('Renovar CAI')
                    ->icon('heroicon-m-arrow-path')
                    ->color('warning')
                    ->button()
                    ->outlined()
                    ->visible(function ($record) {
                        $user = Auth::user();
                        // Solo visible para admin y propietarios
                        if ($user->role_id === 3) return false;
                        
                        // Mostrar si quedan pocas facturas o el rango está agotado
                        if (!$record->rango_hasta) return false;
                        
                        $actual = $record->numero_actual ?? $record->rango_desde;
                        if (!$actual) return false;
                        
                        $correlativoActual = intval(substr($actual, -8));
                        $correlativoHasta = intval(substr($record->rango_hasta, -8));
                        
                        return ($correlativoHasta - $correlativoActual) <= 15;
                    })
                    ->form([
                        TextInput::make('nuevo_cai')
                            ->label('Nuevo CAI')
                            ->required()
                            ->maxLength(50)
                            ->helperText('Ingrese el nuevo CAI emitido por la SAR'),
                        
                        TextInput::make('nuevo_rango_desde')
                            ->label('Nuevo rango desde')
                            ->required()
                            ->maxLength(25)
                            ->placeholder('000-001-01-00000001'),
                        
                        TextInput::make('nuevo_rango_hasta')
                            ->label('Nuevo rango hasta')
                            ->required()
                            ->maxLength(25)
                            ->placeholder('000-001-01-00001000'),
                        
                        DatePicker::make('nueva_fecha_limite')
                            ->label('Nueva fecha límite de emisión')
                            ->required(),
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'cai' => $data['nuevo_cai'],
                            'rango_desde' => $data['nuevo_rango_desde'],
                            'rango_hasta' => $data['nuevo_rango_hasta'],
                            'numero_actual' => null, // Reiniciar para que use rango_desde
                            'fecha_limite_emision' => $data['nueva_fecha_limite'],
                        ]);

                        Notification::make()
                            ->title('✅ CAI renovado exitosamente')
                            ->body('El nuevo rango de facturas está listo para usar.')
                            ->success()
                            ->send();
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Renovar CAI y Rangos')
                    ->modalDescription('Ingrese los nuevos datos del CAI autorizado por la SAR. El contador de facturas se reiniciará automáticamente.')
                    ->modalSubmitActionLabel('Renovar CAI'),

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