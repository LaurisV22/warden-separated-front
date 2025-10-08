<?php

namespace Database\Factories;

use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Session;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Individual\Models\Session>
 */
class IndividualSessionFactory extends Factory
{
    protected $model = Session::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->uuid(),
            'individual_id' => Individual::factory(),
            'ip_address' => fake()->ipv4(),
            'location' => sprintf(
                '%s, %s',
                fake()->city(),
                fake()->countryCode()
            ),
            'user_agent' => fake()->userAgent(),
            'date' => Carbon::instance(fake()->dateTimeBetween('-1 year', 'now')),
        ];
    }
}
