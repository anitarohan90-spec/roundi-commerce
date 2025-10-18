<?php

namespace App\Filament\Admin\Resources;

use App\Filament\BaseResource;
use App\Filament\Admin\Resources\ShopResource\Pages;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\ProductsRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\OrdersRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\CustomersRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\CategoriesRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\BackgroundColorsRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\HeadersRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\MarqueeMessagesRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\NavigationLogosRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\SettingsRelationManager;
use App\Filament\Admin\Resources\ShopResource\RelationManagers\SiteFootersRelationManager;
use Filament\Tables\Actions\Action;
use App\Models\Shop;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class ShopResource extends BaseResource
{
    protected static ?string $model = Shop::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Business Management';
    protected static ?string $navigationLabel = 'Shops';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            Forms\Components\TextInput::make('slug')
                ->required()
                ->unique(ignoreRecord: true)
                ->maxLength(255),

            Forms\Components\Select::make('owner_id')
                ->relationship('owner', 'name')
                ->searchable()
                ->required(),

            Forms\Components\Textarea::make('settings')
                ->label('Custom Settings (JSON)')
                ->rows(5)
                ->columnSpanFull(),
            Forms\Components\FileUpload::make('logo')
                ->image()
                ->directory('logos') // saves in storage/app/public/logos
                ->maxSize(512)      // 2MB max
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('owner.name')
                    ->label('Owner')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('products_count')
                    ->label('Products')
                    ->sortable()
                    ->formatStateUsing(fn($state, $record) => $record->products()->count()),

                Tables\Columns\TextColumn::make('categories_count')
                    ->label('Categories')
                    ->sortable()
                    ->formatStateUsing(fn($state, $record) => $record->categories()->count()),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
            ])
            ->filters([])

            ->actions([
                // ✅ Add this action to view the public shop page
                Action::make('view_public')
                ->label('View Public Page')
                ->icon('heroicon-o-link')
                // V V V CHANGE THIS LINE V V V
                ->url(fn(Shop $record): string => route('shop.show', ['shop' => $record->slug]))
                ->openUrlInNewTab(),
                // Action::make('view_public')
                //     ->label('View Public Page')
                //     ->icon('heroicon-o-link')
                //     ->url(fn(Shop $record): string => route('shop.public.show', ['shop' => $record->slug]))
                //     ->openUrlInNewTab(),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            CategoriesRelationManager::class,
            ProductsRelationManager::class,
            OrdersRelationManager::class,
            CustomersRelationManager::class,
            BackgroundColorsRelationManager::class,
            MarqueeMessagesRelationManager::class,
            NavigationLogosRelationManager::class,
            HeadersRelationManager::class,
            SettingsRelationManager::class,
            SiteFootersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListShops::route('/'),
            'create' => Pages\CreateShop::route('/create'),
            'edit'   => Pages\EditShop::route('/{record}/edit'),
            'view'   => Pages\ViewShop::route('/{record}'),
        ];
    }
}
