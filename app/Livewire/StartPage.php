<?php

namespace App\Livewire;

use Livewire\Component;

class StartPage extends Component
{
     public function mount()
    {
        // Redirect immediately when the component loads
        return redirect()->away('http://127.0.0.1:8000/alices-mini-mart');
        // https://raondi-commerce.laravel.cloud/alices-mini-mart
    }


    public function render()
    {
        return view('livewire.start-page');
    }
}
