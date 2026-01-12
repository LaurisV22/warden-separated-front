<?php

namespace App\Http\Controllers\KriMonitoring;

use App\Domain\Kri\Actions\GenerateCddClassificationMetrics;
use App\Domain\Kri\Actions\GenerateCddCompletionMetrics;
use App\Domain\Kri\Actions\GenerateCddExpirationMetrics;
use App\Domain\Kri\Actions\GetCddClassificationDetails;
use App\Domain\Kri\Actions\GetCddCompletionDetails;
use App\Domain\Kri\Actions\GetCddExpirationDetails;
use App\Domain\Shared\Enums\RiskLevel;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CddController extends Controller
{
    public function __construct(
        private readonly GenerateCddCompletionMetrics $completionMetrics,
        private readonly GenerateCddClassificationMetrics $classificationMetrics,
        private readonly GenerateCddExpirationMetrics $expirationMetrics,
        private readonly GetCddClassificationDetails $classificationDetails,
        private readonly GetCddCompletionDetails $completionDetails,
        private readonly GetCddExpirationDetails $expirationDetails
    ) {}

    public function index(Request $request): Response
    {
        return Inertia::render('KriMonitoring/Cdd/Dashboard', [
            'completedFilesPercentage' => Inertia::defer(fn () => $this->completionMetrics->completedFilesPercentage(), 'completed_cdd'),
            'classificationsBasedOnRiskLevels' => Inertia::defer(fn () => $this->classificationMetrics->classificationsBasedOnRiskLevels(), 'jurisdiction'),
            'completionLevel' => Inertia::defer(fn () => $this->completionMetrics->completionLevel(), 'customers'),
            'expiredFilesProjection' => Inertia::defer(fn () => $this->expirationMetrics->expiredFilesProjection(), 'expired_projection'),
            'expiredFilesPercentage' => Inertia::defer(fn () => $this->expirationMetrics->expiredFilesPercentage(), 'expired_cdd'),
        ]);
    }

    public function showClassifications(Request $request): Response
    {
        $data = $this->classificationMetrics->execute();

        return Inertia::render('KriMonitoring/Cdd/Classification/Overview', [
            'classificationsBasedOnRiskLevels' => Inertia::defer(fn () => $data['classificationsChart'], 'jurisdiction'),
            'classifications' => $data['classificationsTable'],
        ]);
    }

    public function showClassificationIndividuals(Request $request): Response
    {
        $classificationType = $request->query('type', 'id_verification');
        $endDate = $request->has('date') ? Carbon::parse($request->query('date')) : now();
        $startDate = $endDate->copy()->subDays(29);

        return Inertia::render('KriMonitoring/Cdd/Classification/Individuals', [
            'customers' => $this->classificationDetails->execute($startDate, $endDate, $classificationType, 'individual')->values(),
        ]);
    }

    public function showClassificationCorporates(Request $request): Response
    {
        $classificationType = $request->query('type', 'id_verification');
        $endDate = $request->has('date') ? Carbon::parse($request->query('date')) : now();
        $startDate = $endDate->copy()->subDays(29);

        return Inertia::render('KriMonitoring/Cdd/Classification/Corporates', [
            'customers' => $this->classificationDetails->execute($startDate, $endDate, $classificationType, 'corporate')->values(),
        ]);
    }

    public function showExpiredFilesProjection(Request $request): Response
    {
        $date = $request->has('date') ? Carbon::parse($request->query('date')) : Carbon::today();
        $monthsAhead = $request->has('months') ? (int) $request->query('months') : null;

        return Inertia::render('KriMonitoring/Cdd/Expiration/Projection', [
            'expiredFilesProjection' => Inertia::defer(fn () => $this->expirationMetrics->expiredFilesProjection(), 'expired_projection'),
            'customers' => $this->expirationDetails->executeExpirationProjections($date, $monthsAhead)->values(),
        ]);
    }

    public function showCompletionDetails(Request $request): Response
    {
        return Inertia::render('KriMonitoring/Cdd/Completion/Overview', [
            'completionLevel' => Inertia::defer(fn () => $this->completionMetrics->completionLevel(), 'customers'),
            'completions' => $this->completionMetrics->completionsTableData(),
        ]);
    }

    public function showCompletionDetailsCustomers(Request $request): Response
    {
        $riskLevelValue = $request->query('level', 'low');
        $day = $request->query('day', null);
        $date = $request->has('date') ? Carbon::parse($request->query('date')) : Carbon::today();

        $riskLevel = RiskLevel::tryFrom($riskLevelValue);

        $weekStart = $date->copy()->startOfWeek();
        $dayLabel = $day ?? 'Week of '.$weekStart->format('M d');

        return Inertia::render('KriMonitoring/Cdd/Completion/Customers', [
            'riskLevelLabel' => ucfirst($riskLevelValue),
            'dayLabel' => $dayLabel,
            'customers' => $this->completionDetails->execute($date, $day, $riskLevel)->values(),
        ]);
    }

    public function showExpiredFilesPercentage(Request $request): Response
    {
        $endDate = $request->has('date') ? Carbon::parse($request->query('date')) : Carbon::today();
        $startDate = $endDate->copy()->subDays(29);

        return Inertia::render('KriMonitoring/Cdd/Expiration/Current', [
            'expiredFilesPercentage' => Inertia::defer(fn () => $this->expirationMetrics->expiredFilesPercentage(), 'expired_cdd'),
            'customers' => $this->expirationDetails->executeExpiredFiles($startDate, $endDate)->values(),
        ]);
    }
}
