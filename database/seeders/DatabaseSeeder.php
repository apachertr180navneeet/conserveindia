<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            ConserveCmsSeeder::class,
            InitiativeSeeder::class,
            PageSeoSeeder::class,
            PageSeeder::class,
            AwardSeeder::class,
            AnnualReportSeeder::class,
            ImpactMetricSeeder::class,
            PartnerSeeder::class,
            TeamMemberSeeder::class,
        ]);
    }
}
