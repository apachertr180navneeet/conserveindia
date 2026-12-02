@extends('website.layouts.app')

@section('title', 'Advocacy & Lobbying — Conserve India | Inclusive Circular Economy')
@section('description', 'A circular economy must include the people who make it work. Explore Conserve India\'s advocacy for waste pickers, responsible waste systems, and public engagement.')

@section('content')
  <!-- 1. Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/home/slide-community-policy.jpg') }}" alt="Community engagement and waste worker advocacy" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('our-work') }}">Our Work</a> <span>/</span> Advocacy &amp; Lobbying
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'ADVOCACY & LOBBYING' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'A circular economy must include the people who make it work.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Waste pickers and informal recyclers play an important role in recovering materials, yet their work often remains overlooked in formal systems. Conserve India’s advocacy and engagement work seeks to bring community experience into conversations about waste, environmental responsibility and livelihoods.' }}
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

  <!-- 2. Main Section -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">SYSTEMS &amp; COMMUNITY</span>
          <h2 class="ed-section-title">Connecting community experience with wider change</h2>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            We use programme experience, community engagement, events and public awareness to highlight the challenges and opportunities within waste management and circular economy systems. We aim to support approaches that recognise the role of waste workers, create safer and more inclusive opportunities, and make environmental action practical.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/circular-communities.jpg') }}" alt="Community engagement and waste management dialogue" class="ed-media-img" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Focus Areas -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">FOCUS AREAS</span>
        <h2 class="ed-section-title">Key Areas of Advocacy &amp; Engagement</h2>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="ed-card">
            <div class="ed-icon-box"><i class="bi bi-person-badge"></i></div>
            <span class="ed-step-badge">FOCUS 01</span>
            <h3 class="ed-work-title">Recognition and inclusion</h3>
            <p class="text-muted small mb-0" style="line-height: 1.65;">
              Promote greater recognition of waste workers and the role they play in recovering materials. Encourage approaches that include their knowledge, needs and participation in planning and implementation.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="ed-card">
            <div class="ed-icon-box"><i class="bi bi-recycle"></i></div>
            <span class="ed-step-badge">FOCUS 02</span>
            <h3 class="ed-work-title">Responsible waste systems</h3>
            <p class="text-muted small mb-0" style="line-height: 1.65;">
              Support awareness and discussion around waste reduction, segregation, recovery, reuse and upcycling. Encourage solutions that consider the people working across the waste value chain.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="ed-card">
            <div class="ed-icon-box"><i class="bi bi-megaphone"></i></div>
            <span class="ed-step-badge">FOCUS 03</span>
            <h3 class="ed-work-title">Public engagement</h3>
            <p class="text-muted small mb-0" style="line-height: 1.65;">
              Bring environmental issues into workshops, discussions, campaigns, exhibitions and community learning activities. Create opportunities for people to understand how everyday choices and systems influence waste.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Advocacy CTA -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="ed-cta-banner">
        <img src="{{ asset('website/assets/images/belief-sapling.jpg') }}" alt="Policy and awareness collaboration" class="ed-cta-banner-bg" loading="lazy">
        <div class="ed-cta-banner-inner row align-items-center g-4">
          <div class="col-lg-8">
            <span class="ed-section-tag" style="color: #b7dec6;">COLLABORATE</span>
            <h2 class="text-white fw-bold mb-2" style="font-family: var(--font-heading); font-size: clamp(1.5rem, 2.6vw, 2.1rem);">
              Interested in a policy discussion, event, research collaboration or awareness programme?
            </h2>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ route('connect-with-us') }}" class="ed-hero-cta">
              Connect With Our Team &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
