<?php

namespace App\Filament\Shop\Resources\OrderResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use App\Filament\BaseRelationManager;
use Filament\Forms;
use Filament\Tables;

class CustomerRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'customer';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->required(),
            Forms\Components\TextInput::make('email')->email()->required(),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('name'),
            Tables\Columns\TextColumn::make('email'),
        ]);
    }
}
