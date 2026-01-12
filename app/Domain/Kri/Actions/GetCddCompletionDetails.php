<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GetCddCompletionDetails
{
    public function execute(Carbon $date, ?string $day = null, ?RiskLevel $riskLevel = null): Collection
    {
        $weekStart = $date->copy()->startOfWeek();
        $weekEnd = $date->copy()->endOfWeek();

        // Use window function to get only the most recent snapshot for each entity
        $baseQuery = CddKriSnapshot::query()
            ->forDateRange($weekStart, $weekEnd)
            ->forMetricType(CddMetricType::COMPLETION)
            ->forMetricName(CddMetricName::COMPLETION_BY_RISK_LEVEL)
            ->entitySpecific();

        if ($riskLevel) {
            $baseQuery->forRiskLevel($riskLevel);
        }

        // Use subquery with ROW_NUMBER to deduplicate by entity_id, keeping most recent
        $results = CddKriSnapshot::query()
            ->fromSub(function ($query) use ($baseQuery) {
                $query->fromSub($baseQuery, 'base')
                    ->selectRaw('*, ROW_NUMBER() OVER (PARTITION BY entity_id ORDER BY snapshot_date DESC) as rn');
            }, 'ranked')
            ->whereRaw('rn = 1')
            ->get();

        return $results
            ->filter(function ($snapshot) use ($day) {
                if ($day === null) {
                    return true;
                }

                return $snapshot->getMetricDataValue('day') === $day;
            })
            ->map(function ($snapshot) {
                return [
                    'id' => $snapshot->entity_id,
                    'name' => $snapshot->getMetricDataValue('name'),
                    'email' => $snapshot->getMetricDataValue('email'),
                    'customer_type' => $snapshot->getMetricDataValue('customer_type'),
                    'risk_level' => $snapshot->risk_level?->value,
                    'day' => $snapshot->getMetricDataValue('day'),
                    'completed_at' => $snapshot->getMetricDataValue('completed_at'),
                ];
            });
    }
}
