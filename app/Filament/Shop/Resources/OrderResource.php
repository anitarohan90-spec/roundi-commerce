<?php

namespace App\Filament\Shop\Resources;

use App\Filament\Shop\Resources\OrderResource\RelationManagers\OrderItemsRelationManager;
use App\Filament\Shop\Resources\OrderResource\Pages;
use Filament\Tables\Actions\ExportBulkAction;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Admin\Exports\OrdersExporter;
use App\Filament\BaseResource;
use App\Models\Order;
use Filament\Forms;
use Filament\Tables;


class OrderResource extends BaseResource
{
    protected static ?string $model = Order::class;
    // 👇 ADD THIS LINE
    protected static ?string $tenantOwnershipRelationshipName = 'shop';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Shop';
    protected static ?string $navigationLabel = 'Orders';
    protected static ?int $navigationSort    = 2;

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            ...static::shopField(),
            Forms\Components\TextInput::make('number')->disabled(),
            Forms\Components\Select::make('customer_id')
                ->relationship('customer', 'name')
                ->searchable()
                ->required(),
            Forms\Components\TextInput::make('name')->label('Shipping Name')->required(),
            Forms\Components\TextInput::make('email')->email()->required(),
            Forms\Components\TextInput::make('phone')->nullable(),
            Forms\Components\TextInput::make('address')->nullable(),

            Forms\Components\Select::make('status')
                ->options([
                    'pending'    => 'Pending',
                    'paid'       => 'Paid',
                    'processing' => 'Processing',
                    'shipped'    => 'Shipped',
                    'completed'  => 'Completed',
                    'cancelled'  => 'Cancelled',
                ])
                ->required(),

            Forms\Components\TextInput::make('subtotal')->numeric(),
            // ->disabled(),
            Forms\Components\TextInput::make('discount_amount')->numeric()->default(0),
            Forms\Components\TextInput::make('total')->numeric(),
            // ->disabled(),
            Forms\Components\DateTimePicker::make('order_date')->required(),
        ])->columns(2);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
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
        ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending'    => 'Pending',
                        'paid'       => 'Paid',
                        'processing' => 'Processing',
                        'shipped'    => 'Shipped',
                        'completed'  => 'Completed',
                        'cancelled'  => 'Cancelled',
                    ]),
            ])
            ->headerActions([
        Tables\Actions\CreateAction::make(),
         Tables\Actions\ExportAction::make()->exporter(OrdersExporter::class),

                // ExportAction::make()->exports([
                //     ExcelExport::make()->fromTable(),
                // ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                // ExportAction::make()->exports([
                //     ExcelExport::make()->fromTable(),
                // ]),
                // Tables\Actions\ListAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),


                Tables\Actions\BulkAction::make('markAsShipped')
                    ->label('Mark as Shipped')
                    ->icon('heroicon-o-truck')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(function ($records) {
                        foreach ($records as $order) {
                            $order->update(['status' => 'shipped']);

                            if ($order->customer_phone) {
                                app(\App\Services\WhatsAppService::class)
                                    ->sendTemplate(
                                        $order->customer_phone,
                                        'order_shipped', // Replace with the actual template name
                                        "📦 Hi {$order->customer_name}, your order {$order->number} has been *Shipped*."
                                    );
                            }
                        }
                    }),
                // ExportBulkAction::make('export')->exports([
                //     ExcelExport::make()->fromTable()->withFilename(fn() => 'orders-' . now()->format('Y-m-d')),
                // ]),
                ExportBulkAction::make()->exporter(OrdersExporter::class),
                // Tables\Actions\ExportBulkAction::make()->exporter(OrdersExporter::class),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            OrderItemsRelationManager::class,
            // CustomerRelationManager::class,
        ];
    }

    public static function getFooterWidgets(): array
    {
        return [
            // OrderStatsOverview::class,
            // OrderTrendsChart::class,
            // OrdersPaymentChart::class,
            // OrderStatusChart::class,
            // PaymentOverviewChart::class
        ];
    }


    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'customer',
            'items.product',
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }


}
