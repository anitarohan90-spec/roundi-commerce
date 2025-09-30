<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager; // ✅ import it here
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;

class BackgroundColorsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'backgroundColors';

    public function form(Form $form): Form
    {
        return $form->schema([
            ColorPicker::make('bg_color'),
            ColorPicker::make('bg_color1'),
            ColorPicker::make('bg_color2'),
            ColorPicker::make('bg_color3'),
            ColorPicker::make('bg_color4'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ColorColumn::make('bg_color'),
            Tables\Columns\ColorColumn::make('bg_color1'),
            Tables\Columns\ColorColumn::make('bg_color2'),
            Tables\Columns\ColorColumn::make('bg_color3'),
            Tables\Columns\ColorColumn::make('bg_color4'),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ])// 👇 Add these actions
        ->headerActions([
            CreateAction::make(), // Adds the "New Product" button
        ])
        ->actions([
            EditAction::make(),   // Adds the "Edit" button to each row
            DeleteAction::make(), // Adds the "Delete" button to each row
        ]);
    }
}


