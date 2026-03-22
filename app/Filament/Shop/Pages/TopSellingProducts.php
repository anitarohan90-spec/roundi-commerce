<?php

namespace App\Filament\Shop\Pages;

use App\Filament\Shop\Exports\ProductsExporter;
use App\Models\Product;
use Filament\Pages\Page;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Actions\ExportBulkAction;
use Illuminate\Support\Facades\DB;

class TopSellingProducts extends Page implements Tables\Contracts\HasTable
{
    use Tables\Concerns\InteractsWithTable;

    protected static string $view = 'filament.shop.pages.top-selling-products';
    protected static ?string $navigationGroup = 'Reports';
    protected static ?string $navigationLabel = 'Top Selling Products';
    // protected static ?string $slug = 'top-selling-products';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                fn () => Product::query()
                    ->withoutGlobalScope('tenant')
                    ->with('category')
                    ->selectRaw('products.*, (SELECT COUNT(*) FROM orders 
                                INNER JOIN order_items ON orders.id = order_items.order_id 
                                WHERE order_items.product_id = products.id 
                                AND orders.shop_id = ?) as orders_count', [filament()->getTenant()->id])
                    ->where('products.shop_id', filament()->getTenant()->id)
                    ->orderByDesc('orders_count')
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Product Name')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Sales Count')
                    ->sortable()
                    ->numeric(),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->relationship('category', 'name')
                    ->label('Category'),
            ])
           ->headerActions([
                //  CORRECTED CODE: Just define the exporter.
                ExportAction::make()
                    ->exporter(ProductsExporter::class),
            ])
            ->bulkActions([
                //  CORRECTED CODE: Just define the exporter.
                ExportBulkAction::make()
                    ->exporter(ProductsExporter::class),
            ]);
    }



}
