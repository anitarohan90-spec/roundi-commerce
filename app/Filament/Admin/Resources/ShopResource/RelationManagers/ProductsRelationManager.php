<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Events\FeaturedProductsUpdated;
use App\Filament\BaseRelationManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Support\Str;

class ProductsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'products';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->maxLength(255)
                ->debounce(500) // Debounce to prevent rapid re-renders
                ->afterStateUpdated(function ($state, $record) {
                    // No event dispatch - prevents continuous refresh
                }),
            Forms\Components\TextInput::make('unit_price')->numeric()->required(),
            Forms\Components\Textarea::make('description')->columnSpanFull(),
            Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                ->collection('images')
                ->image()
                ->live(false) // Disable live preview during upload
                ->preserveFilenames()
                ->maxSize(2048)
                ->imagePreviewHeight('200')
                ->panelAspectRatio('1:1')
                ->panelLayout('integrated')
                ->hint('Max 2MB')
                ->disableLabel(), // Prevent label re-renders
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                ->collection('images')
                ->label('Image')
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
