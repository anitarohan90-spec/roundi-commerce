<?php

namespace App\Filament\Shop\Resources;

use App\Filament\BaseResource;
use App\Filament\Shop\Resources\ProductResource\Pages;
use Filament\Tables\Actions\ExportBulkAction;
use Filament\Actions\ImportAction;
use Filament\Actions\ExportAction;
use App\Filament\Widgets\OrdersPaymentChart;
use App\Filament\Shop\Exports\ProductsExporter;
use App\Filament\Shop\Imports\ProductsImporter;
use App\Events\FeaturedProductsUpdated;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends BaseResource
{
    protected static ?string $model = Product::class;
    protected static ?string $tenantOwnershipRelationshipName = 'shop';

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Shop';
    protected static ?string $navigationLabel = 'Products';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...static::shopField(),
                Forms\Components\Group::make()
                    ->schema(self::getMainFormSchema())
                    ->columnSpan(['lg' => 2]),

                Forms\Components\Group::make()
                    ->schema(self::getSidebarFormSchema())
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns(self::getTableColumns())
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
                ExportBulkAction::make()
                    ->exporter(ProductsExporter::class),
            ]);
    }

    protected static function getMainFormSchema(): array
    {
        return [
            Forms\Components\Section::make('Product Information')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true),

                    Forms\Components\TextInput::make('slug')
                        ->disabled()
                        ->dehydrated()
                        ->unique(Product::class, 'slug', ignoreRecord: true),

                    Forms\Components\MarkdownEditor::make('description')
                        ->columnSpanFull(),
                ])->columns(2),

            Forms\Components\Section::make('Pricing & Stats')
                ->schema([
                    Forms\Components\TextInput::make('unit_price')
                        ->numeric()
                        ->required()
                        ->prefix('KSH'),
                ]),

            Forms\Components\Section::make('Analytics')
                ->schema([
                    Forms\Components\ViewField::make('sales_count')
                        ->label('Units Sold')
                        ->view('filament.forms.fields.sales-count'),
                ])->columns(1),
        ];
    }

    protected static function getSidebarFormSchema(): array
    {
        return [
            Forms\Components\Section::make('Details')
                ->schema([
                    // Updated to use Spatie Media Library FileUpload linked to 'images' collection
                    Forms\Components\SpatieMediaLibraryFileUpload::make('images')
                        ->collection('images')
                        ->image()
                        ->live(false)
                        ->disableLabel()
                        ->preserveFilenames()
                        ->maxSize(2048)
                        ->imagePreviewHeight('200')
                        ->panelAspectRatio('1:1')
                        ->panelLayout('integrated')
                        ->hint('Max 2MB'),
                        // ->required(fn($record) => $record === null),

                    Forms\Components\Select::make('category_id')
                        ->relationship('category', 'name')
                        ->required(),

                    Forms\Components\Toggle::make('is_featured')
                        ->label('Featured')
                        ->inline(false),
                ]),
        ];
    }

    protected static function getTableColumns(): array
    {
        return [
            // Updated to use Spatie Media Library ImageColumn
            Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                ->collection('images')
                ->label('Image')
                ->defaultImageUrl(url('/images/default-product.png'))
                ->circular()
                ->height(60),

            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('category.name')
                ->label('Category')
                ->sortable(),

            Tables\Columns\TextColumn::make('unit_price')
                ->money('KSH')
                ->sortable(),

            Tables\Columns\TextColumn::make('sales_count')
                ->label('Units Sold')
                ->badge()
                ->color(fn(int $state): string => $state > 100 ? 'success' : 'gray'),

            Tables\Columns\ToggleColumn::make('is_featured')
                ->label('Featured Product')
                ->afterStateUpdated(function () {
                    // Removed event dispatch to prevent continuous refresh
                }),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),

            Tables\Columns\TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }

    public static function getWidgets(): array
    {
        return [OrdersPaymentChart::class];
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getHeaderActions(): array
    {
        return [
            ImportAction::make()
                ->importer(ProductsImporter::class)
                ->label('Import Products')
                ->icon('heroicon-o-arrow-down-tray'),
            ExportAction::make()
                ->exporter(ProductsExporter::class)
                ->label('Export Products')
                ->icon('heroicon-o-arrow-up-tray'),
        ];
    }
}

// namespace App\Filament\Shop\Resources;

// use App\Filament\BaseResource;
// use App\Filament\Shop\Resources\ProductResource\Pages;
// use Filament\Tables\Actions\ExportBulkAction;
// use Filament\Actions\ImportAction;
// use Filament\Actions\ExportAction;
// use App\Filament\Widgets\OrdersPaymentChart;
// use App\Filament\Shop\Exports\ProductsExporter;
// use App\Filament\Shop\Imports\ProductsImporter;
// use App\Events\FeaturedProductsUpdated;
// use App\Models\Product;
// use Filament\Forms;
// use Filament\Forms\Form;
// use Filament\Tables;
// use Filament\Tables\Table;


// class ProductResource extends BaseResource
// {
//     protected static ?string $model = Product::class;
//     // 👇 ADD THIS LINE
//     protected static ?string $tenantOwnershipRelationshipName = 'shop';

//     protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
//     protected static ?string $navigationGroup = 'Shop';
//     protected static ?string $navigationLabel = 'Products';
//     protected static ?int $navigationSort = 1;

