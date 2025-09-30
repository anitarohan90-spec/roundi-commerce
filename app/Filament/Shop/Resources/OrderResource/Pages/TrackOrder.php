<?php
namespace App\Filament\Shop\Resources\OrderResource\Pages;

use App\Filament\Shop\Resources\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Resources\Pages\Page;

class TrackOrder extends Page
{
    protected static string $resource = OrderResource::class;

    protected static string $view = 'filament.resources.order-resource.pages.track-order';

    public Order $record;

    // public $record;

    public function mount($record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    protected function getActions(): array
    {
        return [
            // In the table method, within the actions array
            Action::make('track')
                ->label('Track')
                ->icon('heroicon-o-map-pin')
                ->color('info')
                ->modalWidth('xl')
                ->modalSubmitAction(false) // Disable the submit button
                ->modalCancelActionLabel('Close')
                ->modalContent(view('filament.resources.order-resource.actions.track-order-modal'))
                ->visible(fn(Order $record): bool => ! empty($record->driver_lat)),
        ];
    }
}
