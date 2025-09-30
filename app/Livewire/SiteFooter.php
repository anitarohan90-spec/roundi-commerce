<?php

namespace App\Livewire;

use App\Models\Footer;
use App\Models\SiteFooter as SiteFooterModel;
use Livewire\Component;

class SiteFooter extends Component
{
    public $footers = [];

    protected $listeners = ['footerUpdated' => 'refreshFooters'];

    public function mount()
    {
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