//     public static function form(Form $form): Form
//     {
//         return $form
//             ->schema([
//                 ...static::shopField(),
//                 Forms\Components\Group::make()
//                     ->schema(self::getMainFormSchema())
//                     ->columnSpan(['lg' => 2]),

//                 Forms\Components\Group::make()
//                     ->schema(self::getSidebarFormSchema())
//                     ->columnSpan(['lg' => 1]),
//             ])
//             ->columns(3);
//     }

//     public static function table(Table $table): Table
//     {
//         return $table
//             ->columns(self::getTableColumns())
//             ->filters([])
//             ->actions([
//                 Tables\Actions\ViewAction::make(),
//                 Tables\Actions\EditAction::make(),
//             ])
//             ->bulkActions([
//                 Tables\Actions\DeleteBulkAction::make(),
//                 ExportBulkAction::make()
//                     ->exporter(ProductsExporter::class),
//             ]);
//     }

//     protected static function getMainFormSchema(): array
//     {
//         return [
//             Forms\Components\Section::make('Product Information')
//                 ->schema([

//                     Forms\Components\TextInput::make('name')
//                         ->required()
//                         ->maxLength(255)
//                         ->live(onBlur: true),

//                     Forms\Components\TextInput::make('slug')
//                         ->disabled() // user cannot edit
//                         ->dehydrated() // still saved to DB
//                         ->unique(Product::class, 'slug', ignoreRecord: true),

//                     Forms\Components\MarkdownEditor::make('description')
//                         ->columnSpanFull(),
//                 ])->columns(2),

//             Forms\Components\Section::make('Pricing & Stats')
//                 ->schema([
//                     Forms\Components\TextInput::make('unit_price')
//                         ->numeric()
//                         ->required()
//                         ->prefix('KSH'),
//                 ]),

//             Forms\Components\Section::make('Analytics')
//                 ->schema([
//                     Forms\Components\ViewField::make('sales_count')
//                         ->label('Units Sold')
//                         ->view('filament.forms.fields.sales-count'),
//                 ])->columns(1),
//         ];
//     }

//     protected static function getSidebarFormSchema(): array
//     {
//         return [
//             Forms\Components\Section::make('Details')
//                 ->schema([
//                     Forms\Components\FileUpload::make('image')
//                         ->label('Product Image')
//                         ->image()
//                         ->preserveFilenames()
//                         ->disk('public')
//                         ->directory('products')
//                         ->maxSize(2048)
//                         ->imagePreviewHeight('200')
//                         ->panelAspectRatio('1:1')
//                         ->panelLayout('integrated')
//                         ->hint('Max 2MB')
//                         ->required(fn($record) => $record === null),
//                     Forms\Components\Select::make('category_id')
//                         ->relationship('category', 'name')
//                         ->required(),
//                     Forms\Components\Toggle::make('is_featured')
//                         ->label('Featured')
//                         ->inline(false),
                        


//                 ]),
//         ];
//     }

//     protected static function getTableColumns(): array
//     {
//         return [
//             Tables\Columns\ImageColumn::make('image')
//                 ->label('Image')
//                 ->disk('public')
//                 ->defaultImageUrl(url('/images/default-product.png'))
//                 ->circular()
//                 ->height(60),

//             Tables\Columns\TextColumn::make('name')
//                 ->searchable()
//                 ->sortable(),

//             Tables\Columns\TextColumn::make('category.name')
//                 ->label('Category')
//                 ->sortable(),

//             Tables\Columns\TextColumn::make('unit_price')
//                 ->money('KSH')
//                 ->sortable(),

//             Tables\Columns\TextColumn::make('sales_count')
//                 ->label('Units Sold')
//                 // ->sortable()
//                 ->badge()
//                 ->color(fn(int $state): string => $state > 100 ? 'success' : 'gray'),



//             Tables\Columns\ToggleColumn::make('is_featured')
//                 ->label('Featured Product')
//                 // 👇 Add this hook to dispatch the event after updating
//                 ->afterStateUpdated(function () {
//                     FeaturedProductsUpdated::dispatch();
//                 }),

//             Tables\Columns\TextColumn::make('created_at')
//                 ->dateTime()
//                 ->sortable()
//                 ->toggleable(isToggledHiddenByDefault: true),

//             Tables\Columns\TextColumn::make('updated_at')
//                 ->dateTime()
//                 ->sortable()
//                 ->toggleable(isToggledHiddenByDefault: true),
//         ];
//     }

//     public static function getWidgets(): array
//     {
//         return [
//             OrdersPaymentChart::class,
//         ];
//     }

//     public static function getRelations(): array
//     {
//         return [];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => Pages\ListProducts::route('/'),
//             'create' => Pages\CreateProduct::route('/create'),
//             'edit' => Pages\EditProduct::route('/{record}/edit'),
//         ];
//     }

//     public static function getHeaderActions(): array
//     {
//         return [
//             ImportAction::make()
//                 ->importer(ProductsImporter::class)
//                 ->label('Import Products')
//                 ->icon('heroicon-o-arrow-down-tray'),
//             ExportAction::make()
//                 ->exporter(ProductsExporter::class)
//                 ->label('Export Products')
//                 ->icon('heroicon-o-arrow-up-tray'),
//         ];
//     }
// }
