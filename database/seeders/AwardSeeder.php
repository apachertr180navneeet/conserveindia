<?php

namespace Database\Seeders;

use App\Models\Award;
use Illuminate\Database\Seeder;

class AwardSeeder extends Seeder
{
    public function run(): void
    {
        Award::truncate();

        $awards = [
            ['title' => 'Sustainable Product Innovation Award', 'awarding_organisation' => 'CASCA (Climate Action & Sustainability Conference & Awards)', 'year' => 2024, 'era' => '2020-2024', 'order' => 1],
            ['title' => 'Textile Sustainability Awards 2024, 1st Runner up, Best Alternate Materials Use', 'awarding_organisation' => 'Ministry of Textile and CITI', 'year' => 2024, 'era' => '2020-2024', 'order' => 2],
            ['title' => 'Awarded for Contribution to the Environment, Kashmir', 'awarding_organisation' => 'The Indian Army', 'year' => 2023, 'era' => '2020-2024', 'order' => 3],
            ['title' => 'Winner for Circular Economy - Non Profit Category', 'awarding_organisation' => 'FICCI', 'year' => 2022, 'era' => '2020-2024', 'image' => 'assets/images/awards/ficci-circular-economy-award-2022.png', 'order' => 4],
            ['title' => 'Winner for Circular Economy - Non Profit Category', 'awarding_organisation' => 'International Council of Circular Economy and Niti Aayog', 'year' => 2022, 'era' => '2020-2024', 'order' => 5],
            ['title' => 'Winner in Community Engagement', 'awarding_organisation' => 'UN Women', 'year' => 2021, 'era' => '2020-2024', 'order' => 6],
            ['title' => 'Winner Green Skills Challenge', 'awarding_organisation' => 'Ashoka and HSBC', 'year' => 2021, 'era' => '2020-2024', 'order' => 7],
            ['title' => 'Top 50 Last Mile Covid Responders', 'awarding_organisation' => 'World Economic Forum', 'year' => 2021, 'era' => '2020-2024', 'order' => 8],
            ['title' => 'Runner Up in Youth Leadership Category', 'awarding_organisation' => 'UN Women', 'year' => 2021, 'era' => '2020-2024', 'order' => 9],
            ['title' => 'Fair Trade Ambassador', 'awarding_organisation' => 'World Fair Trade Organization', 'year' => 2021, 'era' => '2020-2024', 'order' => 10],
            ['title' => 'Top 20 Industry Disruptor Sustainable Businesses in India', 'awarding_organisation' => 'The DO School and UN Women', 'year' => 2020, 'era' => '2020-2024', 'order' => 11],
            ['title' => 'Social Enterprise Creation Training', 'awarding_organisation' => 'International Labour Organization', 'year' => 2020, 'era' => '2020-2024', 'order' => 12],
            ['title' => 'Top Brand at Circular Design Challenge', 'awarding_organisation' => 'Lakme Fashion Week', 'year' => 2019, 'era' => '2015-2019', 'order' => 13],
            ['title' => 'Incubated at Nexus, American Center', 'awarding_organisation' => 'ACIR and US State Department', 'year' => 2019, 'era' => '2015-2019', 'order' => 14],
            ['title' => 'Social brand', 'awarding_organisation' => 'Power Brands - Bharatiya Manavta Vikas Puruskar', 'year' => 2018, 'era' => '2015-2019', 'order' => 15],
            ['title' => 'Fellowship for Environmental Impact', 'awarding_organisation' => 'Earthwatch Institute and Fair Trade Forum-India', 'year' => 2018, 'era' => '2015-2019', 'order' => 16],
            ['title' => 'Certification for Livelihoods Training', 'awarding_organisation' => 'UNHCR', 'year' => 2018, 'era' => '2015-2019', 'order' => 17],
            ['title' => 'Spark Strategy Award', 'awarding_organisation' => 'C&A Foundation', 'year' => 2017, 'era' => '2015-2019', 'order' => 18],
            ['title' => 'Mentor of Change', 'awarding_organisation' => 'Atal Tinkering Lab, Niti Aayog, Government of India', 'year' => 2017, 'era' => '2015-2019', 'order' => 19],
            ['title' => 'Spark Strategy Award', 'awarding_organisation' => 'C&A Foundation', 'year' => 2017, 'era' => '2015-2019', 'order' => 20],
            ['title' => 'ISO 9001:2008', 'awarding_organisation' => 'Otabu Certification Ltd, UK', 'year' => 2015, 'era' => '2015-2019', 'order' => 21],
            ['title' => 'Best Upcycled Material', 'awarding_organisation' => 'Consortium of Green fashion', 'year' => 2013, 'era' => '2000-2013', 'order' => 22],
            ['title' => 'Contribution to Green Fashion', 'awarding_organisation' => 'Consortium of Green fashion', 'year' => 2013, 'era' => '2000-2013', 'order' => 23],
            ['title' => 'Case Study', 'awarding_organisation' => 'Sitaram Rao Livelihoods India', 'year' => 2012, 'era' => '2000-2013', 'order' => 24],
            ['title' => 'Letter of Appreciation', 'awarding_organisation' => 'William Jefferson Clinton', 'year' => 2012, 'era' => '2000-2013', 'order' => 25],
            ['title' => 'Top 100 small businesses of the Year', 'awarding_organisation' => 'Franchise India', 'year' => 2011, 'era' => '2000-2013', 'order' => 26],
            ['title' => 'Award for women empowerment', 'awarding_organisation' => 'Dr. Sadhna International Trust', 'year' => 2010, 'era' => '2000-2013', 'order' => 27],
            ['title' => 'Contribution to Environment', 'awarding_organisation' => 'Plast India Foundation', 'year' => 2009, 'era' => '2000-2013', 'order' => 28],
            ['title' => 'Best Green Material', 'awarding_organisation' => 'Hong Kong Leather Fair', 'year' => 2008, 'era' => '2000-2013', 'order' => 29],
            ['title' => 'Member', 'awarding_organisation' => 'Fair Trade Forum, India', 'year' => 2006, 'era' => '2000-2013', 'order' => 30],
            ['title' => 'Member Clean Air Initiative', 'awarding_organisation' => 'Clean Air Initiative - Asia Centre, United Nations', 'year' => 2004, 'era' => '2000-2013', 'order' => 31],
            ['title' => 'Best Upcycling Initiative', 'awarding_organisation' => 'Plast India Foundation', 'year' => 2000, 'era' => '2000-2013', 'order' => 32],
        ];

        foreach ($awards as $item) {
            Award::create(array_merge([
                'image' => null,
                'is_active' => true,
            ], $item));
        }
    }
}
