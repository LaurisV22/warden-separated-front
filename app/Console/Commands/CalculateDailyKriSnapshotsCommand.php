<?php

namespace App\Console\Commands;

use App\Domain\Kri\Actions\CalculateCddClassificationMetrics;
use App\Domain\Kri\Actions\CalculateCddCompletionMetrics;
use App\Domain\Kri\Actions\CalculateCddExpirationMetrics;
use App\Domain\Kri\Actions\StoreKriSnapshots;
use Carbon\Carbon;
use Illuminate\Console\Command;

class CalculateDailyKriSnapshotsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:calculate-daily-kri-snapshots {--date=} {--backfill-days=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate and store daily CDD KRI snapshots';

    /**
     * Execute the console command.
     */
    public function handle(
        CalculateCddCompletionMetrics $completionMetrics,
        CalculateCddClassificationMetrics $classificationMetrics,
        CalculateCddExpirationMetrics $expirationMetrics,
        StoreKriSnapshots $storeSnapshots
    ): int {
        $dates = $this->getDatesToProcess();

        if (empty($dates)) {
            $this->error('No dates to process.');

            return self::FAILURE;
        }

        $dateCount = count($dates);
        $this->info("Processing {$dateCount} date(s)...");
        $this->newLine();

        $totalSnapshots = 0;

        foreach ($dates as $date) {
            $this->info("Calculating snapshots for {$date->toDateString()}...");

            $allSnapshots = [];

            $this->comment('  - Calculating completion metrics...');
            $completionSnapshots = $completionMetrics->execute($date);
            $allSnapshots = array_merge($allSnapshots, $completionSnapshots);
            $completionCount = count($completionSnapshots);
            $this->info("    Generated {$completionCount} completion snapshots");

            $this->comment('  - Calculating classification metrics...');
            $classificationSnapshots = $classificationMetrics->execute($date);
            $allSnapshots = array_merge($allSnapshots, $classificationSnapshots);
            $classificationCount = count($classificationSnapshots);
            $this->info("    Generated {$classificationCount} classification snapshots");

            $this->comment('  - Calculating expiration metrics...');
            $expirationSnapshots = $expirationMetrics->execute($date);
            $allSnapshots = array_merge($allSnapshots, $expirationSnapshots);
            $expirationCount = count($expirationSnapshots);
            $this->info("    Generated {$expirationCount} expiration snapshots");

            $this->comment('  - Storing snapshots to database...');
            $stored = $storeSnapshots->execute($allSnapshots);
            $totalSnapshots += $stored;
            $this->info("    Stored {$stored} snapshots");

            $this->newLine();
        }

        $this->comment("Successfully processed {$totalSnapshots} total snapshots for {$dateCount} date(s).");

        return self::SUCCESS;
    }

    protected function getDatesToProcess(): array
    {
        if ($this->option('backfill-days')) {
            $days = (int) $this->option('backfill-days');
            $dates = [];

            for ($i = $days; $i >= 1; $i--) {
                $dates[] = now()->subDays($i)->startOfDay();
            }

            return $dates;
        }

        if ($this->option('date')) {
            try {
                return [Carbon::parse($this->option('date'))->startOfDay()];
            } catch (\Exception) {
                $this->error("Invalid date format: {$this->option('date')}");

                return [];
            }
        }

        return [now()->subDay()->startOfDay()];
    }
}
