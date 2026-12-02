@extends('website.layouts.app')

@section('title', 'Project Sahyog — Conserve India | COVID-19 Community Relief')
@section('description', 'Project Sahyog: Support when livelihoods were disrupted. Conserve India\'s COVID-19 relief response for waste pickers, artisans, and informal workers.')

@section('content')
  <!-- 1. Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/home/initiative-swachhta-ki-pahal.jpg') }}" alt="Project Sahyog community relief activities during COVID-19" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('our-work') }}">Our Work</a> <span>/</span> Project Sahyog
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'PROJECT SAHYOG' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Project Sahyog: Support when livelihoods were disrupted.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'During the COVID-19 lockdown, many waste pickers, artisans and informal workers faced sudden loss of income and access to essentials. Project Sahyog was Conserve India’s relief response, mobilising support for communities affected by the crisis.' }}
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
          <span class="ed-section-tag">RELIEF &amp; RECOVERY</span>
          <h2 class="ed-section-title">Responding to urgent needs, supporting longer-term recovery</h2>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            The lockdown disrupted work and income across informal communities. Project Sahyog connected relief efforts with community needs and focused on practical support, including food and essentials, protective supplies and livelihood-related recovery activities.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/circular-communities.jpg') }}" alt="Community relief support under Project Sahyog" class="ed-media-img" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Relief Activities -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">RELIEF ACTIVITIES</span>
        <h2 class="ed-section-title">Key Support Areas</h2>
      </div>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/home/initiative-swachhta-ki-pahal.jpg') }}" alt="Food and essential support distributed to vulnerable households during lockdown" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">ACTIVITY 01</span>
              <h3 class="ed-work-title">Food and essential support</h3>
              <p class="ed-work-desc mb-0">
                Relief activities helped address immediate needs among vulnerable households during the lockdown period.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/artisan-livelihoods.jpg') }}" alt="Local production skills supporting protective supplies and mask making" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">ACTIVITY 02</span>
              <h3 class="ed-work-title">Protective supplies</h3>
              <p class="ed-work-desc mb-0">
                Conserve also supported protective-supply activities, including mask production and distribution, involving local production skills where possible.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/home/slide-circular-livelihoods.jpg') }}" alt="Training and livelihood recovery support for communities" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">ACTIVITY 03</span>
              <h3 class="ed-work-title">Livelihood recovery</h3>
              <p class="ed-work-desc mb-0">
                Relief was connected with longer-term efforts to support communities and sustain livelihoods, including training and product diversification where relevant.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Project Sahyog CTA -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="ed-cta-banner">
        <img src="{{ asset('website/assets/images/circular-communities.jpg') }}" alt="Conserve India community programmes" class="ed-cta-banner-bg" loading="lazy">
        <div class="ed-cta-banner-inner row align-items-center g-4">
          <div class="col-lg-8">
            <span class="ed-section-tag" style="color: #b7dec6;">OUR WORK</span>
            <h2 class="text-white fw-bold mb-2" style="font-family: var(--font-heading); font-size: clamp(1.5rem, 2.6vw, 2.1rem);">
              Explore how our programmes connect environmental action with community resilience.
            </h2>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ route('our-work') }}" class="ed-hero-cta">
              Read more about Conserve&rsquo;s community programmes &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
