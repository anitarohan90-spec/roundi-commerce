<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NavigationLogoHeader as NavigationLogoHeaderModel;
use App\Models\Shop;

class NavigationLogoHeader extends Component
{
    public $logo;
    public $link;

    /**
     * This public property will be populated by the `:shop` parameter
     * from the Blade view.
     */
    public Shop $shop;

    /**
     * The mount method receives the parameters when the component is initialized.
     */
    public function mount(Shop $shop)
    {
        $this->shop = $shop;
        $record = NavigationLogoHeaderModel::where('shop_id', $shop->id)->first();

        if ($record) {
            $this->logo = $record->logo_url; // ✅ accessor
            $this->link = $record->link;
        }
    }

    public function render()
    {
        return view('livewire.navigation-logo-header', [
            'logo' => $this->logo,
            'link' => $this->link,
        ]);
    }
}
