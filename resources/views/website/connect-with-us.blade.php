@extends('website.layouts.app')

@section('title', 'Connect With Us — Conserve India | Contact, Volunteer, Partner & Donate')
@section('description', 'Connect with Conserve India: contact our Delhi atelier, volunteer your skills, explore institutional partnerships, or donate to support artisan livelihoods.')

@section('content')
@php
  $extra = $page->extra_data ?? [];
  $vis = $extra['visibility'] ?? [];
  $show = fn(string $key): bool => !array_key_exists($key, $vis) || (bool)$vis[$key];
  $ev = fn(string $key, string $default = ''): string => array_key_exists($key, $extra) ? (string)($extra[$key] ?? '') : $default;
  $parseLines = function (?string $text, int $parts = 2): array {
    if (!$text) return [];
    $rows = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    return array_map(function ($line) use ($parts) {
      if ($parts === 1) return $line;
      return array_pad(array_map('trim', explode('|', $line, $parts)), $parts, '');
    }, $rows);
  };

  $pathwaysList = $parseLines($ev('pathways_list', "Contact Us | Direct message, showroom visits, media interviews, and general correspondence. | Send Inquiry | /contact-us\nVolunteer With Us | Lend your skills in design, photography, teaching, field surveys, or community health. | Volunteer Today | #volunteer\nPartner With Us | Corporate ESG, B2B wholesale, corporate gifting, waste audits, and institutional CSR. | Partner Details | #partner"), 4);
  $partnerPillars = $parseLines($ev('partner_pillars', "B2B Wholesale & Retail Export | Custom upcycled HRP collections, certified Fair Trade accessories for international boutiques and supermarkets.\nExtended Producer Responsibility (EPR) | Auditable, ethical plastic waste recovery verified with grassroots worker dignity and compliance filings.\nSustainable Corporate Gifting | Conference portfolios, eco-friendly laptop sleeves, and customized upcycled items with your brand story."), 2);
  $volunteerAreas = $parseLines($ev('volunteer_areas', "Design Mentorship | Help train youth and artisans in modern accessory patterns, cutting techniques & color matching.\nStorytelling & Media | Document field stories, capture photography of artisan hands, and assist with digital outreach.\nLiteracy & Tutoring | Teach basic Hindi/English, digital literacy, and smartphone skills to women recyclers and their children.\nHealth & Welfare Camps | Volunteer at community eye exams, tetanus immunization drives, and hygiene distribution days."), 2);
@endphp

