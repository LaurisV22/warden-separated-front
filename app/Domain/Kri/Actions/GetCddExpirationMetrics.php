<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetCddExpirationMetrics
{
    public function execute(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(7);
        $endDate = $endDate ?? now();

        return [
            'expiredFilesProjection' => $this->getExpirationProjection($endDate),
            'expiredFilesPercentage' => $this->getExpiredFilesPercentage($startDate, $endDate),
        ];
    }

    public function getExpirationProjection(?Carbon $date = null, ?int $weeksAhead = null): array
    {
        $date = $date ?? now();
        $weeksAhead = $weeksAhead ?? 5;

        // Calculate the projection date range (next 30 days)
        $projectionStart = $date->copy()->addWeek()->startOfWeek();
        $projectionEnd = $date->copy()->addWeeks($weeksAhead)->endOfWeek();

        // Query snapshots where projection_week falls within the next 30 days
        $snapshots = CddKriSnapshot::query()
            ->selectRaw("
                snapshot_date,
                metric_data,
                (metric_data->>'projection_week')::date as projection_week_date,
                (metric_data->>'weeks_ahead')::int as weeks_ahead_int
            ")
            ->forMetricType(CddMetricType::EXPIRATION)
            ->forMetricName(CddMetricName::EXPIRATION_PROJECTION)
            ->aggregateMetrics()
            ->whereRaw("(metric_data->>'projection_week')::date >= ?", [$projectionStart->toDateString()])
            ->whereRaw("(metric_data->>'projection_week')::date <= ?", [$projectionEnd->toDateString()])
            ->orderByRaw("(metric_data->>'projection_week')::date ASC")
            ->limit($weeksAhead)
            ->get();

        return $snapshots->map(function ($snapshot) {
            $projectionWeek = $snapshot->getMetricDataValue('projection_week', null);

            if (empty($projectionWeek)) {
                return null;
            }

            $weekStart = Carbon::parse($projectionWeek);

            return [
                'label' => 'Week of '.$weekStart->format('M d'),
                'private' => (int) $snapshot->getMetricDataValue('individual_count', 0),
                'company' => (int) $snapshot->getMetricDataValue('corporate_count', 0),
            ];
        })->filter()->values()->toArray();
    }

    public function getExpiredFilesPercentage(Carbon $startDate, Carbon $endDate): array
    {
        // Count unique expired customers per week
        $expiredByWeek = CddKriSnapshot::query()
            ->selectRaw("DATE_TRUNC('week', snapshot_date) as week, COUNT(DISTINCT entity_id) as customers")
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::EXPIRATION)
            ->forMetricName(CddMetricName::EXPIRED_FILES_PERCENTAGE)
            ->whereNotNull('entity_id')
            ->groupBy(DB::raw("DATE_TRUNC('week', snapshot_date)"))
            ->orderBy('week', 'asc')
            ->get();

        return $expiredByWeek->map(function ($week) {
            $weekStart = Carbon::parse($week->week);

            return [
                'label' => 'Week of '.$weekStart->format('M d'),
                'date' => $weekStart->format('Y-m-d'),
                'customers' => (int) $week->customers,
            ];
        })->values()->toArray();
    }

    public function getExpiredFilesCount(?Carbon $date = null): int
    {
        $date = $date ?? now();

        $snapshot = CddKriSnapshot::query()
            ->forDate($date)
            ->forMetricType(CddMetricType::EXPIRATION)
            ->forMetricName(CddMetricName::EXPIRED_FILES_COUNT)
            ->aggregateMetrics()
            ->first();

        return $snapshot ? (int) $snapshot->metric_value : 0;
    }

    public function getHighRiskJurisdictionRate(?Carbon $date = null): float
    {
        $date = $date ?? now();

        $snapshot = CddKriSnapshot::query()
            ->forDate($date)
            ->forMetricType(CddMetricType::EXPIRATION)
            ->forMetricName(CddMetricName::HIGH_RISK_JURISDICTION_RATE)
            ->aggregateMetrics()
            ->first();

        return $snapshot ? (float) $snapshot->metric_value : 0;
    }
}
