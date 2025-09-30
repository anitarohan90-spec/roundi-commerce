<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon  = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Users';
    protected static ?string $navigationGroup = 'Admins Only';
    protected static ?int $navigationSort = 1;

    /**
     * Restrict access to only superadmins
     */
    public static function canViewAny(): bool
    {
        return Auth::check() && in_array(Auth::user()->role, ['super_admin', 'admin']);
    }

    /**
     * Restrict queries for non-admins
     */
    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();

        if ($user && in_array($user->role, ['super_admin', 'admin'])) {
            return parent::getEloquentQuery();
        }

        return parent::getEloquentQuery()->whereRaw('1 = 0');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),

            Forms\Components\Select::make('role')
                ->options([
                    'super_admin' => 'Super Admin',
                    'admin'       => 'Admin',
                    'driver'      => 'Driver',
                    'customer'    => 'Customer',
                    'shop_owner'  => 'Shop Owner',
                ])
                ->required(),

            Forms\Components\Toggle::make('is_online')
                ->label('Online')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('email')
                ->searchable(),

            Tables\Columns\BadgeColumn::make('role')
                ->colors([
                    'danger'  => 'super_admin',
                    'primary' => 'customer',
                    'success' => 'driver',
                    'warning' => 'shop_owner',
                    'info'    => 'admin',
                ]),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Created')
                ->dateTime('M d, Y H:i')
                ->sortable(),

            Tables\Columns\IconColumn::make('is_online')
                ->boolean()
                ->label('Online'),
        ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->options([
                        'super_admin' => 'Super Admin',
                        'admin'       => 'Admin',
                        'driver'      => 'Driver',
                        'customer'    => 'Customer',
                        'shop_owner'  => 'Shop Owner',
                    ]),

                Tables\Filters\TernaryFilter::make('is_online')
                    ->label('Online Status')
                    ->trueLabel('Online')
                    ->falseLabel('Offline'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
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
            'index'  => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit'   => Pages\EditUser::route('/{record}/edit'),
            'view'   => Pages\ViewUser::route('/{record}'),
        ];
    }
}


