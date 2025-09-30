<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Header;
use App\Models\BackgroundColor;

class HeaderComponent extends Component
{
    public $background;
    public $header;

    public function mount(): void
    {
        try {
            $this->background = BackgroundColor::first();
            $this->header = Header::first();
        } catch (\Throwable $e) {
            report($e);
            $this->background = null;
            $this->header = null;
        }
    }

    public function render()
    {
        return view('livewire.header-component', [
            'background' => $this->background,
            'header'     => $this->header,
        ]);
    }
}