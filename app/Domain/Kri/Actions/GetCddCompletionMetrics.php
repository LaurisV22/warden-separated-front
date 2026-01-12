<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetCddCompletionMetrics
{
    public function execute(?Carbon $startDate = null, ?Carbon $endDate = null, ?RiskLevel $riskLevel = null, ?string $entityType = null): array
    {
        $startDate = $startDate ?? now()->subDays(7);
        $endDate = $endDate ?? now();

        return [
            'completedFilesPercentage' => $this->getCompletedFilesPercentage($startDate, $endDate),
            'completionLevel' => $this->getCompletionLevel($startDate, $endDate, $entityType),
            'completions' => $this->getCompletionsTableData($startDate, $endDate),
        ];
    }

    public function getCompletedFilesPercentage(Carbon $startDate, Carbon $endDate): array
    {
        // Count unique completed customers per week
        $completedByWeek = CddKriSnapshot::query()
            ->selectRaw("DATE_TRUNC('week', snapshot_date) as week, COUNT(DISTINCT entity_id) as unique_customers")
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::COMPLETION)
            ->forMetricName(CddMetricName::COMPLETED_FILES_PERCENTAGE)
            ->whereNotNull('entity_id')
            ->groupBy(DB::raw("DATE_TRUNC('week', snapshot_date)"))
            ->orderBy('week', 'asc')
            ->get()
            ->keyBy('week');

        // Count total unique customers per week (from all snapshots)
        $totalByWeek = CddKriSnapshot::query()
            ->selectRaw("DATE_TRUNC('week', snapshot_date) as week, COUNT(DISTINCT entity_id) as unique_customers")
            ->forDateRange($startDate, $endDate)
            ->whereNotNull('entity_id')
            ->groupBy(DB::raw("DATE_TRUNC('week', snapshot_date)"))
            ->get()
            ->keyBy('week');

        return $completedByWeek->map(function ($completed, $week) use ($totalByWeek) {
            $total = $totalByWeek[$week]->unique_customers ?? 1;
            $percentage = ($completed->unique_customers / $total) * 100;

            $weekStart = Carbon::parse($week);

            return [
                'label' => 'Week of '.$weekStart->format('M d'),
                'date' => $weekStart->format('Y-m-d'),
                'customers' => round($percentage, 2),
            ];
        })->values()->toArray();
    }

    public function getCompletionLevel(Carbon $startDate, Carbon $endDate, ?string $entityType = null): array
    {
        // Build base query for unique customers by week and risk level
        $query = CddKriSnapshot::query()
            ->selectRaw("
                DATE_TRUNC('week', snapshot_date) as week,
                risk_level,
                COUNT(DISTINCT entity_id) as unique_customers
            ")
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::COMPLETION)
            ->forMetricName(CddMetricName::COMPLETION_BY_RISK_LEVEL)
            ->whereNotNull('entity_id');

        if ($entityType) {
            $query->forEntityType($entityType);
        }

        $snapshots = $query
            ->groupBy(DB::raw("DATE_TRUNC('week', snapshot_date)"), 'risk_level')
            ->orderBy('week', 'asc')
            ->get()
            ->groupBy('week');

        return $snapshots->map(function ($weekSnapshots, $week) {
            $weekStart = Carbon::parse($week);
            $weekEnd = $weekStart->copy()->addDays(6);

            $result = [
                'label' => 'Week of '.$weekStart->format('M d'),
                'date' => $weekStart->format('Y-m-d'),
            ];

            foreach (RiskLevel::cases() as $riskLevel) {
                $snapshot = $weekSnapshots->firstWhere('risk_level', $riskLevel->value);
                $result[$riskLevel->value] = $snapshot ? (int) $snapshot->unique_customers : 0;
            }

            return $result;
        })->values()->toArray();
    }

    public function getCompletionsTableData(Carbon $startDate, Carbon $endDate): array
    {
        $snapshots = CddKriSnapshot::query()
            ->selectRaw("
                DATE_TRUNC('week', snapshot_date) as week,
                risk_level,
                COUNT(DISTINCT entity_id) as completed_customers
            ")
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::COMPLETION)
            ->forMetricName(CddMetricName::COMPLETION_BY_RISK_LEVEL)
            ->whereNotNull('entity_id')
            ->groupBy(DB::raw("DATE_TRUNC('week', snapshot_date)"), 'risk_level')
            ->orderBy('week', 'asc')
            ->get()
            ->groupBy('week');

        return $snapshots->map(function ($weekSnapshots, $week) {
            $weekStart = Carbon::parse($week);

            $row = [
                'id' => $weekStart->format('Y-m-d'),
                'day' => 'Week of '.$weekStart->format('M d'),
                'date' => $weekStart->format('Y-m-d'),
            ];

            $total = 0;

            foreach (RiskLevel::cases() as $riskLevel) {
                $snapshot = $weekSnapshots->firstWhere('risk_level', $riskLevel->value);
                $count = $snapshot ? (int) $snapshot->completed_customers : 0;
                $row[$riskLevel->value] = $count;
                $total += $count;
            }

            $row['total'] = $total;

            return $row;
        })->values()->toArray();
    }

    public function getCompletionRate(?Carbon $date = null): float
    {
        $date = $date ?? now();

        $snapshot = CddKriSnapshot::query()
            ->forDate($date)
            ->forMetricType(CddMetricType::COMPLETION)
            ->forMetricName(CddMetricName::COMPLETION_RATE)
            ->aggregateMetrics()
            ->first();

        return $snapshot ? (float) $snapshot->metric_value : 0;
    }
}
