<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\MarqueeMessage;

class MovingWords extends Component
{
    public $messages;

    public function mount()
    {
        $this->messages = MarqueeMessage::latest('created_at')->get();
    }

    public function render()
    {
        return view('livewire.moving-words');
    }
}

