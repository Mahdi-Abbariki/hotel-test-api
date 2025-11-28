<?php

namespace Database\Factories;

use App\Models\City;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Hotel>
 */
class HotelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'city_id' => City::factory(),
            'city_name' => $this->faker->word(),
            'name' => $this->faker->company.' Hotel',
            'address' => $this->faker->address,
        ];
    }

    public function configure(): static
    {
        return $this
            ->afterMaking(function (Hotel $hotel) {
                $hotel->city_name = $hotel->city->name;

                return $hotel;
            })
            ->afterCreating(function (Hotel $hotel) {
                $hotel->update([
                    'city_name' => $hotel->city->name,
                ]);
            });
    }

    public function softDeleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
