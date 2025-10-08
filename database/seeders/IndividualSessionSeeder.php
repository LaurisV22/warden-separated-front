<?php

namespace Database\Seeders;

use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Session;
use Illuminate\Database\Seeder;

class IndividualSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Individual::query()->chunk(100, function ($individuals) {
            foreach ($individuals as $individual) {
                Session::factory()
                    ->count(fake()->numberBetween(0, 500))
                    ->create([
                        'individual_id' => $individual->id,
                    ]);
            }
        });
    }
}
