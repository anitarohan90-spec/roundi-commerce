<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MarqueeMessage;
use App\Models\Shop;

class MovingWords extends Component
{
    public $messages;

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
        $this->messages = MarqueeMessage::latest('created_at')->get();
    }

    public function render()
    {
        return view('livewire.moving-words');
    }
}

