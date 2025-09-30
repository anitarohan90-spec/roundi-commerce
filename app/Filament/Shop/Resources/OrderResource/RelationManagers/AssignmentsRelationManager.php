<?php
namespace App\Filament\Shop\Resources\OrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use App\Filament\BaseRelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class AssignmentsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'assignments';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('driver_id')
                ->relationship('driver.user', 'name')
                ->required()
                ->label('Driver'),

            Forms\Components\Select::make('collection_point_id')
                ->relationship('collectionPoint', 'name')
                ->required()
                ->label('Collection Point'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')->sortable(),
            Tables\Columns\TextColumn::make('driver.user.name')->label('Driver'),
            Tables\Columns\TextColumn::make('collectionPoint.name')->label('Collection Point'),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ]);
    }
}
