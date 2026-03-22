<?php

namespace App\Filament\Shop\Resources;

use App\Filament\Shop\Resources\AssignmentResource\Pages;
use App\Models\Assignment;
use App\Models\Driver;
use App\Models\CollectionPoint;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AssignmentResource extends Resource
{
    protected static ?string $model = Assignment::class;
    
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('driver_id')
                    ->relationship('driver', 'name')
                    ->searchable()
                    ->required()
                    ->label('Driver'),

                Forms\Components\Select::make('collection_point_id')
                    ->relationship('collectionPoint', 'name')
                    ->searchable()
                    ->required()
                    ->label('Collection Point'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('driver.name')
                    ->label('Driver Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('driver.phone')
                    ->label('Driver Phone')
                    ->searchable(),

                Tables\Columns\TextColumn::make('collectionPoint.name')
                    ->label('Collection Point')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Orders')
                    ->counts('orders')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('driver_id')
                    ->relationship('driver', 'name')
                    ->label('Driver'),

                Tables\Filters\SelectFilter::make('collection_point_id')
                    ->relationship('collectionPoint', 'name')
                    ->label('Collection Point'),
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
            'index' => Pages\ListAssignments::route('/'),
            'create' => Pages\CreateAssignment::route('/create'),
            'view' => Pages\ViewAssignment::route('/{record}'),
            'edit' => Pages\EditAssignment::route('/{record}/edit'),
        ];
    }
}
