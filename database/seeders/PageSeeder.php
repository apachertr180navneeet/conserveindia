<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'page_key' => 'home',
                'page_name' => 'Homepage',
                'slug' => '/',
                'subtitle' => 'CIRCULAR ECONOMY IN ACTION',
                'title' => 'Turning Waste Plastic into Dignified Livelihoods',
                'lead_text' => 'Conserve India pioneers patented Handmade Recycled Plastic (HRP), uplifting grassroots waste pickers and transforming consumer waste into high-fashion exports.',
                'banner_image' => 'assets/images/hero-artisan.jpg',
            ],
            [
                'page_key' => 'about-us',
                'page_name' => 'About Us',
                'slug' => 'about-us',
                'subtitle' => 'ORGANIZATIONAL HERITAGE',
                'title' => 'Pioneering Circularity Since 1997',
                'lead_text' => 'Conserve India operates at the intersection of environmental conservation and social justice—diverting urban plastic waste while empowering marginalized waste pickers and refugee women with dignified, employable opportunities.',
                'banner_image' => 'assets/images/hero-artisan.jpg',
            ],
            [
                'page_key' => 'our-work',
                'page_name' => 'Our Work',
                'slug' => 'our-work',
                'subtitle' => 'INITIATIVES & INTERVENTIONS',
                'title' => 'Pioneering Circular Ecology & Social Justice',
                'lead_text' => 'From patented plastic recycling technologies to empowering thousands of informal waste pickers and UNHCR refugee women, explore how we connect waste abatement with human dignity.',
                'banner_image' => 'assets/images/upcycling-innovation.jpg',
            ],
            [
                'page_key' => 'services',
                'page_name' => 'Our Services',
                'slug' => 'services',
                'subtitle' => 'SERVICES & CAPABILITIES',
                'title' => 'Practical ways to work towards a more circular future.',
                'lead_text' => 'Conserve India works with businesses, institutions, communities and learning groups to explore environmental solutions, build skills and create meaningful engagement. Our services bring together our experience in waste, upcycling, training and community programmes.',
                'banner_image' => 'assets/images/belief-sapling.jpg',
            ],
            [
                'page_key' => 'capacity-building',
                'page_name' => 'Capacity Building',
                'slug' => 'capacity-building',
                'subtitle' => 'CAPACITY BUILDING',
                'title' => 'Skills that create opportunities.',
                'lead_text' => 'We work with communities to build practical skills that can support income, confidence and greater independence. Our capacity-building programmes combine technical training with the knowledge people need to make, manage and sell products.',
                'banner_image' => 'assets/images/artisan-livelihoods.jpg',
            ],
            [
                'page_key' => 'sustainable-research-development',
                'page_name' => 'Research & Development (HRP)',
                'slug' => 'sustainable-research-development',
                'subtitle' => 'SUSTAINABLE RESEARCH & DEVELOPMENT',
                'title' => 'Rethinking what discarded materials can become.',
                'lead_text' => 'Material innovation begins by looking at waste differently. Conserve India explores processes that give discarded materials another use and create opportunities for design, production and livelihoods.',
                'banner_image' => 'assets/images/home/slide-material-innovation.jpg',
            ],
            [
                'page_key' => 'advocacy-and-lobbying',
                'page_name' => 'Events & Policy Advocacy',
                'slug' => 'advocacy-and-lobbying',
                'subtitle' => 'ADVOCACY & LOBBYING',
                'title' => 'A circular economy must include the people who make it work.',
                'lead_text' => 'Waste pickers and informal recyclers play an important role in recovering materials, yet their work often remains overlooked in formal systems. Conserve India’s advocacy and engagement work seeks to bring community experience into conversations about waste, environmental responsibility and livelihoods.',
                'banner_image' => 'assets/images/home/slide-community-policy.jpg',
            ],
            [
                'page_key' => 'zero-waste-communities',
                'page_name' => 'Community Programmes',
                'slug' => 'zero-waste-communities',
                'subtitle' => 'COMMUNITY PROGRAMMES',
                'title' => 'Waste solutions work better when communities are part of them.',
                'lead_text' => 'A zero-waste approach is not only about where waste goes. It begins with how materials are used, separated, recovered and reused—and with the people who make those systems work. Conserve India supports community learning and practical approaches that help people understand waste and act on it.',
                'banner_image' => 'assets/images/circular-communities.jpg',
            ],
            [
                'page_key' => 'sustainable-trade',
                'page_name' => 'Sustainable Trade & Lifaffa',
                'slug' => 'sustainable-trade',
                'subtitle' => 'SUSTAINABLE TRADE & LIFAFFA',
                'title' => 'Better products. Better use of materials. More inclusive supply chains.',
                'lead_text' => 'We believe product design and commerce can create value beyond the product itself. Our sustainable trade work connects recovered materials, craft skills and product development with opportunities to reach buyers and markets.',
                'banner_image' => 'assets/images/home/initiative-lifaffa.jpg',
            ],
            [
                'page_key' => 'covid-relief-project-sahyog',
                'page_name' => 'Project Sahyog',
                'slug' => 'covid-relief-project-sahyog',
                'subtitle' => 'PROJECT SAHYOG',
                'title' => 'Project Sahyog: Support when livelihoods were disrupted.',
                'lead_text' => 'During the COVID-19 lockdown, many waste pickers, artisans and informal workers faced sudden loss of income and access to essentials. Project Sahyog was Conserve India’s relief response, mobilising support for communities affected by the crisis.',
                'banner_image' => 'assets/images/home/initiative-swachhta-ki-pahal.jpg',
            ],
            [
                'page_key' => 'latest-updates',
                'page_name' => 'Latest Updates',
                'slug' => 'latest-updates',
                'subtitle' => 'NEWSROOM & ARCHIVE',
                'title' => 'Awards, Stories & Publications',
                'lead_text' => 'Track our latest institutional milestones, field dispatches from artisan ateliers, and research publications shaping circular economy policies across India.',
                'banner_image' => 'assets/images/story-farming.jpg',
            ],
            [
                'page_key' => 'gallery',
                'page_name' => 'Visual Gallery',
                'slug' => 'gallery',
                'subtitle' => 'PROJECT REPOSITORY',
                'title' => 'Gallery of Milestones & Grassroots Action',
                'lead_text' => 'A visual showcase of the foundational initiatives shaping our journey—from patented material discoveries to cooperative waste collectors associations and refugee ateliers.',
                'banner_image' => 'assets/images/product-apron.jpg',
            ],
            [
                'page_key' => 'green-stories',
                'page_name' => 'Green Stories',
                'slug' => 'green-stories',
                'subtitle' => 'DISPATCHES & ESSAYS',
                'title' => 'Green Stories & Field Dispatches',
                'lead_text' => 'In-depth essays, artisan profiles, and circular design methodologies written from our New Delhi ateliers and grassroots communities.',
                'banner_image' => 'assets/images/story-textile.jpg',
            ],
            [
                'page_key' => 'connect-with-us',
                'page_name' => 'Connect With Us',
                'slug' => 'connect-with-us',
                'subtitle' => 'COLLABORATION & SOLIDARITY',
                'title' => 'Connect, Partner & Support',
                'lead_text' => 'Whether you want to partner on circular supply chains, volunteer your creative talents, make a tax-deductible contribution, or visit our Delhi atelier, there is a place for you in our movement.',
                'banner_image' => 'assets/images/story-farming.jpg',
            ],
            [
                'page_key' => 'contact-us',
                'page_name' => 'Contact Us',
                'slug' => 'contact-us',
                'subtitle' => 'GET IN TOUCH',
                'title' => 'Contact Conserve India',
                'lead_text' => 'Inquire about corporate partnerships, wholesale orders, research collaborations, workshop visits, or media interviews.',
                'banner_image' => 'assets/images/hero-artisan.jpg',
            ],
            [
                'page_key' => 'awards-and-recognitions',
                'page_name' => 'Awards & Recognitions',
                'slug' => 'awards-and-recognitions',
                'subtitle' => 'HONOURS & MILESTONES',
                'title' => 'Awards & Recognitions',
                'lead_text' => 'Our work towards environmental conservation, circularity and inclusive livelihoods has received recognition from organisations and institutions that share our commitment to positive social and environmental change.',
                'banner_image' => null,
            ],
            [
                'page_key' => 'annual-reports',
                'page_name' => 'Annual Reports',
                'slug' => 'annual-reports',
                'subtitle' => 'PUBLICATIONS & TRANSPARENCY',
                'title' => 'Annual Reports',
                'lead_text' => 'Explore Conserve India\'s annual reports to learn more about our work, activities, programmes and progress towards environmental conservation and inclusive development.',
                'banner_image' => null,
            ],
        ];

        foreach ($pages as $data) {
            Page::updateOrCreate(
                ['page_key' => $data['page_key']],
                $data
            );
        }
    }
}

