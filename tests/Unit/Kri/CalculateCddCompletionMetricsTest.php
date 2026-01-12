<?php

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire as CorporateQuestionnaire;
use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire as IndividualQuestionnaire;
use App\Domain\Kri\Actions\CalculateCddCompletionMetrics;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;

uses(\Tests\TestCase::class);
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->action = app(CalculateCddCompletionMetrics::class);
    $this->date = Carbon::parse('2025-01-15');
    Carbon::setTestNow($this->date);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('calculates completed files percentage', function () {

    Individual::factory()
        ->count(5)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->submitted()
            ->create()
        );

    Individual::factory()
        ->count(3)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->notSubmitted()
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $completedPercentageSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::COMPLETED_FILES_PERCENTAGE);

    expect($completedPercentageSnapshot)->not->toBeNull()
        ->and($completedPercentageSnapshot['metric_type'])->toBe(CddMetricType::COMPLETION)
        ->and($completedPercentageSnapshot['entity_type'])->toBe('aggregate')
        ->and($completedPercentageSnapshot['entity_id'])->toBeNull()
        ->and($completedPercentageSnapshot['snapshot_date'])->toBe($this->date->format('Y-m-d'))
        ->and($completedPercentageSnapshot['metric_value'])->toBe(62.5);
});

it('calculates completion by risk level', function () {

    Individual::factory()
        ->count(2)
        ->lowRisk()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->submitted()
            ->create()
        );

    Individual::factory()
        ->count(3)
        ->highRisk()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->notSubmitted()
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $riskLevelSnapshots = collect($snapshots)->where('metric_name', CddMetricName::COMPLETION_BY_RISK_LEVEL);

    $lowRiskSnapshot = $riskLevelSnapshots->where('risk_level', RiskLevel::low)->first();
    $highRiskSnapshot = $riskLevelSnapshots->where('risk_level', RiskLevel::high)->first();

    expect($lowRiskSnapshot)->not->toBeNull()
        ->and($lowRiskSnapshot['metric_value'])->toBe(100.0)
        ->and($highRiskSnapshot)->not->toBeNull()
        ->and($highRiskSnapshot['metric_value'])->toBe(0.0);
});

it('calculates completion rate', function () {

    Individual::factory()
        ->count(7)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->submitted()
            ->create()
        );

    Corporate::factory()
        ->count(2)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->submitted()
            ->create()
        );

    Individual::factory()
        ->count(1)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->notSubmitted()
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $completionRateSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::COMPLETION_RATE);

    expect($completionRateSnapshot)->not->toBeNull()
        ->and($completionRateSnapshot['metric_value'])->toBe(90.0);
});

it('includes day of week in metric data', function () {

    $completedDate = $this->date->copy()->subDays(3);

    Individual::factory()
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->state(['submitted_at' => $completedDate])
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $entitySnapshot = collect($snapshots)
        ->where('metric_name', CddMetricName::COMPLETION_BY_RISK_LEVEL)
        ->where('entity_id', '!=', null)
        ->first();

    expect($entitySnapshot)->not->toBeNull()
        ->and($entitySnapshot['metric_data'])->toHaveKey('day_of_week')
        ->and($entitySnapshot['metric_data']['day_of_week'])->toBe($completedDate->format('l'));
});

it('returns empty array when no data exists', function () {
    $snapshots = $this->action->execute($this->date);

    expect($snapshots)->toBeArray()
        ->and($snapshots)->toBeEmpty();
});
