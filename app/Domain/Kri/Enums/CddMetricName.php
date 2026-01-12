<?php

namespace App\Domain\Kri\Enums;

enum CddMetricName: string
{
    case COMPLETED_FILES_PERCENTAGE = 'completed_files_percentage';
    case COMPLETION_BY_RISK_LEVEL = 'completion_by_risk_level';
    case COMPLETION_RATE = 'completion_rate';
    case CLASSIFICATION_BY_TYPE = 'classification_by_type';
    case CLASSIFICATION_TOTAL = 'classification_total';
    case EXPIRED_FILES_PERCENTAGE = 'expired_files_percentage';
    case EXPIRED_FILES_COUNT = 'expired_files_count';
    case EXPIRATION_PROJECTION = 'expiration_projection';
    case HIGH_RISK_JURISDICTION_RATE = 'high_risk_jurisdiction_rate';

    public function getName(): string
    {
        return match ($this) {
            self::COMPLETED_FILES_PERCENTAGE => 'Completed Files Percentage',
            self::COMPLETION_BY_RISK_LEVEL => 'Completion by Risk Level',
            self::COMPLETION_RATE => 'Completion Rate',
            self::CLASSIFICATION_BY_TYPE => 'Classification by Type',
            self::CLASSIFICATION_TOTAL => 'Classification Total',
            self::EXPIRED_FILES_PERCENTAGE => 'Expired Files Percentage',
            self::EXPIRED_FILES_COUNT => 'Expired Files Count',
            self::EXPIRATION_PROJECTION => 'Expiration Projection',
            self::HIGH_RISK_JURISDICTION_RATE => 'High Risk Jurisdiction Rate',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::COMPLETED_FILES_PERCENTAGE => 'Percentage of customers with completed CDD files',
            self::COMPLETION_BY_RISK_LEVEL => 'CDD completion details segmented by risk level',
            self::COMPLETION_RATE => 'Overall CDD completion rate',
            self::CLASSIFICATION_BY_TYPE => 'Customer classifications by type',
            self::CLASSIFICATION_TOTAL => 'Total classifications count',
            self::EXPIRED_FILES_PERCENTAGE => 'Percentage of expired CDD files',
            self::EXPIRED_FILES_COUNT => 'Count of expired CDD files',
            self::EXPIRATION_PROJECTION => 'Future CDD expiration projections',
            self::HIGH_RISK_JURISDICTION_RATE => 'Rate of high risk jurisdiction customers',
        };
    }

    public static function getValues(): array
    {
        return array_map(fn ($case) => $case->value, self::cases());
    }
}
