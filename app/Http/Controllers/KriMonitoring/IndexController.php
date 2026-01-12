<?php

namespace App\Http\Controllers\KriMonitoring;

use App\Domain\Kri\Actions\GenerateCddCompletionMetrics;
use App\Domain\Kri\Actions\GenerateCddExpirationMetrics;
use App\Domain\Kri\Actions\GenerateCustomerListData;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IndexController extends Controller
{
    public function __construct(
        private readonly GenerateCddCompletionMetrics $completionMetrics,
        private readonly GenerateCddExpirationMetrics $expirationMetrics,
        private readonly GenerateCustomerListData $customerListData
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('KriMonitoring/Dashboard', [
            'cddCompletionRate' => Inertia::defer(fn () => $this->completionMetrics->calculateCompletionRate(), 'cdd'),
            'highRiskJurisdictionRate' => Inertia::defer(fn () => $this->expirationMetrics->calculateHighRiskJurisdictionRate(), 'jurisdiction'),
            'highRiskCustomerRate' => Inertia::defer(fn () => $this->customerListData->calculateHighRiskCustomerRate(), 'customers'),
        ]);
    }
}
