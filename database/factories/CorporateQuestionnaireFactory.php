<?php

namespace Database\Factories;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Corporate\Models\Questionnaire>
 */
class CorporateQuestionnaireFactory extends Factory
{
    protected $model = Questionnaire::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $businessType = fake()->randomElement([
            'Technology', 'Financial Services', 'Manufacturing', 'Retail', 'Healthcare',
            'Consulting', 'E-commerce', 'Real Estate', 'Education', 'Hospitality',
        ]);

        $businessPurpose = fake()->randomElement([
            'International trade', 'Investment management', 'Service provision',
            'Product sales', 'Software development', 'Consulting services',
        ]);

        $monthlyTurnover = fake()->numberBetween(10, 5000) * 10000;
        $numberOfEmployeesRange = fake()->randomElement(['1-10', '10-50', '50-250', '250-500', '500+']);

        $businessActivities = fake()->randomElements([
            'Guns/Armory and Defence',
            'Dating and Adult Entertainment',
            'Donations / Charities / Societies / Non-profit organizations',
            'Religious organisation',
            'Oil and Mining Industry',
            'Technology Services',
            'Financial Services',
        ], fake()->numberBetween(1, 4));

        $paymentTypes = fake()->randomElements([
            'ICO/IEO related',
            'Loan agreements',
            'Wire transfers',
            'Card payments',
        ], fake()->numberBetween(1, 3));

        $cryptoOrigins = fake()->randomElements([
            'Shareholder funds (initial capital) and equity instruments',
            'ICO/IEO related',
            'Crypto mining',
            'Investments from related parties',
        ], fake()->numberBetween(1, 3));

        $cryptoWithdrawals = fake()->randomElements([
            'IT services',
            'Loan agreements',
            'OTC trade settlement',
            'Operational expenses',
        ], fake()->numberBetween(1, 3));

        $lastYearTurnover = fake()->numberBetween(100000, 5000000);
        $expectedTurnover = $lastYearTurnover * fake()->randomFloat(2, 1.0, 1.3);

        // Generate UBO details first
        $numberOfUbos = fake()->numberBetween(1, 4);
        $uboDetails = [];
        $uboTreeChildren = [];

        for ($i = 0; $i < $numberOfUbos; $i++) {
            $name = fake()->name();
            $ownershipPercentage = fake()->numberBetween(25, 100);

            $uboDetails[] = [
                'name' => $name,
                'ownership_percentage' => $ownershipPercentage,
                'nationality' => fake()->country(),
                'date_of_birth' => fake()->dateTimeBetween('-70 years', '-21 years')?->format('Y-m-d'),
                'address' => fake()->streetAddress().', '.fake()->city().', '.fake()->postcode().', '.fake()->country(),
                'pep_status' => fake()->boolean(10),
            ];

            $uboTreeChildren[] = [
                'name' => $name,
                'type' => 'individual',
                'ownership_percentage' => $ownershipPercentage,
                'children' => [],
            ];
        }

        // Generate UBO tree structure using the same persons (root name from corporate)
        $uboTree = [
            'type' => 'company',
            'ownership_percentage' => 100,
            'children' => $uboTreeChildren,
        ];

        // Generate major shareholders details first
        $numberOfShareholders = fake()->numberBetween(1, 3);
        $majorShareholdersDetails = [];
        $majorShareholdersTreeChildren = [];

        for ($i = 0; $i < $numberOfShareholders; $i++) {
            $isCompany = fake()->boolean(40);
            $name = $isCompany ? fake()->company() : fake()->name();
            $ownershipPercentage = fake()->numberBetween(22, 78);

            if ($isCompany) {
                $majorShareholdersDetails[] = [
                    'name' => $name,
                    'ownership_percentage' => $ownershipPercentage,
                    'company_code' => fake()->numerify('########'),
                    'country_of_incorporation' => fake()->country(),
                    'country_of_business_operations' => fake()->country(),
                    'business_activities' => fake()->randomElements([
                        'IT services',
                        'Loan agreements',
                        'OTC trade settlement',
                        'Financial services',
                        'Consulting',
                    ], fake()->numberBetween(1, 3)),
                    'pep_status' => fake()->boolean(5),
                ];
            } else {
                $majorShareholdersDetails[] = [
                    'name' => $name,
                    'ownership_percentage' => $ownershipPercentage,
                    'date_of_birth' => fake()->dateTimeBetween('-70 years', '-21 years')?->format('Y-m-d'),
                    'nationality' => fake()->country(),
                    'address' => fake()->streetAddress().', '.fake()->city().', '.fake()->postcode().', '.fake()->country(),
                    'pep_status' => fake()->boolean(10),
                ];
            }

            $majorShareholdersTreeChildren[] = [
                'name' => $name,
                'type' => $isCompany ? 'company' : 'individual',
                'ownership_percentage' => $ownershipPercentage,
                'children' => [],
            ];
        }

        // Generate major shareholders tree structure using the same entities (root name from corporate)
        $majorShareholdersTree = [
            'type' => 'company',
            'ownership_percentage' => 100,
            'children' => $majorShareholdersTreeChildren,
        ];

