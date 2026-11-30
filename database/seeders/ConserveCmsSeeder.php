<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Initiative;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\NewsArticle;

class ConserveCmsSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@conserveindia.org'],
            [
                'name' => 'Conserve Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Settings
        $settings = [
            'site_title' => 'Conserve India',
            'contact_email' => 'info@conserveindia.org',
            'contact_phone' => '+91 98100 12345',
            'contact_address' => 'Conserve HRP, New Delhi, India',
            'facebook_url' => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com/conserveindia',
            'linkedin_url' => 'https://linkedin.com',
            'youtube_url' => 'https://youtube.com',
            'about_intro_lead' => 'Conserve India operates at the intersection of environmental conservation and social justice—diverting urban plastic waste while empowering marginalized waste pickers and refugee women with dignified, employable opportunities.',
            'impact_plastic_tons' => '500+ Tons',
            'impact_ragpickers' => '3,000+',
            'impact_women_trained' => '100+',
            'impact_retail_partners' => '1,000+',
        ];
        foreach ($settings as $key => $val) {
            Setting::set($key, $val);
        }

        // 3. Sliders
        Slider::truncate();
        Slider::create([
            'tag' => 'CIRCULAR LIVELIHOODS',
            'title' => 'Circular Livelihoods',
            'subtitle' => 'Skills, production opportunities and market connections can help communities build more secure livelihoods. We work with waste pickers, artisans and other community groups to develop skills and create products from recovered materials.',
            'button_text' => 'Explore Livelihood Programmes',
            'button_link' => 'capacity-building',
            'secondary_button_text' => null,
            'secondary_button_link' => null,
            'image' => 'assets/images/home/slide-circular-livelihoods.jpg',
            'order' => 1,
            'is_active' => true,
        ]);
        Slider::create([
            'tag' => 'MATERIAL INNOVATION',
            'title' => 'Material Innovation',
            'subtitle' => 'We explore ways to make discarded materials useful again. Our Handmade Recycled Plastic (HRP) process converts selected plastic waste into a material that can be used to make accessories and other products.',
            'button_text' => 'Explore Research & Development',
            'button_link' => 'sustainable-research-development',
            'secondary_button_text' => null,
            'secondary_button_link' => null,
            'image' => 'assets/images/home/slide-material-innovation.jpg',
            'order' => 2,
            'is_active' => true,
        ]);
        Slider::create([
            'tag' => 'COMMUNITY & POLICY',
            'title' => 'Community & Policy',
            'subtitle' => 'A circular economy needs systems that include the people who collect, sort and recover materials. We work with communities, institutions and partners to support awareness, training and more inclusive approaches to waste management.',
            'button_text' => 'Explore Advocacy & Community Work',
            'button_link' => 'advocacy-and-lobbying',
            'secondary_button_text' => null,
            'secondary_button_link' => null,
            'image' => 'assets/images/home/slide-community-policy.jpg',
            'order' => 3,
            'is_active' => true,
        ]);

        // 4. Initiatives (Seed 17 Dynamic Gallery Initiatives)
        $this->call(InitiativeSeeder::class);

        // 5. Services
        Service::truncate();
        Service::create([
            'title' => 'Consulting & Advisory',
            'description' => 'Diagnostic waste stream audits, corporate zero-waste roadmaps, and Extended Producer Responsibility (EPR) compliance support.',
            'image' => 'assets/images/plastic-bottles-sorting.jpg',
            'action_text' => 'Learn More &rarr;',
            'link' => 'services#consulting',
            'order' => 1,
            'is_active' => true,
        ]);
        Service::create([
            'title' => 'Events & Outreach',
            'description' => 'Community environmental campaigns, interactive schools upcycling drives, corporate CSR zero-waste days, and seminars.',
            'image' => 'assets/images/story-farming.jpg',
            'action_text' => 'Learn More &rarr;',
            'link' => 'services#events-outreach',
            'order' => 2,
            'is_active' => true,
        ]);
        Service::create([
            'title' => 'Education & Training',
            'description' => 'Youth design incubator, artisan stitching labs, micro-enterprise training for waste collectors, and vocational workshops.',
            'image' => 'assets/images/artisan-livelihoods.jpg',
            'action_text' => 'Learn More &rarr;',
            'link' => 'services#education-training',
            'order' => 3,
            'is_active' => true,
        ]);
        Service::create([
            'title' => 'Stay & Learn: Immersion Tours',
            'description' => 'Hands-on circular design workshops, informal sector waste mapping tours, eco-stay experiences, and live factory ateliers.',
            'image' => 'assets/images/circular-communities.jpg',
            'action_text' => 'Learn More &rarr;',
            'link' => 'services#immersion-tours',
            'order' => 4,
            'is_active' => true,
        ]);

        // 6. Testimonials
        Testimonial::truncate();
        Testimonial::create([
            'author' => 'Mitos Urgel',
            'designation' => 'President, World Fair Trade Organization, Asia',
            'quote' => 'Conserve India has made a significant difference in the lives of the marginalised people as well as in preserving our environment. We support them in their endeavours!',
            'logo' => null,
            'order' => 1,
            'is_active' => true,
        ]);
        Testimonial::create([
            'author' => 'Stacey Edgar',
            'designation' => 'Principal, Stacey Edgar Consulting, LLC, USA',
            'quote' => 'I have known the team at Conserve India since 2006 and have the utmost respect for their creativity and dedication to solving both environmental and social problems for society. Together, we have been able to sell their products nationwide in the US through corporate partners including Whole Foods Market and to over 1,000 independent retailers.',
            'logo' => null,
            'order' => 2,
            'is_active' => true,
        ]);
        Testimonial::create([
            'author' => 'Jeremy Price',
            'designation' => 'Shared Earth, UK',
            'quote' => 'Conserve is at the forefront of bringing positive change in India to tackle the problem of plastic waste. They are doing an excellent job.',
            'logo' => null,
            'order' => 3,
            'is_active' => true,
        ]);

        // 8. News / Updates
        NewsArticle::truncate();
        NewsArticle::create([
            'title' => 'Scaling Plastic Upcycling Across Northern India',
            'slug' => 'scaling-plastic-upcycling-across-northern-india',
            'category' => 'Research & Innovation',
            'summary' => 'How patented thermal compression is preventing hundreds of tons of single-use polybags from entering Delhi landfills each year.',
            'content' => 'Conserve India continues to expand its patented Handmade Recycled Plastic technology to support circular economy goals across Indian municipalities...',
            'image' => 'assets/images/plastic-bottles-sorting2.jpg',
            'published_date' => now()->subDays(5),
            'is_active' => true,
        ]);
        NewsArticle::create([
            'title' => 'UNHCR Collaboration: Empowering Refugee Artisans',
            'slug' => 'unhcr-collaboration-empowering-refugee-artisans',
            'category' => 'Artisan Stories',
            'summary' => 'Through Project Akseer, Afghan refugee women in New Delhi receive vocational tailoring training and earn sustainable, fair wages.',
            'content' => 'In close partnership with UNHCR, Conserve India has established sustainable training workshops that bridge emergency relief and long-term economic independence...',
            'image' => 'assets/images/artisan-livelihoods.jpg',
            'published_date' => now()->subDays(12),
            'is_active' => true,
        ]);
    }
}

