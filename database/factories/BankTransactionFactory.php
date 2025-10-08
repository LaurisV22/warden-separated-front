<?php

namespace Database\Factories;

use App\Domain\BankAccount\Models\BankAccount;
use App\Domain\BankAccount\Models\BankTransaction;
use App\Domain\Shared\Enums\TransactionStatus;
use App\Domain\Shared\Enums\TransactionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\BankAccount\Models\BankTransaction>
 */
class BankTransactionFactory extends Factory
{
    protected $model = BankTransaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(TransactionType::cases());
        $amount = $this->faker->randomFloat(4, 10, 50000);
        $fee = $amount > 1000 ? $this->faker->randomFloat(4, 1, 50) : 0;

        $transactionData = $type === TransactionType::INCOMING
            ? $this->generateIncomingData()
            : $this->generateOutgoingData();

        return array_merge([
            'transaction_id' => strtoupper($this->faker->unique()->regexify('[A-Z0-9]{16}')),
            'amount' => $amount,
            'currency' => 'USD', // Will be overridden by bank account's currency
            'type' => $type,
            'reference_number' => $this->faker->optional()->regexify('[A-Z0-9]{12}'),
            'fee' => $fee,
            'description' => $this->faker->optional()->sentence(),
            'transaction_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'balance_after' => $this->faker->randomFloat(4, 0, 100000),
            'status' => $this->faker->randomElement([TransactionStatus::COMPLETED, TransactionStatus::COMPLETED, TransactionStatus::COMPLETED, TransactionStatus::PENDING, TransactionStatus::FAILED]),
            'metadata' => [
                'processing_time' => $this->faker->randomElement(['instant', '1-2 business days', '3-5 business days']),
                'channel' => $this->faker->randomElement(['online', 'branch', 'atm', 'wire', 'ach']),
                'notes' => $this->faker->optional()->sentence(),
            ],
        ], $transactionData);
    }

    /**
     * Configure the factory for a specific bank account.
     */
    public function forBankAccount(BankAccount $account): static
    {
        return $this->state(fn (array $attributes) => [
            'bank_account_id' => $account->id,
            'currency' => $account->currency,
        ]);
    }

    /**
     * Indicate that the transaction is incoming.
     */
    public function incoming(): static
    {
        return $this->state(function (array $attributes) {
            return array_merge([
                'type' => TransactionType::INCOMING,
            ], $this->generateIncomingData());
        });
    }

    /**
     * Indicate that the transaction is outgoing.
     */
    public function outgoing(): static
    {
        return $this->state(function (array $attributes) {
            return array_merge([
                'type' => TransactionType::OUTGOING,
            ], $this->generateOutgoingData());
        });
    }

    /**
     * Indicate that the transaction is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::PENDING,
        ]);
    }

    /**
     * Indicate that the transaction is completed.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::COMPLETED,
        ]);
    }

    /**
     * Indicate that the transaction is failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::FAILED,
        ]);
    }

    /**
     * Indicate that the transaction is reversed.
     */
    public function reversed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TransactionStatus::REVERSED,
        ]);
    }

    /**
     * Configure the transaction to have a specific amount.
     */
    public function withAmount(float $amount): static
    {
        return $this->state(fn (array $attributes) => [
            'amount' => $amount,
            'fee' => $amount > 1000 ? $this->faker->randomFloat(4, 1, 50) : 0,
        ]);
    }

    /**
     * Generate data for incoming transactions.
     */
    private function generateIncomingData(): array
    {
        $companies = ['Tech Corp', 'Global Industries', 'Alpha Solutions', 'Beta Systems', 'Gamma Enterprises'];

        return [
            'sender_name' => $this->faker->randomElement([$this->faker->name(), $this->faker->randomElement($companies)]),
            'sender_account' => $this->faker->numerify('############'),
            'sender_bank' => $this->faker->randomElement(['Bank of America', 'JPMorgan Chase', 'Wells Fargo', 'Citibank']),
            'recipient_name' => null,
            'recipient_account' => null,
            'recipient_bank' => null,
        ];
    }

    /**
     * Generate data for outgoing transactions.
     */
    private function generateOutgoingData(): array
    {
        $companies = ['Utility Company', 'Insurance Corp', 'Telecom Services', 'Retail Store', 'Service Provider'];

        return [
            'sender_name' => null,
            'sender_account' => null,
            'sender_bank' => null,
            'recipient_name' => $this->faker->randomElement([$this->faker->name(), $this->faker->randomElement($companies)]),
            'recipient_account' => $this->faker->numerify('############'),
            'recipient_bank' => $this->faker->randomElement(['HSBC', 'Barclays', 'Deutsche Bank', 'BNP Paribas']),
        ];
    }
}
