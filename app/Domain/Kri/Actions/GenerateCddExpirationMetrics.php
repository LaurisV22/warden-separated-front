<?php

namespace App\Domain\Kri\Actions;

class GenerateCddExpirationMetrics
{
    public function __construct(protected GetCddExpirationMetrics $getCddExpirationMetrics) {}

    public function execute(): array
    {
        return [
            'expiredFilesProjection' => $this->expiredFilesProjection(),
            'expiredFilesPercentage' => $this->expiredFilesPercentage(),
        ];
    }

    public function expiredFilesProjection(): array
    {
        return $this->getCddExpirationMetrics->getExpirationProjection(null, 5);
    }

    public function expiredFilesPercentage(): array
    {
        $startDate = now()->subDays(29);
        $endDate = now();

        return $this->getCddExpirationMetrics->getExpiredFilesPercentage($startDate, $endDate);
    }

    public function calculateHighRiskJurisdictionRate(): float
    {
        return $this->getCddExpirationMetrics->getHighRiskJurisdictionRate();
    }
}
