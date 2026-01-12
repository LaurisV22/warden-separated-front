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

use function Pest\Laravel\get;

beforeEach(function () {
    $this->date = Carbon::parse('2025-01-15');
    $this->travelTo($this->date);

    createTestDataForFeatureTests();
    generateSnapshotsForFeatureTests();
});

it('loads the CDD dashboard', function () {
    $response = get(route('kri-monitoring.cdd'));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Dashboard')
            ->has('completedFilesPercentage')
            ->has('classificationsBasedOnRiskLevels')
            ->has('completionLevel')
            ->has('expiredFilesProjection')
            ->has('expiredFilesPercentage')
        );
});

it('loads the classifications overview page', function () {
    $response = get(route('kri-monitoring.cdd.classifications'));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Classification/Overview')
            ->has('classificationsBasedOnRiskLevels')
            ->has('classifications')
        );
});

it('loads individual classification details', function () {
    $response = get(route('kri-monitoring.cdd.classifications.individuals', [
        'type' => 'id_verification',
    ]));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Classification/Individuals')
            ->has('customers')
        );
});

it('loads corporate classification details', function () {
    $response = get(route('kri-monitoring.cdd.classifications.corporates', [
        'type' => 'address',
    ]));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Classification/Corporates')
            ->has('customers')
        );
});

it('loads expiration projection page', function () {
    $response = get(route('kri-monitoring.cdd.expiration.projection'));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Expiration/Projection')
            ->has('expiredFilesProjection')
            ->has('customers')
        );
});

it('loads expiration projection with month filter', function () {
    $response = get(route('kri-monitoring.cdd.expiration.projection', [
        'months' => 3,
    ]));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Expiration/Projection')
            ->has('customers')
        );
});

it('loads completion details page', function () {
    $response = get(route('kri-monitoring.cdd.completion.details'));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Completion/Overview')
            ->has('completionLevel')
            ->has('completions')
        );
});

it('loads completion customers page', function () {
    $response = get(route('kri-monitoring.cdd.completion.customers', [
        'level' => 'low',
    ]));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Completion/Customers')
            ->has('customers')
            ->has('riskLevelLabel')
            ->has('dayLabel')
        );
});

it('loads completion customers with day filter', function () {
    $response = get(route('kri-monitoring.cdd.completion.customers', [
        'level' => 'medium',
        'day' => 'Monday',
    ]));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Completion/Customers')
            ->has('customers')
            ->where('dayLabel', 'Monday')
        );
});

it('loads expired files percentage page', function () {
    $response = get(route('kri-monitoring.cdd.expiration.current'));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('KriMonitoring/Cdd/Expiration/Current')
            ->has('expiredFilesPercentage')
            ->has('customers')
        );
});

it('handles custom date parameter', function () {
    $customDate = Carbon::parse('2025-01-10');

    $response = get(route('kri-monitoring.cdd.classifications.individuals', [
        'type' => 'id_verification',
        'date' => $customDate->format('Y-m-d'),
    ]));

    $response->assertSuccessful();
});

it('handles invalid risk level gracefully', function () {
    $response = get(route('kri-monitoring.cdd.completion.customers', [
        'level' => 'invalid_level',
    ]));

    $response->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->where('riskLevelLabel', 'Invalid_level')
        );
});

function createTestDataForFeatureTests(): void
{
    Individual::factory()
        ->count(10)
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
        ->count(5)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->submitted()
            ->withExpirationDate()
            ->create()
        );

    Corporate::factory()
        ->count(3)
        ->withRiskLevel()
        ->create()
        ->each(fn ($corporate) => CorporateQuestionnaire::factory()
            ->for($corporate)
            ->expired()
            ->create()
        );
}

function generateSnapshotsForFeatureTests(): void
{
    $endDate = Carbon::parse('2025-01-15');
    $calculateCompletion = app(CalculateCddCompletionMetrics::class);
    $calculateClassification = app(CalculateCddClassificationMetrics::class);
    $calculateExpiration = app(CalculateCddExpirationMetrics::class);
    $storeSnapshots = app(StoreKriSnapshots::class);

    // Generate snapshots for the last 30 days to test date range functionality
    for ($i = 29; $i >= 0; $i--) {
        $date = $endDate->copy()->subDays($i);
        $snapshots = [];

        $completionSnapshots = $calculateCompletion->execute($date);
        $snapshots = array_merge($snapshots, $completionSnapshots);

        $classificationSnapshots = $calculateClassification->execute($date);
        $snapshots = array_merge($snapshots, $classificationSnapshots);

        $expirationSnapshots = $calculateExpiration->execute($date);
        $snapshots = array_merge($snapshots, $expirationSnapshots);

        $storeSnapshots->execute($snapshots);
    }
}
