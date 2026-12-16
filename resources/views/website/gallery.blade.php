@extends('website.layouts.app')

@section('title', 'Gallery — Conserve India | Milestone Circular Projects & Artisans')
@section('description', 'Explore Conserve India\'s photo gallery: visual highlights from circular livelihood programmes, upcycling innovations, and community initiatives.')

@section('content')
  <style>
    .gal-tile {
      position: relative;
      aspect-ratio: 4 / 3;
      border-radius: 14px;
      overflow: hidden;
      background: #e8eee9;
      cursor: zoom-in;
      box-shadow: 0 6px 18px rgba(20, 23, 22, 0.06);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .gal-tile:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 28px rgba(20, 23, 22, 0.12);
    }
    .gal-tile img {
      transition: transform 0.35s ease;
    }
    .gal-tile:hover img {
      transform: scale(1.04);
    }
    .gal-zoom-badge {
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
    .gal-tile:hover .gal-zoom-badge {
      opacity: 1;
    }
    .gal-nav-btn {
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
    .filter-btn.active {
      background-color: var(--primary-forest, #1c3b2d) !important;
      border-color: var(--primary-forest, #1c3b2d) !important;
      color: #ffffff !important;
    }
  </style>

  <!-- Page Header -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span> Gallery
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'PROJECT REPOSITORY' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Gallery of Milestones & Grassroots Action' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'A visual showcase of the foundational initiatives shaping our journey—from patented material discoveries to cooperative waste collectors associations and refugee ateliers.' }}
      </p>
    </div>
  </header>

  <!-- Pure Image Gallery Section -->
  <section class="ed-content-section" style="background: #fff;">
    <div class="container px-lg-4">
      @php
        $categoryDefinitions = $categoryDefinitions ?? [];
        $counts = ['all' => count($projects)];
        foreach ($projects as $p) {
          $rawCat = is_array($p) ? ($p['category'] ?? 'general') : ($p->category ?? 'general');
          $c = strtolower(trim($rawCat ?: 'general'));
          $counts[$c] = ($counts[$c] ?? 0) + 1;
        }
        $lightboxImages = [];
      @endphp

      <!-- Filter Bar -->
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" id="galleryFilters">
        <button type="button" class="btn btn-sm btn-outline-success active btn-success text-white px-3 py-2 filter-btn" data-filter="all">
          All Photos
        </button>
        @foreach($categoryDefinitions as $slug => $label)
          @if(isset($counts[$slug]) && $counts[$slug] > 0)
            <button type="button" class="btn btn-sm btn-outline-success px-3 py-2 filter-btn" data-filter="{{ $slug }}">
              {{ $label }}
            </button>
          @endif
        @endforeach
        @foreach($counts as $slug => $cnt)
          @if($slug !== 'all' && !isset($categoryDefinitions[$slug]) && $cnt > 0)
            <button type="button" class="btn btn-sm btn-outline-success px-3 py-2 filter-btn" data-filter="{{ $slug }}">
              {{ ucwords(str_replace(['-', '_'], ' ', $slug)) }}
            </button>
          @endif
        @endforeach
      </div>

      <!-- Images Only Grid -->
      <div class="row g-3" id="galleryGrid">
        @forelse($projects as $idx => $item)
          @php
            $isObj = is_object($item);
            $rawCat = $isObj ? ($item->category ?? 'general') : ($item['category'] ?? 'general');
            $cat = strtolower(trim($rawCat ?: 'general'));
            $title = $isObj ? ($item->title ?? '') : ($item['title'] ?? '');
            $tag = $isObj ? ($item->meta ?: ($categoryDefinitions[$cat] ?? 'Conserve India')) : ($item['tag'] ?? ($categoryDefinitions[$cat] ?? 'Conserve India'));

            if ($isObj && method_exists($item, 'getImageUrlAttribute')) {
              $imgSrc = $item->image_url;
            } else {
              $img = $isObj ? ($item->image ?? '') : ($item['image'] ?? '');
              $imgSrc = empty($img)
                ? asset('website/assets/images/upcycling-innovation.jpg')
                : (str_starts_with($img, 'http') ? $img : (str_starts_with($img, '/') ? asset(ltrim($img, '/')) : asset('website/' . $img)));
            }
            $lightboxImages[] = $imgSrc;
          @endphp
          <div class="col-6 col-md-4 col-lg-3 gallery-item" data-category="{{ $cat }}">
            <div class="gal-tile" onclick="openGalleryLightbox({{ $idx }})">
              <img src="{{ $imgSrc }}" alt="{{ $title ?: 'Conserve India Gallery Photo' }}" class="w-100 h-100 object-fit-cover" loading="lazy" onerror="this.closest('.gallery-item').style.display='none'">
              @if(!empty($tag))
                <span class="position-absolute top-0 start-0 m-3 badge bg-dark bg-opacity-75 text-white small px-2 py-1">{{ $tag }}</span>
              @endif
              <span class="gal-zoom-badge"><i class="bi bi-arrows-fullscreen"></i></span>
            </div>
          </div>
        @empty
          <div class="col-12 text-center py-5">
            <div class="text-muted py-4">No gallery photos available at this moment.</div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Lightbox Modal -->
  <div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
      <div class="modal-content bg-dark border-0 shadow-lg">
        <div class="modal-header border-0 py-2 px-3">
          <h6 class="modal-title text-white small mb-0">Gallery <span class="text-white-50 ms-2" id="galLightboxCounter"></span></h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-2 text-center position-relative">
          <img src="" id="galleryLightboxImg" class="img-fluid rounded" style="max-height: 82vh;">
          <button type="button" class="gal-nav-btn position-absolute top-50 start-0 translate-middle-y ms-3" onclick="stepGalleryLightbox(-1)">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button type="button" class="gal-nav-btn position-absolute top-50 end-0 translate-middle-y me-3" onclick="stepGalleryLightbox(1)">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
      </div>
    </div>
  </div>

  <script>
    const galleryImages = @json($lightboxImages);
    let galleryLightboxIndex = 0;

    function openGalleryLightbox(idx) {
      if (!galleryImages.length) return;
      galleryLightboxIndex = idx || 0;
      updateGalleryLightbox();
      new bootstrap.Modal(document.getElementById('galleryLightboxModal')).show();
    }

    function stepGalleryLightbox(dir) {
      if (!galleryImages.length) return;
      galleryLightboxIndex = (galleryLightboxIndex + dir + galleryImages.length) % galleryImages.length;
      updateGalleryLightbox();
    }

    function updateGalleryLightbox() {
      document.getElementById('galleryLightboxImg').src = galleryImages[galleryLightboxIndex];
      const counter = document.getElementById('galLightboxCounter');
      if (counter && galleryImages.length > 1) {
        counter.textContent = `(${galleryLightboxIndex + 1} / ${galleryImages.length})`;
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const filterButtons = document.querySelectorAll('.filter-btn');
      const galleryItems = document.querySelectorAll('.gallery-item');

      function applyFilter(filter) {
        filterButtons.forEach(b => {
          const isMatch = b.getAttribute('data-filter') === filter;
          b.classList.toggle('active', isMatch);
          b.classList.toggle('btn-success', isMatch);
          b.classList.toggle('text-white', isMatch);
        });

        galleryItems.forEach(item => {
          const cat = item.getAttribute('data-category');
          item.style.display = (filter === 'all' || cat === filter) ? 'block' : 'none';
        });
      }

      filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
          applyFilter(this.getAttribute('data-filter'));
        });
      });

      applyFilter('all');
    });
  </script>
@endsection
