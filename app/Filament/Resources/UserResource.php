<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\Role;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Usuarios';
    protected static ?string $modelLabel = 'Usuario';
    protected static ?string $pluralModelLabel = '';

    // 🔐 Mostrar en menú solo a admin o propietarios
    public static function shouldRegisterNavigation(): bool
    {
        return self::canAccess();
    }

    public static function canAccess(): bool
    {
        $user = Auth::user();
        return $user && in_array($user->role?->name, ['admin', 'propietario']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Nombre')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label('Correo')
                ->email()
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('role_id')
                ->label('Rol')
                ->required(fn($context) => $context === 'create') // Solo requerido en creación
                ->options(function () {
                    $user = Auth::user();

                    if ($user && $user->role_id === 2) {
                        // Puede asignar solo roles 3 y 4
                        return Role::whereIn('id', [3, 4])->pluck('name', 'id');
                    }

                    // Admines y otros roles pueden ver todos
                    return Role::pluck('name', 'id');
                }),



            Forms\Components\TextInput::make('password')
                ->label('Contraseña')
                ->password()
                ->required(fn($context) => $context === 'create')
                ->dehydrated(fn($state) => filled($state))
                ->dehydrateStateUsing(fn($state) => bcrypt($state))
                ->maxLength(255),

            // ✅ Guarda el ID del usuario que lo creó
            Forms\Components\Hidden::make('created_by')
                ->default(fn() => Auth::id())
                ->dehydrated()
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->label('Nombre')->searchable(),
            Tables\Columns\TextColumn::make('email')->label('Correo')->searchable(),
            Tables\Columns\TextColumn::make('role.name')->label('Rol'),
            Tables\Columns\TextColumn::make('created_at')->label('Creado')->since(),
        ])
            ->filters([
                // Aquí puedes agregar filtros por roles u otros
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Editar')
                    ->icon('heroicon-m-pencil-square')
                    ->color('primary')
                    ->button()
                    ->outlined(),

                Tables\Actions\DeleteAction::make()
                    ->label('Eliminar')
                    ->icon('heroicon-m-trash')
                    ->color('danger')
                    ->button()
                    ->outlined()
                    ->visible(
                        fn($record) =>
                        Auth::user()?->role_id === 1 ||
                            (Auth::user()?->role_id === 2 && in_array($record->role_id, [3, 4]))
                    )
                    ->requiresConfirmation()
                    ->modalHeading('¿Eliminar usuario?')
                    ->modalDescription('Esta acción eliminará al usuario pero conservará sus datos.'),
            ])

            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->visible(
                            fn() =>
                            Auth::user()?->role_id === 1 || Auth::user()?->role_id === 2
                        )
                        ->before(function ($records) {
                            $userRole = Auth::user()?->role_id;

                            if ($userRole === 2) {
                                $noPermitidos = $records->filter(
                                    fn($record) => !in_array($record->role_id, [3, 4])
                                );

                                if ($noPermitidos->count() > 0) {
                                    throw \Filament\Notifications\Notification::make()
                                        ->title('Error al eliminar')
                                        ->body('Solo puedes eliminar usuarios con rol 3 o 4.')
                                        ->danger()
                                        ->persistent();
                                }
                            }
                            // Si es admin (rol 1), no se filtra nada
                        }),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        $user = Auth::user();
        return $user && in_array($user->role_id, [1, 2]); // Admin y Propietario pueden crear
    }
}
