@extends('website.layouts.app')

@section('title', 'Sustainable Research & Development — Conserve India | Handmade Recycled Plastic (HRP)')
@section('description', 'Material innovation begins by looking at waste differently. Explore Conserve India\'s Handmade Recycled Plastic (HRP) process and material research.')

@section('content')
  <!-- 1. Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/home/slide-material-innovation.jpg') }}" alt="Handmade Recycled Plastic (HRP) material innovation" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('our-work') }}">Our Work</a> <span>/</span> Sustainable R&amp;D
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'SUSTAINABLE RESEARCH & DEVELOPMENT' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Rethinking what discarded materials can become.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Material innovation begins by looking at waste differently. Conserve India explores processes that give discarded materials another use and create opportunities for design, production and livelihoods.' }}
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

  <!-- 2. HRP Section -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">MATERIAL INNOVATION</span>
          <h2 class="ed-section-title">Handmade Recycled Plastic (HRP)</h2>
          <p class="text-secondary" style="line-height: 1.75; font-size: 15.5px;">
            Handmade Recycled Plastic is a material developed by Conserve from selected discarded plastic bags. Through sorting, cleaning and a process of heat and pressure, the plastic is transformed into sheets that can be used in the making of accessories and other products.
          </p>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            The process uses the colours already present in the recovered plastic, allowing patterns and colour combinations to emerge from the material itself. HRP brings material recovery together with craft and product design.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/home/initiative-hrp.jpg') }}" alt="Handmade Recycled Plastic (HRP) sheets and finished handmade products" class="ed-media-img" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. HRP Production Process -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">PRODUCTION PROCESS</span>
        <h2 class="ed-section-title">How HRP is made</h2>
      </div>

      <div class="row g-4 justify-content-center">
        <!-- Step 1 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/plastic-bottles-pile.jpg') }}" alt="Recovered plastic materials collected and selected for processing" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">STEP 01</span>
              <h3 class="ed-work-title">Recover and select</h3>
              <p class="ed-work-desc mb-0">
                Discarded plastic is collected and selected for the material process. The quality and suitability of the material are considered before it moves to production.
              </p>
            </div>
          </div>
        </div>

        <!-- Step 2 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/plastic-bottles-sorting.jpg') }}" alt="Cleaning and preparing selected plastic materials" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">STEP 02</span>
              <h3 class="ed-work-title">Clean and prepare</h3>
              <p class="ed-work-desc mb-0">
                Selected plastic is cleaned and prepared for processing. Material preparation is an important part of producing a usable sheet.
              </p>
            </div>
          </div>
        </div>

        <!-- Step 3 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/plastic-bottles-sorting2.jpg') }}" alt="Sorting plastic by colour and appearance" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">STEP 03</span>
              <h3 class="ed-work-title">Sort by colour</h3>
              <p class="ed-work-desc mb-0">
                Plastic is sorted by colour and appearance. The material&rsquo;s existing colours become part of the design, rather than relying on added colourants.
              </p>
            </div>
          </div>
        </div>

        <!-- Step 4 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/upcycling-innovation.jpg') }}" alt="Finished Handmade Recycled Plastic (HRP) sheets formed with heat and pressure" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">STEP 04</span>
              <h3 class="ed-work-title">Form the material</h3>
              <p class="ed-work-desc mb-0">
                Prepared plastic is processed using heat and pressure to create a sheet of Handmade Recycled Plastic.
              </p>
            </div>
          </div>
        </div>

        <!-- Step 5 -->
        <div class="col-12 col-md-6 col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/product-apron.jpg') }}" alt="Final handmade products crafted from HRP sheets" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">STEP 05</span>
              <h3 class="ed-work-title">Design and make</h3>
              <p class="ed-work-desc mb-0">
                The sheets can be cut, stitched and finished into products. Design and fabrication determine how the material is used in the final piece.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Other Research & Development -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/story-farming.jpg') }}" alt="Research and development experiments with recovered materials and prototypes" class="ed-media-img" loading="lazy">
          </div>
        </div>
        <div class="col-lg-6">
          <span class="ed-section-tag">APPLIED RESEARCH</span>
          <h2 class="ed-section-title">Research beyond a single material</h2>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            Our research and development work looks at ways to improve the use of recovered materials and explore new applications. We are interested in approaches that are practical to adopt, responsive to local conditions and capable of connecting environmental value with livelihoods.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. R&D Partnership CTA -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="ed-cta-banner">
        <img src="{{ asset('website/assets/images/home/slide-material-innovation.jpg') }}" alt="Material research and development collaboration" class="ed-cta-banner-bg" loading="lazy">
        <div class="ed-cta-banner-inner row align-items-center g-4">
          <div class="col-lg-8">
            <span class="ed-section-tag" style="color: #b7dec6;">R&amp;D COLLABORATIONS</span>
            <h2 class="text-white fw-bold mb-2" style="font-family: var(--font-heading); font-size: clamp(1.5rem, 2.6vw, 2.1rem);">
              Interested in material research, product development or a collaboration? Tell us about your idea.
            </h2>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ route('connect-with-us') }}" class="ed-hero-cta">
              Discuss an R&amp;D Partnership &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
