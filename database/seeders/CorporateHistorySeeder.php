<?php

namespace Database\Seeders;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\History;
use Illuminate\Database\Seeder;

class CorporateHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Corporate::query()->chunk(100, function ($corporates) {
            foreach ($corporates as $corporate) {
                History::factory()
                    ->count(fake()->numberBetween(0, 10))
                    ->create([
                        'corporate_id' => $corporate->id,
                    ]);
            }
        });
    }
}
