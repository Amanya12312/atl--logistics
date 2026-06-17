<?php

namespace Database\Factories;

use App\Models\CityZone;
use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CityZone>
 */
class CityZoneFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\Illuminate\Database\Eloquent\Model>
     */
    protected $model = CityZone::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'city_id' => City::factory(),
            'name' => $this->faker->word(),
            'delivery_days' => $this->faker->numberBetween(1, 5),
            'delivery_cost' => $this->faker->numberBetween(100, 1000),
            'zip_code' => $this->faker->optional()->postcode(),
        ];
    }
}