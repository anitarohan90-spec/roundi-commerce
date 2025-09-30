<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;


class ProductsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'products';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('unit_price')->numeric()->required(),
            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\FileUpload::make('image')
                        ->label('Product Image')
                        ->image()
                        ->disk('public') //
                        ->directory('products')
                        ->maxSize(2048)
                        ->imagePreviewHeight('200')
                        ->loadingIndicatorPosition('left')
                        ->panelAspectRatio('1:1')
                        ->panelLayout('integrated')
                        ->required(fn($record) => $record === null),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\ImageColumn::make('image')
                ->label('Image')
                ->disk('public')
                ->circular()
                ->height(60),

            Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
            Tables\Columns\TextColumn::make('unit_price')->money('KES')->sortable(),
            Tables\Columns\TextColumn::make('created_at')->dateTime('M d, Y H:i'),
        ])
        // 👇 Add these actions
        ->headerActions([
            CreateAction::make(), // Adds the "New Product" button
        ])
        ->actions([
            EditAction::make(),   // Adds the "Edit" button to each row
            DeleteAction::make(), // Adds the "Delete" button to each row
        ]);;
    }
}


