<?php

namespace App\Filament\Shop\Resources;

use App\Filament\Shop\Resources\CollectionPointResource\Pages;
use App\Models\CollectionPoint;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CollectionPointResource extends Resource
{
    protected static ?string $model = CollectionPoint::class;
    
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('address')
                    ->required()
                    ->rows(3),

                Forms\Components\TextInput::make('latitude')
                    ->numeric()
                    ->step(0.000001)
                    ->required(),

                Forms\Components\TextInput::make('longitude')
                    ->numeric()
                    ->step(0.000001)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('address')
                    ->limit(50)
                    ->searchable(),

                Tables\Columns\TextColumn::make('latitude')
                    ->sortable(),

                Tables\Columns\TextColumn::make('longitude')
                    ->sortable(),

                Tables\Columns\TextColumn::make('drivers_count')
                    ->label('Drivers')
                    ->counts('drivers')
                    ->sortable(),
            ])
            ->filters([
                //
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
            'index' => Pages\ListCollectionPoints::route('/'),
            'create' => Pages\CreateCollectionPoint::route('/create'),
            'view' => Pages\ViewCollectionPoint::route('/{record}'),
            'edit' => Pages\EditCollectionPoint::route('/{record}/edit'),
        ];
    }
}
