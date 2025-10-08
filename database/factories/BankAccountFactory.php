<?php

namespace Database\Factories;

use App\Domain\BankAccount\Enums\AccountType;
use App\Domain\BankAccount\Enums\Currency;
use App\Domain\BankAccount\Models\BankAccount;
use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\BankAccount\Models\BankAccount>
 */
class BankAccountFactory extends Factory
{
    protected $model = BankAccount::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $banks = [
            'Bank of America',
            'JPMorgan Chase',
            'Wells Fargo',
            'Citibank',
            'HSBC',
            'Barclays',
            'Deutsche Bank',
            'BNP Paribas',
            'Santander',
            'ING Group',
        ];

        $currency = $this->faker->randomElement(Currency::cases());
        $accountNumber = $this->faker->numerify('############');
        $iban = $this->generateIban();
        $swift = $this->generateSwift();

        return [
            'bank_name' => $this->faker->randomElement($banks),
            'account_number' => $accountNumber,
            'iban' => $iban,
            'swift' => $swift,
            'currency' => $currency,
            'account_type' => $this->faker->randomElement(AccountType::cases()),
            'balance' => $this->faker->randomFloat(4, 0, 1000000),
            'turnover' => 0,
            'incoming_total' => 0,
            'outgoing_total' => 0,
            'metadata' => [
                'branch_code' => $this->faker->numerify('###'),
                'branch_name' => $this->faker->city.' Branch',
                'account_holder_name' => $this->faker->name,
                'opened_date' => $this->faker->dateTimeBetween('-5 years', '-1 month')->format('Y-m-d'),
            ],
            'is_active' => true,
        ];
    }

    /**
     * Configure the factory to attach to an Individual.
     */
    public function forIndividual(Individual $individual): static
    {
        return $this->state(fn (array $attributes) => [
            'accountable_type' => Individual::class,
            'accountable_id' => $individual->id,
        ]);
    }

    /**
     * Configure the factory to attach to a Corporate.
     */
    public function forCorporate(Corporate $corporate): static
    {
        return $this->state(fn (array $attributes) => [
            'accountable_type' => Corporate::class,
            'accountable_id' => $corporate->id,
        ]);
    }

    /**
     * Indicate that the account is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the account has a specific currency.
     */
    public function currency(Currency $currency): static
    {
        return $this->state(fn (array $attributes) => [
            'currency' => $currency,
        ]);
    }

    /**
     * Indicate that the account has a specific balance.
     */
    public function withBalance(float $balance): static
    {
        return $this->state(fn (array $attributes) => [
            'balance' => $balance,
        ]);
    }

    /**
     * Generate a realistic IBAN.
     */
    private function generateIban(): string
    {
        $countryCode = $this->faker->randomElement(['GB', 'DE', 'FR', 'ES', 'IT', 'NL', 'CH']);
        $checkDigits = $this->faker->numerify('##');
        $bankCode = $this->faker->numerify('####');
        $accountNumber = $this->faker->numerify('##############');

        return $countryCode.$checkDigits.$bankCode.$accountNumber;
    }

    /**
     * Generate a realistic SWIFT/BIC code.
     */
    private function generateSwift(): string
    {
        $bankCode = strtoupper($this->faker->lexify('????'));
        $countryCode = $this->faker->randomElement(['US', 'GB', 'DE', 'FR', 'ES', 'IT', 'NL', 'CH']);
        $locationCode = strtoupper($this->faker->lexify('??'));
        $branchCode = $this->faker->optional(0.5, '')->numerify('###');

        return $bankCode.$countryCode.$locationCode.$branchCode;
    }
}
