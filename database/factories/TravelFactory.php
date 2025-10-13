<?php

namespace Database\Factories;

use App\Models\CulturalHeritageSite;
use App\Models\PlaceToVisit;
use App\Models\Travel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Travel>
 */
class TravelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence,
            'user_id' => User::factory(),
            'latitude' => $this->faker->latitude,
            'longitude' => $this->faker->longitude,
            'cost' => $this->faker->randomFloat(2, 100, 10000),
            'transport_convenience_rating' => $this->faker->numberBetween(1, 5),
            'safety_rating' => $this->faker->numberBetween(1, 5),
            'population_density_rating' => $this->faker->numberBetween(1, 5),
            'vegetation_rating' => $this->faker->numberBetween(1, 5),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Travel $travel) {
            PlaceToVisit::factory()->count(3)->create([
                'travel_id' => $travel->id,
            ]);
            CulturalHeritageSite::factory()->count(2)->create([
                'travel_id' => $travel->id,
            ]);
        });
    }
}

