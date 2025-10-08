<?php

namespace Database\Factories;

use App\Domain\Individual\Models\Individual;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Individual\Models\Individual>
 */
class IndividualFactory extends Factory
{
    protected $model = Individual::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->uuid(),
            'customer_id' => fake()->uuid(),
            'name' => fake()->firstName(),
            'middle_name' => fake()->boolean(30) ? fake()->firstName() : null,
            'surname' => fake()->lastName(),
            'username' => fake()->boolean(70) ? fake()->userName() : null,
            'email' => fake()->boolean(80) ? fake()->safeEmail() : null,
            'phone' => fake()->boolean(70) ? fake()->phoneNumber() : null,
        ];
    }
}
