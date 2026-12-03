@extends('website.layouts.app')

@section('title', 'Services & Capabilities — Conserve India | Practical Ways to Work Towards a Circular Future')
@section('description', 'Conserve India works with businesses, institutions, communities and learning groups across Consulting & Advisory, Events & Outreach, Education & Training, and Stay & Learn immersion experiences.')

@section('content')
  <!-- 1. Page Hero Section -->
  <header class="ed-inner-hero">
    <img src="{{ !empty($page->banner_image) ? (str_starts_with($page->banner_image, 'http') ? $page->banner_image : asset('website/' . $page->banner_image)) : asset('website/assets/images/belief-sapling.jpg') }}" alt="Conserve India sustainability consulting, training, and community engagement" class="ed-inner-hero-bg">
    <div class="ed-inner-hero-scrim"></div>
    <div class="container px-lg-4 ed-inner-hero-content">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> Services &amp; Capabilities
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'SERVICES & CAPABILITIES' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Practical ways to work towards a more circular future.' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Conserve India works with businesses, institutions, communities and learning groups to explore environmental solutions, build skills and create meaningful engagement. Our services bring together our experience in waste, upcycling, training and community programmes.' }}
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

  @if(isset($serviceItems) && $serviceItems->isNotEmpty())
  <style>
    .srv-pill-nav {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 7px 16px;
      border-radius: 999px;
      font-size: 13px;
      font-weight: 600;
      background: #f8f7f3;
      border: 1px solid var(--border-subtle);
      color: var(--primary-forest);
      text-decoration: none;
      transition: all 0.2s ease;
    }
    .srv-pill-nav:hover {
      background: var(--primary-forest);
      border-color: var(--primary-forest);
      color: #ffffff;
    }
    .srv-media-frame {
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      background: #e8eee9;
      box-shadow: 0 14px 34px rgba(20, 23, 22, 0.08);
    }
    .srv-media-slide {
      aspect-ratio: 4 / 3;
      cursor: zoom-in;
    }
    .srv-nav-btn {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: rgba(20, 23, 22, 0.6);
      border: 1px solid rgba(255, 255, 255, 0.22);
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(4px);
    }
    .srv-thumb-btn {
      border: 2px solid transparent;
      border-radius: 8px;
      overflow: hidden;
      padding: 0;
      aspect-ratio: 4 / 3;
      opacity: 0.7;
      transition: all 0.2s ease;
      background: #e8eee9;
    }
    .srv-thumb-btn.active,
    .srv-thumb-btn:hover {
      opacity: 1;
      border-color: var(--primary-forest);
    }
  </style>

  <!-- Quick Jump Service Pills -->
  <section class="py-4 bg-white border-bottom border-light-subtle">
    <div class="container px-lg-4">
      <div class="d-flex flex-wrap align-items-center justify-content-center gap-2">
        @foreach($serviceItems as $idx => $sItem)
          <a href="#service-{{ $sItem->resolved_slug }}" class="srv-pill-nav">
            <span class="opacity-75">0{{ $idx + 1 }}</span> {{ $sItem->heading }}
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Alternating Editorial Service Sections -->
  @foreach($serviceItems as $idx => $sItem)
    @php
      $imgs = $sItem->image_urls;
      $isReverse = ($idx % 2 === 1);
    @endphp
    <section class="{{ $isReverse ? 'ed-content-section-muted' : 'ed-content-section' }}" id="service-{{ $sItem->resolved_slug }}" style="scroll-margin-top: 90px;">
      <div class="container px-lg-4">
        <div class="row align-items-center g-5">

          <!-- Media Column -->
          <div class="col-lg-6 {{ $isReverse ? 'order-lg-2' : 'order-lg-1' }}">
            @if(count($imgs) > 1)
              <div id="serviceCarousel{{ $sItem->id }}" class="carousel slide srv-media-frame mb-2" data-bs-ride="false" data-srv-id="{{ $sItem->id }}">
                <div class="carousel-inner">
                  @foreach($imgs as $imgIdx => $imgUrl)
                    <div class="carousel-item srv-media-slide {{ $imgIdx === 0 ? 'active' : '' }}">
                      <img src="{{ $imgUrl }}" alt="{{ $sItem->heading }} — Photo {{ $imgIdx + 1 }}" class="d-block w-100 h-100 object-fit-cover" onclick='openServiceGalleryLightbox(@json($imgs), {{ $imgIdx }}, @json($sItem->heading))' loading="lazy">
                    </div>
                  @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel{{ $sItem->id }}" data-bs-slide="prev" style="width: 14%; opacity: 1;">
                  <span class="srv-nav-btn"><i class="bi bi-chevron-left"></i></span>
                  <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel{{ $sItem->id }}" data-bs-slide="next" style="width: 14%; opacity: 1;">
                  <span class="srv-nav-btn"><i class="bi bi-chevron-right"></i></span>
                  <span class="visually-hidden">Next</span>
                </button>
                <span class="position-absolute bottom-0 end-0 m-3 badge bg-dark bg-opacity-75 px-3 py-2 rounded-pill" style="z-index: 2;">
                  <i class="bi bi-images me-1"></i>{{ count($imgs) }} Photos
                </span>
              </div>

              <!-- Thumbnails -->
              <div class="row g-2 srv-thumb-strip" data-srv-id="{{ $sItem->id }}">
                @foreach($imgs as $imgIdx => $imgUrl)
                  <div class="col-3 col-sm-2">
                    <button type="button" class="srv-thumb-btn w-100 {{ $imgIdx === 0 ? 'active' : '' }}" data-bs-target="#serviceCarousel{{ $sItem->id }}" data-bs-slide-to="{{ $imgIdx }}" data-index="{{ $imgIdx }}">
                      <img src="{{ $imgUrl }}" alt="{{ $sItem->heading }}" class="w-100 h-100 object-fit-cover">
                    </button>
                  </div>
                @endforeach
              </div>
            @elseif(count($imgs) === 1)
              <div class="srv-media-frame">
                <div class="srv-media-slide">
                  <img src="{{ $imgs[0] }}" alt="{{ $sItem->heading }}" class="w-100 h-100 object-fit-cover" onclick='openServiceGalleryLightbox(@json($imgs), 0, @json($sItem->heading))' loading="lazy">
                </div>
              </div>
            @else
              <div class="rounded-4 border d-flex align-items-center justify-content-center text-muted" style="aspect-ratio: 4 / 3; background: #e8eee9;">
                <i class="bi bi-layers fs-1 opacity-50"></i>
              </div>
            @endif
          </div>

          <!-- Content Column -->
          <div class="col-lg-6 {{ $isReverse ? 'order-lg-1' : 'order-lg-2' }}">
            <span class="ed-section-tag">SERVICE 0{{ $idx + 1 }}</span>
            <h2 class="ed-section-title mb-3">{{ $sItem->heading }}</h2>
            @if($sItem->description)
              <div class="text-secondary mb-4" style="line-height: 1.85; font-size: 15.5px;">{!! strip_tags($sItem->description) === $sItem->description ? nl2br(e($sItem->description)) : $sItem->description !!}</div>
            @endif

            <div class="d-flex flex-wrap align-items-center gap-3 pt-2">
              <a href="{{ route('services.detail', $sItem->resolved_slug) }}" class="ed-btn-primary d-inline-flex align-items-center gap-2">
                View Service Details &rarr;
              </a>
              <a href="{{ route('connect-with-us') }}" class="text-success fw-semibold small text-decoration-none">
                Enquire Now &rarr;
              </a>
            </div>
          </div>

        </div>
      </div>
    </section>
  @endforeach

  <!-- Lightbox Modal with Prev/Next -->
  <div class="modal fade" id="serviceLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-dark border-0 shadow-lg">
        <div class="modal-header border-0 py-2 px-3">
          <h6 class="modal-title text-white small mb-0">
            <span id="serviceLightboxTitle"></span>
            <span class="text-white-50 ms-2" id="serviceLightboxCounter"></span>
          </h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-2 text-center position-relative">
          <img src="" id="serviceLightboxImg" class="img-fluid rounded" style="max-height: 82vh;">
          <button type="button" id="srvLbPrev" class="srv-nav-btn position-absolute top-50 start-0 translate-middle-y ms-3 d-none" onclick="stepServiceLightbox(-1)">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button type="button" id="srvLbNext" class="srv-nav-btn position-absolute top-50 end-0 translate-middle-y me-3 d-none" onclick="stepServiceLightbox(1)">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    let srvLbImages = [];
    let srvLbIndex = 0;

    function openServiceGalleryLightbox(images, idx, title) {
      srvLbImages = Array.isArray(images) ? images : [];
      if (!srvLbImages.length) return;
      srvLbIndex = idx || 0;
      document.getElementById('serviceLightboxTitle').textContent = title || '';
      const hasMulti = srvLbImages.length > 1;
      document.getElementById('srvLbPrev').classList.toggle('d-none', !hasMulti);
      document.getElementById('srvLbNext').classList.toggle('d-none', !hasMulti);
      updateServiceLightbox();
      new bootstrap.Modal(document.getElementById('serviceLightboxModal')).show();
    }

    function stepServiceLightbox(dir) {
      if (!srvLbImages.length) return;
      srvLbIndex = (srvLbIndex + dir + srvLbImages.length) % srvLbImages.length;
      updateServiceLightbox();
    }

    function updateServiceLightbox() {
      document.getElementById('serviceLightboxImg').src = srvLbImages[srvLbIndex];
      const counter = document.getElementById('serviceLightboxCounter');
      counter.textContent = srvLbImages.length > 1 ? `(${srvLbIndex + 1} / ${srvLbImages.length})` : '';
    }

    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.carousel[data-srv-id]').forEach(function (carouselEl) {
        const srvId = carouselEl.dataset.srvId;
        const thumbs = document.querySelectorAll(`.srv-thumb-strip[data-srv-id="${srvId}"] .srv-thumb-btn`);
        carouselEl.addEventListener('slid.bs.carousel', function (e) {
          thumbs.forEach(t => t.classList.toggle('active', Number(t.dataset.index) === e.to));
        });
      });
    });
  </script>
  @else
  @php
    $defaultServiceSections = [
      [
        'id' => 'consulting',
        'tag' => 'SERVICE 01',
        'title' => 'Consulting & Advisory',
        'description' => 'We help organisations explore sustainability challenges related to materials, waste and circularity. Depending on the brief, work may include reviewing waste streams, researching reuse and recovery opportunities, exploring material options, or developing a practical approach for a programme or project.',
        'image' => 'assets/images/plastic-bottles-sorting.jpg',
        'alt' => 'Waste stream review and material sorting for sustainability consulting',
        'cta' => 'Discuss a Consulting Brief',
        'reverse' => false,
        'highlights' => [
          ['icon' => 'bi-clipboard2-data', 'text' => 'Waste and material-use review'],
          ['icon' => 'bi-search', 'text' => 'Research and feasibility support'],
          ['icon' => 'bi-recycle', 'text' => 'Circular product and material exploration'],
          ['icon' => 'bi-diagram-3', 'text' => 'Programme design and partner mapping'],
        ],
      ],
      [
        'id' => 'events-outreach',
        'tag' => 'SERVICE 02',
        'title' => 'Events & Outreach',
        'description' => 'We design and support activities that help people engage with environmental issues through learning and participation. These may include workshops, campaigns, exhibitions, community activities, talks and hands-on demonstrations.',
        'image' => 'assets/images/story-farming.jpg',
        'alt' => 'Community environmental workshop and outreach demonstration',
        'cta' => 'Plan an Event or Outreach Activity',
        'reverse' => true,
        'highlights' => [
          ['icon' => 'bi-easel', 'text' => 'Environmental awareness workshops'],
          ['icon' => 'bi-people', 'text' => 'Community engagement activities'],
          ['icon' => 'bi-palette', 'text' => 'Circular design and upcycling demonstrations'],
          ['icon' => 'bi-megaphone', 'text' => 'Exhibitions, talks and campaign support'],
        ],
      ],
      [
        'id' => 'education-training',
        'tag' => 'SERVICE 03',
        'title' => 'Education & Training',
        'description' => 'Our training programmes combine practical skills with supporting knowledge. Depending on the participants and programme objectives, training can cover material handling, craft and product-making techniques, production, quality, packaging, costing, financial literacy, business skills and environmental awareness.',
        'image' => 'assets/images/artisan-livelihoods.jpg',
        'alt' => 'Artisans and community members in a hands-on skills training workshop',
        'cta' => 'Explore Training Partnerships',
        'reverse' => false,
        'highlights' => [
          ['icon' => 'bi-mortarboard', 'text' => 'Skills and capacity-building programmes'],
          ['icon' => 'bi-tools', 'text' => 'Training for artisans and community groups'],
          ['icon' => 'bi-lightbulb', 'text' => 'Circular design and upcycling learning'],
          ['icon' => 'bi-graph-up-arrow', 'text' => 'Business and production support modules'],
        ],
      ],
      [
        'id' => 'immersion-tours',
        'tag' => 'SERVICE 04',
        'title' => 'Stay & Learn — Immersion Experiences',
        'description' => 'Learning about circularity is more meaningful when people can see how materials, skills and systems connect. Conserve can explore tailored learning experiences for student groups, researchers, organisations and visitors interested in waste recovery, upcycling and community-based work.',
        'image' => 'assets/images/circular-communities.jpg',
        'alt' => 'Visitors and learning groups exploring waste recovery and upcycling in the community',
        'cta' => 'Enquire About a Learning Visit',
        'reverse' => true,
        'highlights' => [
          ['icon' => 'bi-compass', 'text' => 'Introduction to waste and material recovery'],
          ['icon' => 'bi-layers', 'text' => 'Demonstrations of upcycling processes'],
          ['icon' => 'bi-chat-dots', 'text' => 'Learning conversations with practitioners, subject to availability'],
          ['icon' => 'bi-hand-thumbs-up', 'text' => 'Hands-on activities, where suitable and safe'],
        ],
      ],
    ];

    $highlightIcons = ['bi-clipboard2-data', 'bi-search', 'bi-recycle', 'bi-diagram-3', 'bi-easel', 'bi-people', 'bi-palette', 'bi-megaphone'];
    $serviceSections = (isset($services) && $services->isNotEmpty())
      ? $services->values()->map(function ($srv, $idx) use ($defaultServiceSections, $highlightIcons) {
          $fallback = $defaultServiceSections[$idx] ?? null;
          $rawHighlights = is_array($srv->highlights) && count($srv->highlights) ? $srv->highlights : ($fallback['highlights'] ?? []);
          $highlights = collect($rawHighlights)->values()->map(function ($h, $hi) use ($highlightIcons) {
              if (is_array($h)) {
                  return $h;
              }
              return ['icon' => $highlightIcons[$hi % count($highlightIcons)], 'text' => $h];
          })->all();
          return [
              'id' => \Illuminate\Support\Str::slug($srv->title),
              'tag' => 'SERVICE 0' . ($idx + 1),
              'title' => $srv->title,
              'description' => $srv->description ?: ($fallback['description'] ?? ''),
              'image' => $srv->image ?: ($fallback['image'] ?? 'assets/images/plastic-bottles-sorting.jpg'),
              'alt' => $srv->title,
              'cta' => strip_tags(html_entity_decode($srv->action_text ?: ($fallback['cta'] ?? 'Enquire Now'))),
              'reverse' => ($idx % 2 === 1),
              'highlights' => $highlights,
          ];
      })->all()
      : $defaultServiceSections;
  @endphp

  <!-- 2. Four Service Sections (Alternating Desktop Layout, Consistent Mobile Stack) -->
  @foreach($serviceSections as $srv)
    <section class="{{ $srv['reverse'] ? 'ed-content-section-muted' : 'ed-content-section' }}" id="{{ $srv['id'] }}">
      <div class="container px-lg-4">
        <div class="row align-items-center g-5">
          <!-- Image Column (Left on 1 & 3, Right on 2 & 4; always top on mobile) -->
          <div class="col-lg-6 {{ $srv['reverse'] ? 'order-lg-2' : 'order-lg-1' }}">
            <div class="ed-media-box" style="aspect-ratio: 4 / 3; border-radius: 12px; box-shadow: 0 10px 25px rgba(20, 23, 22, 0.07);">
              <img src="{{ asset('website/' . $srv['image']) }}" alt="{{ $srv['alt'] }}" class="ed-media-img" loading="lazy">
            </div>
          </div>

          <!-- Content Column -->
          <div class="col-lg-6 {{ $srv['reverse'] ? 'order-lg-1' : 'order-lg-2' }}">
            <span class="ed-section-tag">{{ $srv['tag'] }}</span>
            <h2 class="ed-section-title">{{ $srv['title'] }}</h2>
            <p class="text-secondary mb-4" style="line-height: 1.75; font-size: 15.5px;">
              {!! strip_tags($srv['description']) === $srv['description'] ? nl2br(e($srv['description'])) : $srv['description'] !!}
            </p>

            <!-- Service Highlights (4 points) -->
            <div class="row g-3 mb-4">
              @foreach($srv['highlights'] as $item)
                <div class="col-sm-6">
                  <div class="d-flex align-items-start gap-2 p-3 rounded-2 h-100" style="background: {{ $srv['reverse'] ? '#ffffff' : '#f8f7f3' }}; border: 1px solid var(--border-light);">
                    <i class="bi {{ $item['icon'] }} text-success flex-shrink-0 mt-1" style="font-size: 16px;"></i>
                    <span class="small fw-medium text-dark" style="line-height: 1.45;">{{ $item['text'] }}</span>
                  </div>
                </div>
              @endforeach
            </div>

            <div class="pt-1">
              <a href="{{ route('connect-with-us') }}" class="ed-btn-primary d-inline-flex align-items-center gap-2">
                {{ $srv['cta'] }} &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  @endforeach
  @endif
@endsection
