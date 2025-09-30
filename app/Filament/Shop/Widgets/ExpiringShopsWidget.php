<?php

namespace App\Filament\Shop\Widgets;

use App\Models\Shop;
use App\Filament\Traits\HasShopAccess;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class ExpiringShopsWidget extends BaseWidget
{
    protected static ?string $heading = 'Shops Expiring Soon';
    protected static ?int $sort = 2;

    // Responsive layout
    protected int|string|array $columnSpan = [
        'default' => 12, // full width on mobile
        'md' => 4,       // half width on medium+
    ];

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query($this->getQuery())
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Shop Name')
                    ->searchable(),

                Tables\Columns\TextColumn::make('owner.name')
                    ->label('Owner')
                    ->searchable(),

                Tables\Columns\TextColumn::make('expires_at')
                    ->label('Expires At')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->color(fn($record) => $record->isExpired() ? 'danger' : 'warning'),
            ])
            ->defaultSort('expires_at', 'asc');
    }

    protected function getQuery(): Builder
    {
        return HasShopAccess::filterQuery(Shop::query())
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(7));
    }
}
