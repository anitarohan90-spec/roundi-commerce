<?php

namespace App\Livewire;

use Livewire\Component;

class StartPage extends Component
{
     public function mount()
    {
        // Redirect immediately when the component loads
        return redirect()->away('https://raondi-commerce.laravel.cloud/alices-mini-mart');
    }


    public function render()
    {
        return view('livewire.start-page');
    }
}
