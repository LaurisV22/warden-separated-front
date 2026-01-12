<?php

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire as CorporateQuestionnaire;
use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire as IndividualQuestionnaire;
use App\Domain\Kri\Actions\CalculateCddExpirationMetrics;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use Carbon\Carbon;

uses(\Tests\TestCase::class);
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->action = app(CalculateCddExpirationMetrics::class);
    $this->date = Carbon::parse('2025-01-15');
    Carbon::setTestNow($this->date);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('calculates expired files percentage', function () {

    Individual::factory()
        ->count(3)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->expired()
            ->create()
        );

    Individual::factory()
        ->count(7)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->withExpirationDate($this->date->copy()->addDays(30))
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $expiredPercentageSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::EXPIRED_FILES_PERCENTAGE);

    expect($expiredPercentageSnapshot)->not->toBeNull()
        ->and($expiredPercentageSnapshot['metric_type'])->toBe(CddMetricType::EXPIRATION)
        ->and($expiredPercentageSnapshot['entity_type'])->toBe('aggregate')
        ->and($expiredPercentageSnapshot['metric_value'])->toBe(30.0);
});

it('calculates expired files count', function () {

    Individual::factory()
        ->count(5)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->expired()
            ->create()
        );

    Corporate::factory()
        ->count(3)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->expired()
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $expiredCountSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::EXPIRED_FILES_COUNT);

    expect($expiredCountSnapshot)->not->toBeNull()
        ->and($expiredCountSnapshot['metric_value'])->toBe(8.0);
});

it('calculates expiration projection for 12 months', function () {

    for ($i = 1; $i <= 12; $i++) {
        Individual::factory()
            ->withRiskLevel()
            ->create()
            ->each(fn ($individual) => IndividualQuestionnaire::factory()
                ->for($individual)
                ->withExpirationDate($this->date->copy()->addMonths($i))
                ->create()
            );
    }

    $snapshots = $this->action->execute($this->date);

    $projectionSnapshots = collect($snapshots)->where('metric_name', CddMetricName::EXPIRATION_PROJECTION);

    expect($projectionSnapshots)->toHaveCount(12);

    foreach ($projectionSnapshots as $snapshot) {
        expect($snapshot['metric_data'])->toHaveKey('expiring_month')
            ->and($snapshot['metric_value'])->toBeGreaterThanOrEqual(1.0);
    }
});

it('calculates high risk jurisdiction rate', function () {

    $highRiskCountries = ['AF', 'IR', 'KP', 'SY'];

    Individual::factory()
        ->count(2)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->state(['nationality' => fake()->randomElement($highRiskCountries)])
            ->create()
        );

    Individual::factory()
        ->count(8)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->state(['nationality' => 'US'])
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $highRiskSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::HIGH_RISK_JURISDICTION_RATE);

    expect($highRiskSnapshot)->not->toBeNull()
        ->and($highRiskSnapshot['metric_value'])->toBe(20.0);
});

it('includes expiring month in projection metric data', function () {

    Individual::factory()
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->withExpirationDate($this->date->copy()->addMonths(3))
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $projectionSnapshot = collect($snapshots)
        ->where('metric_name', CddMetricName::EXPIRATION_PROJECTION)
        ->first();

    expect($projectionSnapshot)->not->toBeNull()
        ->and($projectionSnapshot['metric_data'])->toHaveKey('expiring_month');
});

it('handles corporates in expiration calculations', function () {

    Corporate::factory()
        ->count(4)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->expired()
            ->create()
        );

    Corporate::factory()
        ->count(6)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->withExpirationDate($this->date->copy()->addDays(60))
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $expiredPercentageSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::EXPIRED_FILES_PERCENTAGE);

    expect($expiredPercentageSnapshot)->not->toBeNull()
        ->and($expiredPercentageSnapshot['metric_value'])->toBe(40.0);
});

it('returns empty array when no data exists', function () {
    $snapshots = $this->action->execute($this->date);

    expect($snapshots)->toBeArray()
        ->and($snapshots)->toBeEmpty();
});
