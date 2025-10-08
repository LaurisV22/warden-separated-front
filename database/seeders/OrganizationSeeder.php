<?php

namespace Database\Seeders;

use App\Domain\Organization\Models\Organization;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::create([
            'name' => 'Acme Corporation',
            'domain' => 'acme',
            'database' => 'acme',
        ]);
    }
}
