<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\NavigationLogoHeader as NavigationLogoHeaderModel;

class NavigationLogoHeader extends Component
{
    public $logo;
    public $link;

    public function mount()
    {
        $record = NavigationLogoHeaderModel::first();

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
