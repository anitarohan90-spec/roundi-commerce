<?php
// app/Filament/Admin/Widgets/ExpiringShopsWidget.php
namespace App\Filament\Widgets;

use App\Filament\Traits\HasShopAccess;

use App\Models\Shop;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class ExpiringShopsWidget extends BaseWidget
{
    protected static ?int $sort = 2; // Position in dashboard

    protected int | string | array $columnSpan = 'full';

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
                    ->color(fn ($record) => $record->isExpired() ? 'danger' : 'warning'),
            ])
            ->defaultSort('expires_at', 'asc');
    }

    protected function getQuery(): Builder
    {
        return Shop::query()
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now()->addDays(7)); // expiring within 7 days
    }
}
