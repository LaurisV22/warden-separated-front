<?php

use App\Domain\Kri\Actions\StoreKriSnapshots;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;

uses(\Tests\TestCase::class);
uses(\Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->action = app(StoreKriSnapshots::class);
    $this->date = Carbon::parse('2025-01-15');
    Carbon::setTestNow($this->date);
});

afterEach(function () {
    Carbon::setTestNow();
});

it('stores snapshots to database', function () {

    $snapshots = [
        [
            'snapshot_date' => $this->date->format('Y-m-d'),
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::COMPLETION,
            'metric_name' => CddMetricName::COMPLETED_FILES_PERCENTAGE,
            'metric_value' => 75.5,
            'metric_data' => ['test' => 'data'],
            'calculated_at' => now(),
        ],
    ];

    $count = $this->action->execute($snapshots);

    expect($count)->toBe(1)
        ->and(CddKriSnapshot::count())->toBe(1);

    $stored = CddKriSnapshot::first();

    expect($stored->snapshot_date->format('Y-m-d'))->toBe($this->date->format('Y-m-d'))
        ->and($stored->entity_type)->toBe('aggregate')
        ->and($stored->metric_type)->toBe(CddMetricType::COMPLETION)
        ->and($stored->metric_name)->toBe(CddMetricName::COMPLETED_FILES_PERCENTAGE)
        ->and($stored->metric_value)->toBe(75.5);
});

it('upserts existing snapshots based on unique constraint', function () {

    $snapshotData = [
        'snapshot_date' => $this->date->format('Y-m-d'),
        'entity_type' => 'aggregate',
        'entity_id' => null,
        'risk_level' => null,
        'metric_type' => CddMetricType::COMPLETION,
        'metric_name' => CddMetricName::COMPLETION_RATE,
        'metric_value' => 50.0,
        'metric_data' => [],
        'calculated_at' => now(),
    ];

    $this->action->execute([$snapshotData]);

    expect(CddKriSnapshot::count())->toBe(1)
        ->and(CddKriSnapshot::first()->metric_value)->toBe(50.0);

    $snapshotData['metric_value'] = 75.0;
    $this->action->execute([$snapshotData]);

    expect(CddKriSnapshot::count())->toBe(1)
        ->and(CddKriSnapshot::first()->metric_value)->toBe(75.0);
});

it('stores multiple snapshots at once', function () {

    $snapshots = [
        [
            'snapshot_date' => $this->date->format('Y-m-d'),
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::COMPLETION,
            'metric_name' => CddMetricName::COMPLETED_FILES_PERCENTAGE,
            'metric_value' => 75.5,
            'metric_data' => [],
            'calculated_at' => now(),
        ],
        [
            'snapshot_date' => $this->date->format('Y-m-d'),
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::EXPIRATION,
            'metric_name' => CddMetricName::EXPIRED_FILES_PERCENTAGE,
            'metric_value' => 15.0,
            'metric_data' => [],
            'calculated_at' => now(),
        ],
        [
            'snapshot_date' => $this->date->format('Y-m-d'),
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => RiskLevel::low,
            'metric_type' => CddMetricType::COMPLETION,
            'metric_name' => CddMetricName::COMPLETION_BY_RISK_LEVEL,
            'metric_value' => 85.0,
            'metric_data' => [],
            'calculated_at' => now(),
        ],
    ];

    $count = $this->action->execute($snapshots);

    expect($count)->toBe(3)
        ->and(CddKriSnapshot::count())->toBe(3);
});

it('handles entity-specific snapshots', function () {

    $entityId = fake()->uuid();

    $snapshots = [
        [
            'snapshot_date' => $this->date->format('Y-m-d'),
            'entity_type' => 'individual',
            'entity_id' => $entityId,
            'risk_level' => RiskLevel::medium,
            'metric_type' => CddMetricType::CLASSIFICATION,
            'metric_name' => CddMetricName::CLASSIFICATION_BY_TYPE,
            'metric_value' => 100.0,
            'metric_data' => ['classification_type' => 'id_verification'],
            'calculated_at' => now(),
        ],
    ];

    $this->action->execute($snapshots);

    $stored = CddKriSnapshot::first();

    expect($stored->entity_type)->toBe('individual')
        ->and($stored->entity_id)->toBe($entityId)
        ->and($stored->risk_level)->toBe(RiskLevel::medium);
});

it('returns zero when no snapshots provided', function () {
    $count = $this->action->execute([]);

    expect($count)->toBe(0)
        ->and(CddKriSnapshot::count())->toBe(0);
});

it('stores snapshots with json metric data', function () {

    $metricData = [
        'classification_type' => 'address',
        'customer_type' => 'private',
        'additional_info' => ['city' => 'Vilnius', 'country' => 'LT'],
    ];

    $snapshots = [
        [
            'snapshot_date' => $this->date->format('Y-m-d'),
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::CLASSIFICATION,
            'metric_name' => CddMetricName::CLASSIFICATION_TOTAL,
            'metric_value' => 42.0,
            'metric_data' => $metricData,
            'calculated_at' => now(),
        ],
    ];

    $this->action->execute($snapshots);

    $stored = CddKriSnapshot::first();

    expect($stored->metric_data)->toBe($metricData)
        ->and($stored->metric_data['classification_type'])->toBe('address')
        ->and($stored->metric_data['additional_info']['city'])->toBe('Vilnius');
});
