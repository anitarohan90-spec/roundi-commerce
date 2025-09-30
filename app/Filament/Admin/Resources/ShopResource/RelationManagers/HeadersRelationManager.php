<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager; // ✅ import it here
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;

class HeadersRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'headers';

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('shop_name'),
            TextInput::make('status_text'),
            Textarea::make('description'),
            TextInput::make('phone'),
            TextInput::make('website'),
            TextInput::make('instagram'),
            TextInput::make('address'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('shop_name'),
            Tables\Columns\TextColumn::make('status_text'),
            Tables\Columns\TextColumn::make('phone'),
            Tables\Columns\TextColumn::make('website'),
            Tables\Columns\TextColumn::make('instagram'),
            Tables\Columns\TextColumn::make('address'),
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

