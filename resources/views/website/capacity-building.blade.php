@extends('website.layouts.app')

@section('title', 'Capacity Building — Conserve India | Skills That Create Opportunities')
@section('description', 'We work with communities to build practical skills that can support income, confidence and greater independence through hands-on capacity-building programmes.')

@section('content')
  <!-- 1. Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/artisan-livelihoods.jpg') }}" alt="Artisans and community members in a Conserve India training workshop" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('our-work') }}">Our Work</a> <span>/</span> Capacity Building
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'CAPACITY BUILDING' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Skills that create opportunities.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'We work with communities to build practical skills that can support income, confidence and greater independence. Our capacity-building programmes combine technical training with the knowledge people need to make, manage and sell products.' }}
      </p>
    </div>
  </header>

  @if(!empty($page->content))
    <section class="ed-content-section pb-0">
      <div class="container px-lg-4">
        <div class="p-4 bg-light rounded-3 border border-light-subtle text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      </div>
    </section>
  @endif

  <!-- 2. Main Story -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">COMMUNITY-CENTRED TRAINING</span>
          <h2 class="ed-section-title">Training goes beyond learning a craft.</h2>
          <p class="text-secondary" style="line-height: 1.75; font-size: 15.5px;">
            For people working in informal waste recovery, access to training and safer work can open up new possibilities. Conserve&rsquo;s programmes are designed around the needs and strengths of the groups we work with. Participants learn production techniques, quality control, material handling and product development, alongside supporting skills such as costing, financial literacy, packaging and business management.
          </p>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            Training is hands-on. Participants practise the process, work with tools and materials, build confidence and learn how each stage connects to the final product and its market.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/home/slide-circular-livelihoods.jpg') }}" alt="Hands-on community skills training and production at Conserve India" class="ed-media-img" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Programme Cards -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">PROGRAMME AREAS</span>
        <h2 class="ed-section-title">Capacity Building Programmes</h2>
        <p class="ed-section-desc mx-auto">
          Practical training pathways tailored for waste pickers, artisans, and refugee women enterprises.
        </p>
      </div>

      <div class="row g-4">
        <!-- Card 1: Grassroots Recyclers -->
        <div class="col-lg-4" id="recyclers">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/home/slide-community-policy.jpg') }}" alt="Grassroots recyclers sorting and preparing recovered materials" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body d-flex flex-column flex-grow-1">
              <div>
                <span class="ed-work-meta">PROGRAMME 01</span>
                <h3 class="ed-work-title">Grassroots Recyclers</h3>
                <p class="ed-work-desc">
                  We work with waste pickers and recyclers to explore new skills and opportunities beyond conventional waste collection. Training can include sorting and preparing materials, working with HRP, product fabrication, quality checking and supporting production functions.
                </p>
              </div>
              <a href="{{ route('capacity-building') }}#recyclers" class="ed-work-card-link mt-auto">
                Learn About Recycler Training &rarr;
              </a>
            </div>
          </div>
        </div>

        <!-- Card 2: Artisan Skills & Product Making -->
        <div class="col-lg-4" id="artisans">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/hero-artisan.jpg') }}" alt="Artisans working on stitching, weaving, and product finishing" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body d-flex flex-column flex-grow-1">
              <div>
                <span class="ed-work-meta">PROGRAMME 02</span>
                <h3 class="ed-work-title">Artisan Skills &amp; Product Making</h3>
                <p class="ed-work-desc">
                  Artisans build on existing skills and learn techniques that support new products and markets. Depending on the programme, training may include stitching, embroidery, crochet, weaving, product finishing and design development.
                </p>
              </div>
              <a href="{{ route('gallery') }}" class="ed-work-card-link mt-auto">
                Explore Artisan Work &rarr;
              </a>
            </div>
          </div>
        </div>

        <!-- Card 3: Akseer — Refugee Women's Livelihoods -->
        <div class="col-lg-4" id="refugees">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/home/initiative-akseer.jpg') }}" alt="Akseer Afghan refugee women artisans enterprise in Delhi" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body d-flex flex-column flex-grow-1">
              <div>
                <span class="ed-work-meta">PROGRAMME 03</span>
                <h3 class="ed-work-title">Akseer &mdash; Refugee Women&rsquo;s Livelihoods</h3>
                <p class="ed-work-desc">
                  Akseer grew from a training and self-reliance initiative involving Afghan refugee women in Delhi. The programme supported women in stitching, crochet, embroidery and business-related skills, helping them establish a product-making enterprise and connect with local markets and boutique buyers.
                </p>
              </div>
              <a href="{{ route('gallery') }}#akseer" class="ed-work-card-link mt-auto">
                Explore Akseer &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Training Model -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">TRAINING MODEL</span>
        <h2 class="ed-section-title">How a training programme takes shape</h2>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-clipboard2-check"></i></div>
            <span class="ed-step-badge">STEP 01</span>
            <h3 class="fw-bold mb-2" style="font-size: 18px; font-family: var(--font-heading);">Identify needs and strengths</h3>
            <p class="text-muted small mb-0" style="line-height: 1.6;">
              Work with community groups to understand skills, barriers, interests and programme goals.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-tools"></i></div>
            <span class="ed-step-badge">STEP 02</span>
            <h3 class="fw-bold mb-2" style="font-size: 18px; font-family: var(--font-heading);">Build technical skills</h3>
            <p class="text-muted small mb-0" style="line-height: 1.6;">
              Provide hands-on learning in material preparation, craft, stitching, product making or other relevant techniques.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-graph-up-arrow"></i></div>
            <span class="ed-step-badge">STEP 03</span>
            <h3 class="fw-bold mb-2" style="font-size: 18px; font-family: var(--font-heading);">Support production and business skills</h3>
            <p class="text-muted small mb-0" style="line-height: 1.6;">
              Introduce quality control, costing, packaging, financial literacy and other skills needed to operate.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-diagram-3"></i></div>
            <span class="ed-step-badge">STEP 04</span>
            <h3 class="fw-bold mb-2" style="font-size: 18px; font-family: var(--font-heading);">Connect to opportunities</h3>
            <p class="text-muted small mb-0" style="line-height: 1.6;">
              Where possible, connect trained participants to production work, product orders, markets, peer networks or further training.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Training Partnership CTA -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="ed-cta-banner">
        <img src="{{ asset('website/assets/images/circular-communities.jpg') }}" alt="Community training collaboration" class="ed-cta-banner-bg" loading="lazy">
        <div class="ed-cta-banner-inner row align-items-center g-4">
          <div class="col-lg-8">
            <span class="ed-section-tag" style="color: #b7dec6;">PARTNER WITH US</span>
            <h2 class="text-white fw-bold mb-2" style="font-family: var(--font-heading); font-size: clamp(1.6rem, 2.8vw, 2.2rem);">
              Interested in supporting a training programme?
            </h2>
            <p class="mb-0" style="color: rgba(255,255,255,0.85); max-width: 640px; line-height: 1.65;">
              We welcome enquiries from institutions, organisations, businesses and partners interested in supporting skills development and livelihood programmes.
            </p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ route('connect-with-us') }}" class="ed-hero-cta">
              Discuss a Training Partnership &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
