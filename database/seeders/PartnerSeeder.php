<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        Partner::truncate();

        $partners = [
            ['name' => 'UNHCR', 'logo' => 'assets/images/partners/verified/unhcr.png', 'url' => 'https://www.unhcr.org/', 'order' => 1],
            ['name' => 'MADE51', 'logo' => 'assets/images/partners/verified/made51.png', 'url' => 'https://www.made51.org/', 'order' => 2],
            ['name' => 'World Fair Trade Organisation (WFTO)', 'logo' => 'assets/images/partners/verified/wfto.png', 'url' => 'https://wfto.com/', 'order' => 3],
            ['name' => 'WFTO Asia', 'logo' => 'assets/images/partners/verified/wfto-asia.jpeg', 'url' => 'https://wfto-asia.com/', 'order' => 4],
            ['name' => 'International Trade Centre (ITC)', 'logo' => 'assets/images/partners/verified/itc.svg', 'url' => null, 'order' => 5],
            ['name' => 'Utrecht University', 'logo' => 'assets/images/partners/verified/utrecht-university.svg', 'url' => 'https://www.uu.nl/en', 'order' => 6],
            ['name' => 'European Commission', 'logo' => 'assets/images/partners/verified/european-commission.svg', 'url' => null, 'order' => 7],
            ['name' => 'Fair Trade Advocacy Office', 'logo' => 'assets/images/partners/verified/fair-trade-advocacy-office.svg', 'url' => null, 'order' => 8],
            ['name' => 'Ashoka', 'logo' => 'assets/images/partners/verified/ashoka.png', 'url' => 'https://www.ashoka.org/', 'order' => 9],
            ['name' => 'British Council', 'logo' => 'assets/images/partners/verified/british-council.svg', 'url' => null, 'order' => 10],
            ['name' => 'University of the Arts London (UAL)', 'logo' => 'assets/images/partners/verified/ual.svg', 'url' => 'https://www.arts.ac.uk/', 'order' => 11],
            ['name' => 'Khadi London', 'logo' => 'assets/images/partners/verified/khadi-london.png', 'url' => 'https://khadi.london/', 'order' => 12],
            ['name' => 'Perrier', 'logo' => 'assets/images/partners/verified/perrier.svg', 'url' => null, 'order' => 13],
            ['name' => 'Precious Plastic', 'logo' => 'assets/images/partners/verified/precious-plastic.png', 'url' => null, 'order' => 14],
            ['name' => 'WASP', 'logo' => 'assets/images/partners/verified/wasp.svg', 'url' => null, 'order' => 15],
        ];

        foreach ($partners as $partner) {
            Partner::create(array_merge(['is_active' => true], $partner));
        }
    }
}
