<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;

use App\Filament\BaseRelationManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn\TextColumnSize;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;



class SettingsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'settings';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\KeyValue::make('data')
                ->keyLabel('Setting Key')
                ->valueLabel('Value')
                ->required()
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            // Tables\Columns\TextColumn::make('data')->json(),
            Tables\Columns\TextColumn::make('data')
                ->formatStateUsing(fn ($state) => json_encode(json_decode($state, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                ->wrap(),


            // TextColumn::make('value')
            //     ->formatStateUsing(
            //         fn($state) => is_array($state)
            //             ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
            //             : (Str::isJson($state) ? json_encode(json_decode($state, true), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $state)
            //     )
            //     ->wrap()
            //     ->limit(50)
            //     ->tooltip(fn($state) => $state),

            Tables\Columns\TextColumn::make('created_at')->dateTime(),
        ]) // 👇 Add these actions
            ->headerActions([
                CreateAction::make(), // Adds the "New Product" button
            ])
            ->actions([
                EditAction::make(),   // Adds the "Edit" button to each row
                DeleteAction::make(), // Adds the "Delete" button to each row
            ]);
    }
}
