<?php

namespace App\Domain\Kri\Models;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\QueryBuilders\CddKriSnapshotQueryBuilder;
use App\Domain\Shared\Enums\RiskLevel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Multitenancy\Models\Concerns\UsesTenantConnection;

class CddKriSnapshot extends Model
{
    use HasUuids, UsesTenantConnection;

    protected $fillable = [
        'snapshot_date',
        'entity_type',
        'entity_id',
        'risk_level',
        'metric_type',
        'metric_name',
        'metric_value',
        'metric_data',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'snapshot_date' => 'date',
            'metric_data' => 'array',
            'metric_value' => 'decimal:4',
            'calculated_at' => 'datetime',
            'metric_type' => CddMetricType::class,
            'metric_name' => CddMetricName::class,
            'risk_level' => RiskLevel::class,
        ];
    }

    public function entity(): MorphTo
    {
        return $this->morphTo();
    }

    public function newEloquentBuilder($query): CddKriSnapshotQueryBuilder
    {
        return new CddKriSnapshotQueryBuilder($query);
    }

    public function isForIndividual(): bool
    {
        return $this->entity_type === 'individual';
    }

    public function isForCorporate(): bool
    {
        return $this->entity_type === 'corporate';
    }

    public function isAggregate(): bool
    {
        return $this->entity_id === null;
    }

    public function getMetricDataValue(string $key, mixed $default = null): mixed
    {
        return data_get($this->metric_data, $key, $default);
    }
}
