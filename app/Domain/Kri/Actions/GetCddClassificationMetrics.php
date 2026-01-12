<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use Carbon\Carbon;

class GetCddClassificationMetrics
{
    public function execute(?Carbon $date = null): array
    {
        $date = $date ?? now();

        return [
            'classificationsChart' => $this->getClassificationsChart($date),
            'classificationsTable' => $this->getClassificationsTable($date),
        ];
    }

    public function getClassificationsChart(?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ?? now()->subDays(29);
        $endDate = $endDate ?? now();

        $results = CddKriSnapshot::query()
            ->selectRaw("
                metric_data->>'classification_type' as classification_type,
                SUM((metric_data->>'individual_count')::int) as individual_count,
                SUM((metric_data->>'corporate_count')::int) as corporate_count
            ")
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::CLASSIFICATION)
            ->forMetricName(CddMetricName::CLASSIFICATION_BY_TYPE)
            ->aggregateMetrics()
            ->groupBy('classification_type')
            ->get();

        return $results->map(function ($result) {
            return [
                'label' => str_replace('_', ' ', ucwords($result->classification_type, '_')),
                'private' => (int) $result->individual_count,
                'company' => (int) $result->corporate_count,
            ];
        })->toArray();
    }

    public function getClassificationsTable(Carbon $startDate, Carbon $endDate): array
    {
        $results = CddKriSnapshot::query()
            ->selectRaw("
                metric_data->>'classification_type' as classification_type,
                SUM((metric_data->>'individual_count')::int) as individual_count,
                SUM((metric_data->>'corporate_count')::int) as corporate_count
            ")
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::CLASSIFICATION)
            ->forMetricName(CddMetricName::CLASSIFICATION_BY_TYPE)
            ->aggregateMetrics()
            ->groupBy('classification_type')
            ->get();

        $id = 1;

        return $results->map(function ($result) use (&$id) {
            $individualCount = (int) $result->individual_count;
            $corporateCount = (int) $result->corporate_count;

            return [
                'id' => $id++,
                'classification' => str_replace('_', ' ', ucwords($result->classification_type, '_')),
                'classification_type' => $result->classification_type,
                'private' => $individualCount,
                'company' => $corporateCount,
                'total' => $individualCount + $corporateCount,
            ];
        })->toArray();
    }

    public function getClassificationTotal(Carbon $date): array
    {
        $snapshot = CddKriSnapshot::query()
            ->forDate($date)
            ->forMetricType(CddMetricType::CLASSIFICATION)
            ->forMetricName(CddMetricName::CLASSIFICATION_TOTAL)
            ->aggregateMetrics()
            ->first();

        if (! $snapshot) {
            return [
                'individual_count' => 0,
                'corporate_count' => 0,
                'total_count' => 0,
            ];
        }

        return [
            'individual_count' => $snapshot->getMetricDataValue('individual_count', 0),
            'corporate_count' => $snapshot->getMetricDataValue('corporate_count', 0),
            'total_count' => (int) $snapshot->metric_value,
        ];
    }
}
