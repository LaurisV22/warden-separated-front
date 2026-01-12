<?php

namespace Database\Factories;

use App\Domain\Individual\Models\Individual;
use App\Domain\Shared\Enums\RiskLevel;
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

    public function withRiskLevel(?RiskLevel $riskLevel = null): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => $riskLevel ?? fake()->randomElement(RiskLevel::cases()),
        ]);
    }

    public function lowRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => RiskLevel::low,
        ]);
    }

    public function mediumRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => RiskLevel::medium,
        ]);
    }

    public function highRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => RiskLevel::high,
        ]);
    }

    public function veryHighRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => RiskLevel::very_high,
        ]);
    }

    public function criticalRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => RiskLevel::critical,
        ]);
    }

    public function prohibitedRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'risk_level' => RiskLevel::prohibited,
        ]);
    }
}