        return [
            'id' => fake()->uuid(),
            'corporate_id' => Corporate::factory(),

            // General Info
            'legal_entity_code' => fake()->numerify('########'),
            'brand_name' => fake()->optional()->company(),
            'legal_form' => fake()->randomElement(['Limited company', 'LLC', 'Corporation', 'Partnership']),
            'date_of_incorporation' => fake()->dateTimeBetween('-30 years', '-1 year')?->format('Y-m-d'),
            'vat_code' => fake()->regexify('[A-Z]{2}[0-9]{8}'),
            'number_of_employees' => $numberOfEmployeesRange,

            // Legal address
            'legal_country' => fake()->countryCode(),
            'legal_state' => fake('en_US')->state(),
            'legal_city' => fake()->city(),
            'legal_address_line_1' => fake()->streetAddress(),
            'legal_address_line_2' => fake()->optional()->secondaryAddress(),
            'legal_postcode' => fake()->postcode(),

            // Factual business address
            'factual_country' => fake()->countryCode(),
            'factual_state' => fake('en_US')->state(),
            'factual_city' => fake()->city(),
            'factual_address_line_1' => fake()->streetAddress(),
            'factual_address_line_2' => fake()->optional()->secondaryAddress(),
            'factual_postcode' => fake()->postcode(),

            'website' => fake()->optional()->url(),
            'main_contact_phone' => fake()->phoneNumber(),
            'main_contact_email' => fake()->companyEmail(),

            // Business Details
            'reason_for_account_opening' => fake()->optional()->sentence(12),
            'detailed_business_description' => fake()->optional()->paragraph(5),
            'business_activities' => $businessActivities,
            'license_for_activity' => fake()->boolean(),
            'license_proof_url' => fake()->optional()->url(),
            'main_source_of_funds' => fake()->randomElement(['Sale of the company', 'Investment income', 'Business operations', 'Shareholder funding']),
            'incoming_outgoing_transactions' => fake()->sentence(10),
            'payment_types' => $paymentTypes,
            'avg_monthly_incoming_transactions' => fake()->randomElement(['10-50', '50-100', '100-1000', '1000+']),
            'avg_monthly_outgoing_transactions' => fake()->randomElement(['10-50', '50-100', '100-1000', '1000+']),
            'avg_expected_transaction_value' => fake()->randomElement(['1,000-5,000', '5,000-10,000', '10,000-50,000', '50,000+']),
            'last_year_turnover' => $lastYearTurnover,
            'expected_turnover' => $expectedTurnover,
            'origin_of_deposited_crypto_assets' => $cryptoOrigins,
            'main_reasons_for_crypto_withdrawals' => $cryptoWithdrawals,

            'representatives' => [
                [
                    'name' => fake()->name(),
                    'acting_as' => fake()->randomElement(['Acting on a Power of Attorney', 'Director', 'Authorized Signatory', 'Legal Representative']),
                    'nationality' => fake()->country(),
                    'date_of_birth' => fake()->dateTimeBetween('-70 years', '-21 years')?->format('Y-m-d'),
                    'address' => fake()->streetAddress().', '.fake()->city().', '.fake()->postcode().', '.fake()->country(),
                    'phone' => fake()->phoneNumber(),
                    'email' => fake()->safeEmail(),
                ],
            ],
            'major_shareholders_tree' => $majorShareholdersTree,
            'major_shareholders_details' => $majorShareholdersDetails,
            'ubo_tree' => $uboTree,
            'ubo_details' => $uboDetails,
            'answers' => [
                'business_purpose' => [
                    'label' => 'Business purpose',
                    'value' => $businessPurpose,
                ],
                'expected_monthly_turnover' => [
                    'label' => 'Expected monthly turnover',
                    'value' => $monthlyTurnover,
                ],
                'expected_annual_turnover' => [
                    'label' => 'Expected annual turnover',
                    'value' => $monthlyTurnover * 12,
                ],
                'primary_markets' => [
                    'label' => 'Primary markets',
                    'value' => fake()->randomElements(['EU', 'USA', 'UK', 'Asia', 'Middle East'], 3),
                ],
            ],
            'submitted_at' => fake()->optional()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function withExpirationDate(?\DateTimeInterface $expirationDate = null): static
    {
        return $this->state(fn (array $attributes) => [
            'expiration_date' => $expirationDate?->format('Y-m-d') ?? fake()->dateTimeBetween('-1 year', '+2 years')?->format('Y-m-d'),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expiration_date' => fake()->dateTimeBetween('-1 year', '-1 day')?->format('Y-m-d'),
        ]);
    }

    public function expiringSoon(): static
    {
        return $this->state(fn (array $attributes) => [
            'expiration_date' => fake()->dateTimeBetween('now', '+90 days')?->format('Y-m-d'),
        ]);
    }

    public function submitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'submitted_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function notSubmitted(): static
    {
        return $this->state(fn (array $attributes) => [
            'submitted_at' => null,
        ]);
    }

    public function highRiskCountry(): static
    {
        $highRiskCountries = ['AF', 'IR', 'KP', 'SY'];

        return $this->state(fn (array $attributes) => [
            'legal_country' => fake()->randomElement($highRiskCountries),
            'factual_country' => fake()->randomElement($highRiskCountries),
        ]);
    }
}
