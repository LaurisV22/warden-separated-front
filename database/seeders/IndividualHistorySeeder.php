<?php

namespace Database\Seeders;

use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\History;
use Illuminate\Database\Seeder;

class IndividualHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Individual::query()->chunk(100, function ($individuals) {
            foreach ($individuals as $individual) {
                History::factory()
                    ->count(fake()->numberBetween(0, 10))
                    ->create([
                        'individual_id' => $individual->id,
                    ]);
            }
        });
    }
}
