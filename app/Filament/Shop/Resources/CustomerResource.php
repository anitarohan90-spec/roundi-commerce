<?php

namespace App\Filament\Shop\Resources;

use App\Filament\BaseResource;
use App\Filament\Shop\Resources\CustomerResource\Pages;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Table;
use App\Models\Customer;
use Filament\Forms\Form;
use Filament\Forms;
use Filament\Tables;

class CustomerResource extends BaseResource
{
    protected static ?string $model = Customer::class;
    // 👇 ADD THIS LINE
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon  = 'heroicon-o-user-group';
    protected static ?string $navigationGroup = 'Shop';
    protected static ?string $navigationLabel = 'Customers';
    protected static ?int $navigationSort    = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            ...static::shopField(),
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('phone')
                ->maxLength(20),

            Forms\Components\TextInput::make('city')
                ->maxLength(100),

            Forms\Components\Textarea::make('address')
                ->rows(2)
                ->maxLength(255),

            Forms\Components\TextInput::make('latitude')
                ->numeric()
                ->label('Latitude')
                ->maxLength(50),

            Forms\Components\TextInput::make('longitude')
                ->numeric()
                ->label('Longitude')
                ->maxLength(50),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable()
                ->url(fn(Customer $record): ?string =>
                    $record->latitude && $record->longitude
                        ? "https://www.google.com/maps/search/?api=1&query={$record->latitude},{$record->longitude}"
                        : (!empty($record->address)
                            ? "https://www.google.com/maps/search/?api=1&query=" . urlencode($record->address)
                            : null
                        )
                )
                ->description(fn(Customer $record): string =>
                    $record->latitude && $record->longitude
                        ? 'Click to view (Lat/Lng)'
                        : (!empty($record->address) ? 'Click to view (Address)' : 'No location available')
                )
                ->openUrlInNewTab(),

            Tables\Columns\TextColumn::make('email')->sortable(),
            Tables\Columns\TextColumn::make('phone')->sortable(),
            Tables\Columns\TextColumn::make('city')->sortable(),
            Tables\Columns\TextColumn::make('address')->limit(30),
            Tables\Columns\TextColumn::make('created_at')
            ->label('Created')
            ->dateTime('M d, Y H:i') // e.g. Sep 13, 2025 14:32
            ->sortable(),
        ])
        ->actions([
            Tables\Actions\Action::make('view_on_map')
                ->label('View on Map')
                ->color('info')
                ->icon('heroicon-o-map')
                ->visible(fn(Customer $record): bool =>
                    ($record->latitude && $record->longitude) || !empty($record->address)
                )
                ->url(fn(Customer $record): string =>
                    $record->latitude && $record->longitude
                        ? "https://www.google.com/maps/search/?api=1&query={$record->latitude},{$record->longitude}"
                        : "https://www.google.com/maps/search/?api=1&query=" . urlencode($record->address)
                )
                ->openUrlInNewTab(),

            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            // Add relation managers if needed e.g., OrdersRelationManager
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit'   => Pages\EditCustomer::route('/{record}/edit'),
            'view'   => Pages\ViewCustomer::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
}
