<?php

namespace App\Filament\Shop\Resources\OrderResource\RelationManagers;

use App\Filament\BaseRelationManager; // ✅ only this one
use App\Models\Product;
use Filament\Resources\Form;
use Filament\Resources\Table;
use Filament\Forms;
use Filament\Tables;

class OrderItemsRelationManager extends BaseRelationManager
{
    protected static string $relationship = 'items';

    public function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\Select::make('product_id')
                ->relationship('product', 'name')
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(fn ($state, callable $set) =>
                    $set('unit_price', Product::find($state)->price ?? 0)
                ),

            Forms\Components\TextInput::make('qty')
                ->numeric()
                ->required()
                ->default(1)
                ->reactive()
                ->afterStateUpdated(fn ($state, callable $set, $get) =>
                    $set('total', $state * $get('unit_price'))
                ),

            Forms\Components\TextInput::make('unit_price')
                ->numeric()
                ->disabled()
                ->dehydrated(true), // still saves to DB

            Forms\Components\TextInput::make('total')
                ->numeric()
                ->disabled()
                ->dehydrated(true),
        ]);
    }

    public function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('product.name')
                ->label('Product')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('qty')->sortable(),
            Tables\Columns\TextColumn::make('unit_price')->money('KES'),
            Tables\Columns\TextColumn::make('total')->money('KES'),
        ])
        ->headerActions([
            Tables\Actions\CreateAction::make()
                ->after(fn ($record, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
        ])
        ->actions([
            Tables\Actions\EditAction::make()
                ->after(fn ($record, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
            Tables\Actions\DeleteAction::make()
                ->after(fn ($record, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make()
                ->after(fn ($records, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
        ]);
    }

    protected static function recalculateOrder($order): void
    {
        $subtotal = $order->items->sum(fn ($item) => $item->qty * $item->unit_price);
        $discount = $order->discount_amount ?? 0;

        $order->updateQuietly([
            'subtotal' => $subtotal,
            'total'    => $subtotal - $discount,
        ]);
    }
}


// namespace App\Filament\Shop\Resources\OrderResource\RelationManagers;

// use App\Filament\BaseRelationManager;
// use App\Models\Product;
// use App\Filament\BaseRelationManger;
// use Filament\Resources\RelationManagers\RelationManager;
// use Filament\Resources\Form;
// use Filament\Resources\Table;
// use Filament\Forms;
// use Filament\Tables;

// class OrderItemsRelationManager extends BaseRelationManager
// {
//     protected static string $relationship = 'items';

//     public function form(Forms\Form $form): Forms\Form
//     {
//         return $form->schema([
//             Forms\Components\Select::make('product_id')
//                 ->relationship('product', 'name')
//                 ->searchable()
//                 ->required()
//                 ->reactive()
//                 ->afterStateUpdated(fn ($state, callable $set) =>
//                     $set('unit_price', Product::find($state)->price ?? 0)
//                 ),

//             Forms\Components\TextInput::make('qty')
//                 ->numeric()
//                 ->required()
//                 ->default(1)
//                 ->reactive()
//                 ->afterStateUpdated(fn ($state, callable $set, $get) =>
//                     $set('total', $state * $get('unit_price'))
//                 ),

//             Forms\Components\TextInput::make('unit_price')
//                 ->numeric()
//                 ->disabled()
//                 ->dehydrated(true), // still saves to DB
//             Forms\Components\TextInput::make('total')
//                 ->numeric()
//                 ->disabled()
//                 ->dehydrated(true),
//         ]);
//     }

//     public function table(Tables\Table $table): Tables\Table
//     {
//         return $table->columns([
//             Tables\Columns\TextColumn::make('product.name')
//                     ->label('Product')
//                     ->sortable()
//                     ->searchable(),
//                 Tables\Columns\TextColumn::make('qty')->sortable(),
//                 Tables\Columns\TextColumn::make('unit_price')->money('KES'),
//                 Tables\Columns\TextColumn::make('total')->money('KES'),
//             ])
//             ->headerActions([
//                 Tables\Actions\CreateAction::make()
//                     ->after(fn ($record, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
//             ])
//             ->actions([
//                 Tables\Actions\EditAction::make()
//                     ->after(fn ($record, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
//                 Tables\Actions\DeleteAction::make()
//                     ->after(fn ($record, $livewire) => static::recalculateOrder($livewire->ownerRecord)),
//             ])
//             ->bulkActions([
//                 Tables\Actions\DeleteBulkAction::make()
//                     ->after(fn ($records, $livewire) => static::recalculateOrder($livewire->ownerRecord)),

//         ]);



//     }


//     protected static function recalculateOrder($order): void
//     {
//         $subtotal = $order->items->sum(fn ($item) => $item->qty * $item->unit_price);
//         $discount = $order->discount_amount ?? 0;

//         $order->updateQuietly([
//             'subtotal' => $subtotal,
//             'total'    => $subtotal - $discount,
//         ]);
//     }
// }





