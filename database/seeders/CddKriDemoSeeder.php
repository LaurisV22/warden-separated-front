<?php

namespace Database\Seeders;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire as CorporateQuestionnaire;
use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire as IndividualQuestionnaire;
use App\Domain\Kri\Actions\CalculateCddClassificationMetrics;
use App\Domain\Kri\Actions\CalculateCddCompletionMetrics;
use App\Domain\Kri\Actions\CalculateCddExpirationMetrics;
use App\Domain\Kri\Actions\StoreKriSnapshots;
use App\Domain\Shared\Enums\RiskLevel;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CddKriDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! \App\Domain\Organization\Models\Organization::checkCurrent()) {
            $this->command->error('This seeder must be run in an organization context.');
            $this->command->info('Please run: php artisan db:seed (which will seed tenant data automatically)');
            $this->command->info('Or use: php artisan tenants:seed --class=CddKriDemoSeeder');

            return;
        }

        $this->command->info('Generating demo CDD KRI data...');

        $this->createCustomers();

        $this->command->info('Generating 180 days of KRI snapshots...');

        $this->generateHistoricalSnapshots();

        $this->command->info('CDD KRI demo data generated successfully!');
    }

    protected function createCustomers(): void
    {
        $this->command->info('Creating individuals with varied risk levels and questionnaires...');

        $riskDistribution = [
            ['level' => RiskLevel::low, 'percentage' => 40],
            ['level' => RiskLevel::medium, 'percentage' => 30],
            ['level' => RiskLevel::high, 'percentage' => 15],
            ['level' => RiskLevel::very_high, 'percentage' => 10],
            ['level' => RiskLevel::critical, 'percentage' => 4],
            ['level' => RiskLevel::prohibited, 'percentage' => 1],
        ];

        $totalIndividuals = 200;
        $individualsByRisk = [];

        foreach ($riskDistribution as $item) {
            $riskLevel = $item['level'];
            $percentage = $item['percentage'];
            $count = (int) round($totalIndividuals * $percentage / 100);

            $individuals = Individual::factory()
                ->count($count)
                ->withRiskLevel($riskLevel)
                ->create();

            $individualsByRisk[$riskLevel->value] = $individuals;
        }

        $this->createQuestionnairesForIndividuals($individualsByRisk);

        $this->command->info('Creating corporates with varied risk levels and questionnaires...');

        $totalCorporates = 100;
        $corporatesByRisk = [];

        foreach ($riskDistribution as $item) {
            $riskLevel = $item['level'];
            $percentage = $item['percentage'];
            $count = (int) round($totalCorporates * $percentage / 100);

            $corporates = Corporate::factory()
                ->count($count)
                ->withRiskLevel($riskLevel)
                ->create();

            $corporatesByRisk[$riskLevel->value] = $corporates;
        }

        $this->createQuestionnairesForCorporates($corporatesByRisk);
    }

    /**
     * @param  array<string, \Illuminate\Database\Eloquent\Collection<int, Individual>>  $individualsByRisk
     */
    protected function createQuestionnairesForIndividuals(array $individualsByRisk): void
    {
        $now = Carbon::now();

        foreach ($individualsByRisk as $riskLevel => $individuals) {
            foreach ($individuals as $individual) {
                $completionRate = $this->getCompletionRateForRiskLevel($riskLevel);
                $isCompleted = fake()->boolean($completionRate);

                $expirationRate = $this->getExpirationRateForRiskLevel($riskLevel);
                $isExpired = fake()->boolean($expirationRate);

                $questionnaire = IndividualQuestionnaire::factory()
                    ->for($individual);

                if ($isCompleted) {
                    $daysAgo = fake()->numberBetween(1, 180);
                    $completedAt = $now->copy()->subDays($daysAgo);

                    $questionnaire = $questionnaire->state([
                        'submitted_at' => $completedAt,
                    ]);
                } else {
                    $questionnaire = $questionnaire->notSubmitted();
                }

                if ($isExpired) {
                    $questionnaire = $questionnaire->expired();
                } elseif (fake()->boolean(30)) {
                    $questionnaire = $questionnaire->expiringSoon();
                } else {
                    $daysInFuture = fake()->numberBetween(90, 730);
                    $expirationDate = $now->copy()->addDays($daysInFuture);
                    $questionnaire = $questionnaire->withExpirationDate($expirationDate);
                }

                if (fake()->boolean(5)) {
                    $highRiskCountries = ['AF', 'IR', 'KP', 'SY'];
                    $questionnaire = $questionnaire->state([
                        'nationality' => fake()->randomElement($highRiskCountries),
                    ]);
                }

                $questionnaire->create();
            }
        }
    }

    /**
     * @param  array<string, \Illuminate\Database\Eloquent\Collection<int, Corporate>>  $corporatesByRisk
     */
    protected function createQuestionnairesForCorporates(array $corporatesByRisk): void
    {
        $now = Carbon::now();

        foreach ($corporatesByRisk as $riskLevel => $corporates) {
            foreach ($corporates as $corporate) {
                $completionRate = $this->getCompletionRateForRiskLevel($riskLevel);
                $isCompleted = fake()->boolean($completionRate);

                $expirationRate = $this->getExpirationRateForRiskLevel($riskLevel);
                $isExpired = fake()->boolean($expirationRate);

                $questionnaire = CorporateQuestionnaire::factory()
                    ->for($corporate);

                if ($isCompleted) {
                    $daysAgo = fake()->numberBetween(1, 180);
                    $completedAt = $now->copy()->subDays($daysAgo);

                    $questionnaire = $questionnaire->state([
                        'submitted_at' => $completedAt,
                    ]);
                } else {
                    $questionnaire = $questionnaire->notSubmitted();
                }

                if ($isExpired) {
                    $questionnaire = $questionnaire->expired();
                } elseif (fake()->boolean(30)) {
                    $questionnaire = $questionnaire->expiringSoon();
                } else {
                    $daysInFuture = fake()->numberBetween(90, 730);
                    $expirationDate = $now->copy()->addDays($daysInFuture);
                    $questionnaire = $questionnaire->withExpirationDate($expirationDate);
                }

                if (fake()->boolean(8)) {
                    $questionnaire = $questionnaire->highRiskCountry();
                }

                $questionnaire->create();
            }
        }
    }

    protected function getCompletionRateForRiskLevel(string $riskLevel): int
    {
        return match ($riskLevel) {
            'low' => 85,
            'medium' => 75,
            'high' => 65,
            'very_high' => 50,
            'critical' => 40,
            'prohibited' => 30,
            default => 70,
        };
    }

    protected function getExpirationRateForRiskLevel(string $riskLevel): int
    {
        return match ($riskLevel) {
            'low' => 5,
            'medium' => 10,
            'high' => 20,
            'very_high' => 30,
            'critical' => 40,
            'prohibited' => 50,
            default => 15,
        };
    }

    protected function generateHistoricalSnapshots(): void
    {
        $calculateCompletion = app(CalculateCddCompletionMetrics::class);
        $calculateClassification = app(CalculateCddClassificationMetrics::class);
        $calculateExpiration = app(CalculateCddExpirationMetrics::class);
        $storeSnapshots = app(StoreKriSnapshots::class);

        $now = Carbon::now();
        $startDate = $now->copy()->subDays(179);

        $totalDays = 180;
        $progressBar = $this->command->getOutput()->createProgressBar($totalDays);
        $progressBar->start();

        $baseCompletionRate = 0.60;
        $baseExpirationRate = 0.15;

        for ($day = 0; $day < $totalDays; $day++) {
            $currentDate = $startDate->copy()->addDays($day);

            $dayProgress = $day / $totalDays;
            $completionImprovement = $dayProgress * 0.15;
            $expirationReduction = $dayProgress * 0.05;

            $targetCompletionRate = $baseCompletionRate + $completionImprovement;
            $targetExpirationRate = $baseExpirationRate - $expirationReduction;

            $this->adjustCustomerCompletionRates($currentDate, $targetCompletionRate);
            $this->adjustCustomerExpirationRates($currentDate, $targetExpirationRate);

            $snapshots = [];

            $completionSnapshots = $calculateCompletion->execute($currentDate);
            $snapshots = array_merge($snapshots, $completionSnapshots);

            $classificationSnapshots = $calculateClassification->execute($currentDate);
            $snapshots = array_merge($snapshots, $classificationSnapshots);

            $expirationSnapshots = $calculateExpiration->execute($currentDate);
            $snapshots = array_merge($snapshots, $expirationSnapshots);

            $storeSnapshots->execute($snapshots);

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->command->newLine();
    }

    protected function adjustCustomerCompletionRates(Carbon $date, float $targetRate): void
    {
        $individualQuestionnaires = IndividualQuestionnaire::whereNull('submitted_at')->get();
        $corporateQuestionnaires = CorporateQuestionnaire::whereNull('submitted_at')->get();

        $allQuestionnaires = $individualQuestionnaires->concat($corporateQuestionnaires);

        $totalQuestionnaires = IndividualQuestionnaire::count() + CorporateQuestionnaire::count();
        $completedCount = IndividualQuestionnaire::whereNotNull('submitted_at')->count()
            + CorporateQuestionnaire::whereNotNull('submitted_at')->count();

        $currentRate = $totalQuestionnaires > 0 ? $completedCount / $totalQuestionnaires : 0;

        if ($currentRate >= $targetRate || $allQuestionnaires->isEmpty()) {
            return;
        }

        $neededCompletions = (int) ceil(($targetRate - $currentRate) * $totalQuestionnaires);
        $neededCompletions = min($neededCompletions, $allQuestionnaires->count());

        $toComplete = $allQuestionnaires->random(min($neededCompletions, $allQuestionnaires->count()));

        foreach ($toComplete as $questionnaire) {
            $daysVariance = fake()->numberBetween(0, 7);
            $completedAt = $date->copy()->subDays($daysVariance);

            $questionnaire->update([
                'submitted_at' => $completedAt,
            ]);
        }
    }

    protected function adjustCustomerExpirationRates(Carbon $date, float $targetRate): void
    {
        $individualQuestionnaires = IndividualQuestionnaire::whereNotNull('expiration_date')
            ->where('expiration_date', '>=', $date)
            ->get();
        $corporateQuestionnaires = CorporateQuestionnaire::whereNotNull('expiration_date')
            ->where('expiration_date', '>=', $date)
            ->get();

        $allActiveQuestionnaires = $individualQuestionnaires->concat($corporateQuestionnaires);

        $totalWithExpiration = IndividualQuestionnaire::whereNotNull('expiration_date')->count()
            + CorporateQuestionnaire::whereNotNull('expiration_date')->count();
        $expiredCount = IndividualQuestionnaire::whereNotNull('expiration_date')
            ->where('expiration_date', '<', $date)
            ->count()
            + CorporateQuestionnaire::whereNotNull('expiration_date')
                ->where('expiration_date', '<', $date)
                ->count();

        $currentRate = $totalWithExpiration > 0 ? $expiredCount / $totalWithExpiration : 0;

        if ($currentRate >= $targetRate || $allActiveQuestionnaires->isEmpty()) {
            return;
        }

        $neededExpirations = (int) ceil(($targetRate - $currentRate) * $totalWithExpiration);
        $neededExpirations = min($neededExpirations, $allActiveQuestionnaires->count());

        if ($neededExpirations <= 0) {
            return;
        }

        $toExpire = $allActiveQuestionnaires->random(min($neededExpirations, $allActiveQuestionnaires->count()));

        foreach ($toExpire as $questionnaire) {
            $daysBeforeToday = fake()->numberBetween(1, 90);
            $expiredDate = $date->copy()->subDays($daysBeforeToday);

            $questionnaire->update([
                'expiration_date' => $expiredDate->format('Y-m-d'),
            ]);
        }
    }
}
