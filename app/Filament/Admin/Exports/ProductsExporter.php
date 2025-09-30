<?php

namespace App\Filament\Admin\Exports;

use App\Models\Product;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\ExportBulkAction;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Exports\Enums\ExportFormat;
use Filament\Tables\Actions\ExportAction;
use Symfony\Component\HttpFoundation\StreamedResponse;


class ProductsExporter extends Exporter
{
    protected static ?string $model = Product::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('name'),
            ExportColumn::make('slug'),
            ExportColumn::make('description'),
            ExportColumn::make('unit_price'),
            ExportColumn::make('image'),
            ExportColumn::make('is_featured'),
            ExportColumn::make('sales_count'),
            ExportColumn::make('category_id'),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
            ExportColumn::make('times_added_to_cart'),
            ExportColumn::make('stock'),
            ExportColumn::make('image_url'),
            ExportColumn::make('is_visible')
                ->label('Is Visible')
                ->formatStateUsing(fn($record): string => $record->is_visible ? 'Yes' : 'No'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your product export has completed and ' . number_format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }

    public function getFormats(): array
    {
        return [
            ExportFormat::Csv,
            ExportFormat::Xlsx,
        ];
    }

    public static function getActions(): array
    {
        return [
            ExportAction::make()
                ->exporter(ProductsExporter::class)
        ];
    }

    public static function getBulkActions(): array
    {
        return [
            BulkActionGroup::make([
                ExportBulkAction::make()
                    ->exporter(ProductsExporter::class)
            ])
        ];
    }

    /**
     * 🚀 Override to return file as direct download
     */
    public static function download(Export $export): StreamedResponse
    {
        $fileName = 'products_export_' . now()->format('Y-m-d_H-i-s') . '.' . strtolower($export->format->value);

        return response()->streamDownload(function () use ($export) {
            try {
                // ✅ Stream file content to browser
                echo $export->getDisk()->get($export->file_name);
            } finally {
                // 🧹 Always attempt cleanup (success or failure)
                if ($export->getDisk()->exists($export->file_name)) {
                    $export->getDisk()->delete($export->file_name);
                }
            }
        }, $fileName);
    }


}
