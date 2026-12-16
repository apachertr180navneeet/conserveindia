<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\Initiative;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\NewsArticle;
use App\Models\Inquiry;
use App\Models\PageSeo;
use App\Models\Page;
use App\Models\Award;
use App\Models\AnnualReport;
use App\Models\ImpactMetric;
use App\Models\Partner;
use App\Models\ServiceCategory;
use App\Models\ServiceItem;
use App\Models\TeamMember;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use App\Models\WorkSubcategory;

class WebsiteController extends Controller
{
    private function getSettings()
    {
        return Setting::all()->pluck('value', 'key');
    }

    private function getPage($pageKey, $defaultTitle = null, $defaultSubtitle = null, $defaultLead = null)
    {
        try {
            $page = Page::where('page_key', $pageKey)->orWhere('slug', ltrim($pageKey, '/'))->first();
            if ($page) {
                if ($page->page_key !== 'home' && !$page->is_active) {
                    abort(404);
                }
                return $page;
            }
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            throw $e;
        } catch (\Throwable $e) {}

        return (object)[
            'page_key' => $pageKey,
            'page_name' => ucfirst(str_replace('-', ' ', $pageKey)),
            'slug' => $pageKey,
            'subtitle' => $defaultSubtitle,
            'title' => $defaultTitle,
            'lead_text' => $defaultLead,
            'content' => null,
            'banner_image' => null,
            'is_active' => true,
        ];
    }

    private function getSeo($pageKey, $defaultTitle = null, $defaultDesc = null)
    {
        try {
            $seo = PageSeo::where('page_key', $pageKey)->orWhere('url_path', '/' . ltrim($pageKey, '/'))->first();
            if ($seo) {
                return $seo;
            }
        } catch (\Throwable $e) {}

        return (object)[
            'meta_title' => $defaultTitle ?? 'Conserve India — Circular Economy & Artisan Livelihoods',
            'meta_description' => $defaultDesc ?? 'Conserve India transforms urban plastic waste into patented materials and empowers informal waste pickers and refugee women.',
            'meta_keywords' => '',
            'og_title' => $defaultTitle ?? 'Conserve India',
            'og_description' => $defaultDesc ?? '',
            'og_image' => 'assets/images/conserve-logo.png',
            'robots' => 'index, follow',
            'canonical_url' => url()->current(),
            'schema_markup' => null,
        ];
    }

    public function home()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('home');
        $page = $this->getPage('home', 'Turning Waste Plastic into Dignified Livelihoods', 'CIRCULAR ECONOMY IN ACTION');
        $sliders = Slider::where('is_active', true)->orderBy('order')->get();
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->take(5)->get();
        $featuredWorkCategories = WorkCategory::where('is_active', true)
            ->with(['items' => fn ($q) => $q->where('is_active', true)->orderBy('order')])
            ->orderBy('order')
            ->get();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();
        $newsArticles = NewsArticle::where('is_active', true)->latest()->take(3)->get();
        try {
            $impactMetrics = ImpactMetric::where('is_active', true)->orderBy('order')->get();
        } catch (\Throwable $e) {
            $impactMetrics = collect();
        }
        try {
            $partners = Partner::where('is_active', true)->orderBy('order')->get();
        } catch (\Throwable $e) {
            $partners = collect();
        }

