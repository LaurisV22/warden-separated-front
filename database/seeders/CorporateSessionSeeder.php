<?php

namespace Database\Seeders;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Corporate\Models\Session;
use Illuminate\Database\Seeder;

class CorporateSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Corporate::query()->chunk(100, function ($corporates) {
            foreach ($corporates as $corporate) {
                Session::factory()
                    ->count(fake()->numberBetween(0, 500))
                    ->create([
                        'corporate_id' => $corporate->id,
                    ]);
            }
        });
    }
}
