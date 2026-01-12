<?php

namespace App\Domain\Kri\Actions;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use App\Domain\Kri\Enums\CddMetricName;
use App\Domain\Kri\Enums\CddMetricType;
use Carbon\Carbon;

class CalculateCddExpirationMetrics
{
    public function execute(Carbon $date): array
    {
        $snapshots = [];

        $snapshots = array_merge(
            $snapshots,
            $this->calculateExpiredFilesPercentage($date),
            $this->calculateExpiredFilesCount($date),
            $this->calculateExpirationProjections($date),
            $this->calculateHighRiskJurisdictionRate($date)
        );

        return $snapshots;
    }

    protected function calculateExpiredFilesPercentage(Carbon $date): array
    {
        $snapshots = [];

        $individualStats = $this->getEntityExpirationStats(Individual::class, $date);
        $corporateStats = $this->getEntityExpirationStats(Corporate::class, $date);

        $total = $individualStats['total'] + $corporateStats['total'];
        $expired = $individualStats['expired'] + $corporateStats['expired'];
        $percentage = $total > 0 ? round(($expired / $total) * 100, 2) : 0;

        // Aggregate snapshot
        $snapshots[] = [
            'snapshot_date' => $date,
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::EXPIRATION->value,
            'metric_name' => CddMetricName::EXPIRED_FILES_PERCENTAGE->value,
            'metric_value' => $percentage,
            'metric_data' => [
                'total_customers' => $total,
                'expired_customers' => $expired,
                'individual_expired' => $individualStats['expired'],
                'individual_total' => $individualStats['total'],
                'corporate_expired' => $corporateStats['expired'],
                'corporate_total' => $corporateStats['total'],
            ],
            'calculated_at' => now(),
        ];

        // Entity-level snapshots for expired individuals
        foreach ($individualStats['expired_entities'] as $individual) {
            $snapshots[] = [
                'snapshot_date' => $date,
                'entity_type' => 'individual',
                'entity_id' => $individual->id,
                'risk_level' => $individual->risk_level?->value,
                'metric_type' => CddMetricType::EXPIRATION->value,
                'metric_name' => CddMetricName::EXPIRED_FILES_PERCENTAGE->value,
                'metric_value' => null,
                'metric_data' => [
                    'name' => $individual->name,
                    'email' => $individual->email,
                    'customer_type' => 'private',
                    'expiration_date' => $individual->questionnaire?->expiration_date,
                ],
                'calculated_at' => now(),
            ];
        }

        // Entity-level snapshots for expired corporates
        foreach ($corporateStats['expired_entities'] as $corporate) {
            $snapshots[] = [
                'snapshot_date' => $date,
                'entity_type' => 'corporate',
                'entity_id' => $corporate->id,
                'risk_level' => $corporate->risk_level?->value,
                'metric_type' => CddMetricType::EXPIRATION->value,
                'metric_name' => CddMetricName::EXPIRED_FILES_PERCENTAGE->value,
                'metric_value' => null,
                'metric_data' => [
                    'name' => $corporate->name,
                    'email' => $corporate->email,
                    'customer_type' => 'company',
                    'expiration_date' => $corporate->questionnaire?->expiration_date,
                ],
                'calculated_at' => now(),
            ];
        }

        return $snapshots;
    }

    protected function calculateExpiredFilesCount($date): array
    {
        $individualStats = $this->getEntityExpirationStats(Individual::class, $date);
        $corporateStats = $this->getEntityExpirationStats(Corporate::class, $date);

        $expired = $individualStats['expired'] + $corporateStats['expired'];

        return [[
            'snapshot_date' => $date,
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::EXPIRATION->value,
            'metric_name' => CddMetricName::EXPIRED_FILES_COUNT->value,
            'metric_value' => $expired,
            'metric_data' => [
                'individual_expired' => $individualStats['expired'],
                'corporate_expired' => $corporateStats['expired'],
                'total_expired' => $expired,
            ],
            'calculated_at' => now(),
        ]];
    }

