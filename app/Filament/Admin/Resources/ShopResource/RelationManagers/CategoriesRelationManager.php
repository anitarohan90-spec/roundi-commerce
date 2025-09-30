<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager; // ✅ import it here
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
class CategoriesRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'categories';

    public function form(Form $form): Form
    {
        return $form->schema([
            TextInput::make('name')->required(),
            Textarea::make('slug')->columnSpanFull(),
            Select::make('category_id')->relationship('parentCategory', 'name'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('slug')->limit(50),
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

