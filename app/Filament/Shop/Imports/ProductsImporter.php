<?php

namespace App\Filament\Shop\Imports;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class ProductsImporter extends Importer implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{
    use SkipsFailures, SkipsErrors;

    protected ?Shop $shop = null;

    public function __construct()
    {
        $this->shop = filament()->getTenant();
    }

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('name')
                ->label('Product Name')
                ->requiredMapping()
                ->example('iPhone 15 Pro'),
                
            ImportColumn::make('description')
                ->label('Description')
                ->example('Latest iPhone with advanced features'),
                
            ImportColumn::make('unit_price')
                ->label('Unit Price')
                ->requiredMapping()
                ->numeric()
                ->example('999.99'),
                
            ImportColumn::make('category_name')
                ->label('Category Name')
                ->requiredMapping()
                ->example('Electronics'),
                
            ImportColumn::make('image')
                ->label('Image URL/Path')
                ->example('products/iphone.jpg'),
                
            ImportColumn::make('is_featured')
                ->label('Featured Product')
                ->boolean()
                ->example('true'),
                
            ImportColumn::make('stock')
                ->label('Stock Quantity')
                ->numeric()
                ->example('100'),
                
            ImportColumn::make('is_visible')
                ->label('Is Visible')
                ->boolean()
                ->example('true'),
        ];
    }

    public function model(array $row): Product
    {
        // Find or create category
        $category = $this->findOrCreateCategory($row['category_name'] ?? null);
        
        // Generate slug from name
        $slug = Str::slug($row['name']);
        
        // Ensure unique slug within the shop
        $originalSlug = $slug;
        $counter = 1;
        while (Product::where('shop_id', $this->shop->id)->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return new Product([
            'name' => $row['name'],
            'slug' => $slug,
            'description' => $row['description'] ?? null,
            'unit_price' => (float) ($row['unit_price'] ?? 0),
            'category_id' => $category?->id,
            'shop_id' => $this->shop->id,
            'image' => $row['image'] ?? null,
            'is_featured' => filter_var($row['is_featured'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'stock' => (int) ($row['stock'] ?? 0),
            'is_visible' => filter_var($row['is_visible'] ?? true, FILTER_VALIDATE_BOOLEAN),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'category_name' => ['required', 'string'],
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'name.required' => 'Product name is required.',
            'unit_price.required' => 'Unit price is required.',
            'unit_price.numeric' => 'Unit price must be a number.',
            'unit_price.min' => 'Unit price must be at least 0.',
            'category_name.required' => 'Category name is required.',
        ];
    }

    protected function findOrCreateCategory(?string $categoryName): ?Category
    {
        if (!$categoryName) {
            return null;
        }

        // First try to find existing category for this shop
        $category = Category::where('shop_id', $this->shop->id)
            ->where('name', $categoryName)
            ->first();

        if (!$category) {
            // Create new category if not found
            $category = Category::create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
                'shop_id' => $this->shop->id,
            ]);
        }

        return $category;
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = 'Your product import has completed and ' . number_format($import->successful_rows) . ' ' . str('row')->plural($import->successful_rows) . ' imported.';

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to import.';
        }

        return $body;
    }

    public function getFormats(): array
    {
        return [
            'csv',
            'xlsx',
        ];
    }
}
