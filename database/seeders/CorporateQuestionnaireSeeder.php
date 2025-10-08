<?php

namespace Database\Seeders;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Questionnaire;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CorporateQuestionnaireSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Corporate::query()->chunk(100, function ($corporates) {
            foreach ($corporates as $corporate) {
                Questionnaire::factory()
                    ->count(1)
                    ->create([
                        'corporate_id' => $corporate->id,
                    ]);
            }
        });
    }
}
