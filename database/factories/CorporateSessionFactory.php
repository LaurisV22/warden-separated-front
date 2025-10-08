<?php

namespace Database\Factories;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Session;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Corporate\Models\Session>
 */
class CorporateSessionFactory extends Factory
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
            'corporate_id' => Corporate::factory(),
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
