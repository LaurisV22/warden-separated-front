<?php

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire as CorporateQuestionnaire;
use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire as IndividualQuestionnaire;
use App\Domain\Kri\Actions\CalculateCddClassificationMetrics;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use Carbon\Carbon;

uses(\Tests\TestCase::class);
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->action = app(CalculateCddClassificationMetrics::class);
    $this->date = Carbon::parse('2025-01-15');
    Carbon::setTestNow($this->date);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('calculates classification by type for individuals', function () {

    Individual::factory()
        ->count(5)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $classificationSnapshots = collect($snapshots)->where('metric_name', CddMetricName::CLASSIFICATION_BY_TYPE);

    expect($classificationSnapshots)->not->toBeEmpty();

    $idVerificationSnapshot = $classificationSnapshots
        ->where('metric_data.classification_type', 'id_verification')
        ->where('entity_type', 'aggregate')
        ->first();

    expect($idVerificationSnapshot)->not->toBeNull()
        ->and($idVerificationSnapshot['metric_type'])->toBe(CddMetricType::CLASSIFICATION)
        ->and($idVerificationSnapshot['entity_type'])->toBe('aggregate')
        ->and($idVerificationSnapshot['snapshot_date'])->toBe($this->date->format('Y-m-d'))
        ->and($idVerificationSnapshot['metric_data'])->toHaveKey('classification_type')
        ->and($idVerificationSnapshot['metric_data'])->toHaveKey('customer_type');
});

it('calculates classification by type for corporates', function () {

    Corporate::factory()
        ->count(3)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $classificationSnapshots = collect($snapshots)->where('metric_name', CddMetricName::CLASSIFICATION_BY_TYPE);

    $corporateSnapshot = $classificationSnapshots
        ->where('metric_data.customer_type', 'company')
        ->where('entity_type', 'aggregate')
        ->first();

    expect($corporateSnapshot)->not->toBeNull()
        ->and($corporateSnapshot['metric_data']['customer_type'])->toBe('company');
});

it('calculates classification total', function () {

    Individual::factory()
        ->count(3)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->create()
        );

    Corporate::factory()
        ->count(2)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $totalSnapshot = collect($snapshots)->firstWhere('metric_name', CddMetricName::CLASSIFICATION_TOTAL);

    expect($totalSnapshot)->not->toBeNull()
        ->and($totalSnapshot['metric_value'])->toBeGreaterThan(0)
        ->and($totalSnapshot['entity_type'])->toBe('aggregate')
        ->and($totalSnapshot['entity_id'])->toBeNull();
});

it('includes classification type in metric data', function () {

    Individual::factory()
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->create()
        );

    $snapshots = $this->action->execute($this->date);

    $addressSnapshot = collect($snapshots)
        ->where('metric_name', CddMetricName::CLASSIFICATION_BY_TYPE)
        ->where('metric_data.classification_type', 'address')
        ->first();

    expect($addressSnapshot)->not->toBeNull()
        ->and($addressSnapshot['metric_data'])->toHaveKey('classification_type')
        ->and($addressSnapshot['metric_data']['classification_type'])->toBe('address');
});

it('creates entity-specific snapshots', function () {

    $individual = Individual::factory()
        ->withRiskLevel()
        ->create();

    IndividualQuestionnaire::factory()
        ->for($individual)
        ->create();

    $snapshots = $this->action->execute($this->date);

    $entitySnapshots = collect($snapshots)
        ->where('entity_type', 'individual')
        ->where('entity_id', '!=', null);

    expect($entitySnapshots)->not->toBeEmpty()
        ->and($entitySnapshots->first()['entity_id'])->toBe($individual->id);
});

it('returns empty array when no data exists', function () {
    $snapshots = $this->action->execute($this->date);

    expect($snapshots)->toBeArray()
        ->and($snapshots)->toBeEmpty();
});
