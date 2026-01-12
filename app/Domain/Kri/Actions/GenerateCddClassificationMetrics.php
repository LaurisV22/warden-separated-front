<?php

namespace App\Domain\Kri\Actions;

class GenerateCddClassificationMetrics
{
    public function __construct(protected GetCddClassificationMetrics $getCddClassificationMetrics) {}

    public function execute(): array
    {
        return [
            'classificationsChart' => $this->classificationsBasedOnRiskLevels(),
            'classificationsTable' => $this->classificationsTableData(),
        ];
    }

    public function classificationsBasedOnRiskLevels(): array
    {
        $endDate = now();
        $startDate = now()->subDays(29);

        return $this->getCddClassificationMetrics->getClassificationsChart($startDate, $endDate);
    }

    public function classificationsTableData(): array
    {
        $endDate = now();
        $startDate = now()->subDays(29);

        return $this->getCddClassificationMetrics->getClassificationsTable($startDate, $endDate);
    }
}
