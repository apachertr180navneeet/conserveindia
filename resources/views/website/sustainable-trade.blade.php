@extends('website.layouts.app')

@section('title', 'Sustainable Trade & Lifaffa — Conserve India | Inclusive Supply Chains')
@section('description', 'Better products. Better use of materials. More inclusive supply chains. Explore Lifaffa and Conserve India\'s sustainable trade collaborations.')

@section('content')
  <!-- 1. Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/home/initiative-lifaffa.jpg') }}" alt="Upcycled bags, accessories, and lifestyle products by Lifaffa" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('our-work') }}">Our Work</a> <span>/</span> Sustainable Trade
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'SUSTAINABLE TRADE & LIFAFFA' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Better products. Better use of materials. More inclusive supply chains.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'We believe product design and commerce can create value beyond the product itself. Our sustainable trade work connects recovered materials, craft skills and product development with opportunities to reach buyers and markets.' }}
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

  <!-- 2. Lifaffa Section -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">UPCYCLED PRODUCT BRAND</span>
          <h2 class="ed-section-title">Lifaffa &mdash; products made from recovered materials</h2>
          <p class="text-secondary" style="line-height: 1.75; font-size: 15.5px;">
            Lifaffa is Conserve&rsquo;s upcycled product brand. It explores how discarded materials can be transformed into useful bags, accessories and lifestyle products. The work connects material recovery with design, fabrication and the skills of the people involved in making the products.
          </p>
          <div class="pt-3 d-flex flex-wrap align-items-center gap-3">
            <button type="button" class="ed-btn-primary opacity-75" disabled aria-disabled="true" title="Destination URL pending client confirmation">
              Explore Lifaffa &rarr;
            </button>
            <span class="text-muted small">
              <i class="bi bi-clock me-1"></i>Approved Lifaffa link pending client confirmation.
            </span>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/assets/images/product-apron.jpg') }}" alt="Lifaffa upcycled lifestyle products made from recovered materials" class="ed-media-img" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 3. Wholesale and Collaborations & 4. Principles Section -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="row justify-content-center text-center mb-5">
        <div class="col-lg-8">
          <span class="ed-section-tag">WHOLESALE &amp; COLLABORATIONS</span>
          <h2 class="ed-section-title">Working with buyers and partners</h2>
          <p class="text-secondary mb-0" style="line-height: 1.75; font-size: 15.5px;">
            We welcome enquiries from retailers, brands, organisations and businesses interested in upcycled products, custom product development, sustainable gifting or collaborations with artisan groups. Each enquiry can be discussed based on the product, material, quantity, specifications, timeline and production requirements.
          </p>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-recycle"></i></div>
            <span class="ed-step-badge">PRINCIPLE 01</span>
            <p class="text-secondary small mb-0" style="line-height: 1.65;">
              Use materials thoughtfully and explore opportunities to give recovered materials another use.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-award"></i></div>
            <span class="ed-step-badge">PRINCIPLE 02</span>
            <p class="text-secondary small mb-0" style="line-height: 1.65;">
              Respect the skills and contributions of the people involved in production.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-clipboard-check"></i></div>
            <span class="ed-step-badge">PRINCIPLE 03</span>
            <p class="text-secondary small mb-0" style="line-height: 1.65;">
              Discuss product quality, specifications, quantities and timelines transparently.
            </p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="ed-step-card">
            <div class="ed-icon-box"><i class="bi bi-people"></i></div>
            <span class="ed-step-badge">PRINCIPLE 04</span>
            <p class="text-secondary small mb-0" style="line-height: 1.65;">
              Build collaborations around practical requirements and shared goals.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- 5. Wholesale CTA -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="ed-cta-banner">
        <img src="{{ asset('website/assets/images/home/initiative-lifaffa.jpg') }}" alt="Wholesale and product collaboration with Conserve India" class="ed-cta-banner-bg" loading="lazy">
        <div class="ed-cta-banner-inner row align-items-center g-4">
          <div class="col-lg-8">
            <span class="ed-section-tag" style="color: #b7dec6;">TRADE ENQUIRIES</span>
            <h2 class="text-white fw-bold mb-2" style="font-family: var(--font-heading); font-size: clamp(1.5rem, 2.6vw, 2.1rem);">
              Interested in upcycled products, sustainable gifting, or custom collaborations?
            </h2>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ route('connect-with-us') }}" class="ed-hero-cta">
              Enquire About Wholesale or Product Collaboration &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
