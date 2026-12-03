@extends('website.layouts.app')

@section('title', $item->heading . ' — Our Work | Conserve India')
@section('description', Str::limit(strip_tags($item->description ?? ''), 155))

@section('content')
  @php
    $imgs = $item->image_urls;
    $heroImg = $imgs[0] ?? asset('website/assets/images/upcycling-innovation.jpg');
    $backUrl = $subcategory
      ? route('our-work.subcategory', [$category->slug, $subcategory->slug])
      : route('our-work.category', $category->slug);
    $backLabel = $subcategory ? $subcategory->name : $category->name;
  @endphp

  <style>
    .owd-banner {
      position: relative;
      min-height: 400px;
      display: flex;
      align-items: flex-end;
      padding: 110px 0 48px;
      overflow: hidden;
      background: #14281d;
    }
    .owd-banner-bg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.48;
      transform: scale(1.02);
    }
    .owd-banner-scrim {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, rgba(16, 36, 25, 0.45) 0%, rgba(16, 36, 25, 0.92) 100%);
    }
    .owd-banner-content {
      position: relative;
      z-index: 2;
      color: #ffffff;
    }
    .owd-banner .ed-breadcrumbs,
    .owd-banner .ed-breadcrumbs a {
      color: rgba(255, 255, 255, 0.78);
    }
    .owd-banner .ed-breadcrumbs a:hover {
      color: #ffffff;
    }
    .owd-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 14px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.4px;
      background: rgba(255, 255, 255, 0.14);
      border: 1px solid rgba(255, 255, 255, 0.25);
      color: #ffffff;
      backdrop-filter: blur(6px);
    }
    .owd-lead-card {
      background: #ffffff;
      border: 1px solid var(--border-subtle);
      border-radius: 18px;
      padding: 36px;
      box-shadow: 0 10px 30px rgba(20, 23, 22, 0.04);
    }
    .owd-gallery-tile {
      position: relative;
      border-radius: 14px;
      overflow: hidden;
      background: #e8eee9;
      cursor: zoom-in;
      box-shadow: 0 6px 18px rgba(20, 23, 22, 0.06);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .owd-gallery-tile:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 28px rgba(20, 23, 22, 0.12);
    }
    .owd-gallery-tile img {
      transition: transform 0.35s ease;
    }
    .owd-gallery-tile:hover img {
      transform: scale(1.04);
    }
    .owd-zoom-badge {
      position: absolute;
      bottom: 12px;
      right: 12px;
      width: 36px;
      height: 36px;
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
    .owd-gallery-tile:hover .owd-zoom-badge {
      opacity: 1;
    }
    .owd-sticky-box {
      background: #fcfbf8;
      border: 1px solid var(--border-subtle);
      border-radius: 18px;
      padding: 30px;
      position: sticky;
      top: 96px;
      box-shadow: 0 8px 24px rgba(20, 23, 22, 0.04);
    }
    .owd-nav-btn {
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
    .owd-related-card {
      background: #fcfbf8;
      border: 1px solid var(--border-subtle);
      border-radius: 14px;
      overflow: hidden;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .owd-related-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 26px rgba(20, 23, 22, 0.08);
    }
  </style>

  <!-- Full-Bleed Atmospheric Hero -->
  <header class="owd-banner">
    <img src="{{ $heroImg }}" alt="{{ $item->heading }}" class="owd-banner-bg">
    <div class="owd-banner-scrim"></div>
    <div class="container px-lg-4 owd-banner-content">
      <nav class="ed-breadcrumbs mb-3" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span>
        <a href="{{ route('our-work') }}">Our Work</a> <span>/</span>
        <a href="{{ route('our-work.category', $category->slug) }}">{{ $category->name }}</a>
        @if($subcategory)
          <span>/</span>
          <a href="{{ route('our-work.subcategory', [$category->slug, $subcategory->slug]) }}">{{ $subcategory->name }}</a>
        @endif
      </nav>

      <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="owd-pill">
          <i class="bi bi-folder2-open"></i> {{ $category->name }}
        </span>
        @if($subcategory)
          <span class="owd-pill">
            <i class="bi bi-diagram-3"></i> {{ $subcategory->name }}
          </span>
        @endif
        @if(count($imgs) > 0)
          <span class="owd-pill">
            <i class="bi bi-images"></i> {{ count($imgs) }} {{ Str::plural('Photo', count($imgs)) }}
          </span>
        @endif
      </div>

      <h1 class="display-5 fw-bold text-white mb-0" style="font-family: var(--font-heading); max-width: 880px; line-height: 1.18;">
        {{ $item->heading }}
      </h1>
    </div>
  </header>

  <!-- Main Editorial Content & Bento Gallery -->
  <section class="ed-content-section" style="background: #f8f7f3; padding: 60px 0 80px;">
    <div class="container px-lg-4">
      <div class="row g-5 align-items-start">

        <!-- Left 8 Columns: Photo Gallery + Narrative -->
        <div class="col-lg-8">
          <!-- Multi-Image Gallery Grid -->
          @if(count($imgs) > 0)
            <div class="owd-lead-card mb-4">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                  <span class="ed-section-tag mb-1">VISUAL DOCUMENTATION</span>
                  <h3 class="h5 fw-bold mb-0" style="color: var(--primary-forest);">Project Gallery ({{ count($imgs) }})</h3>
                </div>
                <span class="text-muted small"><i class="bi bi-zoom-in me-1"></i>Click any photo to enlarge</span>
              </div>

              <div class="row g-3">
                @foreach($imgs as $imgIdx => $imgUrl)
                  <div class="{{ ($imgIdx === 0 && count($imgs) % 2 === 1) ? 'col-12' : 'col-md-6' }}">
                    <div class="owd-gallery-tile" style="aspect-ratio: {{ ($imgIdx === 0 && count($imgs) % 2 === 1) ? '16 / 9' : '4 / 3' }};" onclick="openDetailLightbox({{ $imgIdx }})">
                      <img src="{{ $imgUrl }}" alt="{{ $item->heading }} — Photo {{ $imgIdx + 1 }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                      <span class="owd-zoom-badge"><i class="bi bi-arrows-fullscreen"></i></span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          @endif

          <!-- Narrative -->
          <div class="owd-lead-card">
            <span class="ed-section-tag">ABOUT THIS INITIATIVE</span>
            <h2 class="h4 fw-bold mb-3" style="color: var(--primary-forest); font-family: var(--font-heading);">
              {{ $item->heading }}
            </h2>
            @if($item->description)
              <div class="text-secondary" style="font-size: 15.5px; line-height: 1.9; white-space: pre-line;">{{ $item->description }}</div>
            @else
              <p class="text-muted mb-0">Detailed initiative overview coming soon.</p>
            @endif
          </div>
        </div>

        <!-- Right 4 Columns: Sticky Summary & CTA -->
        <div class="col-lg-4">
          <div class="owd-sticky-box">
            <span class="ed-section-tag">INITIATIVE DETAILS</span>
            <h3 class="h5 fw-bold mb-3" style="color: var(--primary-forest); font-family: var(--font-heading);">
              Key Information
            </h3>

            <div class="p-3 rounded-3 bg-white border border-light-subtle mb-4">
              <div class="d-flex justify-content-between align-items-center py-1 small">
                <span class="text-muted">Category</span>
                <a href="{{ route('our-work.category', $category->slug) }}" class="fw-semibold text-success text-decoration-none text-end">{{ $category->name }}</a>
              </div>
              @if($subcategory)
                <div class="d-flex justify-content-between align-items-center py-1 border-top border-light-subtle mt-2 pt-2 small">
                  <span class="text-muted">Subcategory</span>
                  <a href="{{ route('our-work.subcategory', [$category->slug, $subcategory->slug]) }}" class="fw-semibold text-dark text-decoration-none text-end">{{ $subcategory->name }}</a>
                </div>
              @endif
              <div class="d-flex justify-content-between align-items-center py-1 border-top border-light-subtle mt-2 pt-2 small">
                <span class="text-muted">Gallery Photos</span>
                <span class="fw-semibold text-dark">{{ count($imgs) }}</span>
              </div>
            </div>

            <div class="p-3 rounded-3 mb-4" style="background: rgba(27, 59, 43, 0.06); border: 1px solid rgba(27, 59, 43, 0.12);">
              <p class="small text-secondary mb-0" style="line-height: 1.65;">
                Interested in collaborating, funding, or learning more about <strong>{{ $item->heading }}</strong>? Reach out to our team directly.
              </p>
            </div>

            <div class="d-grid gap-2">
              <a href="{{ route('connect-with-us') }}" class="btn-primary-forest text-center">
                Collaborate With Us &rarr;
              </a>
              <a href="{{ $backUrl }}" class="btn btn-outline-success btn-sm py-2 fw-semibold">
                &larr; Back to {{ $backLabel }}
              </a>
            </div>
          </div>
        </div>

      </div>

      <!-- Related Projects -->
      @if(isset($relatedItems) && $relatedItems->isNotEmpty())
        <div class="mt-5 pt-5 border-top border-light-subtle">
          <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
              <span class="ed-section-tag">EXPLORE MORE</span>
              <h3 class="h4 fw-bold mb-0" style="color: var(--primary-forest);">More in {{ $backLabel }}</h3>
            </div>
            <a href="{{ $backUrl }}" class="text-success fw-semibold small text-decoration-none">View All &rarr;</a>
          </div>
          <div class="row g-4">
            @foreach($relatedItems as $rel)
              @php $relImgs = $rel->image_urls; @endphp
              <div class="col-md-4">
                <a href="{{ route('our-work.detail', [$category->slug, $subcategory ? $subcategory->slug : 'general', $rel->resolved_slug]) }}" class="text-decoration-none d-block h-100">
                  <div class="owd-related-card h-100 d-flex flex-column justify-content-between">
                    <div>
                      <div style="aspect-ratio: 16 / 10; background: #e8eee9; overflow: hidden;">
                        @if(!empty($relImgs))
                          <img src="{{ $relImgs[0] }}" alt="{{ $rel->heading }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                        @else
                          <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-2 opacity-50"></i></div>
                        @endif
                      </div>
                      <div class="p-4">
                        <h4 class="h6 fw-bold mb-2" style="color: var(--primary-forest);">{{ $rel->heading }}</h4>
                        @if($rel->description)
                          <p class="text-muted small mb-0" style="line-height: 1.6;">{{ Str::limit(strip_tags($rel->description), 90) }}</p>
                        @endif
                      </div>
                    </div>
                    <div class="px-4 pb-4 pt-0">
                      <span class="text-success small fw-semibold">View Project &rarr;</span>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
          </div>
        </div>
      @endif
    </div>
  </section>

  <!-- Lightbox Modal with Prev/Next -->
  <div class="modal fade" id="workDetailLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-dark border-0 shadow-lg">
        <div class="modal-header border-0 py-2 px-3">
          <h6 class="modal-title text-white small mb-0">{{ $item->heading }} <span class="text-white-50 ms-2" id="lightboxCounter"></span></h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-2 text-center position-relative">
          <img src="" id="workDetailLightboxImg" class="img-fluid rounded" style="max-height: 82vh;">
          @if(count($imgs) > 1)
            <button type="button" class="owd-nav-btn position-absolute top-50 start-0 translate-middle-y ms-3" onclick="stepLightbox(-1)">
              <i class="bi bi-chevron-left"></i>
            </button>
            <button type="button" class="owd-nav-btn position-absolute top-50 end-0 translate-middle-y me-3" onclick="stepLightbox(1)">
              <i class="bi bi-chevron-right"></i>
            </button>
          @endif
        </div>
      </div>
    </div>
  </div>

  <script>
    const detailImages = @json($imgs);
    let lightboxIndex = 0;

    function openDetailLightbox(idx) {
      if (!detailImages.length) return;
      lightboxIndex = idx || 0;
      updateLightboxImage();
      new bootstrap.Modal(document.getElementById('workDetailLightboxModal')).show();
    }

    function stepLightbox(dir) {
      if (!detailImages.length) return;
      lightboxIndex = (lightboxIndex + dir + detailImages.length) % detailImages.length;
      updateLightboxImage();
    }

    function updateLightboxImage() {
      document.getElementById('workDetailLightboxImg').src = detailImages[lightboxIndex];
      const counter = document.getElementById('lightboxCounter');
      if (counter && detailImages.length > 1) {
        counter.textContent = `(${lightboxIndex + 1} / ${detailImages.length})`;
      }
    }
  </script>
@endsection
