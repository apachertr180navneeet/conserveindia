<?php

namespace Database\Seeders;

use App\Models\ImpactMetric;
use Illuminate\Database\Seeder;

class ImpactMetricSeeder extends Seeder
{
    public function run(): void
    {
        ImpactMetric::truncate();

        $metrics = [
            [
                'value' => 360,
                'suffix' => '',
                'unit' => 'Tonnes',
                'label' => 'Tonnes of plastic upcycled to date',
                'period' => 'Cumulative Impact',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'value' => 2800,
                'suffix' => '',
                'unit' => 'People',
                'label' => 'Number of people trained in upcycling processes',
                'period' => 'Capacity Building',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'value' => 150,
                'suffix' => '%',
                'unit' => 'Income Growth',
                'label' => 'Percentage increase in income of waste pickers',
                'period' => 'Livelihood Upliftment',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'value' => 24000,
                'suffix' => '',
                'unit' => 'kg / year',
                'label' => 'Kilograms of plastic recycled per year',
                'period' => 'Annual Recovery',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'value' => 3600,
                'suffix' => '',
                'unit' => 'Bags / year',
                'label' => 'Plastic bags upcycled per year',
                'period' => 'Annual Upcycling',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'value' => 53000,
                'suffix' => '',
                'unit' => 'kg CO₂',
                'label' => 'Kilograms of CO₂ avoided',
                'period' => 'Climate Impact',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($metrics as $metric) {
            ImpactMetric::create($metric);
        }
    }
}
