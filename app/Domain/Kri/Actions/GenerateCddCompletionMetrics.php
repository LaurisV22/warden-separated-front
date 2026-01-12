<?php

namespace App\Domain\Kri\Actions;

class GenerateCddCompletionMetrics
{
    public function __construct(protected GetCddCompletionMetrics $getCddCompletionMetrics) {}

    public function execute(): array
    {
        return [
            'completedFilesPercentage' => $this->completedFilesPercentage(),
            'completionLevel' => $this->completionLevel(),
            'completions' => $this->completionsTableData(),
        ];
    }

    public function completedFilesPercentage(): array
    {
        $startDate = now()->subDays(29);
        $endDate = now();

        return $this->getCddCompletionMetrics->getCompletedFilesPercentage($startDate, $endDate);
    }

    public function completionLevel(): array
    {
        $startDate = now()->subDays(29);
        $endDate = now();

        return $this->getCddCompletionMetrics->getCompletionLevel($startDate, $endDate);
    }

    public function completionsTableData(): array
    {
        $startDate = now()->subDays(29);
        $endDate = now();

        return $this->getCddCompletionMetrics->getCompletionsTableData($startDate, $endDate);
    }

    public function calculateCompletionRate(): float
    {
        return $this->getCddCompletionMetrics->getCompletionRate();
    }
}
