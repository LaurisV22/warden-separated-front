<?php

namespace App\Domain\Kri\QueryBuilders;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class CddKriSnapshotQueryBuilder extends Builder
{
    public function forDate(Carbon $date): self
    {
        return $this->whereDate('snapshot_date', $date);
    }

    public function forDateRange(Carbon $start, Carbon $end): self
    {
        return $this->whereBetween('snapshot_date', [$start, $end]);
    }

    public function forMetricType(CddMetricType $type): self
    {
        return $this->where('metric_type', $type->value);
    }

    public function forMetricName(CddMetricName $name): self
    {
        return $this->where('metric_name', $name->value);
    }

    public function forEntityType(string $type): self
    {
        return $this->where('entity_type', $type);
    }

    public function forRiskLevel(RiskLevel $level): self
    {
        return $this->where('risk_level', $level->value);
    }

    public function withEntity(): self
    {
        return $this->with('entity');
    }

    public function aggregateMetrics(): self
    {
        return $this->whereNull('entity_id');
    }

    public function entitySpecific(): self
    {
        return $this->whereNotNull('entity_id');
    }

    public function orderByDate(string $direction = 'desc'): self
    {
        return $this->orderBy('snapshot_date', $direction);
    }

    public function orderByValue(string $direction = 'desc'): self
    {
        return $this->orderBy('metric_value', $direction);
    }

    public function latestSnapshot(): self
    {
        return $this->orderByDate('desc');
    }

    public function oldestSnapshot(): self
    {
        return $this->orderByDate('asc');
    }

    public function forEntity(string $entityType, string $entityId): self
    {
        return $this->where('entity_type', $entityType)
            ->where('entity_id', $entityId);
    }
}
