@extends('website.layouts.app')

@section('title', 'Contact Us — Conserve India | Partner, Wholesale & Inquiries')
@section('description', 'Connect directly with Conserve India for international B2B wholesale, patented HRP material orders, corporate CSR collaborations, and circular economy consulting.')

@section('content')
@php
  $extra = $page->extra_data ?? [];
  $vis = $extra['visibility'] ?? [];
  $show = fn(string $key): bool => !array_key_exists($key, $vis) || (bool)$vis[$key];
  $ev = fn(string $key, string $default = ''): string => array_key_exists($key, $extra) ? (string)($extra[$key] ?? '') : $default;
  $parseLines = function (?string $text, int $parts = 2): array {
    if (!$text) return [];
    $rows = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    if ($parts === 1) return $rows;
    return array_map(function ($line) use ($parts) {
      return array_pad(array_map('trim', explode('|', $line, $parts)), $parts, '');
    }, $rows);
  };

  $reassuranceBadges = $parseLines($ev('reassurance_badges', "Certified Fair Trade Ateliers\nDirect Response Within 24–48 Hours\nGlobal B2B Export Logistics (US, UK & EU)"), 1);
  $intentCards = $parseLines($ev('intent_cards', "B2B Wholesale & Export | Upcycled bags, lifestyle accessories & patented HRP sheets for retailers. | B2B Wholesale & International Export\nCorporate Gifting | Custom-branded sustainable conference kits, laptop sleeves & gifts. | Corporate Gifting & Co-Branded Accessories\nWaste Audits & EPR | Campus audits, single-use plastic phaseout & ESG compliance advisory. | Sustainability Consulting, Waste Audits & EPR\nArtisan CSR Programs | Grassroots waste picker and refugee women livelihood incubation. | Artisan Capacity Building & CSR Collaboration"), 3);
  $subjectOptions = $parseLines($ev('subject_options', "B2B Wholesale & International Export\nCorporate Gifting & Co-Branded Accessories\nSustainability Consulting, Waste Audits & EPR\nArtisan Capacity Building & CSR Collaboration\nAcademic / Environmental Material Science\nPress, Media & General Inquiries"), 1);
  $faqList = $parseLines($ev('faq_list', "Can we order material swatches or HRP samples? | Yes. We dispatch physical sample swatch booklets showcasing various colors and textures of patented HRP sheets for fashion and corporate buyers.\nWhat are typical minimum order quantities (MOQs)? | For custom corporate gifting, our MOQs generally start at 50–100 units. For international wholesale export, orders typically start at 250 units per design.\nDo you provide Extended Producer Responsibility (EPR) reports? | Yes. Our consulting team performs certified solid waste audits and provides traceable material recovery documentation suitable for corporate ESG disclosures."), 2);
@endphp

