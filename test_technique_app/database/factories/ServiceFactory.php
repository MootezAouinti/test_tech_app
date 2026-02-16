<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'title'       => $this->faker->sentence(3),
            'description' => $this->faker->optional()->paragraph(),
            'status'      => $this->faker->randomElement(['pending','in_progress','completed']),
            'price'       => $this->faker->randomFloat(2, 50, 2000),
            'started_at'  => null,
            'ended_at'    => null,
        ];
    }
}
