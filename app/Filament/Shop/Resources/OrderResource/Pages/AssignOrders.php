<?php

// app/Filament/Resources/OrderResource/Pages/AssignOrders.php

namespace App\Filament\Shop\Resources\OrderResource\Pages;

use App\Filament\Shop\Resources\OrderResource;
use App\Filament\Resources\UserResource; // Import UserResource
use App\Models\CollectionPoint;
use App\Models\User; // Use the User model
use App\Services\OrderAssignmentService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class AssignOrders extends Page
{
    protected static string $resource = OrderResource::class;
    protected static string $view     = 'filament.resources.order-resource.pages.assign-orders';

    public $collectionPoints;
    protected OrderAssignmentService $assignmentService;

    public function boot(OrderAssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

    public function mount(): void
    {
        $this->loadData();
    }



    protected function loadData(): void
    {
        // Define the query constraint for pending orders in a closure
        $pendingOrdersConstraint = function (Builder $query) {
            $query->whereNull('driver_id')->where('status', 'paid');
        };

        $this->collectionPoints = CollectionPoint::query()
        // Still get the count for display purposes
            ->withCount(['orders' => $pendingOrdersConstraint])
        // Use whereHas to filter collection points that have at least one pending order
            ->whereHas('orders', $pendingOrdersConstraint)
            ->get();
    }

    public function assignAction(): Action
    {
        return Action::make('assign')
            ->label('Assign Driver')
            ->record(fn(array $arguments) => CollectionPoint::find($arguments['collectionPointId']))
            ->form([
                Select::make('driver_id')
                    ->label('Driver')
                    ->options(function (CollectionPoint $record) {
                        // Query the User model for nearby drivers
                        return User::query()
                            ->where('role', 'driver')                   // Filter for drivers
                            ->whereNotNull(['driver_current_lat', 'driver_current_lng']) // Ensure they have a location
                            ->select('id', 'name', DB::raw("
                                (6371 * acos(
                                    cos(radians({$record->lat})) * cos(radians(driver_current_lat))
                                    * cos(radians(driver_current_lng) - radians({$record->lng}))
                                    + sin(radians({$record->lat})) * sin(radians(driver_current_lat))
                                )) AS distance
                            "))
                            ->orderBy('distance')
                            ->limit(10)
                            ->get()
                            ->mapWithKeys(function ($driver) {
                                return [$driver->id => $driver->name . ' (' . round($driver->distance, 1) . ' km away)'];
                            });
                    })
                    ->searchable()
                    ->required(),
            ])
            ->action(function (array $data, CollectionPoint $record): void {
                $driver = \App\Models\Driver::find($data['driver_id']); // Find the Driver
                $assignedCount = $this->assignmentService->assignOrdersToDriver($record, $driver);

                if ($assignedCount > 0) {
                    Notification::make()
                        ->title("Success!")
                        ->body("Assigned {$assignedCount} orders from {$record->name} to {$driver->name}.")
                        ->success()
                        ->send();
                } else {
                    Notification::make()->title("No orders to assign.")->warning()->send();
                }

                $this->loadData();
            });
    }

    // Auto-assign action remains similar, just ensure your service uses the User model
    public function autoAssignAction(): Action
    {
        return Action::make('autoAssign')
            ->label('Auto-Assign to Nearest Driver')
            ->record(fn(array $arguments) => CollectionPoint::find($arguments['collectionPointId']))
            ->requiresConfirmation()
            ->action(function (CollectionPoint $record): void {
                // Ensure findNearestDriver returns a User model or null
                $nearestDriver = $this->assignmentService->findNearestDriver($record);

                if (! $nearestDriver) {
                    Notification::make()
                        ->title('Assignment Failed')
                        ->body("No available drivers found near {$record->name}.")
                        ->danger()
                        ->send();
                    return;
                }

                $assignedCount = $this->assignmentService->assignOrdersToDriver($record, $nearestDriver);

                if ($assignedCount > 0) {
                    Notification::make()
                        ->title("Success!")
                        ->body("Assigned {$assignedCount} orders from {$record->name} to {$nearestDriver->name}.")
                        ->success()
                        ->send();
                } else {
                    Notification::make()->title("No orders to assign.")->warning()->send();
                }

                $this->loadData();
            });
    }
}
