<?php

namespace App\Filament\Admin\Resources\ShopResource\RelationManagers;

use App\Filament\BaseRelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;

class OrdersRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'orders';

    public function table(Table $table): Table
    {
        return $table->columns([
            // Tables\Columns\TextColumn::make('id')->label('Order #'),
            // Tables\Columns\TextColumn::make('customer.name')->label('Customer')->searchable(),
            // Tables\Columns\TextColumn::make('total_amount')->money('KES')->sortable(),
            // Tables\Columns\TextColumn::make('status')->badge(),
            // Tables\Columns\TextColumn::make('created_at')->dateTime('M d, Y H:i'),
            Tables\Columns\TextColumn::make('number')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('customer.name')->label('Customer')->sortable(),
            Tables\Columns\TextColumn::make('email'),
            Tables\Columns\TextColumn::make('total')->money('KES')->sortable(),
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->colors([
                    'warning' => 'pending',
                    'success' => 'completed',
                    'danger'  => 'cancelled',
                    'primary' => 'processing',
                ]),
            Tables\Columns\TextColumn::make('order_date')->dateTime()->sortable(),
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