        return view('website.home', compact('settings', 'seo', 'page', 'sliders', 'initiatives', 'featuredWorkCategories', 'services', 'testimonials', 'newsArticles', 'impactMetrics', 'partners'));
    }

    public function about()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('about-us', 'About Us — Conserve India | Our Mission, Founders & Heritage');
        $page = $this->getPage('about-us', 'Pioneering Circularity Since 1997', 'ORGANIZATIONAL HERITAGE', 'Conserve India operates at the intersection of environmental conservation and social justice—diverting urban plastic waste while empowering marginalized waste pickers and refugee women with dignified, employable opportunities.');
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();
        $recentStories = NewsArticle::where('is_active', true)->latest()->take(3)->get();
        try {
            $impactMetrics = ImpactMetric::where('is_active', true)->orderBy('order')->get();
        } catch (\Throwable $e) {
            $impactMetrics = collect();
        }
        try {
            $teamMembers = TeamMember::where('is_active', true)->orderBy('order')->get();
        } catch (\Throwable $e) {
            $teamMembers = collect();
        }

        return view('website.about-us', compact('settings', 'seo', 'page', 'testimonials', 'initiatives', 'recentStories', 'impactMetrics', 'teamMembers'));
    }

    public function services()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('services');
        $page = $this->getPage('services', 'Practical ways to work towards a more circular future.', 'SERVICES & CAPABILITIES', 'Conserve India works with businesses, institutions, communities and learning groups to explore environmental solutions, build skills and create meaningful engagement. Our services bring together our experience in waste, upcycling, training and community programmes.');
        $serviceItems = ServiceItem::where('is_active', true)
            ->orderBy('order')
            ->latest('id')
            ->get();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();

        return view('website.services', compact('settings', 'seo', 'page', 'serviceItems', 'services', 'testimonials'));
    }

    /**
     * Show single Service Item Detail Page by slug.
     */
    public function serviceDetail(string $slug)
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('services');
        $allServices = ServiceItem::where('is_active', true)
            ->orderBy('order')
            ->latest('id')
            ->get();

        $service = $allServices->first(fn ($s) => $s->resolved_slug === $slug || $s->slug === $slug);
        abort_if(!$service, 404);

        $relatedServices = $allServices->where('id', '!=', $service->id)->take(3);

        return view('website.service-detail', compact('settings', 'seo', 'service', 'relatedServices'));
    }

    public function ourWork()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('our-work');
        $page = $this->getPage('our-work', 'Pioneering Circular Ecology & Social Justice', 'INITIATIVES & INTERVENTIONS', 'From patented plastic recycling technologies to empowering thousands of informal waste pickers and UNHCR refugee women, explore how we connect waste abatement with human dignity.');
        $workCategories = WorkCategory::where('is_active', true)
            ->with([
                'subcategories' => fn ($q) => $q->where('is_active', true)->orderBy('order'),
                'items' => fn ($q) => $q->where('is_active', true)->orderBy('order')->latest('id'),
                'workItems' => fn ($q) => $q->where('is_active', true)->orderBy('order')->latest('id'),
            ])
            ->orderBy('order')
            ->get();
        $workItems = WorkItem::where('is_active', true)
            ->with(['category', 'categories', 'subcategory'])
            ->orderBy('order')
            ->latest('id')
            ->get();
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();
        $recentStories = NewsArticle::where('is_active', true)->latest()->take(3)->get();
        try {
            $impactMetrics = ImpactMetric::where('is_active', true)->orderBy('order')->get();
        } catch (\Throwable $e) {
            $impactMetrics = collect();
        }

        return view('website.our-work', compact('settings', 'seo', 'page', 'workCategories', 'workItems', 'initiatives', 'testimonials', 'recentStories', 'impactMetrics'));
    }

    /**
     * Level 1 -> Level 2: Show Subcategories (and direct items if any) for a Work Category slug.
     */
    public function ourWorkCategory(string $categorySlug)
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('our-work');
        $category = WorkCategory::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $subcategories = WorkSubcategory::where('work_category_id', $category->id)
            ->where('is_active', true)
            ->with(['items' => fn ($q) => $q->where('is_active', true)->orderBy('order')->latest('id')])
            ->orderBy('order')
            ->get();

        $directItems = WorkItem::where(function ($q) use ($category) {
            $q->where('work_category_id', $category->id)
                ->orWhereHas('categories', fn ($cq) => $cq->where('work_categories.id', $category->id));
        })
            ->whereNull('work_subcategory_id')
            ->where('is_active', true)
            ->orderBy('order')
            ->latest('id')
            ->get();

        return view('website.our-work-category', compact('settings', 'seo', 'category', 'subcategories', 'directItems'));
    }

    /**
     * Level 2 -> Level 3: Show all Work Items for a Subcategory slug.
     */
    public function ourWorkSubcategory(string $categorySlug, string $subcategorySlug)
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('our-work');
        $category = WorkCategory::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $subcategory = WorkSubcategory::where('work_category_id', $category->id)
            ->where('slug', $subcategorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $items = WorkItem::where('work_category_id', $category->id)
            ->where('work_subcategory_id', $subcategory->id)
            ->where('is_active', true)
            ->orderBy('order')
            ->latest('id')
            ->get();

        return view('website.our-work-subcategory', compact('settings', 'seo', 'category', 'subcategory', 'items'));
    }

    /**
     * Level 3 -> Level 4: Show single Work Item Detail Page by slug.
     */
    public function ourWorkDetail(string $categorySlug, string $subcategorySlug, string $itemSlug)
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('our-work');
        $category = WorkCategory::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $subcategory = null;
        if ($subcategorySlug !== 'general') {
            $subcategory = WorkSubcategory::where('work_category_id', $category->id)
                ->where('slug', $subcategorySlug)
                ->where('is_active', true)
                ->firstOrFail();
        }

        $itemsQuery = WorkItem::with(['category', 'categories'])
            ->where(function ($q) use ($category) {
                $q->where('work_category_id', $category->id)
                    ->orWhereHas('categories', fn ($cq) => $cq->where('work_categories.id', $category->id));
            })
            ->where('is_active', true);

        if ($subcategory) {
            $itemsQuery->where('work_subcategory_id', $subcategory->id);
        } else {
            $itemsQuery->whereNull('work_subcategory_id');
        }

        $candidates = $itemsQuery->orderBy('order')->get();
        $item = $candidates->first(fn ($w) => $w->resolved_slug === $itemSlug || $w->slug === $itemSlug);
        abort_if(!$item, 404);

        $relatedItems = $candidates->where('id', '!=', $item->id)->take(3);

        return view('website.our-work-detail', compact('settings', 'seo', 'category', 'subcategory', 'item', 'relatedItems'));
    }

    public function capacityBuilding()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('capacity-building');
        $page = $this->getPage('capacity-building', 'Empowering Grassroots Recyclers & Refugee Artisans', 'LIVELIHOOD RESTORATION', 'Transitioning informal ragpickers and UNHCR Afghan refugees into skilled craftspeople through certified vocational training, fair living wages, and health support.');
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();
        return view('website.capacity-building', compact('settings', 'seo', 'page', 'initiatives'));
    }

    public function sustainableResearch()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('sustainable-research-development');
        $page = $this->getPage('sustainable-research-development', 'Patented Handmade Recycled Plastic (HRP)', 'MATERIAL SCIENCE INNOVATION', 'Our proprietary thermal-compression technology turns post-consumer plastic bags into chemical-free, leather-like sustainable textiles.');
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();
        return view('website.sustainable-research-development', compact('settings', 'seo', 'page', 'initiatives'));
    }

    public function advocacy()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('advocacy-and-lobbying');
        $page = $this->getPage('advocacy-and-lobbying', 'A circular economy must include the people who make it work.', 'POLICY ADVOCACY & OUTREACH', 'Waste pickers and informal recyclers play an important role in recovering materials, yet their work often remains overlooked in formal systems. Conserve India\'s advocacy and engagement work seeks to bring community experience into conversations about waste, environmental responsibility and livelihoods.');
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();
        return view('website.advocacy-and-lobbying', compact('settings', 'seo', 'page', 'initiatives'));
    }

    public function communityProgrammes()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('zero-waste-communities', 'Community Programmes & Awareness — Conserve India', 'Waste solutions work better when communities are part of them. Conserve India supports community learning and practical zero-waste action.');
        $page = $this->getPage('zero-waste-communities', 'Waste solutions work better when communities are part of them.', 'COMMUNITY PROGRAMMES', 'A zero-waste approach is not only about where waste goes. It begins with how materials are used, separated, recovered and reused—and with the people who make those systems work. Conserve India supports community learning and practical approaches that help people understand waste and act on it.');
        return view('website.community-programmes', compact('settings', 'seo', 'page'));
    }

    public function sustainableTrade()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('sustainable-trade');
        $page = $this->getPage('sustainable-trade', 'Global Fair Trade & Ethical B2B Supply Chains', 'FAIR TRADE EXPORTS', 'Supplying certified eco-design products to Whole Foods Market nationwide and over 1,000 independent retailers across the US, UK, and Europe.');
        $initiatives = Initiative::where('is_active', true)->orderBy('order')->get();
        return view('website.sustainable-trade', compact('settings', 'seo', 'page', 'initiatives'));
    }

    public function covidRelief()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('covid-relief-project-sahyog');
        $page = $this->getPage('covid-relief-project-sahyog', 'Project Sahyog: Emergency Community Relief', 'CRISIS RESPONSE', 'Ranked in India\'s top 50 COVID-19 last-mile emergency responders, providing community kitchens, dry rations, and health support to waste-picking colonies.');
        return view('website.covid-relief-project-sahyog', compact('settings', 'seo', 'page'));
    }

    public function latestUpdates()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('latest-updates');
        $page = $this->getPage('latest-updates', 'Awards, Stories & Publications', 'NEWSROOM & ARCHIVE', 'Track our latest institutional milestones, field dispatches from artisan ateliers, and research publications shaping circular economy policies across India.');
        $newsArticles = NewsArticle::where('is_active', true)->latest()->paginate(9);
        try {
            $awards = Award::where('is_active', true)->orderByDesc('year')->orderBy('order')->take(4)->get();
        } catch (\Throwable $e) {
            $awards = collect();
        }
        try {
            $reports = AnnualReport::where('is_active', true)->orderByDesc('reporting_year')->orderBy('order')->take(4)->get();
        } catch (\Throwable $e) {
            $reports = collect();
        }
        return view('website.latest-updates', compact('settings', 'seo', 'page', 'newsArticles', 'awards', 'reports'));
    }

    public function awardsAndRecognitions()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('awards-and-recognitions', 'Awards & Recognitions | Conserve India', 'Explore the awards and recognitions received by Conserve India for its work in environmental conservation, circularity and inclusive livelihoods.');
        $page = $this->getPage('awards-and-recognitions', 'Awards & Recognitions', 'HONOURS & MILESTONES', 'Our work towards environmental conservation, circularity and inclusive livelihoods has received recognition from organisations and institutions that share our commitment to positive social and environmental change.');
        try {
            $awards = Award::where('is_active', true)->orderByDesc('year')->orderBy('order')->get();
        } catch (\Throwable $e) {
            $awards = collect();
        }
        return view('website.awards-and-recognitions', compact('settings', 'seo', 'page', 'awards'));
    }

    public function annualReports()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('annual-reports', 'Annual Reports | Conserve India', 'Access Conserve India\'s annual reports and learn about its programmes, activities and progress.');
        $page = $this->getPage('annual-reports', 'Annual Reports', 'PUBLICATIONS & TRANSPARENCY', 'Explore Conserve India\'s annual reports to learn more about our work, activities, programmes and progress towards environmental conservation and inclusive development.');
        try {
            $reports = AnnualReport::where('is_active', true)->orderByDesc('reporting_year')->orderBy('order')->get();
        } catch (\Throwable $e) {
            $reports = collect();
        }
        return view('website.annual-reports', compact('settings', 'seo', 'page', 'reports'));
    }

    public function gallery()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('gallery');
        $page = $this->getPage('gallery', 'Gallery of Milestones & Grassroots Action', 'PROJECT REPOSITORY', 'A visual showcase of the foundational initiatives shaping our journey—from patented material discoveries to cooperative waste collectors associations and refugee ateliers.');

        $workCategories = WorkCategory::where('is_active', true)
            ->orderBy('order')
            ->get();

        $workItems = WorkItem::where('is_active', true)
            ->where(function ($q) {
                $q->whereHas('category', fn ($cq) => $cq->where('is_active', true))
                    ->orWhereHas('categories', fn ($cq) => $cq->where('is_active', true));
            })
            ->with(['category', 'categories', 'subcategory'])
            ->orderBy('order')
            ->latest('id')
            ->get();

        $photos = collect();

        foreach ($workItems as $wItem) {
            $assignedCategories = $wItem->all_categories->where('is_active', true);
            foreach ($assignedCategories as $wCat) {
                foreach ($wItem->image_urls as $imgUrl) {
                    $photos->push([
                        'category' => $wCat->slug,
                        'tag' => $wCat->name,
                        'title' => $wItem->heading,
                        'image' => $imgUrl,
                    ]);
                }
            }
        }

        if ($photos->isEmpty()) {
            foreach ($workCategories as $wCat) {
                if ($wCat->thumbnail_url) {
                    $photos->push([
                        'category' => $wCat->slug,
                        'tag' => $wCat->name,
                        'title' => $wCat->name,
                        'image' => $wCat->thumbnail_url,
                    ]);
                }
            }
        }

        if ($photos->isNotEmpty()) {
            $projects = $photos;
            $categoryDefinitions = $workCategories->pluck('name', 'slug')->toArray();
        } else {
            $dbInitiatives = Initiative::where('is_active', true)->orderBy('order')->get();
            $projects = $dbInitiatives->isNotEmpty() ? $dbInitiatives : collect($this->getGalleryProjects());
            $categoryDefinitions = [
                'livelihoods' => 'Livelihoods & Artisans',
                'patent'      => 'Patents & Material R&D',
                'community'   => 'Community & Advocacy',
                'products'    => 'Brands & Products',
                'youth'       => 'Youth Incubator',
            ];
        }

        $initiatives = $projects;
        return view('website.gallery', compact('settings', 'seo', 'page', 'projects', 'initiatives', 'categoryDefinitions'));
    }

    public function greenStories()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('green-stories');
        $page = $this->getPage('green-stories', 'Green Stories & Field Dispatches', 'DISPATCHES & ESSAYS', 'In-depth essays, artisan profiles, and circular design methodologies written from our New Delhi ateliers and grassroots communities.');
        $newsArticles = NewsArticle::where('is_active', true)->latest()->get();
        return view('website.green-stories', compact('settings', 'seo', 'page', 'newsArticles'));
    }

    public function storyDetail($slug)
    {
        $settings = $this->getSettings();
        $article = NewsArticle::where('slug', $slug)->first();

        if (!$article) {
            // Fallback: check by ID or title slug match
            $article = NewsArticle::where('id', $slug)->firstOrFail();
        }

        $seo = (object)[
            'meta_title' => $article->meta_title ?: ($article->title . ' — Conserve India'),
            'meta_description' => $article->meta_description ?: ($article->summary ?: Str::limit(strip_tags($article->content), 150)),
            'meta_keywords' => $article->meta_keywords ?: '',
            'og_title' => $article->title,
            'og_description' => $article->summary ?: Str::limit(strip_tags($article->content), 150),
            'og_image' => $article->image ?: 'assets/images/conserve-logo.png',
            'robots' => 'index, follow',
            'canonical_url' => route('story.detail', $article->slug),
            'schema_markup' => null,
        ];

        $recentArticles = NewsArticle::where('is_active', true)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        return view('website.story-detail', compact('settings', 'seo', 'article', 'recentArticles'));
    }

    public function connectWithUs()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('connect-with-us');
        $page = $this->getPage('connect-with-us', 'Connect, Partner & Support', 'COLLABORATION & SOLIDARITY', 'Whether you want to partner on circular supply chains, volunteer your creative talents, make a tax-deductible contribution, or visit our Delhi atelier, there is a place for you in our movement.');
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();
        return view('website.connect-with-us', compact('settings', 'seo', 'page', 'testimonials'));
    }

    public function contactUs()
    {
        $settings = $this->getSettings();
        $seo = $this->getSeo('contact-us');
        $page = $this->getPage('contact-us', 'Contact Conserve India', 'GET IN TOUCH', 'Inquire about corporate partnerships, wholesale orders, research collaborations, workshop visits, or media interviews.');
        return view('website.contact-us', compact('settings', 'seo', 'page'));
    }

    public function submitInquiry(Request $request)
    {
        if (!empty($request->input('company_website'))) {
            return back()->with('inquiry_success', 'Thank you for reaching out! Our team has received your inquiry and will respond shortly.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'nullable|string',
            'organization' => 'nullable|string|max:255',
            'scope' => 'nullable|string|max:255',
            'volume' => 'nullable|string|max:255',
            'captcha_token' => 'required|string',
            'captcha_answer' => 'required|numeric',
        ]);

        try {
            $expectedAnswer = (int) decrypt($validated['captcha_token']);
        } catch (\Throwable $e) {
            return back()->withErrors(['captcha_answer' => 'Security check expired. Please try again.'])->withInput();
        }

        if ((int) $validated['captcha_answer'] !== $expectedAnswer) {
            return back()->withErrors(['captcha_answer' => 'Incorrect security answer. Please try again.'])->withInput();
        }

        // Construct message if submitted from partnership or specialized inquiry form
        $finalMessage = $validated['message'] ?? '';
        if (!empty($validated['organization'])) {
            $finalMessage .= "\nOrganization / Brand: " . $validated['organization'];
        }
        if (!empty($validated['scope'])) {
            $finalMessage .= "\nCollaboration Scope: " . $validated['scope'];
        }
        if (!empty($validated['volume'])) {
            $finalMessage .= "\nEstimated Volume / Timeline: " . $validated['volume'];
        }

        if (empty(trim($finalMessage))) {
            $finalMessage = 'General Inquiry submitted via Conserve India portal.';
        }

        Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'] ?? ($validated['scope'] ?? 'General Inquiry'),
            'message' => trim($finalMessage),
        ]);

        return redirect()->back()->with('inquiry_success', 'Thank you! Your message has been received. Our leadership team will review and get back to you shortly.');
    }

    /**
     * Get dynamic gallery initiatives combined with catalog items.
     */
    private function getGalleryProjects(): array
    {
        $dbInitiatives = Initiative::where('is_active', true)->orderBy('order')->get();

        $defaultProjects = [
            [
                'id' => 'lifaffa',
                'category' => 'products',
                'title' => 'Lifaffa (Crafting Change)',
                'location' => 'New Delhi',
                'tag' => 'Circular Retail & Brand',
                'desc' => 'Conserve\'s dedicated upcycled retail brand creating functional everyday bags, lifestyle goods, and accessories directly from post-consumer waste.',
                'image' => asset('website/assets/images/product-apron.jpg'),
                'stat' => 'Everyday Upcycling',
                'link' => 'https://www.lifaffa.com'
            ],
            [
                'id' => 'highbrow',
                'category' => 'livelihoods',
                'title' => 'Highbrow Crafts Project',
                'location' => 'Delhi',
                'tag' => 'Artisan Innovation',
                'desc' => 'Elevating traditional craft techniques with upcycled plastic sheets, pairing informal craftswomen with professional fashion designers for bespoke collections.',
                'image' => asset('website/assets/images/hero-artisan.jpg'),
                'stat' => 'Master Artisans',
                'link' => null
            ],
            [
                'id' => 'haptic',
                'category' => 'patent',
                'title' => 'Haptic (HRP Project)',
                'location' => 'Delhi-NCR',
                'tag' => 'Patented Material Science',
                'desc' => 'Advanced tactile research turning low-density polyethylene (LDPE) into textured, pliable leather substitutes with zero chemical colorants.',
                'image' => asset('website/assets/images/upcycling-innovation.jpg'),
                'stat' => 'Patented HRP',
                'link' => url('/sustainable-research-development')
            ],
            [
                'id' => 'roosh',
                'category' => 'products',
                'title' => 'Roosh Upcycle Project',
                'location' => 'Noida',
                'tag' => 'Design Atelier',
                'desc' => 'Specialized upcycling unit focused on recovering industrial vinyl, banners, and billboard flex into ultra-durable messenger bags and totes.',
                'image' => asset('website/assets/images/plastic-bottles-sorting.jpg'),
                'stat' => 'Industrial Vinyl Scrap',
                'link' => null
            ],
            [
                'id' => 'akseer',
                'category' => 'livelihoods',
                'title' => 'Akseer Refugee Empowerment',
                'location' => 'New Delhi (UNHCR)',
                'tag' => 'Humanitarian Livelihoods',
                'desc' => 'In partnership with UNHCR, training Afghan refugee women in master stitching, financial independence, and psycho-social integration in Delhi.',
                'image' => asset('website/assets/images/artisan-livelihoods.jpg'),
                'stat' => 'Refugee Women Artisans',
                'link' => url('/capacity-building#refugees')
            ],
            [
                'id' => 'footprints',
                'category' => 'livelihoods',
                'title' => 'Footprints Project',
                'location' => 'Delhi - Haryana',
                'tag' => 'Ragpicker Training',
                'desc' => 'Comprehensive vocational training and social safety net program equipping marginalized ragpickers with certified craft and machine skills.',
                'image' => asset('website/assets/images/belief-sapling.jpg'),
                'stat' => 'Informal Recyclers',
                'link' => url('/capacity-building#recyclers')
            ],
            [
                'id' => 'wastepreneurs',
                'category' => 'livelihoods',
                'title' => 'Wastepreneurs Hub',
                'location' => 'Delhi - Ghaziabad',
                'tag' => 'Micro-Enterprise Incubation',
                'desc' => 'Incubating waste collectors into independent micro-entrepreneurs who run their own waste collection points and sorting micro-depots.',
                'image' => asset('website/assets/images/circular-communities.jpg'),
                'stat' => 'Decentralized Hubs',
                'link' => null
            ],
            [
                'id' => 'zero-waste',
                'category' => 'community',
                'title' => 'Zero Waste Communities',
                'location' => 'Northern India',
                'tag' => 'Grassroots Segregation',
                'desc' => 'Citizen-led neighborhood waste segregation networks diverting organic waste for composting and channeling dry plastic directly into upcycling.',
                'image' => asset('website/assets/images/plastic-bottles-pile.jpg'),
                'stat' => 'Zero Landfill Model',
                'link' => url('/our-work#zero-waste')
            ],
            [
                'id' => 'press-thehindu',
                'category' => 'community',
                'title' => '"Ragpickers Turn Fashion Designers"',
                'location' => 'The Hindu / National Press',
                'tag' => 'Press & Documentaries',
                'desc' => 'National spotlight on Conserve India\'s groundbreaking social business model transitioning informal scavengers into recognized artisans.',
                'image' => asset('website/assets/images/story-farming.jpg'),
                'stat' => 'Featured Media',
                'link' => 'https://conserveindia.org'
            ],
            [
                'id' => 'ddu-gky',
                'category' => 'youth',
                'title' => 'DDU-GKY Skill Development Hub',
                'location' => 'Govt. of India Collaboration',
                'tag' => 'National Youth Incubation',
                'desc' => 'Accredited national skilling scheme delivering certified training in pattern making, master cutting, and leather-substitute sewing.',
                'image' => asset('website/assets/images/upcycling-innovation.jpg'),
                'stat' => 'Govt. Accredited',
                'link' => null
            ],
            [
                'id' => 'project-sahyog',
                'category' => 'community',
                'title' => 'Project Sahyog (Emergency Relief)',
                'location' => 'Delhi-NCR Slum Clusters',
                'tag' => 'Humanitarian Relief',
                'desc' => 'COVID-19 relief effort delivering daily emergency food ration kits and medical safety materials to vulnerable waste-picking households.',
                'image' => asset('website/assets/images/circular-communities.jpg'),
                'stat' => 'Top 50 National Relief',
                'link' => url('/covid-relief-project-sahyog')
            ],
            [
                'id' => 'fair-trade-forum',
                'category' => 'community',
                'title' => 'Fair Trade India Alliance',
                'location' => 'FTF-I / WFTO Member',
                'tag' => 'Ethical Standards',
                'desc' => 'Upholding strict living wage guarantees, gender parity, and environmental stewardship across all manufacturing nodes.',
                'image' => asset('website/assets/images/hero-artisan.jpg'),
                'stat' => 'WFTO Certified',
                'link' => url('/sustainable-trade')
            ],
            [
                'id' => 'lifaffa-bags',
                'category' => 'products',
                'title' => 'Upcycled Messenger & Travel Totes',
                'location' => 'Global Retail Export',
                'tag' => 'Sustainable Fashion',
                'desc' => 'High-tensile, waterproof lifestyle folios engineered from washed post-consumer packaging, sold in over 1,000 boutiques worldwide.',
                'image' => asset('website/assets/images/plastic-bottles-sorting2.jpg'),
                'stat' => '1,000+ Stockists',
                'link' => 'https://www.lifaffa.com'
            ],
        ];

        // If CMS initiatives exist, merge them at the top
        if ($dbInitiatives->isNotEmpty()) {
            $cmsProjects = [];
            foreach ($dbInitiatives as $init) {
                $category = strtolower($init->category ?: 'community');
                if (str_contains($category, 'livelihood') || str_contains($category, 'artisan')) {
                    $categoryKey = 'livelihoods';
                } elseif (str_contains($category, 'patent') || str_contains($category, 'research') || str_contains($category, 'hrp')) {
                    $categoryKey = 'patent';
                } elseif (str_contains($category, 'product') || str_contains($category, 'retail')) {
                    $categoryKey = 'products';
                } elseif (str_contains($category, 'youth') || str_contains($category, 'training')) {
                    $categoryKey = 'youth';
                } else {
                    $categoryKey = 'community';
                }

                $cmsProjects[] = [
                    'id' => 'init-' . $init->id,
                    'category' => $categoryKey,
                    'title' => $init->title,
                    'location' => $init->meta ?: 'Conserve Atelier',
                    'tag' => $init->category ?: 'Flagship Initiative',
                    'desc' => $init->short_description ?: Str::limit(strip_tags($init->content), 140),
                    'image' => $init->image ? (str_starts_with($init->image, 'http') ? $init->image : asset('website/' . $init->image)) : asset('website/assets/images/upcycling-innovation.jpg'),
                    'stat' => 'Active Initiative',
                    'link' => $init->link ? (str_starts_with($init->link, 'http') ? $init->link : url($init->link)) : null,
                ];
            }

            // Return CMS projects with defaults
            return array_merge($cmsProjects, $defaultProjects);
        }

        return $defaultProjects;
    }
}
