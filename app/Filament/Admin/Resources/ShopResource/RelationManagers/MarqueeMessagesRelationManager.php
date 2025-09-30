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

class MarqueeMessagesRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'marquee';

    public function form(Form $form): Form
    {
        return $form->schema([
            Textarea::make('text')->required()->columnSpanFull(),
            ColorPicker::make('color'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('text'),
            Tables\Columns\ColorColumn::make('color'),
            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ])->headerActions([
                CreateAction::make(), // Adds the "Create" button
            ])
            ->actions([
                EditAction::make(),   // Adds the "Edit" button
                DeleteAction::make(), // Adds the "Delete" button
            ]);
    }
}

