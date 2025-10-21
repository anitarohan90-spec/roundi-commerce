<?php

namespace App\Filament\Shop\Resources;

use App\Filament\Shop\Resources\ShopResource\Pages;
use App\Models\Shop;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;

class ShopResource extends Resource
{
    protected static ?string $model = Shop::class;
    // protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    // protected static ?string $navigationLabel = 'My Shop';
    protected static ?string $slug = 'shop'; // URL segment in /manage/shop/...

    /**
     * 🧭 Form schema for editing the current tenant's shop.
     */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Shop Name')
                ->required()
                ->maxLength(255),

            Forms\Components\FileUpload::make('logo')
                ->image()
                ->directory('logos')
                ->maxSize(512)
                ->label('Logo')
                ->columnSpanFull(),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'edit' => Pages\EditShop::route('/edit'), // Correctly removes {record}
        ];
    }


    /**
     * ✅ When clicking the “Manage” link in the sidebar,
     * redirect to /manage/{slug}/dashboard
     */
    public static function getNavigationUrl(): string
    {
        $tenant = Filament::getTenant();

        return url("manage/{$tenant->slug}/dashboard");
    }


    /**
     * 🧮 Only allow viewing the shop if the user has a tenant.
     */
    public static function canViewAny(): bool
    {
        return (bool) Filament::getTenant();
    }

    /**
     * 🔒 Prevent shop owners from creating additional shops.
     */
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * 🧭 Query only the current tenant’s shop record.
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('id', Filament::getTenant()->id);
    }
}
