<?php

namespace App\Livewire;

use App\Models\Footer;
use App\Models\Shop;
use App\Models\SiteFooter as SiteFooterModel;
use Livewire\Component;

class SiteFooter extends Component
{
    public $footers = [];

    protected $listeners = ['footerUpdated' => 'refreshFooters'];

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
        $this->refreshFooters();

        // Reuse the same logo from NavigationLogoHeader
        $record = SiteFooterModel::first();
    }

    public function refreshFooters()
    {
        $this->footers = SiteFooterModel::all();
    }

    public function render()
    {
        return view('livewire.site-footer', [
            'footers' => $this->footers,
        ]);
    }
}
