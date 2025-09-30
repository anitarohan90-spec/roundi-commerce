<?php

namespace App\Filament\Shop\Resources\CustomerResource\RelationManagers;


use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OrdersRelationManager extends RelationManager
{
    protected static string $relationship = 'orders';
    protected static ?string $title = 'Customer Orders';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('order_number')
                ->label('Order #')
                ->disabled(),

            Forms\Components\TextInput::make('status')
                ->disabled(),

            Forms\Components\TextInput::make('total_amount')
                ->label('Total Amount')
                ->numeric()
                ->disabled(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('id')
                ->label('ID')
                ->sortable(),

            Tables\Columns\TextColumn::make('order_number')
                ->label('Order #')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->sortable(),

            Tables\Columns\TextColumn::make('total_amount')
                ->label('Amount')
                ->money('KES')
                ->sortable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Date')
                ->dateTime('M d, Y H:i')
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending'   => 'Pending',
                    'enroute'   => 'Enroute',
                    'delivered' => 'Delivered',
                    'cancelled' => 'Cancelled',
                ]),
        ])
        ->headerActions([])
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([]);
    }
}
