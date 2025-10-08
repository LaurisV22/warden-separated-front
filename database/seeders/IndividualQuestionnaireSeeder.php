<?php

namespace Database\Seeders;

use App\Domain\Individual\Models\Individual;
use App\Domain\Individual\Models\Questionnaire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IndividualQuestionnaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Individual::query()->chunk(100, function ($individuals) {
            foreach ($individuals as $individual) {
                Questionnaire::factory()
                    ->count(1)
                    ->create([
                        'individual_id' => $individual->id,
                    ]);
            }
        });
    }
}
