<?php

namespace Database\Factories;

use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\History;
use App\Domain\Shared\Enums\RiskLevel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Domain\Individual\Models\History>
 */
class IndividualHistoryFactory extends Factory
{
    protected $model = History::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $levels = RiskLevel::cases();
        $from = fake()->randomElement($levels);
        $to = fake()->randomElement(array_values(array_filter($levels, fn ($level) => $level !== $from)));

        return [
            'id' => fake()->uuid(),
            'individual_id' => Individual::factory(),
            'description' => sprintf('Risk changed from %s to %s', $from->value, $to->value),
            'risk_level_from' => $from,
            'risk_level_to' => $to,
            'date' => Carbon::instance(fake()->dateTimeBetween('-1 year', 'now')),
        ];
    }
}
