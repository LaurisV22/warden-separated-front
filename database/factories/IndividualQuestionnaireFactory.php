<?php

namespace Database\Factories;

use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire;
use App\Domain\Shared\Enums\Gender;
use App\Domain\Shared\Enums\MaritalStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Individual\Models\Questionnaire>
 */
class IndividualQuestionnaireFactory extends Factory
{
    protected $model = Questionnaire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $accountPurpose = fake()->randomElement([
            'Application testing', 'Investment', 'Savings', 'Payments', 'Remittances', 'Trading'
        ]);

        $occupation = fake()->randomElement([
            'Employed', 'Self-employed', 'Student', 'Unemployed', 'Retired', 'Freelancer'
        ]);

        $sourceOfWealth = fake()->randomElement([
            'Sale of the company', 'Salary', 'Business income', 'Inheritance', 'Investments', 'Gifts'
        ]);

        $monthlyTurnover = fake()->numberBetween(1, 120) * 1000;

        return [
            'id' => fake()->uuid(),
            'individual_id' => Individual::factory(),
            'gender' => fake()->randomElement(Gender::cases()),
            'date_of_birth' => fake()->dateTimeBetween('-70 years', '-18 years')?->format('Y-m-d'),
            'marital_status' => fake()->optional()->randomElement(MaritalStatus::cases()),
            'nationality' => fake()->optional()->countryCode(),
            'country' => fake()->optional()->countryCode(),
            'state' => fake('en_US')->optional()->state(),
            'city' => fake()->optional()->city(),
            'address_line_1' => fake()->optional()->streetAddress(),
            'address_line_2' => fake()->optional()->streetAddress(),
            'postcode' => fake()->optional()->postcode(),
            'answers' => [
                'account_purpose' => [
                    'label' => 'Account purpose',
                    'value' => $accountPurpose,
                ],
                'occupation' => [
                    'label' => 'Occupation',
                    'value' => $occupation,
                ],
                'source_of_wealth' => [
                    'label' => 'Source of wealth',
                    'value' => $sourceOfWealth,
                ],
                'expected_monthly_turnover' => [
                    'label' => 'Expected monthly turnover',
                    'value' => $monthlyTurnover,
                ],
                'expected_annual_turnover' => [
                    'label' => 'Expected annual turnover',
                    'value' => $monthlyTurnover * 12,
                ],
            ],
            'submitted_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
