<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        TeamMember::truncate();

        $members = [
            [
                'name' => 'Anita Ahuja',
                'role' => 'Co-Founder & Creative Director',
                'bio' => 'Pioneer of patented HRP technology, artist, designer, and social activist leading material research and artisan ateliers.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Shalabh Ahuja',
                'role' => 'Co-Founder & Strategy Lead',
                'bio' => 'Environmental engineer driving corporate partnerships, policy advocacy, waste diagnostic audits, and EPR frameworks.',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Atelier Master Team',
                'role' => 'Design, Cutting & Stitching',
                'bio' => 'Veteran craft leads mentoring batches of informal waste pickers and UNHCR refugees in high-precision upcycled fashion.',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Community Mobilizers',
                'role' => 'Field & Association Leads',
                'bio' => 'Managing the Delhi/Haryana Waste Collectors Association, health camps, and women\'s financial literacy sessions.',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::create($member);
        }
    }
}
