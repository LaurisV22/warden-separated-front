<?php

namespace Database\Factories;

use App\Domain\Corporate\Models\Corporate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Corporate\Models\Corporate>
 */
class CorporateFactory extends Factory
{
    protected $model = Corporate::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companyName = fake()->company();

        return [
            'id' => fake()->uuid(),
            'customer_id' => fake()->uuid(),
            'name' => $companyName,
            'legal_name' => fake()->boolean(70) ? $companyName.' '.fake()->companySuffix() : null,
            'registration_number' => strtoupper(fake()->bothify('??#####')),
            'tax_id' => fake()->boolean(80) ? fake()->numerify('##-#######') : null,
            'email' => fake()->boolean(90) ? fake()->companyEmail() : null,
            'phone' => fake()->boolean(80) ? fake()->phoneNumber() : null,
            'website' => fake()->boolean(60) ? fake()->domainName() : null,
            'industry' => fake()->boolean(70) ? fake()->randomElement(['Technology', 'Finance', 'Healthcare', 'Retail', 'Manufacturing', 'Services']) : null,
            'country_of_incorporation' => fake()->boolean(90) ? fake()->countryCode() : null,
        ];
    }
}
