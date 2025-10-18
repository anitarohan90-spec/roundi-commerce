<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Table;

class SettingsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'settings';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('key')
                ->required()
                ->maxLength(255)
                ->columnSpanFull()
                // This rule correctly ensures that the 'key' is unique for the specific shop,
                // matching the unique constraint in your migration file.
                ->unique(
                    table: 'settings',
                    column: 'key',
                    ignoreRecord: true,
                    modifyRuleUsing: fn($rule) => $rule->where('shop_id', $this->getOwnerRecord()->id)
                ),

            Forms\Components\Textarea::make('value')
                ->label('Value')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                // The `unique()` validation rule was removed from here, as validation
                // should be handled by the form, not the table column definition.
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Setting key copied'),

                Tables\Columns\TextColumn::make('value')
                    ->searchable()
                    ->wrap()
                    ->limit(100),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->headerActions([
                CreateAction::make()
                    // This correctly assigns the shop_id when creating a new setting.
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['shop_id'] = $this->getOwnerRecord()->id;
                        return $data;
                    }),
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
