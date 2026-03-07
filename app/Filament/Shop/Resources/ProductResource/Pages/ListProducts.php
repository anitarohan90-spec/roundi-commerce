<?php
namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            ...ProductResource::getHeaderActions(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all'         => Tab::make(),
            'featured'    => Tab::make()
                ->modifyQueryUsing(fn(Builder $query) => $query->where('is_featured', true)),
            // 'popular'     => Tab::make('Popular')
            //     ->modifyQueryUsing(fn(Builder $query) => $query
            //             ->withCount('orderItems as sales_count')
            //             ->orderByDesc('sales_count')
            //     )
            //     ->badge(Product::withCount('orderItems')->orderByDesc('order_items_count')->take(1)->value('order_items_count')),
            'with_orders' => Tab::make('With Orders')
                ->modifyQueryUsing(fn(Builder $query) => $query->whereHas('orderItems')),

            // ->badge(Product::whereHas('orderItems')->count() ),

        ];
    }

    protected function afterSave(): void
    {
        ProductUpdated::dispatch($this->record); // Pass full model
    }
}
