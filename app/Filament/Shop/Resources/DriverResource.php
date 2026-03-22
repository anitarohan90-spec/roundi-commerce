<?php

namespace App\Filament\Shop\Resources;

use App\Filament\Shop\Resources\DriverResource\Pages;
use App\Models\Driver;
use App\Models\CollectionPoint;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;
    
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required()
                    ->label('Driver User'),

                Forms\Components\Select::make('collection_point_id')
                    ->relationship('collectionPoint', 'name')
                    ->searchable()
                    ->required()
                    ->label('Collection Point'),

                Forms\Components\TextInput::make('license_number')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Select::make('vehicle_type')
                    ->options([
                        'motorcycle' => 'Motorcycle',
                        'car' => 'Car',
                        'van' => 'Van',
                        'truck' => 'Truck',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('vehicle_plate')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('address')
                    ->maxLength(255),

                Forms\Components\Toggle::make('is_online')
                    ->default(true)
                    ->label('Online'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Driver Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('collectionPoint.name')
                    ->label('Collection Point')
                    ->sortable(),

                Tables\Columns\TextColumn::make('license_number')
                    ->searchable(),

                Tables\Columns\TextColumn::make('vehicle_type')
                    ->sortable(),

                Tables\Columns\TextColumn::make('vehicle_plate')
                    ->searchable(),

                Tables\Columns\ToggleColumn::make('is_online')
                    ->label('Online'),

                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Orders')
                    ->counts('orders')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('collection_point_id')
                    ->relationship('collectionPoint', 'name')
                    ->label('Collection Point'),

                Tables\Filters\TernaryFilter::make('is_online')
                    ->label('Online Status')
                    ->placeholder('All drivers')
                    ->trueLabel('Online')
                    ->falseLabel('Offline'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDrivers::route('/'),
            'create' => Pages\CreateDriver::route('/create'),
            'view' => Pages\ViewDriver::route('/{record}'),
            'edit' => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
}
