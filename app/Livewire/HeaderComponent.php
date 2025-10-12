<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Header;
use App\Models\BackgroundColor;
use App\Models\Shop;
use Filament\Facades\Filament;

class HeaderComponent extends Component
{
    public ?BackgroundColor $background = null;
    public ?Header $header = null;
    public ?Shop $shop = null;

    public function mount(?Shop $shop = null)
    {
        $this->shop = $shop ?? Filament::getTenant();

        try {
            // Load from tenant or fallback
            $this->background = $this->shop?->backgroundColors()->first()
                ?? BackgroundColor::latest()->first();

            // ✅ Ensure we always have an object
            if (! $this->background) {
                $this->background = (object) [
                    'bg_color4' => '#ffffff',
                ];
            }

            $this->header = $this->shop?->header()->first()
                ?? Header::latest()->first()
                ?? (object) [
                    'shop_name' => 'My Shop',
                    'status_text' => 'Open',
                    'description' => '',
                    'contact_title' => '',
                    'address' => '',
                    'instagram' => '',
                    'phone' => '',
                    'website' => '',
                ];
        } catch (\Throwable $e) {
            report($e);
            $this->background = (object) [
                'bg_color4' => '#ffffff',
            ];
            $this->header = (object) [
                'shop_name' => 'My Shop',
                'status_text' => '',
            ];
        }
    }

    public function render()
    {
        return view('livewire.header-component', [
            'background' => $this->background,
            'header' => $this->header,
        ]);
    }
}
