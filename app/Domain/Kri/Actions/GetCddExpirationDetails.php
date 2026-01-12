<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GetCddExpirationDetails
{
    public function executeExpiredFiles(Carbon $startDate, Carbon $endDate): Collection
    {
        // Use window function to get only the most recent snapshot for each entity
        $baseQuery = CddKriSnapshot::query()
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::EXPIRATION)
            ->forMetricName(CddMetricName::EXPIRED_FILES_PERCENTAGE)
            ->entitySpecific();

        // Use subquery with ROW_NUMBER to deduplicate by entity_id, keeping most recent
        $results = CddKriSnapshot::query()
            ->fromSub(function ($query) use ($baseQuery) {
                $query->fromSub($baseQuery, 'base')
                    ->selectRaw('*, ROW_NUMBER() OVER (PARTITION BY entity_id ORDER BY snapshot_date DESC) as rn');
            }, 'ranked')
            ->whereRaw('rn = 1')
            ->get();

        return $results->map(function ($snapshot) {
            return [
                'id' => $snapshot->entity_id,
                'name' => $snapshot->getMetricDataValue('name'),
                'email' => $snapshot->getMetricDataValue('email'),
                'customer_type' => $snapshot->getMetricDataValue('customer_type'),
                'risk_level' => $snapshot->risk_level?->value,
                'expiration_date' => $snapshot->getMetricDataValue('expiration_date'),
            ];
        });
    }

    public function executeExpirationProjections(Carbon $date, ?int $monthsAhead = null): Collection
    {
        // Calculate the same 5-week projection period as the chart
        $projectionStart = $date->copy()->addWeek()->startOfWeek();
        $projectionEnd = $date->copy()->addWeeks(5)->endOfWeek();

        // Use window function to get only the most recent snapshot for each entity
        $baseQuery = CddKriSnapshot::query()
            ->forDate($date)
            ->forMetricType(CddMetricType::EXPIRATION)
            ->forMetricName(CddMetricName::EXPIRATION_PROJECTION)
            ->entitySpecific()
            ->whereRaw("CAST(metric_data->>'projection_week' AS DATE) BETWEEN ? AND ?", [
                $projectionStart->toDateString(),
                $projectionEnd->toDateString(),
            ]);

        // Use subquery with ROW_NUMBER to deduplicate by entity_id, keeping most recent
        $results = CddKriSnapshot::query()
            ->fromSub(function ($query) use ($baseQuery) {
                $query->fromSub($baseQuery, 'base')
                    ->selectRaw('*, ROW_NUMBER() OVER (PARTITION BY entity_id ORDER BY snapshot_date DESC) as rn');
            }, 'ranked')
            ->whereRaw('rn = 1')
            ->get();

        return $results
            ->filter(function ($snapshot) use ($monthsAhead) {
                if ($monthsAhead === null) {
                    return true;
                }

                return $snapshot->getMetricDataValue('months_ahead') === $monthsAhead;
            })
            ->map(function ($snapshot) {
                return [
                    'id' => $snapshot->entity_id,
                    'name' => $snapshot->getMetricDataValue('name'),
                    'email' => $snapshot->getMetricDataValue('email'),
                    'customer_type' => $snapshot->getMetricDataValue('customer_type'),
                    'risk_level' => $snapshot->risk_level?->value,
                    'expiration_date' => $snapshot->getMetricDataValue('expiration_date'),
                    'projection_month' => $snapshot->getMetricDataValue('projection_month'),
                    'months_ahead' => $snapshot->getMetricDataValue('months_ahead'),
                ];
            });
    }
}