    protected function calculateExpirationProjections(Carbon $date): array
    {
        $snapshots = [];

        for ($weeksAhead = 1; $weeksAhead <= 5; $weeksAhead++) {
            $projectionWeekStart = $date->copy()->addWeeks($weeksAhead)->startOfWeek();
            $projectionWeekEnd = $projectionWeekStart->copy()->endOfWeek();

            $individualProjection = $this->getEntityExpirationProjection(Individual::class, $date, $projectionWeekStart, $projectionWeekEnd);
            $corporateProjection = $this->getEntityExpirationProjection(Corporate::class, $date, $projectionWeekStart, $projectionWeekEnd);

            // Aggregate snapshot
            $snapshots[] = [
                'snapshot_date' => $date,
                'entity_type' => 'aggregate',
                'entity_id' => null,
                'risk_level' => null,
                'metric_type' => CddMetricType::EXPIRATION->value,
                'metric_name' => CddMetricName::EXPIRATION_PROJECTION->value,
                'metric_value' => $individualProjection['count'] + $corporateProjection['count'],
                'metric_data' => [
                    'projection_week' => $projectionWeekStart->toDateString(),
                    'projection_date' => $projectionWeekStart->toDateString(),
                    'weeks_ahead' => $weeksAhead,
                    'individual_count' => $individualProjection['count'],
                    'corporate_count' => $corporateProjection['count'],
                    'total_count' => $individualProjection['count'] + $corporateProjection['count'],
                ],
                'calculated_at' => now(),
            ];

            // Entity-level snapshots for individuals expiring in this period
            foreach ($individualProjection['entities'] as $individual) {
                $snapshots[] = [
                    'snapshot_date' => $date,
                    'entity_type' => 'individual',
                    'entity_id' => $individual->id,
                    'risk_level' => $individual->risk_level?->value,
                    'metric_type' => CddMetricType::EXPIRATION->value,
                    'metric_name' => CddMetricName::EXPIRATION_PROJECTION->value,
                    'metric_value' => null,
                    'metric_data' => [
                        'name' => $individual->name,
                        'email' => $individual->email,
                        'customer_type' => 'private',
                        'expiration_date' => $individual->questionnaire?->expiration_date,
                        'projection_week' => $projectionWeekStart->toDateString(),
                        'weeks_ahead' => $weeksAhead,
                    ],
                    'calculated_at' => now(),
                ];
            }

            // Entity-level snapshots for corporates expiring in this period
            foreach ($corporateProjection['entities'] as $corporate) {
                $snapshots[] = [
                    'snapshot_date' => $date,
                    'entity_type' => 'corporate',
                    'entity_id' => $corporate->id,
                    'risk_level' => $corporate->risk_level?->value,
                    'metric_type' => CddMetricType::EXPIRATION->value,
                    'metric_name' => CddMetricName::EXPIRATION_PROJECTION->value,
                    'metric_value' => null,
                    'metric_data' => [
                        'name' => $corporate->name,
                        'email' => $corporate->email,
                        'customer_type' => 'company',
                        'expiration_date' => $corporate->questionnaire?->expiration_date,
                        'projection_week' => $projectionWeekStart->toDateString(),
                        'weeks_ahead' => $weeksAhead,
                    ],
                    'calculated_at' => now(),
                ];
            }
        }

        return $snapshots;
    }

    protected function calculateHighRiskJurisdictionRate(Carbon $date): array
    {
        $highRiskCountries = ['AF', 'IR', 'KP', 'SY'];

        $individualCount = Individual::query()
            ->with('questionnaire')
            ->get()
            ->filter(function ($individual) use ($highRiskCountries) {
                return $individual->questionnaire &&
                       in_array($individual->questionnaire->nationality, $highRiskCountries);
            })
            ->count();

        $corporateCount = Corporate::query()
            ->with('questionnaire')
            ->get()
            ->filter(function ($corporate) use ($highRiskCountries) {
                return $corporate->questionnaire &&
                       in_array($corporate->questionnaire->country_of_incorporation, $highRiskCountries);
            })
            ->count();

        $totalIndividuals = Individual::query()->count();
        $totalCorporates = Corporate::query()->count();
        $total = $totalIndividuals + $totalCorporates;
        $highRisk = $individualCount + $corporateCount;

        $rate = $total > 0 ? round(($highRisk / $total) * 100, 2) : 0;

        return [[
            'snapshot_date' => $date,
            'entity_type' => 'aggregate',
            'entity_id' => null,
            'risk_level' => null,
            'metric_type' => CddMetricType::EXPIRATION->value,
            'metric_name' => CddMetricName::HIGH_RISK_JURISDICTION_RATE->value,
            'metric_value' => $rate,
            'metric_data' => [
                'high_risk_countries' => $highRiskCountries,
                'individual_count' => $individualCount,
                'corporate_count' => $corporateCount,
                'total_high_risk' => $highRisk,
                'total_customers' => $total,
            ],
            'calculated_at' => now(),
        ]];
    }

    protected function getEntityExpirationStats(string $modelClass, Carbon $date): array
    {
        $query = $modelClass::query()->with('questionnaire');

        $entities = $query->get();

        $expiredEntities = $entities->filter(function ($entity) use ($date) {
            if (! $entity->questionnaire || ! $entity->questionnaire->expiration_date) {
                return false;
            }

            return Carbon::parse($entity->questionnaire->expiration_date)->lt($date);
        });

        return [
            'total' => $entities->count(),
            'expired' => $expiredEntities->count(),
            'expired_entities' => $expiredEntities,
        ];
    }

    protected function getEntityExpirationProjection(string $modelClass, Carbon $currentDate, Carbon $projectionStart, Carbon $projectionEnd): array
    {
        // Use database-level filtering for better performance
        $expiringEntities = $modelClass::query()
            ->with('questionnaire')
            ->whereHas('questionnaire', function ($query) use ($projectionStart, $projectionEnd) {
                $query->whereBetween('expiration_date', [$projectionStart, $projectionEnd]);
            })
            ->get();

        return [
            'count' => $expiringEntities->count(),
            'entities' => $expiringEntities,
        ];
    }
}
