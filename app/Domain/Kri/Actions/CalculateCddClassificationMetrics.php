<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use Carbon\Carbon;

class CalculateCddClassificationMetrics
{
    protected array $classificationTypes = [
        'id_verification' => ['individual' => ['date_of_birth'], 'corporate' => ['date_of_incorporation']],
        'address' => ['individual' => ['address_line_1', 'city', 'country'], 'corporate' => ['legal_address', 'factual_address']],
        'source_of_funds' => ['individual' => ['answers'], 'corporate' => ['main_source_of_funds']],
        'nationality' => ['individual' => ['nationality'], 'corporate' => ['country_of_incorporation']],
    ];

    public function execute(Carbon $date): array
    {
        $snapshots = [];

        foreach ($this->classificationTypes as $classificationType => $fields) {
            $individualEntities = $this->getCompletedClassifications('individual', $classificationType, $fields['individual'], $date);
            $corporateEntities = $this->getCompletedClassifications('corporate', $classificationType, $fields['corporate'], $date);

            $individualCount = $individualEntities->count();
            $corporateCount = $corporateEntities->count();

            // Aggregate snapshot
            $snapshots[] = [
                'snapshot_date' => $date,
                'entity_type' => 'aggregate',
                'entity_id' => null,
                'risk_level' => null,
                'metric_type' => CddMetricType::CLASSIFICATION->value,
                'metric_name' => CddMetricName::CLASSIFICATION_BY_TYPE->value,
                'metric_value' => $individualCount + $corporateCount,
                'metric_data' => [
                    'classification_type' => $classificationType,
                    'individual_count' => $individualCount,
                    'corporate_count' => $corporateCount,
                    'total_count' => $individualCount + $corporateCount,
                ],
                'calculated_at' => now(),
            ];

            // Entity-level snapshots for individuals
            foreach ($individualEntities as $individual) {
                $snapshots[] = [
                    'snapshot_date' => $date,
                    'entity_type' => 'individual',
                    'entity_id' => $individual->id,
                    'risk_level' => $individual->risk_level?->value,
                    'metric_type' => CddMetricType::CLASSIFICATION->value,
                    'metric_name' => CddMetricName::CLASSIFICATION_BY_TYPE->value,
                    'metric_value' => null,
                    'metric_data' => [
                        'classification_type' => $classificationType,
                        'name' => $individual->name,
                        'email' => $individual->email,
                        'customer_type' => 'private',
                    ],
                    'calculated_at' => now(),
                ];
            }

            // Entity-level snapshots for corporates
            foreach ($corporateEntities as $corporate) {
                $snapshots[] = [
                    'snapshot_date' => $date,
                    'entity_type' => 'corporate',
                    'entity_id' => $corporate->id,
                    'risk_level' => $corporate->risk_level?->value,
                    'metric_type' => CddMetricType::CLASSIFICATION->value,
                    'metric_name' => CddMetricName::CLASSIFICATION_BY_TYPE->value,
                    'metric_value' => null,
                    'metric_data' => [
                        'classification_type' => $classificationType,
                        'name' => $corporate->name,
                        'email' => $corporate->email,
                        'customer_type' => 'company',
                    ],
                    'calculated_at' => now(),
                ];
            }
        }

        $totalIndividuals = Individual::query()->count();
        $totalCorporates = Corporate::query()->count();

        $snapshots[] = [
            'snapshot_date' => $date,
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::CLASSIFICATION->value,
            'metric_name' => CddMetricName::CLASSIFICATION_TOTAL->value,
            'metric_value' => $totalIndividuals + $totalCorporates,
            'metric_data' => [
                'individual_count' => $totalIndividuals,
                'corporate_count' => $totalCorporates,
                'total_count' => $totalIndividuals + $totalCorporates,
            ],
            'calculated_at' => now(),
        ];

        return $snapshots;
    }

    protected function getCompletedClassifications(string $entityType, string $classificationType, array $fields, Carbon $date)
    {
        $modelClass = $entityType === 'individual' ? Individual::class : Corporate::class;

        $query = $modelClass::query()->with('questionnaire');

        $entities = $query->get();

        return $entities->filter(function ($entity) use ($fields) {
            if (! $entity->questionnaire) {
                return false;
            }

            foreach ($fields as $field) {
                if ($field === 'legal_address' || $field === 'factual_address') {
                    if (! empty($entity->questionnaire->{$field.'_line_1'})) {
                        return true;
                    }
                } elseif ($field === 'answers') {
                    if (! empty($entity->questionnaire->answers)) {
                        return true;
                    }
                } else {
                    if (! empty($entity->questionnaire->{$field})) {
                        return true;
                    }
                }
            }

            return false;
        });
    }
}
