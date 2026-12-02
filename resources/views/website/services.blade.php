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
  <!-- Dynamic Category & Subcategory Filterable Services Showcase -->
  <section class="ed-content-section" style="background: #fff;">
    <div class="container px-lg-4">
      <div class="text-center mb-4">
        <span class="ed-section-tag">SERVICES PORTFOLIO</span>
        <h2 class="ed-section-title">Explore Our Services &amp; Capabilities</h2>
        <p class="ed-section-desc mx-auto">
          Browse our services by category and subcategory.
        </p>
      </div>

      <!-- Category Tabs -->
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-3" id="serviceCategoryFilters">
        <button type="button" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold service-cat-btn active" data-cat="all">
          All Categories
        </button>
        @foreach($serviceCategories as $cat)
          <button type="button" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold service-cat-btn" data-cat="{{ $cat->id }}">
            {{ $cat->name }}
          </button>
        @endforeach
      </div>

      <!-- Subcategory Pills -->
      @php
        $allActiveServiceSubs = $serviceCategories->flatMap(fn($c) => $c->subcategories);
      @endphp
      @if($allActiveServiceSubs->isNotEmpty())
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" id="serviceSubcategoryFilters">
        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 service-sub-btn active" data-sub="all" data-cat="all">
          All Subcategories
        </button>
        @foreach($allActiveServiceSubs as $sub)
          <button type="button" class="btn btn-sm btn-light border rounded-pill px-3 service-sub-btn" data-sub="{{ $sub->id }}" data-cat="{{ $sub->service_category_id }}">
            {{ $sub->name }}
          </button>
        @endforeach
      </div>
      @endif

      <!-- Service Items Grid -->
      <div class="row g-4" id="serviceItemsGrid">
        @foreach($serviceItems as $sItem)
          @php $imgs = $sItem->image_urls; @endphp
          <div class="col-lg-6 service-item-col" data-cat="{{ $sItem->service_category_id }}" data-sub="{{ $sItem->service_subcategory_id ?? '' }}">
            <div class="rounded-4 h-100 border border-light-subtle overflow-hidden shadow-sm d-flex flex-column justify-content-between" style="background: #fcfbf8;">
              <div>
                @if(count($imgs) > 1)
                  <div id="serviceCarousel{{ $sItem->id }}" class="carousel slide" data-bs-ride="false" style="background: #e8eee9;">
                    <div class="carousel-inner" style="aspect-ratio: 16 / 9;">
                      @foreach($imgs as $imgIdx => $imgUrl)
                        <div class="carousel-item h-100 {{ $imgIdx === 0 ? 'active' : '' }}">
                          <img src="{{ $imgUrl }}" alt="{{ $sItem->heading }}" class="d-block w-100 h-100 object-fit-cover" style="cursor: pointer;" onclick="openServiceLightbox('{{ $imgUrl }}', @js($sItem->heading))" loading="lazy">
                        </div>
                      @endforeach
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel{{ $sItem->id }}" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon bg-dark bg-opacity-50 rounded-circle p-2" aria-hidden="true"></span>
                      <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel{{ $sItem->id }}" data-bs-slide="next">
                      <span class="carousel-control-next-icon bg-dark bg-opacity-50 rounded-circle p-2" aria-hidden="true"></span>
                      <span class="visually-hidden">Next</span>
                    </button>
                    <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75" style="z-index: 2;">
                      <i class="bi bi-images me-1"></i>{{ count($imgs) }} Photos
                    </span>
                  </div>
                @elseif(count($imgs) === 1)
                  <div style="aspect-ratio: 16 / 9; background: #e8eee9; overflow: hidden;">
                    <img src="{{ $imgs[0] }}" alt="{{ $sItem->heading }}" class="w-100 h-100 object-fit-cover" style="cursor: pointer;" onclick="openServiceLightbox('{{ $imgs[0] }}', @js($sItem->heading))" loading="lazy">
                  </div>
                @endif

                <div class="p-4 p-md-5">
                  <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    @if($sItem->category)
                      <span class="badge bg-success-subtle text-success px-2 py-1">{{ $sItem->category->name }}</span>
                    @endif
                    @if($sItem->subcategory)
                      <span class="badge bg-white text-secondary border px-2 py-1">{{ $sItem->subcategory->name }}</span>
                    @endif
                  </div>
                  <h2 class="h4 fw-bold mb-3" style="color: var(--primary-forest);">{{ $sItem->heading }}</h2>
                  @if($sItem->description)
                    <p class="text-secondary small mb-0" style="line-height: 1.75; white-space: pre-line;">{{ $sItem->description }}</p>
                  @endif
                </div>
              </div>
              <div class="px-4 pb-4 px-md-5 pb-md-5 pt-0">
                <a href="{{ route('connect-with-us') }}" class="ed-btn-primary d-inline-flex align-items-center gap-2">
                  Enquire About This Service &rarr;
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div class="modal fade" id="serviceLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-dark border-0">
        <div class="modal-header border-0 py-2">
          <h6 class="modal-title text-white small" id="serviceLightboxTitle"></h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0 text-center">
          <img src="" id="serviceLightboxImg" class="img-fluid rounded-bottom" style="max-height: 80vh;">
        </div>
      </div>
    </div>
  </div>

  <script>
    function openServiceLightbox(src, title) {
      document.getElementById('serviceLightboxImg').src = src;
      document.getElementById('serviceLightboxTitle').textContent = title || '';
      new bootstrap.Modal(document.getElementById('serviceLightboxModal')).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
      let activeCat = 'all';
      let activeSub = 'all';

      const catBtns = document.querySelectorAll('.service-cat-btn');
      const subBtns = document.querySelectorAll('.service-sub-btn');
      const itemCols = document.querySelectorAll('.service-item-col');

      function updateSubButtons() {
        subBtns.forEach(btn => {
          const btnCat = btn.dataset.cat;
          const isAllBtn = btn.dataset.sub === 'all';
          if (isAllBtn || activeCat === 'all' || btnCat === activeCat) {
            btn.classList.remove('d-none');
          } else {
            btn.classList.add('d-none');
          }
        });
      }

      function filterItems() {
        itemCols.forEach(col => {
          const matchCat = activeCat === 'all' || col.dataset.cat === activeCat;
          const matchSub = activeSub === 'all' || col.dataset.sub === activeSub;
          col.style.display = (matchCat && matchSub) ? '' : 'none';
        });
      }

      catBtns.forEach(btn => {
        btn.addEventListener('click', function () {
          activeCat = this.dataset.cat;
          activeSub = 'all';
          catBtns.forEach(b => {
            b.classList.remove('btn-success', 'active');
            b.classList.add('btn-outline-success');
          });
          this.classList.add('btn-success', 'active');
          this.classList.remove('btn-outline-success');

          subBtns.forEach(b => b.classList.remove('active', 'border-success', 'text-success'));
          const allSubBtn = document.querySelector('.service-sub-btn[data-sub="all"]');
          if (allSubBtn) allSubBtn.classList.add('active', 'border-success', 'text-success');

          updateSubButtons();
          filterItems();
        });
      });

      subBtns.forEach(btn => {
        btn.addEventListener('click', function () {
          activeSub = this.dataset.sub;
          subBtns.forEach(b => b.classList.remove('active', 'border-success', 'text-success'));
          this.classList.add('active', 'border-success', 'text-success');
          filterItems();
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
              {{ $srv['description'] }}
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
