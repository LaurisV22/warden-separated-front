<?php

namespace Database\Seeders;

use App\Domain\Corporate\Models\Corporate;
use App\Domain\Individual\Models\Individual;
use App\Domain\Organization\Models\Organization;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Organization::checkCurrent()
            ? $this->runTenantSpecificSeeders()
            : $this->runLandlordSpecificSeeders();
    }

    public function runTenantSpecificSeeders()
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Individual::factory()->count(100)->create();
        Corporate::factory()->count(50)->create();

        $this->call([
            IndividualQuestionnaireSeeder::class,
            IndividualHistorySeeder::class,
            IndividualSessionSeeder::class,

            CorporateQuestionnaireSeeder::class,
            CorporateHistorySeeder::class,
            CorporateSessionSeeder::class,

            AccountSeeder::class,
            TransactionSeeder::class,

            CddKriDemoSeeder::class,
        ]);
    }

    public function runLandlordSpecificSeeders()
    {
        $this->call([
            OrganizationSeeder::class,
        ]);
    }
}
