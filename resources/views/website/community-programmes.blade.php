@extends('website.layouts.app')

@section('title', 'Community Programmes & Awareness — Conserve India | Zero-Waste Action')
@section('description', 'Waste solutions work better when communities are part of them. Explore Conserve India\'s community awareness, school learning, and recovery programmes.')

@section('content')
  <!-- 1. Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/circular-communities.jpg') }}" alt="Community awareness and environmental education activities" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('our-work') }}">Our Work</a> <span>/</span> Community Programmes
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'COMMUNITY AWARENESS & PROGRAMMES' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Waste solutions work better when communities are part of them.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'A zero-waste approach is not only about where waste goes. It begins with how materials are used, separated, recovered and reused—and with the people who make those systems work. Conserve India supports community learning and practical approaches that help people understand waste and act on it.' }}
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
          <span class="ed-section-tag">PRACTICAL PARTICIPATION</span>
          <h2 class="ed-section-title">Make waste visible. Make action practical.</h2>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            Through community engagement and learning activities, we encourage people to understand different waste streams, separate materials more responsibly and explore what can be reused, recovered or repurposed. The focus is on practical steps that can be adapted to homes, institutions, schools and local communities.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/belief-sapling.jpg') }}" alt="Environmental awareness and practical community participation" class="ed-media-img" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Programme Cards -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">PROGRAMME PILLARS</span>
        <h2 class="ed-section-title">Community Learning &amp; Recovery</h2>
      </div>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/plastic-bottles.jpg') }}" alt="Community awareness on waste segregation and resource use" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">PROGRAMME 01</span>
              <h3 class="ed-work-title">Community awareness</h3>
              <p class="ed-work-desc mb-0">
                Create opportunities for residents and participants to learn about waste, resource use, segregation and the environmental consequences of disposal.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/story-farming.jpg') }}" alt="Students and institutional groups participating in environmental learning" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">PROGRAMME 02</span>
              <h3 class="ed-work-title">Learning with schools and institutions</h3>
              <p class="ed-work-desc mb-0">
                Engage students and institutional groups through activities that connect environmental awareness with everyday habits and practical participation.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ed-work-card h-100 d-flex flex-column">
            <div class="ed-work-img-box">
              <img src="{{ asset('website/assets/images/plastic-bottles-sorting.jpg') }}" alt="Material recovery, reuse, and craft-based upcycling" class="ed-work-img" loading="lazy">
            </div>
            <div class="ed-work-body">
              <span class="ed-work-meta">PROGRAMME 03</span>
              <h3 class="ed-work-title">Recovery and reuse</h3>
              <p class="ed-work-desc mb-0">
                Explore how selected materials can be recovered and reused, including through upcycling and craft-based production.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. Community Programme CTA -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="ed-cta-banner">
        <img src="{{ asset('website/assets/images/circular-communities.jpg') }}" alt="Organise a community awareness programme" class="ed-cta-banner-bg" loading="lazy">
        <div class="ed-cta-banner-inner row align-items-center g-4">
          <div class="col-lg-8">
            <span class="ed-section-tag" style="color: #b7dec6;">GET INVOLVED</span>
            <h2 class="text-white fw-bold mb-2" style="font-family: var(--font-heading); font-size: clamp(1.5rem, 2.6vw, 2.1rem);">
              Want to organise a community learning activity or waste-awareness programme?
            </h2>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ route('connect-with-us') }}" class="ed-hero-cta">
              Plan a Community Programme &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