<!-- Page Header -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span> Connect With Us
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'COLLABORATION & SOLIDARITY' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Connect, Partner & Support' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Whether you want to partner on circular supply chains, volunteer your creative talents, make a tax-deductible contribution, or visit our Delhi atelier, there is a place for you in our movement.' }}
      </p>
      @if(!empty($page->content))
        <div class="mt-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      @endif
    </div>
  </header>

  @if($show('contact_strip') || $show('pathways'))
  <!-- Direct Contact Channels & Action Pathways -->
  <section class="ed-content-section" style="background: #fff; padding-bottom: 30px;">
    <div class="container px-lg-4">
      @if($show('contact_strip'))
      <div class="row g-4 mb-5">
        <div class="col-md-4">
          <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border border-light-subtle h-100">
            <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 fs-5" style="width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              <i class="bi bi-envelope-fill"></i>
            </div>
            <div>
              <span class="text-muted small d-block">Official Email</span>
              <a href="mailto:{{ $settings['contact_email'] ?? 'info@conserveindia.org' }}" class="fw-semibold text-dark text-decoration-none small">
                {{ $settings['contact_email'] ?? 'info@conserveindia.org' }}
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border border-light-subtle h-100">
            <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 fs-5" style="width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              <i class="bi bi-telephone-fill"></i>
            </div>
            <div>
              <span class="text-muted small d-block">Official Phone</span>
              <a href="tel:{{ $settings['contact_phone'] ?? '+919810012345' }}" class="fw-semibold text-dark text-decoration-none small">
                {{ $settings['contact_phone'] ?? '+91 98100 12345' }}
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 border border-light-subtle h-100">
            <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 fs-5" style="width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
              <i class="bi bi-geo-alt-fill"></i>
            </div>
            <div>
              <span class="text-muted small d-block">Headquarters</span>
              <span class="fw-semibold text-dark small">{{ $settings['contact_address'] ?? 'Conserve HRP, New Delhi, India' }}</span>
            </div>
          </div>
        </div>
      </div>
      @endif

      @if($show('pathways'))
      @php $pathIcons = ['bi-chat-dots-fill', 'bi-people-fill', 'bi-briefcase-fill']; @endphp
      <div class="row g-4 justify-content-center">
        @foreach($pathwaysList as $pi => $pw)
          <div class="col-md-4">
            <div class="p-4 rounded-3 border border-light-subtle h-100 bg-light d-flex flex-column justify-content-between text-center">
              <div>
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 52px; height: 52px; border-radius: 12px; background: rgba(28, 59, 45, 0.1); color: var(--primary-forest); font-size: 24px;">
                  <i class="bi {{ $pathIcons[$pi % count($pathIcons)] }}"></i>
                </div>
                <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest);">{{ $pw[0] }}</h3>
                <p class="text-secondary small mb-3">{{ $pw[1] }}</p>
              </div>
              @php $pwLink = $pw[3] ?: '#partner'; @endphp
              <a href="{{ Str::startsWith($pwLink, ['http', '#']) ? $pwLink : url($pwLink) }}" class="btn btn-outline-success btn-sm w-100">{{ $pw[2] ?: 'Learn More' }} &rarr;</a>
            </div>
          </div>
        @endforeach
      </div>
      @endif
    </div>
  </section>
  @endif

  <!-- Section: Partner With Us (#partner) -->
  @if($show('partner'))
  <section class="ed-content-section" id="partner" style="background: #fbfaf6; border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle); padding: 75px 0;">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">{{ $ev('partner_tag', 'INSTITUTIONAL COLLABORATION') }}</span>
          <h2 class="ed-section-title">{{ $ev('partner_title', 'Partner With Conserve India') }}</h2>
          <p class="text-secondary small mb-3" style="line-height: 1.7;">
            {{ $ev('partner_desc', 'We collaborate with global retailers, forward-thinking brands, FMCG conglomerates, and philanthropic foundations to pioneer high-integrity circular ecosystems.') }}
          </p>
          @php $pillarIcons = ['bi-cart4', 'bi-recycle', 'bi-gift']; @endphp
          <div class="d-flex flex-column gap-3 mb-4">
            @foreach($partnerPillars as $ppi => $pp)
              <div class="p-3 bg-white rounded-3 border border-light-subtle">
                <h4 class="h6 fw-bold mb-1" style="color: var(--primary-forest);"><i class="bi {{ $pillarIcons[$ppi % count($pillarIcons)] }} text-success me-2"></i> {{ $pp[0] }}</h4>
                <p class="text-muted small mb-0">{{ $pp[1] }}</p>
              </div>
            @endforeach
          </div>
          @php $partnerLink = $ev('partner_cta_link', '/contact-us?topic=partner'); @endphp
          @if($ev('partner_cta', 'Initiate a Partnership') !== '')
            <a href="{{ Str::startsWith($partnerLink, ['http', '#']) ? $partnerLink : url($partnerLink) }}" class="btn-primary-forest">{{ $ev('partner_cta', 'Initiate a Partnership') }} &rarr;</a>
          @endif
        </div>
        <div class="col-lg-6">
          <div class="p-4 p-md-5 rounded-4 bg-white border border-light-subtle shadow-sm">
            <h3 class="h5 fw-bold mb-3" style="color: var(--primary-forest);">{{ $ev('partner_form_title', 'Partnership Request') }}</h3>

            @if(session('inquiry_success'))
              <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>
                  <strong>Request Received!</strong><br>
                  {{ session('inquiry_success') }}
                </div>
              </div>
            @endif

            <form action="{{ route('inquiry.submit') }}" method="POST">
              @csrf
              <input type="hidden" name="subject" value="Partnership Request">
              <div class="mb-3">
                <label class="form-label small fw-semibold">Contact Name *</label>
                <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="Full Name" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Work Email *</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" placeholder="name@company.com" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Organization / Brand *</label>
                <input type="text" class="form-control" name="organization" value="{{ old('organization') }}" placeholder="Organization Name" required>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Collaboration Scope *</label>
                <select class="form-select" name="scope" required>
                  <option value="" selected disabled>Select partnership model</option>
                  <option value="Wholesale / Private Label Upcycled Goods">Wholesale / Private Label Upcycled Goods</option>
                  <option value="Corporate Merchandising & Gifting">Corporate Merchandising &amp; Gifting</option>
                  <option value="EPR & Plastic Waste Neutralization">EPR &amp; Plastic Waste Neutralization</option>
                  <option value="CSR Grants & Livelihood Incubation">CSR Grants &amp; Livelihood Incubation</option>
                  <option value="Academic / University Immersion">Academic / University Immersion</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Estimated Volume / Timeline</label>
                <input type="text" class="form-control" name="volume" value="{{ old('volume') }}" placeholder="e.g. 500 units, Q4 event, 10 tons plastic audit">
              </div>
              <div class="mb-3">
                @include('website.partials.inquiry-captcha')
              </div>
              <button type="submit" class="btn-primary-forest w-100">{{ $ev('partner_form_btn', 'Submit Partnership Request') }} &rarr;</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif

  <!-- Dynamic Section: Partner Testimonials -->
  @if($show('testimonials') && isset($testimonials) && $testimonials->isNotEmpty())
  <section class="ed-content-section" style="background: #ffffff; padding: 75px 0;">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">{{ $ev('testimonials_tag', 'PARTNER TRUST') }}</span>
        <h2 class="ed-section-title">{{ $ev('testimonials_title', 'What Our Collaborators Say') }}</h2>
        <p class="ed-section-desc mx-auto">{{ $ev('testimonials_desc', 'Endorsements from organizations working with Conserve India on fair trade and ethical upcycling.') }}</p>
      </div>

      <div class="row g-4 justify-content-center">
        @foreach($testimonials as $item)
          <div class="col-md-6 col-lg-4">
            <div class="bg-light rounded-3 p-4 border border-light-subtle h-100 shadow-sm d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="text-success fs-3"><i class="bi bi-quote"></i></div>
                  @if($item->logo)
                    <div style="height: 36px; max-width: 110px;">
                      <img src="{{ str_starts_with($item->logo, 'http') ? $item->logo : asset('website/' . $item->logo) }}" class="h-100 w-auto object-fit-contain" alt="{{ $item->author }}">
                    </div>
                  @endif
                </div>
                <p class="text-secondary small fst-italic mb-3" style="line-height: 1.7;">
                  &ldquo;{{ $item->quote }}&rdquo;
                </p>
              </div>
              <div class="pt-3 border-top border-light-subtle">
                <h4 class="h6 fw-bold mb-0" style="color: var(--primary-forest);">{{ $item->author }}</h4>
                @if($item->designation)
                  <span class="text-muted small" style="font-size: 12px;">{{ $item->designation }}</span>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Section: Volunteer With Us (#volunteer) -->
  @if($show('volunteer'))
  <section class="ed-content-section" id="volunteer" style="background: #fbfaf6; border-top: 1px solid var(--border-subtle); padding: 75px 0;">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 order-lg-2">
          <span class="ed-section-tag">{{ $ev('volunteer_tag', 'COMMUNITY PARTICIPATION') }}</span>
          <h2 class="ed-section-title">{{ $ev('volunteer_title', 'Volunteer With Conserve India') }}</h2>
          <p class="text-secondary small mb-3" style="line-height: 1.7;">
            {{ $ev('volunteer_desc', "Whether you are a student, designer, educator, photographer, or environmental enthusiast, your time and talent can create real-world impact for Delhi's waste-picking community.") }}
          </p>
          @php $volIcons = ['bi-palette', 'bi-camera', 'bi-book', 'bi-heart-pulse']; @endphp
          <div class="row g-3 mb-4">
            @foreach($volunteerAreas as $vi => $va)
              <div class="col-sm-6">
                <div class="p-3 bg-white rounded-3 border border-light-subtle h-100">
                  <div class="text-success mb-1 fs-5"><i class="bi {{ $volIcons[$vi % count($volIcons)] }}"></i></div>
                  <h5 class="fw-bold mb-1" style="font-size: 15px;">{{ $va[0] }}</h5>
                  <p class="text-muted small mb-0">{{ $va[1] }}</p>
                </div>
              </div>
            @endforeach
          </div>
          @php $volLink = $ev('volunteer_cta_link', '/contact-us?topic=volunteer'); @endphp
          @if($ev('volunteer_cta', 'Apply to Volunteer') !== '')
            <a href="{{ Str::startsWith($volLink, ['http', '#']) ? $volLink : url($volLink) }}" class="btn-primary-forest">{{ $ev('volunteer_cta', 'Apply to Volunteer') }} &rarr;</a>
          @endif
        </div>
        <div class="col-lg-6 order-lg-1">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.06);">
            <img src="{{ asset('website/' . $ev('volunteer_image', 'assets/images/story-farming.jpg')) }}" alt="Volunteers engaging in community education and training" class="ed-media-img">
          </div>
        </div>
      </div>
    </div>
  </section>
  @endif
@endsection
