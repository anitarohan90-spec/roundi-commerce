<?php

// database/factories/HeaderFactory.php
namespace Database\Factories;

use App\Models\Header;
use Illuminate\Database\Eloquent\Factories\Factory;

class HeaderFactory extends Factory
{
    protected $model = Header::class;

    public function definition(): array
    {
        return [
            'shop_name' => 'SUSHIDOG CLICK & COLLECT: WESTFIELD',
            'status_text' => 'Open all day',
            'contact_title' => 'Contacts',
            'description' => 'Freshly made sushi rolls, poke bowls and Asian-inspired salads...',
            'phone' => '02087490901',
            'website' => 'http://www.sushidog.co.uk',
            'instagram' => 'sushidoguk',
            'address' => 'Westfield Shopping Centre Ariel Way, London, W12 7GF',
             // Add a second background color field'bg_color')->default('#f3f4f6')->nullable();
        ];
    }
}