<!-- Editorial Page Header -->
  <header class="cu-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span> <a href="{{ url('/connect-with-us') }}">Connect With Us</a> <span>/</span> Contact
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'CONNECT & COLLABORATE' }}</span>
      <h1 class="ed-page-title" style="max-width: 820px;">{{ $page->title ?? 'Let’s Engineer Circular Impact Together' }}</h1>
      <p class="ed-page-lead" style="max-width: 760px;">
        {{ $page->lead_text ?? 'Whether you are an international buyer seeking certified Fair Trade upcycled fashion, a corporation planning zero-waste audits, or a funder exploring artisan livelihoods, our Delhi team is ready to assist.' }}
      </p>

      @if(!empty($page->content))
        <div class="mt-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      @endif

      <!-- Reassurance Badges -->
      @if($show('reassurance_badges') && count($reassuranceBadges))
      @php $badgeIcons = ['bi-patch-check-fill', 'bi-clock-history', 'bi-globe-americas']; @endphp
      <div class="cu-pill-strip">
        @foreach($reassuranceBadges as $bi => $badgeText)
          <div class="cu-badge-pill">
            <i class="bi {{ $badgeIcons[$bi % count($badgeIcons)] }}"></i>
            <span>{{ $badgeText }}</span>
          </div>
        @endforeach
      </div>
      @endif
    </div>
  </header>

  <!-- Main Contact Section -->
  <section class="ed-content-section" style="padding: 70px 0 90px; background-color: var(--warm-bg);">
    <div class="container px-lg-4">

      <!-- Quick Inquiry Intent Selector -->
      @if($show('intent_cards') && count($intentCards))
      @php $intentIcons = ['bi-box-seam', 'bi-gift', 'bi-arrow-repeat', 'bi-people']; @endphp
      @if($ev('intent_label', 'Select Your Primary Interest') !== '')
      <div class="mb-4">
        <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 1.2px; font-size: 11px;">{{ $ev('intent_label', 'Select Your Primary Interest') }}</span>
      </div>
      @endif
      <div class="cu-intent-row">
        @foreach($intentCards as $ii => $ic)
          <div class="cu-intent-card {{ $ii === 0 ? 'is-selected' : '' }}" onclick="selectInquiryIntent(@js($ic[2] ?: $ic[0]), this)">
            <div class="cu-intent-icon">
              <i class="bi {{ $intentIcons[$ii % count($intentIcons)] }}"></i>
            </div>
            <h3 class="cu-intent-title">{{ $ic[0] }}</h3>
            <p class="cu-intent-desc">{{ $ic[1] }}</p>
          </div>
        @endforeach
      </div>
      @endif

      <div class="row g-5 align-items-start">

        <!-- Left Column: Upgraded Inquiry Form -->
        @if($show('inquiry_form'))
        <div class="{{ ($show('hq_card') || $show('retail_card') || $show('faq_card')) ? 'col-lg-7' : 'col-12' }}">
          <div class="cu-form-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <span class="ed-section-tag mb-0">{{ $ev('form_tag', 'DIRECT INQUIRY') }}</span>
              <span class="text-muted small"><span class="text-danger">*</span> Required fields</span>
            </div>
            <h2 class="ed-section-title" style="font-size: 26px; margin-bottom: 8px;">{{ $ev('form_title', 'Send a Message to Our Leadership') }}</h2>
            <p class="text-secondary small mb-4" style="line-height: 1.6;">
              {{ $ev('form_desc', 'Please provide project details, delivery expectations, or technical questions. Our directors review and respond to each inquiry personally.') }}
            </p>

            @if(session('inquiry_success'))
              <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>
                  <strong>Inquiry Successfully Received!</strong><br>
                  {{ session('inquiry_success') }}
                </div>
              </div>
            @endif

            @if($errors->any())
              <div class="alert alert-danger mb-4">
                <ul class="mb-0 small ps-3">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('inquiry.submit') }}" method="POST" id="contactPageForm">
              @csrf
              <div class="row g-3">
                <!-- Full Name -->
                <div class="col-md-6 cu-form-group mb-0">
                  <label for="cuName" class="cu-form-label">Your Name <span class="text-danger">*</span></label>
                  <div class="cu-input-wrapper">
                    <i class="bi bi-person cu-input-icon"></i>
                    <input type="text" class="cu-form-control" id="cuName" name="name" value="{{ old('name') }}" placeholder="Full Name" required>
                  </div>
                </div>

                <!-- Email Address -->
                <div class="col-md-6 cu-form-group mb-0">
                  <label for="cuEmail" class="cu-form-label">Email Address <span class="text-danger">*</span></label>
                  <div class="cu-input-wrapper">
                    <i class="bi bi-envelope cu-input-icon"></i>
                    <input type="email" class="cu-form-control" id="cuEmail" name="email" value="{{ old('email') }}" placeholder="name@company.com" required>
                  </div>
                </div>

                <!-- Phone / WhatsApp -->
                <div class="col-md-6 cu-form-group mb-0">
                  <label for="cuPhone" class="cu-form-label">Phone / WhatsApp</label>
                  <div class="cu-input-wrapper">
                    <i class="bi bi-telephone cu-input-icon"></i>
                    <input type="tel" class="cu-form-control" id="cuPhone" name="phone" value="{{ old('phone') }}" placeholder="+91 / International number">
                  </div>
                </div>

                <!-- Company / Organization -->
                <div class="col-md-6 cu-form-group mb-0">
                  <label for="cuOrg" class="cu-form-label">Company or Organization</label>
                  <div class="cu-input-wrapper">
                    <i class="bi bi-building cu-input-icon"></i>
                    <input type="text" class="cu-form-control" id="cuOrg" name="organization" value="{{ old('organization') }}" placeholder="Enterprise or Agency">
                  </div>
                </div>

                <!-- Inquiry Nature -->
                <div class="col-12 cu-form-group mb-0">
                  <label for="cuSubject" class="cu-form-label">Nature of Inquiry <span class="text-danger">*</span></label>
                  <div class="cu-input-wrapper">
                    <i class="bi bi-tag cu-input-icon"></i>
                    <select class="cu-form-select" id="cuSubject" name="subject" required>
                      <option value="" disabled>Select an inquiry area</option>
                      @foreach($subjectOptions as $si => $opt)
                        <option value="{{ $opt }}" {{ (old('subject') ? old('subject') === $opt : $si === 0) ? 'selected' : '' }}>{{ $opt }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>

                <!-- Project Message -->
                <div class="col-12 cu-form-group mb-0">
                  <label for="cuMessage" class="cu-form-label">Project Scope &amp; Specifications <span class="text-danger">*</span></label>
                  <div class="cu-input-wrapper">
                    <i class="bi bi-chat-left-text cu-input-icon-textarea"></i>
                    <textarea class="cu-form-control" id="cuMessage" name="message" rows="5" placeholder="Please outline your product requirements, volume estimates, desired timelines, or corporate collaboration goals..." required>{{ old('message') }}</textarea>
                  </div>
                </div>

                <!-- Submit Button -->
                <div class="col-12 pt-2">
                  <button type="submit" id="cuSubmitBtn" class="cu-btn-submit-contact">
                    <span class="btn-text">{{ $ev('form_btn', 'Submit Inquiry') }} &rarr;</span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
        @endif

        <!-- Right Column: Headquarters, Retail & Quick FAQ -->
        @if($show('hq_card') || $show('retail_card') || $show('faq_card'))
        <div class="{{ $show('inquiry_form') ? 'col-lg-5' : 'col-12' }}">

          <!-- Headquarters & Atelier Card -->
          @if($show('hq_card'))
          <div class="cu-sidebar-card dark-theme">
            @if($ev('hq_badge', 'Headquarters & Innovation Lab') !== '')
              <span class="badge bg-white text-dark mb-3 text-uppercase px-2 py-1" style="font-size: 10px; letter-spacing: 1px;">{{ $ev('hq_badge', 'Headquarters & Innovation Lab') }}</span>
            @endif
            <h3 class="h4 fw-bold text-white mb-2" style="font-family: var(--font-heading);">{{ $ev('hq_title', 'Conserve India Ateliers') }}</h3>
            <p class="text-muted small mb-4" style="line-height: 1.6;">
              {{ $ev('hq_desc', 'Our master production units, material thermocompression laboratories, and artisan training centers are based in the Delhi-NCR national capital region.') }}
            </p>

            <div class="cu-info-item">
              <div class="cu-info-icon-box">
                <i class="bi bi-geo-alt-fill"></i>
              </div>
              <div class="small">
                <strong class="text-white d-block">Production Atelier &amp; Studio:</strong>
                <span class="text-muted">{{ $settings['contact_address'] ?? 'New Delhi / NCR, India' }}</span><br>
                @if($ev('hq_address_note', 'Atelier tours & visits welcome by prior appointment') !== '')
                  <span class="text-white-50" style="font-size: 11.5px;">{{ $ev('hq_address_note', 'Atelier tours & visits welcome by prior appointment') }}</span>
                @endif
              </div>
            </div>

            <div class="cu-info-item">
              <div class="cu-info-icon-box">
                <i class="bi bi-envelope-fill"></i>
              </div>
              <div class="small">
                <strong class="text-white d-block">Official Inquiries &amp; Proposals:</strong>
                <a href="mailto:{{ $settings['contact_email'] ?? 'info@conserveindia.org' }}" class="text-white fw-bold text-decoration-none">{{ $settings['contact_email'] ?? 'info@conserveindia.org' }}</a>
              </div>
            </div>

            @if(!empty($settings['contact_phone']))
              <div class="cu-info-item">
                <div class="cu-info-icon-box">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="small">
                  <strong class="text-white d-block">Phone / WhatsApp:</strong>
                  <a href="tel:{{ $settings['contact_phone'] }}" class="text-white fw-bold text-decoration-none">{{ $settings['contact_phone'] }}</a>
                </div>
              </div>
            @endif

            @if($ev('hq_hours', 'Monday – Saturday: 9:30 AM – 6:30 PM IST') !== '')
            <div class="cu-info-item">
              <div class="cu-info-icon-box">
                <i class="bi bi-clock-fill"></i>
              </div>
              <div class="small">
                <strong class="text-white d-block">Operating Hours:</strong>
                <span class="text-muted">{{ $ev('hq_hours', 'Monday – Saturday: 9:30 AM – 6:30 PM IST') }}</span>
              </div>
            </div>
            @endif

            <!-- Social Links inside Dark Card -->
            <div class="pt-3 mt-3 border-top border-secondary-subtle">
              <span class="text-white-50 small d-block mb-2">Connect via official social channels:</span>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                @if(!empty($settings['instagram_url']))
                  <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 12px;">
                    <i class="bi bi-instagram me-1 text-warning"></i> Instagram
                  </a>
                @endif
                @if(!empty($settings['linkedin_url']))
                  <a href="{{ $settings['linkedin_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 12px;">
                    <i class="bi bi-linkedin me-1 text-info"></i> LinkedIn
                  </a>
                @endif
                @if(!empty($settings['facebook_url']))
                  <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 12px;">
                    <i class="bi bi-facebook me-1 text-primary"></i> Facebook
                  </a>
                @endif
                @if(!empty($settings['youtube_url']))
                  <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-light rounded-pill px-3" style="font-size: 12px;">
                    <i class="bi bi-youtube me-1 text-danger"></i> YouTube
                  </a>
                @endif
              </div>
            </div>
          </div>
          @endif

          <!-- Retail Store Box -->
          @if($show('retail_card'))
          <div class="cu-sidebar-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <span class="ed-section-tag mb-0">{{ $ev('retail_tag', 'DIRECT RETAIL') }}</span>
              @if($ev('retail_badge', 'Consumer Orders') !== '')
                <span class="badge bg-light text-success border border-success-subtle px-2 py-1 small">{{ $ev('retail_badge', 'Consumer Orders') }}</span>
              @endif
            </div>
            <h4 class="fw-bold mb-2" style="font-size: 18px; font-family: var(--font-heading); color: var(--primary-forest);">{{ $ev('retail_title', 'Lifaffa by Conserve') }}</h4>
            <p class="text-muted small mb-3" style="line-height: 1.6;">
              {{ $ev('retail_desc', 'Looking to purchase individual patented upcycled handbags, laptop folios, kitchen aprons, or home decor items for personal use? Visit our official e-commerce storefront.') }}
            </p>
            @php $retailLink = $ev('retail_link', 'https://www.lifaffa.com'); @endphp
            @if($ev('retail_btn', 'Shop Online at Lifaffa.com') !== '')
              <a href="{{ Str::startsWith($retailLink, ['http', '#']) ? $retailLink : url($retailLink) }}" target="{{ Str::startsWith($retailLink, 'http') ? '_blank' : '_self' }}" rel="noopener noreferrer" class="ed-link-arrow">
                {{ $ev('retail_btn', 'Shop Online at Lifaffa.com') }} &nearr;
              </a>
            @endif
          </div>
          @endif

          <!-- Quick FAQ / Support Details -->
          @if($show('faq_card') && count($faqList))
          <div class="cu-sidebar-card">
            <h4 class="fw-bold mb-3" style="font-size: 16px; font-family: var(--font-heading); color: var(--primary-forest);">{{ $ev('faq_title', 'Frequently Asked Questions') }}</h4>
            @foreach($faqList as $fi => $faq)
              <details class="cu-faq-toggle {{ $loop->last ? 'mb-0' : '' }}">
                <summary class="fw-semibold small" style="cursor: pointer; color: var(--text-primary);">
                  {{ $faq[0] }}
                </summary>
                <p class="text-muted small mt-2 mb-0" style="line-height: 1.5;">
                  {{ $faq[1] }}
                </p>
              </details>
            @endforeach
          </div>
          @endif

        </div>
        @endif

      </div>
    </div>
  </section>

  <!-- Interactive Script for Intent Selector -->
  <script>
    function selectInquiryIntent(intentValue, el) {
      document.querySelectorAll('.cu-intent-card').forEach(function(card) {
        card.classList.remove('is-selected');
      });
      el.classList.add('is-selected');

      var subjectSelect = document.getElementById('cuSubject');
      if (subjectSelect && intentValue) {
        for (var i = 0; i < subjectSelect.options.length; i++) {
          if (subjectSelect.options[i].value === intentValue) {
            subjectSelect.selectedIndex = i;
            break;
          }
        }
      }
    }
  </script>
@endsection