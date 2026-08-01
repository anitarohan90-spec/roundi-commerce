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
    protected static ?string $slug = 'shop';
    protected static bool $isScopedToTenant = false;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->label('Shop Name')
                ->required()
                ->maxLength(255),

            // Migrated to Spatie Media Library components to match design structures
            // Forms\Components\SpatieMediaLibraryFileUpload::make('logos')
            //     ->collection('logos')
            //     ->label('Logo')
            //     ->hint('Max 512KB')
            //     ->maxSize(512)
            //     ->columnSpanFull(),

            Forms\Components\SpatieMediaLibraryFileUpload::make('logos')
                ->collection('logos')
                ->image()
                ->live(false)
                ->disableLabel()
                ->preserveFilenames()
                ->maxSize(2048)
                ->imagePreviewHeight('200')
                ->panelAspectRatio('1:1')
                ->panelLayout('integrated')
                ->hint('Max 2MB'),

            Forms\Components\Textarea::make('description')
                ->label('Description')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'edit' => Pages\EditShop::route('/edit'),
        ];
    }

    public static function getUrl(string $name = 'edit', array $parameters = [], bool $isAbsolute = true, ?string $panel = null, ?\Illuminate\Database\Eloquent\Model $tenant = null): string
    {
        if ($name === 'index') {
            $name = 'edit';
        }

        return parent::getUrl($name, $parameters, $isAbsolute, $panel, $tenant);
    }

    public static function getNavigationUrl(): string
    {
        return static::getUrl('edit');
    }

    public static function canViewAny(): bool
    {
        return (bool) Filament::getTenant();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('id', Filament::getTenant()->id);
    }
}

// namespace App\Filament\Shop\Resources;

// use App\Filament\Shop\Resources\ShopResource\Pages;
// use App\Models\Shop;
// use Filament\Facades\Filament;
// use Filament\Forms;
// use Filament\Forms\Form;
// use Filament\Resources\Resource;
// use Illuminate\Database\Eloquent\Builder;

// class ShopResource extends Resource
// {
//     protected static ?string $model = Shop::class;
//     // protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
//     // protected static ?string $navigationLabel = 'My Shop';
//     protected static ?string $slug = 'shop'; // URL segment in /manage/shop/...

//     /**
//      * 🧭 Form schema for editing the current tenant's shop.
//      */
//     public static function form(Form $form): Form
//     {
//         return $form->schema([
//             Forms\Components\TextInput::make('name')
//                 ->label('Shop Name')
//                 ->required()
//                 ->maxLength(255),

//             Forms\Components\FileUpload::make('logo')
//                 ->image()
//                 ->directory('logos')
//                 ->disk('public')
//                 ->preserveFilenames()
//                 ->maxSize(512)
//                 ->label('Logo')
//                 ->hint('Max 512KB')
//                 ->dehydrateStateUsing(fn($state) => $state)
//                 ->columnSpanFull(),

//             Forms\Components\Textarea::make('description')
//                 ->label('Description')
//                 ->rows(3)
//                 ->columnSpanFull(),
//         ]);
//     }

//     public static function getPages(): array
//     {
//         return [
//             'edit' => Pages\EditShop::route('/edit'), // Correctly removes {record}
//         ];
//     }


//     /**
//      * ✅ When clicking the “Manage” link in the sidebar,
//      * redirect to /manage/{slug}/dashboard
//      */
//     public static function getNavigationUrl(): string
//     {
//         $tenant = Filament::getTenant();

//         return url("manage/{$tenant->slug}/dashboard");
//     }


//     /**
//      * 🧮 Only allow viewing the shop if the user has a tenant.
//      */
//     public static function canViewAny(): bool
//     {
//         return (bool) Filament::getTenant();
//     }

//     /**
//      * 🔒 Prevent shop owners from creating additional shops.
//      */
//     public static function canCreate(): bool
//     {
//         return false;
//     }

//     /**
//      * 🧭 Query only the current tenant’s shop record.
//      */
//     public static function getEloquentQuery(): Builder
//     {
//         return parent::getEloquentQuery()
//             ->where('id', Filament::getTenant()->id);
//     }
// }
