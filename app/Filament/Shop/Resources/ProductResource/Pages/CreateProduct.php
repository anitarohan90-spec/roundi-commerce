<?php

namespace App\Filament\Shop\Resources\ProductResource\Pages;

use App\Events\ProductUpdated;
use App\Filament\Shop\Resources\ProductResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function afterSave(): void
    {
        $data = $this->data;
        $record = $this->record;
        if (! empty($data['image'])) {
            $imagePath = $data['image'];
            $disk = Storage::disk('public');

            if ($disk->exists($imagePath)) {
                $absolutePath = $disk->path($imagePath);
                $fileName = basename($imagePath);

                if (! $record->hasMedia('images') || $record->getFirstMedia('images')->file_name !== $fileName) {
                    $record->clearMediaCollection('images');
                    $record->addMedia($absolutePath)
                        ->preservingOriginal()
                        ->toMediaCollection('images');
                }
            }
        }

        \App\Events\ProductUpdated::dispatch($this->record);
    }
}
