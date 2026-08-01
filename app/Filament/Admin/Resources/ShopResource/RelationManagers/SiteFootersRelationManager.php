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

class SiteFootersRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'siteFooters';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Textarea::make('content')->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\SpatieMediaLibraryImageColumn::make('logos')
                    ->collection('logos')
                    ->label('Logo')
                    ->circular()
                    ->height(60),

                Tables\Columns\TextColumn::make('link')
                    ->label('Logo Link')
                    ->url(fn($record) => $record->link, shouldOpenInNewTab: true)
                    ->openUrlInNewTab(),

                Tables\Columns\TextColumn::make('footer_text')
                    ->label('Footer Text'),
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


