@extends('website.layouts.app')

@section('title', $category->name . ' — Our Work | Conserve India')
@section('description', $category->description ?: 'Explore subcategories and projects under ' . $category->name . ' at Conserve India.')

@section('content')
  @php
    $catGallery = $category->image_urls;
    $heroImg = $category->cover_image_url ?? asset('website/assets/images/upcycling-innovation.jpg');
    $totalProjects = $directItems->count() + $subcategories->sum(fn ($s) => $s->items->where('is_active', true)->count());
  @endphp

  <style>
    .owc-banner {
      position: relative;
      min-height: 390px;
      display: flex;
      align-items: flex-end;
      padding: 112px 0 48px;
      overflow: hidden;
      background: #14281d;
    }
    .owc-banner-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.45;
      transform: scale(1.02);
    }
    .owc-banner-scrim {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(16, 36, 25, 0.48) 0%, rgba(16, 36, 25, 0.93) 100%);
    }
    .owc-banner-content {
      position: relative;
      z-index: 2;
      color: #ffffff;
    }
    .owc-banner .ed-breadcrumbs,
    .owc-banner .ed-breadcrumbs a {
      color: rgba(255, 255, 255, 0.78);
    }
    .owc-banner .ed-breadcrumbs a:hover {
      color: #ffffff;
    }
    .owc-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.35px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: #ffffff;
      backdrop-filter: blur(6px);
    }
    .owc-lead-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: 18px;
      padding: 32px;
      box-shadow: 0 10px 30px rgba(20, 23, 22, 0.04);
    }
    .owc-slider-wrap {
      position: relative;
    }
    .owc-slider-viewport {
      overflow-x: auto;
      scroll-snap-type: x mandatory;
      scroll-behavior: smooth;
      scrollbar-width: none;
      -ms-overflow-style: none;
      padding: 4px 2px 10px;
    }
    .owc-slider-viewport::-webkit-scrollbar {
      display: none;
    }
    .owc-slider-track {
      display: flex;
      gap: 16px;
    }
    .owc-slider-slide {
      flex: 0 0 38%;
      min-width: 0;
      scroll-snap-align: start;
    }
    .owc-slider-slide.is-single {
      flex: 0 0 100%;
    }
    @media (max-width: 991.98px) {
      .owc-slider-slide {
        flex: 0 0 56%;
      }
    }
    @media (max-width: 767.98px) {
      .owc-slider-slide {
        flex: 0 0 78%;
      }
    }
    .owc-gallery-tile {
      position: relative;
      height: 210px;
      border-radius: 14px;
      overflow: hidden;
      background: #e8eee9;
      cursor: zoom-in;
      box-shadow: 0 6px 18px rgba(20, 23, 22, 0.06);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .owc-slider-slide.is-single .owc-gallery-tile {
      height: 280px;
    }
    @media (max-width: 767.98px) {
      .owc-gallery-tile {
        height: 185px;
      }
    }
    .owc-gallery-tile:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 28px rgba(20, 23, 22, 0.12);
    }
    .owc-gallery-tile img {
      transition: transform 0.35s ease;
    }
    .owc-gallery-tile:hover img {
      transform: scale(1.04);
    }
    .owc-zoom-badge {
      position: absolute;
      bottom: 10px;
      right: 10px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: rgba(20, 23, 22, 0.65);
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(4px);
      opacity: 0;
      transition: opacity 0.2s ease;
    }
    .owc-gallery-tile:hover .owc-zoom-badge {
      opacity: 1;
    }
    .owc-slider-arrow {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      border: 1px solid var(--border-subtle);
      background: #ffffff;
      color: var(--primary-forest);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.2s ease;
      box-shadow: 0 2px 8px rgba(20, 23, 22, 0.06);
    }
    .owc-slider-arrow:hover {
      background: var(--primary-forest);
      border-color: var(--primary-forest);
      color: #ffffff;
    }
    .owc-slider-dots {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin-top: 12px;
    }
    .owc-slider-dot {
      width: 24px;
      height: 4px;
      border-radius: 2px;
      border: none;
      padding: 0;
      background: rgba(27, 59, 43, 0.18);
      cursor: pointer;
      transition: background 0.2s ease, width 0.2s ease;
    }
    .owc-slider-dot.active {
      width: 34px;
      background: var(--primary-forest);
    }
    .owc-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 6px 22px rgba(20, 23, 22, 0.04);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .owc-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 16px 34px rgba(20, 23, 22, 0.1);
    }
    .owc-card-media {
      position: relative;
      aspect-ratio: 16 / 10;
      background: #e8eee9;
      overflow: hidden;
    }
    .owc-card-media img {
      transition: transform 0.4s ease;
    }
    .owc-card:hover .owc-card-media img {
      transform: scale(1.05);
    }
    .owc-cta-band {
      background: linear-gradient(135deg, #1b3b2b 0%, #244f3a 100%);
      border-radius: 20px;
      padding: 36px 40px;
      color: #ffffff;
    }
    .owc-nav-btn {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: rgba(20, 23, 22, 0.65);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: #fff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
  </style>

  <!-- Full-Bleed Atmospheric Hero -->
  <header class="owc-banner">
    <img src="{{ $heroImg }}" alt="{{ $category->name }}" class="owc-banner-bg">
    <div class="owc-banner-scrim"></div>
    <div class="container px-lg-4 owc-banner-content">
      <nav class="ed-breadcrumbs mb-3" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span>
        <a href="{{ route('our-work') }}">Our Work</a> <span>/</span>
        {{ $category->name }}
      </nav>

      <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="owc-pill">
          <i class="bi bi-folder2-open"></i> OUR WORK CATEGORY
        </span>
        @if($subcategories->isNotEmpty())
          <span class="owc-pill">
            <i class="bi bi-diagram-3"></i> {{ $subcategories->count() }} {{ Str::plural('Subcategory', $subcategories->count()) }}
          </span>
        @endif
        @if($totalProjects > 0)
          <span class="owc-pill">
            <i class="bi bi-briefcase"></i> {{ $totalProjects }} {{ Str::plural('Project', $totalProjects) }}
          </span>
        @endif
        @if(count($catGallery) > 0)
          <span class="owc-pill">
            <i class="bi bi-images"></i> {{ count($catGallery) }} {{ Str::plural('Photo', count($catGallery)) }}
          </span>
        @endif
      </div>

      <h1 class="display-5 fw-bold text-white mb-3 w-100" style="font-family: var(--font-heading); line-height: 1.16;">
        {{ $category->name }}
      </h1>

      @if($category->description)
        <p class="mb-0 w-100" style="color: rgba(255, 255, 255, 0.86); font-size: 16.5px; line-height: 1.75;">
          {{ $category->description }}
        </p>
      @endif
    </div>
  </header>

  <!-- Main Content -->
  <section class="ed-content-section" style="background: #f8f7f3; padding: 56px 0 80px;">
    <div class="container px-lg-4">

      <!-- Category Horizontal Gallery Slider -->
      @if(!empty($catGallery))
        <div class="owc-lead-card mb-5">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
              <span class="ed-section-tag mb-1">VISUAL DOCUMENTATION</span>
              <h2 class="h5 fw-bold mb-0" style="color: var(--primary-forest);">Category Gallery ({{ count($catGallery) }})</h2>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="text-muted small d-none d-sm-inline me-1"><i class="bi bi-zoom-in me-1"></i>Click any photo to enlarge</span>
              @if(count($catGallery) > 1)
                <button type="button" class="owc-slider-arrow" id="owcSliderPrev" aria-label="Previous photo">
                  <i class="bi bi-chevron-left"></i>
                </button>
                <button type="button" class="owc-slider-arrow" id="owcSliderNext" aria-label="Next photo">
                  <i class="bi bi-chevron-right"></i>
                </button>
              @endif
            </div>
          </div>

          <div class="owc-slider-wrap" id="owcGallerySlider">
            <div class="owc-slider-viewport" id="owcSliderViewport">
              <div class="owc-slider-track">
                @foreach($catGallery as $catImgIdx => $catImgUrl)
                  <div class="owc-slider-slide {{ count($catGallery) === 1 ? 'is-single' : '' }}">
                    <div class="owc-gallery-tile" onclick="openCatLightbox({{ $catImgIdx }})">
                      <img src="{{ $catImgUrl }}" alt="{{ $category->name }} — Photo {{ $catImgIdx + 1 }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                      <span class="owc-zoom-badge"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>

            @if(count($catGallery) > 1)
              <div class="owc-slider-dots" id="owcSliderDots" aria-label="Category gallery slider pagination">
                @foreach($catGallery as $catImgIdx => $catImgUrl)
                  <button type="button" class="owc-slider-dot {{ $catImgIdx === 0 ? 'active' : '' }}" data-slide-index="{{ $catImgIdx }}" aria-label="Go to photo {{ $catImgIdx + 1 }}"></button>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      @endif

      <!-- Subcategories Grid -->
      @if($subcategories->isNotEmpty())
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
          <div>
            <span class="ed-section-tag">FOCUS AREAS</span>
            <h2 class="ed-section-title mb-1">Explore Subcategories</h2>
            <p class="text-secondary small mb-0">Select a focus area under {{ $category->name }} to view its field initiatives.</p>
          </div>
        </div>

        <div class="row g-4 mb-5">
          @foreach($subcategories as $sub)
            @php
              $coverUrl = $sub->cover_image_url;
              $itemCount = $sub->items->where('is_active', true)->count();
            @endphp
            <div class="col-md-6 col-lg-4">
              <a href="{{ route('our-work.subcategory', [$category->slug, $sub->slug]) }}" class="text-decoration-none d-block h-100">
                <div class="owc-card h-100 d-flex flex-column justify-content-between">
                  <div>
                    <div class="owc-card-media">
                      @if($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $sub->name }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                      @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                          <i class="bi bi-images fs-1 opacity-50"></i>
                        </div>
                      @endif
                      <span class="position-absolute top-0 end-0 m-3 badge rounded-pill bg-white text-success shadow-sm px-3 py-2 fw-semibold">
                        {{ $itemCount }} {{ Str::plural('Project', $itemCount) }}
                      </span>
                    </div>
                    <div class="p-4">
                      <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest); font-family: var(--font-heading);">{{ $sub->name }}</h3>
                      @if($sub->description)
                        <p class="text-secondary small mb-0" style="line-height: 1.65;">{{ Str::limit($sub->description, 125) }}</p>
                      @endif
                    </div>
                  </div>
                  <div class="px-4 pb-4 pt-2 border-top border-light-subtle mx-4 px-0 d-flex align-items-center justify-content-between">
                    <span class="text-success fw-semibold small">Explore Focus Area</span>
                    <span class="text-success small"><i class="bi bi-arrow-right"></i></span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif

      <!-- Direct Work Items Grid -->
      @if($directItems->isNotEmpty())
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
          <div>
            <span class="ed-section-tag">FEATURED INITIATIVES</span>
            <h2 class="ed-section-title mb-1">Projects in {{ $category->name }}</h2>
            <p class="text-secondary small mb-0">Dive into individual programmes and field documentation.</p>
          </div>
        </div>

        <div class="row g-4 mb-5">
          @foreach($directItems as $wItem)
            @php $imgs = $wItem->image_urls; @endphp
            <div class="col-md-6 col-lg-4">
              <a href="{{ route('our-work.detail', [$category->slug, 'general', $wItem->resolved_slug]) }}" class="text-decoration-none d-block h-100">
                <div class="owc-card h-100 d-flex flex-column justify-content-between">
                  <div>
                    <div class="owc-card-media">
                      @if(!empty($imgs))
                        <img src="{{ $imgs[0] }}" alt="{{ $wItem->heading }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                        @if(count($imgs) > 1)
                          <span class="position-absolute bottom-0 end-0 m-3 badge rounded-pill bg-dark bg-opacity-75 px-3 py-1">
                            <i class="bi bi-images me-1"></i>{{ count($imgs) }} Photos
                          </span>
                        @endif
                      @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                          <i class="bi bi-image fs-1 opacity-50"></i>
                        </div>
                      @endif
                    </div>
                    <div class="p-4">
                      <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest); font-family: var(--font-heading);">{{ $wItem->heading }}</h3>
                      @if($wItem->description)
                        <p class="text-secondary small mb-0" style="line-height: 1.65;">{{ Str::limit(strip_tags($wItem->description), 125) }}</p>
                      @endif
                    </div>
                  </div>
                  <div class="px-4 pb-4 pt-2 border-top border-light-subtle mx-4 px-0 d-flex align-items-center justify-content-between">
                    <span class="text-success fw-semibold small">View Project Details</span>
                    <span class="text-success small"><i class="bi bi-arrow-right"></i></span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif

      <!-- Empty State -->
      @if($subcategories->isEmpty() && $directItems->isEmpty())
        <div class="owc-lead-card text-center py-5 mb-5">
          <div class="mb-3 text-muted"><i class="bi bi-folder2-open fs-1 opacity-50"></i></div>
          <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest);">Initiatives Coming Soon</h3>
          <p class="text-muted mb-4">No subcategories or work items have been added to {{ $category->name }} yet.</p>
          <a href="{{ route('our-work') }}" class="btn-primary-forest">&larr; Back to Our Work</a>
        </div>
      @endif

      <!-- Bottom Collaboration CTA -->
      <div class="owc-cta-band d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
        <div>
          <span class="d-inline-block text-uppercase fw-semibold mb-2" style="font-size: 11px; letter-spacing: 1.2px; color: rgba(255, 255, 255, 0.72);">PARTNER WITH CONSERVE INDIA</span>
          <h3 class="h4 fw-bold text-white mb-2" style="font-family: var(--font-heading);">Interested in {{ $category->name }}?</h3>
          <p class="mb-0" style="color: rgba(255, 255, 255, 0.82); max-width: 600px; font-size: 14.5px; line-height: 1.65;">
            Collaborate with our team to scale circular livelihoods, research, and community impact.
          </p>
        </div>
        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
          <a href="{{ route('connect-with-us') }}" class="btn btn-light fw-semibold px-4 py-2 text-success">
            Collaborate With Us &rarr;
          </a>
          <a href="{{ route('our-work') }}" class="btn btn-outline-light fw-semibold px-3 py-2">
            &larr; All Categories
          </a>
        </div>
      </div>
    </div>
  </section>

  @if(!empty($catGallery))
    <!-- Lightbox Modal -->
    <div class="modal fade" id="catGalleryLightboxModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0 shadow-lg">
          <div class="modal-header border-0 py-2 px-3">
            <h6 class="modal-title text-white small mb-0">{{ $category->name }} <span class="text-white-50 ms-2" id="catLightboxCounter"></span></h6>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-2 text-center position-relative">
            <img src="" id="catGalleryLightboxImg" class="img-fluid rounded" style="max-height: 82vh;">
            @if(count($catGallery) > 1)
              <button type="button" class="owc-nav-btn position-absolute top-50 start-0 translate-middle-y ms-3" onclick="stepCatLightbox(-1)">
                <i class="bi bi-chevron-left"></i>
              </button>
              <button type="button" class="owc-nav-btn position-absolute top-50 end-0 translate-middle-y me-3" onclick="stepCatLightbox(1)">
                <i class="bi bi-chevron-right"></i>
              </button>
            @endif
          </div>
        </div>
      </div>
    </div>

    <script>
      const catGalleryImages = @json($catGallery);
      let catLightboxIndex = 0;

      function openCatLightbox(idx) {
        if (!catGalleryImages.length) return;
        catLightboxIndex = idx || 0;
        updateCatLightboxImage();
        new bootstrap.Modal(document.getElementById('catGalleryLightboxModal')).show();
      }

      function stepCatLightbox(dir) {
        if (!catGalleryImages.length) return;
        catLightboxIndex = (catLightboxIndex + dir + catGalleryImages.length) % catGalleryImages.length;
        updateCatLightboxImage();
      }

      function updateCatLightboxImage() {
        document.getElementById('catGalleryLightboxImg').src = catGalleryImages[catLightboxIndex];
        const counter = document.getElementById('catLightboxCounter');
        if (counter && catGalleryImages.length > 1) {
          counter.textContent = `(${catLightboxIndex + 1} / ${catGalleryImages.length})`;
        }
      }

      (function initCatGallerySlider() {
        const sliderWrap = document.getElementById('owcGallerySlider');
        const viewport = document.getElementById('owcSliderViewport');
        const prevBtn = document.getElementById('owcSliderPrev');
        const nextBtn = document.getElementById('owcSliderNext');
        const dots = Array.from(document.querySelectorAll('#owcSliderDots .owc-slider-dot'));
        if (!viewport) return;

        const slides = Array.from(viewport.querySelectorAll('.owc-slider-slide'));
        if (slides.length <= 1) return;

        let activeSlide = 0;
        let autoTimer = null;

        function setActiveDot(idx) {
          activeSlide = idx;
          dots.forEach((dot, i) => dot.classList.toggle('active', i === idx));
        }

        function scrollToSlide(idx) {
          const target = (idx + slides.length) % slides.length;
          const slideEl = slides[target];
          if (!slideEl) return;
          viewport.scrollTo({
            left: slideEl.offsetLeft - viewport.offsetLeft,
            behavior: 'smooth'
          });
          setActiveDot(target);
        }

        if (prevBtn) prevBtn.addEventListener('click', () => scrollToSlide(activeSlide - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => scrollToSlide(activeSlide + 1));
        dots.forEach((dot, idx) => dot.addEventListener('click', () => scrollToSlide(idx)));

        let scrollTick = null;
        viewport.addEventListener('scroll', () => {
          if (scrollTick) cancelAnimationFrame(scrollTick);
          scrollTick = requestAnimationFrame(() => {
            const currentLeft = viewport.scrollLeft;
            let closestIdx = 0;
            let minDiff = Infinity;
            slides.forEach((slide, idx) => {
              const diff = Math.abs((slide.offsetLeft - viewport.offsetLeft) - currentLeft);
              if (diff < minDiff) {
                minDiff = diff;
                closestIdx = idx;
              }
            });
            setActiveDot(closestIdx);
          });
        }, { passive: true });

        function startAuto() {
          stopAuto();
          autoTimer = setInterval(() => scrollToSlide(activeSlide + 1), 4500);
        }

        function stopAuto() {
          if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
          }
        }

        if (sliderWrap) {
          sliderWrap.addEventListener('mouseenter', stopAuto);
          sliderWrap.addEventListener('mouseleave', startAuto);
          sliderWrap.addEventListener('touchstart', stopAuto, { passive: true });
        }
        if (prevBtn) prevBtn.addEventListener('click', startAuto);
        if (nextBtn) nextBtn.addEventListener('click', startAuto);

        startAuto();
      })();
    </script>
  @endif
@endsection
