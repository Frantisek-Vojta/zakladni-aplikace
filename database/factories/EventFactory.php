<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Event> */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'location' => fake()->city(),
            'starts_at' => fake()->dateTimeBetween('+1 day', '+6 months'),
            'capacity' => fake()->numberBetween(1, 100),
            'published' => true,
        ];
    }
}
