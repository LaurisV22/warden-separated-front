<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class GetCustomerKriDetails
{
    public function execute(
        ?Carbon $date = null,
        ?string $entityType = null,
        ?RiskLevel $riskLevel = null,
        ?CddMetricType $metricType = null,
        ?string $sortColumn = 'snapshot_date',
        string $sortDirection = 'desc',
        int $perPage = 15
    ): LengthAwarePaginator {
        $date = $date ?? now();

        $query = CddKriSnapshot::query()
            ->forDate($date)
            ->entitySpecific()
            ->withEntity();

        if ($entityType) {
            $query->forEntityType($entityType);
        }

        if ($riskLevel) {
            $query->forRiskLevel($riskLevel);
        }

        if ($metricType) {
            $query->forMetricType($metricType);
        }

        $query->orderBy($sortColumn, $sortDirection);

        return $query->paginate($perPage);
    }

    public function getCustomersByCompletion(
        ?Carbon $date = null,
        ?RiskLevel $riskLevel = null,
        bool $completedOnly = false,
        int $perPage = 15
    ): Collection {
        $date = $date ?? now();

        $query = CddKriSnapshot::query()
            ->forDate($date)
            ->entitySpecific()
            ->forMetricType(CddMetricType::COMPLETION)
            ->withEntity()
            ->orderByValue('desc');

        if ($riskLevel) {
            $query->forRiskLevel($riskLevel);
        }

        if ($completedOnly) {
            $query->where('metric_value', '>', 0);
        }

        return $query->get();
    }

    public function getCustomersByExpiration(
        ?Carbon $date = null,
        bool $expiredOnly = false,
        int $perPage = 15
    ): Collection {
        $date = $date ?? now();

        $query = CddKriSnapshot::query()
            ->forDate($date)
            ->entitySpecific()
            ->forMetricType(CddMetricType::EXPIRATION)
            ->withEntity()
            ->orderByDate('desc');

        if ($expiredOnly) {
            $query->where('metric_value', '>', 0);
        }

        return $query->get();
    }

    public function getCustomerSnapshot(string $entityType, string $entityId, Carbon $date): Collection
    {
        return CddKriSnapshot::query()
            ->forEntity($entityType, $entityId)
            ->forDate($date)
            ->withEntity()
            ->get();
    }
}
