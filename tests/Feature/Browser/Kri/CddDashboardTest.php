<?php

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire as CorporateQuestionnaire;
use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire as IndividualQuestionnaire;
use App\Domain\Kri\Actions\CalculateCddClassificationMetrics;
use App\Domain\Kri\Actions\CalculateCddCompletionMetrics;
use App\Domain\Kri\Actions\CalculateCddExpirationMetrics;
use App\Domain\Kri\Actions\StoreKriSnapshots;
use Carbon\Carbon;

use function Pest\Laravel\freezeTime;

beforeEach(function () {
    $this->date = Carbon::parse('2025-01-15');
    freezeTime($this->date);

    createTestDataForBrowserTests();
    generateSnapshotsForBrowserTests();
});

it('displays the CDD dashboard with all charts', function () {
    $page = visit(route('kri-monitoring.cdd'));

    $page->assertSee('CDD')
        ->assertNoJavascriptErrors()
        ->waitFor('[data-testid="completed-files-chart"]', 10)
        ->assertSee('Completed Files')
        ->waitFor('[data-testid="classification-chart"]', 10)
        ->assertSee('Classifications')
        ->waitFor('[data-testid="expiration-chart"]', 10)
        ->screenshot('cdd-dashboard');
});

it('can navigate to classification details', function () {
    $page = visit(route('kri-monitoring.cdd'));

    $page->waitFor('[data-testid="classification-chart"]', 10)
        ->click('[data-testid="view-classifications-link"]')
        ->assertPathIs(route('kri-monitoring.cdd.classifications', absolute: false))
        ->assertSee('Classification Overview')
        ->assertNoJavascriptErrors();
});

it('can navigate to completion details', function () {
    $page = visit(route('kri-monitoring.cdd'));

    $page->waitFor('[data-testid="completion-chart"]', 10)
        ->click('[data-testid="view-completion-link"]')
        ->assertPathIs(route('kri-monitoring.cdd.completion.details', absolute: false))
        ->assertSee('Completion Details')
        ->assertNoJavascriptErrors();
});

it('can navigate to expiration projection', function () {
    $page = visit(route('kri-monitoring.cdd'));

    $page->waitFor('[data-testid="expiration-chart"]', 10)
        ->click('[data-testid="view-expiration-link"]')
        ->assertPathIs(route('kri-monitoring.cdd.expiration.projection', absolute: false))
        ->assertSee('Expiration Projection')
        ->assertNoJavascriptErrors();
});

it('displays classification breakdown by type', function () {
    $page = visit(route('kri-monitoring.cdd.classifications'));

    $page->waitFor('[data-testid="classifications-table"]', 10)
        ->assertSee('ID Verification')
        ->assertSee('Address')
        ->assertSee('Source of Funds')
        ->assertSee('Nationality')
        ->assertNoJavascriptErrors()
        ->screenshot('cdd-classifications');
});

it('can filter classification details by type', function () {
    $page = visit(route('kri-monitoring.cdd.classifications.individuals'));

    $page->waitFor('[data-testid="classification-type-filter"]', 10)
        ->select('[data-testid="classification-type-filter"]', 'address')
        ->waitFor('[data-testid="customers-table"]', 5)
        ->assertSee('Address')
        ->assertNoJavascriptErrors();
});

it('displays completion details with risk level breakdown', function () {
    $page = visit(route('kri-monitoring.cdd.completion.details'));

    $page->waitFor('[data-testid="completion-table"]', 10)
        ->assertSee('Low')
        ->assertSee('Medium')
        ->assertSee('High')
        ->assertNoJavascriptErrors()
        ->screenshot('cdd-completion-details');
});

it('can drill down to customers by risk level', function () {
    $page = visit(route('kri-monitoring.cdd.completion.details'));

    $page->waitFor('[data-testid="risk-level-low-link"]', 10)
        ->click('[data-testid="risk-level-low-link"]')
        ->assertPathContains('completion/customers')
        ->assertQueryStringHas('level', 'low')
        ->waitFor('[data-testid="customers-table"]', 10)
        ->assertSee('Low')
        ->assertNoJavascriptErrors();
});

it('displays expiration projection for 12 months', function () {
    $page = visit(route('kri-monitoring.cdd.expiration.projection'));

    $page->waitFor('[data-testid="expiration-projection-chart"]', 10)
        ->assertSee('Expiration Projection')
        ->assertSee('Next 12 Months')
        ->assertNoJavascriptErrors()
        ->screenshot('cdd-expiration-projection');
});

it('displays expired files list', function () {
    $page = visit(route('kri-monitoring.cdd.expiration.current'));

    $page->waitFor('[data-testid="expired-files-chart"]', 10)
        ->assertSee('Expired Files')
        ->waitFor('[data-testid="customers-table"]', 10)
        ->assertNoJavascriptErrors()
        ->screenshot('cdd-expired-files');
});

it('handles empty state when no data available', function () {
    Individual::query()->delete();
    IndividualQuestionnaire::query()->delete();
    Corporate::query()->delete();
    CorporateQuestionnaire::query()->delete();

    $page = visit(route('kri-monitoring.cdd'));

    $page->waitFor('[data-testid="empty-state"]', 10)
        ->assertSee('No data available')
        ->assertNoJavascriptErrors();
})->skip('Enable when empty state is implemented');

it('works in dark mode', function () {
    $page = visit(route('kri-monitoring.cdd'));

    $page->waitFor('[data-testid="completed-files-chart"]', 10)
        ->setColorScheme('dark')
        ->screenshot('cdd-dashboard-dark')
        ->assertNoJavascriptErrors();
})->skip('Enable when dark mode is implemented');

function createTestDataForBrowserTests(): void
{
    Individual::factory()
        ->count(15)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->submitted()
            ->withExpirationDate()
            ->create()
        );

    Individual::factory()
        ->count(5)
        ->withRiskLevel()
        ->create()
        ->each(fn ($individual) => IndividualQuestionnaire::factory()
            ->for($individual)
            ->notSubmitted()
            ->withExpirationDate()
            ->create()
        );

    Corporate::factory()
        ->count(8)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->submitted()
            ->withExpirationDate()
            ->create()
        );

    Corporate::factory()
        ->count(4)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->expired()
            ->create()
        );
}

function generateSnapshotsForBrowserTests(): void
{
    $date = Carbon::parse('2025-01-15');

    $calculateCompletion = app(CalculateCddCompletionMetrics::class);
    $calculateClassification = app(CalculateCddClassificationMetrics::class);
    $calculateExpiration = app(CalculateCddExpirationMetrics::class);
    $storeSnapshots = app(StoreKriSnapshots::class);

    $snapshots = [];

    $completionSnapshots = $calculateCompletion->execute($date);
    $snapshots = array_merge($snapshots, $completionSnapshots);

    $classificationSnapshots = $calculateClassification->execute($date);
    $snapshots = array_merge($snapshots, $classificationSnapshots);

    $expirationSnapshots = $calculateExpiration->execute($date);
    $snapshots = array_merge($snapshots, $expirationSnapshots);

    $storeSnapshots->execute($snapshots);
}
