@extends('website.layouts.app')

@section('title', 'About Us — Conserve India | Our Mission, Founders & Heritage')
@section('description', 'Learn about Conserve India\'s journey since 1997, founders Anita & Shalabh Ahuja, patented HRP technology, and commitment to Fair Trade artisan livelihoods.')

@section('content')
@php
  $extra = $page->extra_data ?? [];
  $ev = fn(string $key, string $default = ''): string => array_key_exists($key, $extra) ? (string)($extra[$key] ?? '') : $default;
  $parseLines = function (?string $text, int $parts = 2): array {
    if (!$text) return [];
    $rows = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    return array_map(function ($line) use ($parts) {
      if ($parts === 1) return $line;
      if (str_contains($line, '|')) {
        return array_pad(array_map('trim', explode('|', $line, $parts)), $parts, '');
      }
      if (str_contains($line, ':')) {
        return array_pad(array_map('trim', explode(':', $line, 2)), 2, '');
      }
      return array_pad([$line], $parts, '');
    }, $rows);
  };

  $genesisParagraphs = $parseLines($ev('genesis_body', "In 1997, founders Anita Ahuja and Shalabh Ahuja set out to address urban ecological crises in Delhi. Initially focused on energy conservation and clean air lobbying, their field work quickly led them to the acute challenge of urban solid waste management.\nAt the time, Delhi's landfills were suffocating under mountains of discarded polythene bags that contaminated soil and choked drains. Meanwhile, in surrounding informal settlements, thousands of ragpickers lived in dangerous conditions without legal recognition or fair income.\nAnita envisioned a transformative model: converting discarded plastic into a premium raw material, and training informal waste collectors into respected master artisans."), 1);

  $hrpPoints = $parseLines($ev('hrp_points', "Zero Chemical Dyes: Color patterns emerge solely from sorted plastic bags, preventing toxic wastewater runoff.\nDurable & Water-Resistant: High tensile strength engineered to substitute leather and virgin PVC.\nCertified Fair Trade: Complete traceability with verified living wages for every artisan."), 2);

  $valuesList = $parseLines($ev('values_list', "Radical Dignity: Fair Trade living wages and social security.\nAuthentic Circularity: Zero chemical dye, zero greenwashing.\nInclusive Innovation: Design-led solutions empowering grassroots hands.\nTransparent Traceability: Complete auditability from waste pile to shelf."), 2);

  $paradigmsList = $parseLines($ev('paradigms_list', "Circular Materials Paradigm | Treating post-consumer plastic waste not as refuse, but as an engineered raw material that substitutes leather and virgin synthetics.\nInformal Worker Integration | Transitioning unrecognized ragpickers into skilled artisans, technical sorters, and registered cooperative members with verified labor protections.\nFair Trade & Ethical Value Chains | Adhering strictly to WFTO standards: transparent wage premiums, safe atelier ergonomics, healthcare access, and zero child labor."), 2);

  $thematicList = $parseLines($ev('thematic_list', "Environmental Conservation | Urban plastic diversion, municipal waste segregation, and reduction of landfill leachate contamination.\nLivelihood Generation | Vocational skill building in master cutting, sewing, and material processing with above-minimum living incomes.\nWomen & Refugee Empowerment | Dedicated programs for UNHCR Afghan refugees (Akseer) and women waste collectors in health, hygiene & banking.\nPolicy & Advocacy | Championing informal sector inclusion in Extended Producer Responsibility (EPR) laws and national waste guidelines."), 2);

  $socialParagraphs = $parseLines($ev('social_body', "Traditional non-profits depend on fleeting donor cycles; traditional businesses often exploit informal labor. Conserve India breaks both moulds by fusing patented material IP with grassroots cooperative manufacturing.\nBy establishing high-margin, design-driven upcycled export channels (Whole Foods Market, Lifaffa), revenue is continually reinvested into free artisan vocational training, worker healthcare, and community education centers."), 1);

  $blueprintSteps = $parseLines($ev('blueprint_steps', "Invention: Patented HRP plastic upcycling technology\nInclusion: 3,000+ waste pickers organized into formal value chains\nIncubation: DDU-GKY design-led youth upcycling incubator\nIndependence: Sustainable revenue via certified B2B & retail trade"), 2);

  $teamMembers = $parseLines($ev('team_members', "Anita Ahuja | Co-Founder & Creative Director | Pioneer of patented HRP technology, artist, designer, and social activist leading material research and artisan ateliers.\nShalabh Ahuja | Co-Founder & Strategy Lead | Environmental engineer driving corporate partnerships, policy advocacy, waste diagnostic audits, and EPR frameworks.\nAtelier Master Team | Design, Cutting & Stitching | Veteran craft leads mentoring batches of informal waste pickers and UNHCR refugees in high-precision upcycled fashion.\nCommunity Mobilizers | Field & Association Leads | Managing the Delhi/Haryana Waste Collectors Association, health camps, and women's financial literacy sessions."), 3);

  $milestonesList = $parseLines($ev('milestones_list', "1997 | Foundation | Civic Movement | Established in New Delhi by Anita and Shalabh Ahuja, pioneering clean air, energy conservation legislation, and civic waste segregation programs. | New Delhi Urban Focus\n2003 | Patent Milestone | HRP Invention | Patented Handmade Recycled Plastic (HRP), launching our first artisan training atelier for Delhi ragpickers, turning discarded plastic bags into fashion textiles. | Patented IP Technology\n2006 | Global Reach | Global Retail Export | Formed distribution partnerships across the US through Whole Foods Market nationwide and expanded to over 1,000 independent design retailers across Europe. | Whole Foods US Partner\n2020 | National Honor | Project Sahyog Relief | Ranked in India's top 50 COVID-19 last-mile emergency responders, providing community kitchens, emergency food, and hygiene kits for migrant waste pickers. | Top 50 National Relief"), 5);

  $summaryStrip = $parseLines($ev('summary_strip', "1997 – Present | 25+ Years Dedicated Service\n500+ Tons | Verified Plastic Diverted\n3,000+ | Waste Collectors Organized\n1,000+ | Global Retail Stockists"), 2);
