<?php
namespace Database\Factories;

use App\Models\CollectionPoint;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CollectionPoint>
 */
class CollectionPointFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = CollectionPoint::class;

    public function definition(): array
    {
        return [
            'name'    => $this->faker->company,
            'address' => $this->faker->address,
        ];
    }

    public function withOrders(int $count = 3): static
    {
        return $this->afterCreating(function (CollectionPoint $cp) use ($count) {
            $orders = Order::factory()->count($count)->create();
            $cp->orders()->attach($orders->pluck('id')->toArray());
        });
    }
}
