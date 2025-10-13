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

        // Load relational data or fallback
        $this->background = $this->shop?->backgroundColor
            ?? new BackgroundColor([
                'bg_color4' => '#ffffff',
            ]);

        $this->header = $this->shop?->header
            ?? new Header([
                'shop_name' => 'My Shop',
                'status_text' => 'Open',
                'description' => '',
                'contact_title' => '',
                'address' => '',
                'instagram' => '',
                'phone' => '',
                'website' => '',
            ]);
    }

    public function render()
    {
        return view('livewire.header-component', [
            'background' => $this->background,
            'header' => $this->header,
        ]);
    }
}
