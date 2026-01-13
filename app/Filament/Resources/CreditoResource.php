<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CreditoResource\Pages;
use App\Models\Credito;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use App\Helpers\Permisos;
use App\Filament\Resources\CreditoResource\Pages\CreateCredito;
use App\Filament\Resources\CreditoResource\Pages\EditCredito;


class CreditoResource extends Resource
{
    protected static ?string $model = Credito::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Créditos';
    protected static ?string $pluralModelLabel = 'Créditos';
    protected static ?string $modelLabel = 'Crédito';
    protected static ?string $navigationGroup = 'Finanzas';

    public static function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('nombre')
                ->label('Nombre')
                ->required()
                ->maxLength(255),

            Hidden::make('user_id')
                ->default(fn() => Auth::id())
                ->required()
                ->visibleOn('create'),

            Select::make('periodicidad_pago')
                ->options([
                    'semanal'   => 'Semanal',
                    'quincenal' => 'Quincenal',
                    'mensual'   => 'Mensual',
                ])
                ->default('mensual')
                ->required()
                ->disabled(fn($livewire) => $livewire instanceof EditCredito),
            DatePicker::make('fecha_pago')
                ->label('Próxima Fecha de Pago')
                ->required()
                ->disabled(fn($livewire) => $livewire instanceof EditCredito),

            TextInput::make('tasa_interes')
                ->label('Tasa de Interés (%)')
                ->numeric()
                ->default(10)
                ->required()
                ->disabled(fn($livewire) => $livewire instanceof EditCredito),

            TextInput::make('cedula')
                ->label('Número de Cédula')
                ->maxLength(255)
                ->nullable(),

            TextInput::make('monto')
                ->label('Monto Inicial')
                ->numeric()
                ->required(),

            TextInput::make('meses')
                ->label('Plazo (meses)')
                ->numeric()
                ->required()
                ->disabled(fn($livewire) => $livewire instanceof EditCredito),

            Select::make('garantia')
                ->label('¿Se entregó garantía?')
                ->options([
                    'si' => 'Sí',
                    'no' => 'No',
                ])
                ->required()
                ->reactive()
                ->disabled(fn($livewire) => $livewire instanceof EditCredito),

            FileUpload::make('cedula_img')
                ->label('Imagen de Cédula')
                ->directory('creditos')
                ->image()
                ->disk('public')
                ->visibility('public')
                ->preserveFilenames()
                ->acceptedFileTypes(['image/*'])
                ->nullable()
                ->visible(fn(Get $get, $livewire) => $livewire instanceof CreateCredito),

            FileUpload::make('contrato_img')
                ->label('Imagen de Contrato')
                ->directory('creditos')
                ->image()
                ->disk('public')
                ->visibility('public')
                ->preserveFilenames()
                ->acceptedFileTypes(['image/*'])
                ->nullable()
                ->visible(fn(Get $get, $livewire) => $livewire instanceof CreateCredito),

            FileUpload::make('garantia_img')
                ->label('Imagen de Garantía')
                ->directory('creditos')
                ->image()
                ->disk('public')
                ->visibility('public')
                ->preserveFilenames()
                ->acceptedFileTypes(['image/*'])
                ->nullable()
                ->visible(
                    fn(Get $get, $livewire) =>
                    $get('garantia') === 'si' &&
                        $livewire instanceof CreateCredito
                ),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('#')
                    ->sortable(),

                TextColumn::make('nombre')
                    ->label('Nombre del Crédito')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('cedula')
                    ->label('Cédula')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Usuario')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('periodicidad_pago')
                    ->label('Frecuencia')
                    ->sortable(),

                TextColumn::make('fecha_pago')
                    ->label('Próxima Fecha')
                    ->date()
                    ->sortable(),

                TextColumn::make('cuota')
                    ->label('Cuota')
                    ->money('LPS')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Registrado')
                    ->formatStateUsing(fn($state) => \Carbon\Carbon::parse($state)
                        ->setTimezone('America/Tegucigalpa')
                        ->diffForHumans()),
            ])
            ->filters([
                SelectFilter::make('estado')
                    ->label('Estado')
                    ->options([
                        'pagando' => 'Pagando',
                        'pagado' => 'pagado',
                    ])
                    ->placeholder('Todos los estados'),
            ])
            ->actions([
                Tables\Actions\Action::make('pagar')
                    ->label('Pagar')
                    ->icon('heroicon-m-currency-dollar')
                    ->color('success')
                    ->button()
                    ->outlined()
                    ->url(fn($record) => route('filament.admin.pages.pago-credito', ['record' => $record->id])),

                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined()
                    ->visible(fn($record) => ($record->estado !== 'pagado' || Auth::user()->role_id === 1) && Permisos::puedeGestionar(Auth::user(), $record->user_id)),

                Tables\Actions\DeleteAction::make()
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->requiresConfirmation()
                    ->modalHeading('¿Eliminar Crédito?')
                    ->modalDescription('Esta acción no se puede deshacer.')
                    ->visible(fn($record) => ($record->estado !== 'pagado' || Auth::user()->role_id === 1) && Permisos::puedeGestionar(Auth::user(), $record->user_id))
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
            'index'  => Pages\ListCreditos::route('/'),
            'create' => Pages\CreateCredito::route('/create'),
            'edit'   => Pages\EditCredito::route('/{record}/edit'),
        ];
    }

    public static function getTableSearchPlaceholder(): ?string
    {
        return 'Buscar por nombre o registrado por...';
    }
}
