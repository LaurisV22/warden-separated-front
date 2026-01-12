<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Kri\Models\CddKriSnapshot;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class GetCddClassificationDetails
{
    public function execute(Carbon $startDate, Carbon $endDate, string $classificationType, ?string $entityType = null): Collection
    {
        // Use window function to get only the most recent snapshot for each entity
        $baseQuery = CddKriSnapshot::query()
            ->forDateRange($startDate, $endDate)
            ->forMetricType(CddMetricType::CLASSIFICATION)
            ->forMetricName(CddMetricName::CLASSIFICATION_BY_TYPE)
            ->entitySpecific();

        if ($entityType) {
            $baseQuery->forEntityType($entityType);
        }

        // Add WHERE clause for classification_type at database level
        $baseQuery->whereRaw("metric_data->>'classification_type' = ?", [$classificationType]);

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
            ];
        });
    }
}