@endphp

<!-- Editorial Page Header -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span> About Us
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'ORGANIZATIONAL HERITAGE' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Pioneering Circularity Since 1997' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? ($settings['about_intro_lead'] ?? 'Conserve India operates at the intersection of environmental conservation and social justice—diverting urban plastic waste while empowering marginalized waste pickers and refugee women with dignified, employable opportunities.') }}
      </p>
      @if(!empty($page->content))
        <div class="mt-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      @endif
    </div>
  </header>

  <!-- Section 1: The Genesis & Founders -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">{{ $extra['genesis_tag'] ?? "THE FOUNDERS' VISION" }}</span>
          <h2 class="ed-section-title">{{ $extra['genesis_title'] ?? 'From Overflowing Landfills to Dignified Livelihoods' }}</h2>
          @foreach($genesisParagraphs as $para)
            <p class="text-secondary" style="line-height: 1.7; font-size: 15px;">{{ $para }}</p>
          @endforeach
        </div>
        <div class="col-lg-6">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/' . ($extra['genesis_image'] ?? 'assets/images/hero-artisan.jpg')) }}" alt="Conserve India artisan handcrafting in Delhi workshop" class="ed-media-img">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 2: Patented Breakthrough -->
  <section class="ed-content-section-muted">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 order-lg-2">
          <span class="ed-section-tag">{{ $extra['hrp_tag'] ?? 'MATERIAL ENGINEERING' }}</span>
          <h2 class="ed-section-title">{{ $extra['hrp_title'] ?? 'Patented Handmade Recycled Plastic (HRP)' }}</h2>
          <p class="text-secondary" style="line-height: 1.7; font-size: 15px;">
            {{ $extra['hrp_body'] ?? 'After years of hands-on material research, Conserve engineered and patented Handmade Recycled Plastic (HRP) — a revolutionary material produced by washing, sorting, and thermocompressing discarded polythene bags into durable, leather-like sheets.' }}
          </p>
          <ul class="ed-service-deliverables mt-4">
            @foreach($hrpPoints as $pt)
              <li><i class="bi bi-check2"></i><span><strong>{{ $pt[0] }}:</strong> {{ $pt[1] }}</span></li>
            @endforeach
          </ul>
        </div>
        <div class="col-lg-6 order-lg-1">
          <div class="ed-media-box" style="aspect-ratio: 4 / 3;">
            <img src="{{ asset('website/' . ($extra['hrp_image'] ?? 'assets/images/upcycling-innovation.jpg')) }}" alt="Patented HRP materials and upcycled tote bags" class="ed-media-img">
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 1.5: Mission, Vision & Core Values -->
  <section class="ed-content-section" id="mission-vision" style="background: #fff; border-top: 1px solid var(--border-subtle);">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">PURPOSE &amp; GUIDING COMPASS</span>
        <h2 class="ed-section-title">{{ $extra['mv_title'] ?? 'Mission, Vision & Core Values' }}</h2>
        <p class="ed-section-desc mx-auto">
          {{ $extra['mv_desc'] ?? "Driving systemic ecological regeneration while establishing equitable, dignified social inclusion for India's informal waste workforce." }}
        </p>
      </div>

      <div class="row g-4">
        <div class="col-lg-4">
          <div class="ed-step-card h-100 p-4" style="border: 1px solid var(--border-light); background: #fdfcf9;">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(28, 59, 45, 0.1); color: var(--primary-forest); font-size: 22px;">
              <i class="bi bi-compass-fill"></i>
            </div>
            <h3 class="h4 fw-bold mb-3" style="color: var(--primary-forest);">Our Mission</h3>
            <p class="text-secondary small mb-0" style="line-height: 1.7;">
              {{ $extra['mission_text'] ?? 'To eliminate urban plastic pollution through patented, design-led circular upcycling, while transforming underprivileged waste pickers and refugee women into skilled artisans with fair wages, financial security, and social dignity.' }}
            </p>
          </div>
        </div>

        <div class="col-lg-4">
          <div class="ed-step-card h-100 p-4" style="border: 1px solid var(--border-light); background: #fdfcf9;">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(28, 59, 45, 0.1); color: var(--primary-forest); font-size: 22px;">
              <i class="bi bi-eye-fill"></i>
            </div>
            <h3 class="h4 fw-bold mb-3" style="color: var(--primary-forest);">Our Vision</h3>
            <p class="text-secondary small mb-0" style="line-height: 1.7;">
              {{ $extra['vision_text'] ?? 'A regenerative world where zero post-consumer waste reaches landfills, and where informal waste collectors are formally recognized, celebrated, and economically empowered partners in the global green transition.' }}
            </p>
          </div>
        </div>

        <div class="col-lg-4" id="values">
          <div class="ed-step-card h-100 p-4" style="border: 1px solid var(--border-light); background: #fdfcf9;">
            <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; border-radius: 12px; background: rgba(28, 59, 45, 0.1); color: var(--primary-forest); font-size: 22px;">
              <i class="bi bi-shield-check"></i>
            </div>
            <h3 class="h4 fw-bold mb-3" style="color: var(--primary-forest);">Core Values</h3>
            <ul class="list-unstyled d-flex flex-column gap-2 text-secondary small mb-0">
              @foreach($valuesList as $val)
                <li><i class="bi bi-check-circle-fill text-success me-2"></i> <strong>{{ $val[0] }}:</strong> {{ $val[1] }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 1.6: Impact Numbers (Connected to Admin Verified Impact Counter) -->
  <section class="ed-impact-section" id="impact" style="padding: 70px 0;">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">VERIFIED IMPACT</span>
        <h2 class="ed-section-title">Impact Numbers at a Glance</h2>
        <p class="ed-section-desc mx-auto">Verified figures from Conserve India&rsquo;s Impact Counter, managed directly from the Admin Portal.</p>
      </div>

      @php
        $fallbackAboutMetrics = [
          ['value' => 360, 'suffix' => '', 'unit' => 'Tonnes', 'label' => 'Tonnes of plastic upcycled to date', 'period' => 'Cumulative Impact'],
          ['value' => 2800, 'suffix' => '', 'unit' => 'People', 'label' => 'Number of people trained in upcycling processes', 'period' => 'Capacity Building'],
          ['value' => 150, 'suffix' => '%', 'unit' => 'Income Growth', 'label' => 'Percentage increase in income of waste pickers', 'period' => 'Livelihood Upliftment'],
          ['value' => 24000, 'suffix' => '', 'unit' => 'kg / year', 'label' => 'Kilograms of plastic recycled per year', 'period' => 'Annual Recovery'],
          ['value' => 3600, 'suffix' => '', 'unit' => 'Bags / year', 'label' => 'Plastic bags upcycled per year', 'period' => 'Annual Upcycling'],
          ['value' => 53000, 'suffix' => '', 'unit' => 'kg CO₂', 'label' => 'Kilograms of CO₂ avoided', 'period' => 'Climate Impact'],
        ];
        $aboutMetrics = (isset($impactMetrics) && $impactMetrics->isNotEmpty())
          ? $impactMetrics->map(fn($m) => [
              'value' => $m->value,
              'suffix' => $m->suffix ?? '',
              'unit' => $m->unit ?? '',
              'label' => $m->label,
              'period' => $m->period ?? '',
            ])->all()
          : $fallbackAboutMetrics;
      @endphp

      <div class="ed-impact-grid">
        @foreach($aboutMetrics as $metric)
          <div class="ed-impact-item">
            <div class="ed-impact-stat">
              {{ number_format($metric['value']) }}{{ $metric['suffix'] }}
              @if($metric['unit'] && $metric['suffix'] === '')
                <span style="font-size: 0.45em; font-weight: 600; color: var(--primary-forest);">{{ $metric['unit'] }}</span>
              @endif
            </div>
            <div class="ed-impact-label">{{ $metric['label'] }}</div>
            @if(!empty($metric['period']))
              <span class="ed-impact-period">{{ $metric['period'] }}</span>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Section 1.7: Supporting Paradigms & Thematic Areas -->
  <section class="ed-content-section" id="paradigms" style="background: #fbfaf6; border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle);">
    <div class="container px-lg-4">
      <div class="row g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">CONCEPTUAL FRAMEWORK</span>
          <h2 class="ed-section-title mb-4">Supporting Paradigms</h2>
          <p class="text-secondary small mb-4" style="line-height: 1.7;">
            {{ $extra['paradigms_intro'] ?? 'Our approach synthesizes modern industrial ecology with grassroots human rights, moving away from charitable handouts toward autonomous, self-sustaining economic engines.' }}
          </p>

          @php $pIcons = ['bi-arrow-repeat', 'bi-person-hearts', 'bi-award-fill']; @endphp
          <div class="d-flex flex-column gap-3">
            @foreach($paradigmsList as $pi => $par)
              <div class="d-flex gap-3 align-items-start p-3 bg-white rounded-3 border border-light-subtle">
                <div class="text-success fs-4"><i class="bi {{ $pIcons[$pi % count($pIcons)] }}"></i></div>
                <div>
                  <h4 class="h6 fw-bold mb-1" style="color: var(--primary-forest);">{{ $par[0] }}</h4>
                  <p class="text-muted small mb-0">{{ $par[1] }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="col-lg-6" id="thematic-areas">
          <span class="ed-section-tag">STRATEGIC FOCUS</span>
          <h2 class="ed-section-title mb-4">Thematic Areas</h2>
          <p class="text-secondary small mb-4" style="line-height: 1.7;">
            {{ $extra['thematic_intro'] ?? "Conserve India's operational roadmap addresses four interrelated thematic domains to achieve holistic, durable community transformation:" }}
          </p>

          <div class="row g-3">
            @foreach($thematicList as $ti => $thm)
              <div class="col-sm-6">
                <div class="p-3 bg-white rounded-3 border border-light-subtle h-100">
                  <span class="badge bg-success-subtle text-success mb-2 px-2 py-1">Pillar 0{{ $ti + 1 }}</span>
                  <h4 class="h6 fw-bold mb-2" style="color: var(--primary-forest);">{{ $thm[0] }}</h4>
                  <p class="text-muted small mb-0">{{ $thm[1] }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 1.8: Redesigning a New Model for Social Enterprise -->
  <section class="ed-content-section" id="social-enterprise" style="background: #fff;">
    <div class="container px-lg-4">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="ed-section-tag">#DESIGNING A NEW MODEL</span>
          <h2 class="ed-section-title">{{ $extra['social_title'] ?? 'Redesigning Social Enterprise for Lasting Impact' }}</h2>
          @foreach($socialParagraphs as $sp)
            <p class="text-secondary small mb-3" style="line-height: 1.7;">{{ $sp }}</p>
          @endforeach
          <div class="d-flex gap-3 pt-1">
            <a href="{{ url('/capacity-building') }}" class="btn-primary-forest text-nowrap">Explore Artisan Models &rarr;</a>
            <a href="{{ url('/gallery') }}" class="ed-btn-outline">View Projects Gallery</a>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="p-4 p-md-5 rounded-4" style="background: linear-gradient(135deg, #1c3b2d 0%, #2b5441 100%); color: #fff;">
            <h3 class="h4 font-serif text-white mb-3">The Conserve Hybrid Blueprint</h3>
            <div class="d-flex flex-column gap-3">
              @foreach($blueprintSteps as $bi => $bp)
                <div class="d-flex align-items-center gap-3">
                  <div class="badge bg-white text-dark rounded-circle p-2 fs-6" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">{{ $bi + 1 }}</div>
                  <div><strong>{{ $bp[0] }}:</strong> {{ $bp[1] }}</div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Dynamic Section: Flagship Initiatives in Action -->
  @if(isset($initiatives) && $initiatives->isNotEmpty())
  <section class="ed-content-section" style="background: #ffffff; border-top: 1px solid var(--border-subtle);">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">WHAT WE CHAMPION</span>
        <h2 class="ed-section-title">Flagship Initiatives in Action</h2>
        <p class="ed-section-desc mx-auto">Discover the grassroots and circular initiatives directed and sustained by our leadership and community teams.</p>
      </div>

      <div class="row g-4">
        @foreach($initiatives as $item)
          <div class="col-md-6 col-lg-3">
            <div class="ed-step-card h-100 d-flex flex-column justify-content-between p-3" style="border: 1px solid var(--border-light); border-radius: 12px; background: #fdfcf9;">
              <div>
                <div class="rounded-3 overflow-hidden mb-3" style="height: 160px; background: #e8eee9;">
                  @if($item->image)
                    <img src="{{ asset('website/' . $item->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->title }}">
                  @else
                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                      <i class="bi bi-flower1 fs-1 text-success opacity-50"></i>
                    </div>
                  @endif
                </div>
                @if($item->meta)
                  <span class="badge bg-success-subtle text-success small mb-2">{{ $item->meta }}</span>
                @endif
                <h3 class="h6 fw-bold mb-2" style="color: var(--primary-forest);">{{ $item->title }}</h3>
                <p class="text-muted small mb-3" style="line-height: 1.6;">{{ Str::limit($item->short_description, 95) }}</p>
              </div>
              <div class="pt-2 border-top border-light-subtle">
                <a href="{{ $item->link ? (Str::startsWith($item->link, ['http', '#']) ? $item->link : url($item->link)) : url('/our-work') }}" class="text-success fw-semibold small text-decoration-none">
                  Learn More &rarr;
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <!-- Section 1.9: Meet The Team (Core Team) -->
  <section class="ed-content-section" id="team" style="background: #fbfaf6; border-top: 1px solid var(--border-subtle);">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">LEADERSHIP &amp; STEWARDS</span>
        <h2 class="ed-section-title">{{ $extra['team_title'] ?? 'Meet The Core Team' }}</h2>
        <p class="ed-section-desc mx-auto">
          {{ $extra['team_desc'] ?? "Passionate innovators, designers, community organizers, and master artisans steering Conserve India's multi-decade mission." }}
        </p>
      </div>

      @php $teamIcons = ['bi-person-fill', 'bi-person-fill', 'bi-person-gear', 'bi-people-fill']; @endphp
      <div class="row g-4 justify-content-center">
        @foreach($teamMembers as $tIdx => $member)
          <div class="col-md-6 col-lg-3">
            <div class="bg-white rounded-3 p-4 text-center border border-light-subtle h-100 shadow-sm d-flex flex-column justify-content-between">
              <div>
                <div class="mx-auto mb-3 rounded-circle overflow-hidden" style="width: 100px; height: 100px; background: #e8eee9; display: flex; align-items: center; justify-content: center;">
                  <i class="bi {{ $teamIcons[$tIdx % count($teamIcons)] }}" style="font-size: 54px; color: var(--primary-forest);"></i>
                </div>
                <h3 class="h5 fw-bold mb-1" style="color: var(--primary-forest);">{{ $member[0] }}</h3>
                <span class="text-success small fw-semibold d-block mb-2">{{ $member[1] }}</span>
                <p class="text-muted small mb-0">{{ $member[2] }}</p>
              </div>
              <div class="ed-team-socials">
                <a href="{{ $settings['linkedin_url'] ?? 'https://www.linkedin.com/company/conserve-india/' }}" target="_blank" rel="noopener noreferrer" class="ed-team-social-link" aria-label="{{ $member[0] }} LinkedIn">
                  <i class="bi bi-linkedin"></i>
                </a>
                <a href="{{ $settings['instagram_url'] ?? 'https://www.instagram.com/conserveindia/' }}" target="_blank" rel="noopener noreferrer" class="ed-team-social-link" aria-label="{{ $member[0] }} Instagram">
                  <i class="bi bi-instagram"></i>
                </a>
                <a href="mailto:{{ $settings['contact_email'] ?? 'info@conserveindia.org' }}" class="ed-team-social-link" aria-label="Contact {{ $member[0] }}">
                  <i class="bi bi-envelope-fill"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Section 3: Milestones & Record -->
  <section class="ed-content-section" id="milestones">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">MILESTONES &amp; RECORD</span>
        <h2 class="ed-section-title">{{ $extra['milestones_title'] ?? 'Over 25 Years of Groundbreaking Impact' }}</h2>
        <p class="ed-section-desc mx-auto">{{ $extra['milestones_desc'] ?? 'Key turning points in our evolution from a civic advocacy initiative into an internationally recognized circular enterprise.' }}</p>
      </div>

      <div class="row g-4">
        @foreach($milestonesList as $ms)
          <div class="col-md-6 col-lg-3">
            <div class="ed-step-card h-100 d-flex flex-column justify-content-between p-4" style="border: 1px solid var(--border-light); border-radius: 10px; background: #ffffff;">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <span class="ed-step-badge mb-0">{{ $ms[0] }}</span>
                  <span class="badge bg-success-subtle text-success small">{{ $ms[1] }}</span>
                </div>
                <h3 class="fw-bold mb-2" style="font-size: 18px; font-family: var(--font-heading); color: var(--primary-forest);">{{ $ms[2] }}</h3>
                <p class="text-muted small mb-0" style="line-height: 1.6;">{{ $ms[3] }}</p>
              </div>
              @if(!empty($ms[4]))
                <div class="pt-3 mt-3 border-top border-light-subtle text-secondary small">
                  <i class="bi bi-check2-circle text-success me-1"></i> {{ $ms[4] }}
                </div>
              @endif
            </div>
          </div>
        @endforeach
      </div>

      <!-- Verified Achievements & Records Summary Strip -->
      <div class="row g-3 mt-4 pt-2">
        @foreach($summaryStrip as $sum)
          <div class="col-6 col-md-3">
            <div class="p-3 bg-white rounded-3 border border-light-subtle text-center">
              <div class="h4 fw-bold text-success mb-1">{{ $sum[0] }}</div>
              <div class="small text-muted">{{ $sum[1] }}</div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Dynamic Section: Global Partner Testimonials -->
      @if(isset($testimonials) && $testimonials->isNotEmpty())
      <div class="mt-5 pt-4 border-top border-light-subtle">
        <div class="text-center mb-4">
          <span class="ed-section-tag">GLOBAL TRUST &amp; RECOGNITION</span>
          <h2 class="ed-section-title">What Our Global Partners Say</h2>
          <p class="ed-section-desc mx-auto">Endorsements from international retail partners, certifiers, and grassroots development allies.</p>
        </div>

        <div class="row g-4 justify-content-center">
          @foreach($testimonials as $item)
            <div class="col-md-6 col-lg-4">
              <div class="bg-white rounded-3 p-4 border border-light-subtle h-100 shadow-sm d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="text-success fs-3"><i class="bi bi-quote"></i></div>
                    @if($item->logo)
                      <div style="height: 36px; max-width: 110px;">
                        <img src="{{ asset('website/' . $item->logo) }}" class="h-100 w-auto object-fit-contain" alt="{{ $item->author }}">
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
      @endif

      <!-- Dynamic Section: Dispatches & Latest Green Stories -->
      @if(isset($recentStories) && $recentStories->isNotEmpty())
      <div class="mt-5 pt-4 border-top border-light-subtle">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between mb-4">
          <div>
            <span class="ed-section-tag">DISPATCHES &amp; FIELD NOTES</span>
            <h2 class="ed-section-title mb-0">Latest Stories from Our Ateliers</h2>
          </div>
          <a href="{{ url('/green-stories') }}" class="ed-btn-outline mt-3 mt-md-0">
            View All Green Stories &rarr;
          </a>
        </div>

        <div class="row g-4">
          @foreach($recentStories as $story)
            <div class="col-md-6 col-lg-4">
              <article class="bg-white rounded-3 overflow-hidden border border-light-subtle h-100 shadow-sm d-flex flex-column justify-content-between">
                <div>
                  <div class="position-relative overflow-hidden" style="height: 190px; background: #e8eee9;">
                    @if($story->image)
                      <img src="{{ asset('website/' . $story->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $story->title }}">
                    @else
                      <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                        <i class="bi bi-newspaper fs-1 text-secondary opacity-50"></i>
                      </div>
                    @endif
                    @if($story->category)
                      <span class="position-absolute top-0 start-0 m-3 badge bg-white text-dark shadow-sm">{{ $story->category }}</span>
                    @endif
                  </div>
                  <div class="p-4">
                    <span class="text-muted small d-block mb-1">
                      <i class="bi bi-calendar3 me-1"></i> {{ $story->published_date ? $story->published_date->format('M d, Y') : $story->created_at->format('M d, Y') }}
                    </span>
                    <h3 class="h6 fw-bold mb-2" style="color: var(--primary-forest);">
                      <a href="{{ route('story.detail', $story->slug ?: $story->id) }}" class="text-decoration-none text-dark">
                        {{ $story->title }}
                      </a>
                    </h3>
                    <p class="text-muted small mb-0" style="line-height: 1.6;">
                      {{ Str::limit($story->summary ?: strip_tags($story->content), 95) }}
                    </p>
                  </div>
                </div>
                <div class="p-4 pt-0">
                  <a href="{{ route('story.detail', $story->slug ?: $story->id) }}" class="text-success fw-semibold small text-decoration-none">
                    Read Full Story &rarr;
                  </a>
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </div>
      @endif

      <!-- Quote Banner -->
      <div class="ed-quote-banner mt-5">
        <div class="row align-items-center">
          <div class="col-lg-8 mb-4 mb-lg-0">
            <span class="ed-section-tag" style="color: #a4ceb5;">OUR GUIDING PRINCIPLE</span>
            <h3 class="text-white">{{ $extra['quote_title'] ?? 'When waste becomes a resource, communities become stronger.' }}</h3>
            <p class="text-white-50 mb-0">{{ $extra['quote_desc'] ?? 'Every meter of upcycled material and every corporate collaboration directly finances dignified livelihoods for marginalized artisans.' }}</p>
          </div>
          <div class="col-lg-4 text-lg-end">
            <a href="{{ url('/connect-with-us#partner') }}" class="ed-btn-primary" style="background-color: #ffffff; color: #141716; border-color: #ffffff;">
              Collaborate With Us &rarr;
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
@endsection
