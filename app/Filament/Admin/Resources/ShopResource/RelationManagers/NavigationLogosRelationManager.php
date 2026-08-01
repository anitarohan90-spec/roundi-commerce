<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;

class NavigationLogosRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'navigationLogos';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\SpatieMediaLibraryFileUpload::make('logos')
                ->collection('logos')
                ->image()
                ->live(false)
                ->disableLabel()
                ->preserveFilenames()
                ->maxSize(2048)
                ->imagePreviewHeight('200')
                ->panelAspectRatio('1:1')
                ->panelLayout('integrated')
                ->hint('Max 2MB'),
            TextInput::make('link')
                ->url()
                ->default(url('/')),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('logos')
                ->collection('logos')
                ->label('Logo')
                ->circular()
                ->height(40),
            Tables\Columns\TextColumn::make('link'),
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

