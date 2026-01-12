<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;

class CalculateCddCompletionMetrics
{
    public function execute(Carbon $date): array
    {
        $snapshots = [];

        $snapshots = array_merge(
            $snapshots,
            $this->calculateCompletedFilesPercentage($date),
            $this->calculateCompletionByRiskLevel($date),
            $this->calculateCompletionRate($date)
        );

        return $snapshots;
    }

    protected function calculateCompletedFilesPercentage(Carbon $date): array
    {
        $snapshots = [];

        $individualStats = $this->getEntityCompletionStats(Individual::class, $date);
        $corporateStats = $this->getEntityCompletionStats(Corporate::class, $date);

        $total = $individualStats['total'] + $corporateStats['total'];
        $completed = $individualStats['completed'] + $corporateStats['completed'];
        $percentage = $total > 0 ? round(($completed / $total) * 100, 2) : 0;

        $snapshots[] = [
            'snapshot_date' => $date,
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::COMPLETION->value,
            'metric_name' => CddMetricName::COMPLETED_FILES_PERCENTAGE->value,
            'metric_value' => $percentage,
            'metric_data' => [
                'total_customers' => $total,
                'completed_customers' => $completed,
                'individual_completed' => $individualStats['completed'],
                'individual_total' => $individualStats['total'],
                'corporate_completed' => $corporateStats['completed'],
                'corporate_total' => $corporateStats['total'],
            ],
            'calculated_at' => now(),
        ];

        return $snapshots;
    }

    protected function calculateCompletionByRiskLevel(Carbon $date): array
    {
        $snapshots = [];

        foreach (['individual', 'corporate'] as $entityType) {
            $modelClass = $entityType === 'individual' ? Individual::class : Corporate::class;

            foreach (RiskLevel::cases() as $riskLevel) {
                $stats = $this->getEntityCompletionStatsByRiskLevel($modelClass, $riskLevel, $date);

                $percentage = $stats['total'] > 0 ? round(($stats['completed'] / $stats['total']) * 100, 2) : 0;

                // Aggregate snapshot
                $snapshots[] = [
                    'snapshot_date' => $date,
                    'entity_type' => $entityType,
                    'entity_id' => null,
                    'risk_level' => $riskLevel->value,
                    'metric_type' => CddMetricType::COMPLETION->value,
                    'metric_name' => CddMetricName::COMPLETION_BY_RISK_LEVEL->value,
                    'metric_value' => $percentage,
                    'metric_data' => [
                        'total_customers' => $stats['total'],
                        'completed_customers' => $stats['completed'],
                    ],
                    'calculated_at' => now(),
                ];

                // Entity-level snapshots for completed customers
                foreach ($stats['completed_entities'] as $entity) {
                    $completedDate = $entity->questionnaire?->submitted_at;
                    $dayOfWeek = $completedDate ? Carbon::parse($completedDate)->format('l') : null;

                    $snapshots[] = [
                        'snapshot_date' => $date,
                        'entity_type' => $entityType,
                        'entity_id' => $entity->id,
                        'risk_level' => $riskLevel->value,
                        'metric_type' => CddMetricType::COMPLETION->value,
                        'metric_name' => CddMetricName::COMPLETION_BY_RISK_LEVEL->value,
                        'metric_value' => null,
                        'metric_data' => [
                            'name' => $entity->name,
                            'email' => $entity->email,
                            'customer_type' => $entityType === 'individual' ? 'private' : 'company',
                            'day' => $dayOfWeek,
                            'completed_at' => $completedDate?->toDateTimeString(),
                        ],
                        'calculated_at' => now(),
                    ];
                }
            }
        }

        return $snapshots;
    }

    protected function calculateCompletionRate(Carbon $date): array
    {
        $individualStats = $this->getEntityCompletionStats(Individual::class, $date);
        $corporateStats = $this->getEntityCompletionStats(Corporate::class, $date);

        $total = $individualStats['total'] + $corporateStats['total'];
        $completed = $individualStats['completed'] + $corporateStats['completed'];
        $rate = $total > 0 ? round(($completed / $total) * 100, 2) : 0;

        return [[
            'snapshot_date' => $date,
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::COMPLETION->value,
            'metric_name' => CddMetricName::COMPLETION_RATE->value,
            'metric_value' => $rate,
            'metric_data' => [
                'total_customers' => $total,
                'completed_customers' => $completed,
            ],
            'calculated_at' => now(),
        ]];
    }

    protected function getEntityCompletionStats(string $modelClass, Carbon $date): array
    {
        $questionnaireTable = $modelClass === Individual::class
            ? 'individual_questionnaires'
            : 'corporate_questionnaires';

        $foreignKey = $modelClass === Individual::class
            ? 'individual_id'
            : 'corporate_id';

        $entityTable = $modelClass === Individual::class
            ? 'individuals'
            : 'corporates';

        $stats = $modelClass::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("COUNT(CASE WHEN {$questionnaireTable}.submitted_at IS NOT NULL THEN 1 END) as completed")
            ->leftJoin($questionnaireTable, "{$entityTable}.id", '=', "{$questionnaireTable}.{$foreignKey}")
            ->first();

        return [
            'total' => $stats->total,
            'completed' => $stats->completed,
        ];
    }

    protected function getEntityCompletionStatsByRiskLevel(string $modelClass, RiskLevel $riskLevel, Carbon $date): array
    {
        $questionnaireTable = $modelClass === Individual::class
            ? 'individual_questionnaires'
            : 'corporate_questionnaires';

        $foreignKey = $modelClass === Individual::class
            ? 'individual_id'
            : 'corporate_id';

        $entityTable = $modelClass === Individual::class
            ? 'individuals'
            : 'corporates';

        // Get aggregate counts using database
        $stats = $modelClass::query()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("COUNT(CASE WHEN {$questionnaireTable}.submitted_at IS NOT NULL THEN 1 END) as completed")
            ->leftJoin($questionnaireTable, "{$entityTable}.id", '=', "{$questionnaireTable}.{$foreignKey}")
            ->where("{$entityTable}.risk_level", $riskLevel->value)
            ->first();

        // Get completed entities with questionnaire details (for entity-level snapshots)
        $completedEntities = $modelClass::query()
            ->with('questionnaire')
            ->where('risk_level', $riskLevel->value)
            ->whereHas('questionnaire', function ($query) {
                $query->whereNotNull('submitted_at');
            })
            ->get();

        return [
            'total' => $stats->total,
            'completed' => $stats->completed,
            'completed_entities' => $completedEntities,
        ];
    }
}
