@extends('website.layouts.app')

@section('title', $category->name . ' — Our Work | Conserve India')
@section('description', $category->description ?: 'Explore subcategories and projects under ' . $category->name . ' at Conserve India.')

@section('content')
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span>
        <a href="{{ route('our-work') }}">Our Work</a> <span>/</span>
        {{ $category->name }}
      </nav>
      <span class="ed-section-tag">OUR WORK CATEGORY</span>
      <h1 class="ed-page-title">{{ $category->name }}</h1>
      @if($category->description)
        <p class="ed-page-lead">{{ $category->description }}</p>
      @endif
    </div>
  </header>

  <section class="ed-content-section" style="background: #fff;">
    <div class="container px-lg-4">
      @php $catGallery = $category->image_urls; @endphp
      @if(!empty($catGallery))
        <div class="mb-5">
          <div class="d-flex gap-3 overflow-auto pb-2" style="scroll-snap-type: x mandatory;">
            @foreach($catGallery as $catImgIdx => $catImgUrl)
              <div class="flex-shrink-0 rounded-4 overflow-hidden border border-light-subtle shadow-sm" style="width: {{ count($catGallery) === 1 ? '100%' : '320px' }}; height: 210px; scroll-snap-align: start; background: #e8eee9;">
                <img src="{{ $catImgUrl }}" alt="{{ $category->name }} — Image {{ $catImgIdx + 1 }}" class="w-100 h-100 object-fit-cover" loading="lazy">
              </div>
            @endforeach
          </div>
        </div>
      @endif

      @if($subcategories->isNotEmpty())
        <div class="mb-4">
          <span class="ed-section-tag">SUBCATEGORIES</span>
          <h2 class="ed-section-title mb-1">Select a Subcategory</h2>
          <p class="text-secondary small">Choose a focus area under {{ $category->name }} to view all work items.</p>
        </div>

        <div class="row g-4 mb-5">
          @foreach($subcategories as $sub)
            @php
              $coverUrl = $sub->cover_image_url;
              $itemCount = $sub->items->where('is_active', true)->count();
            @endphp
            <div class="col-md-6 col-lg-4">
              <a href="{{ route('our-work.subcategory', [$category->slug, $sub->slug]) }}" class="text-decoration-none d-block h-100">
                <div class="rounded-4 h-100 border border-light-subtle overflow-hidden shadow-sm d-flex flex-column justify-content-between" style="background: #fcfbf8;">
                  <div>
                    <div style="aspect-ratio: 16 / 10; background: #e8eee9; overflow: hidden;">
                      @if($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $sub->name }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                      @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                          <i class="bi bi-images fs-1 opacity-50"></i>
                        </div>
                      @endif
                    </div>
                    <div class="p-4">
                      <span class="badge bg-success-subtle text-success mb-2">{{ $itemCount }} {{ Str::plural('Work Item', $itemCount) }}</span>
                      <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest);">{{ $sub->name }}</h3>
                      @if($sub->description)
                        <p class="text-secondary small mb-0" style="line-height: 1.65;">{{ Str::limit($sub->description, 120) }}</p>
                      @endif
                    </div>
                  </div>
                  <div class="px-4 pb-4 pt-0">
                    <span class="text-success fw-semibold small">View All Work &rarr;</span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif

      @if($directItems->isNotEmpty())
        <div class="mb-4">
          <span class="ed-section-tag">FEATURED WORK</span>
          <h2 class="ed-section-title mb-1">Projects in {{ $category->name }}</h2>
        </div>

        <div class="row g-4">
          @foreach($directItems as $wItem)
            @php $imgs = $wItem->image_urls; @endphp
            <div class="col-md-6 col-lg-4">
              <a href="{{ route('our-work.detail', [$category->slug, 'general', $wItem->resolved_slug]) }}" class="text-decoration-none d-block h-100">
                <div class="rounded-4 h-100 border border-light-subtle overflow-hidden shadow-sm d-flex flex-column justify-content-between" style="background: #fcfbf8;">
                  <div>
                    <div class="position-relative" style="aspect-ratio: 16 / 10; background: #e8eee9; overflow: hidden;">
                      @if(!empty($imgs))
                        <img src="{{ $imgs[0] }}" alt="{{ $wItem->heading }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                        @if(count($imgs) > 1)
                          <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75"><i class="bi bi-images me-1"></i>{{ count($imgs) }}</span>
                        @endif
                      @else
                        <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1 opacity-50"></i></div>
                      @endif
                    </div>
                    <div class="p-4">
                      <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest);">{{ $wItem->heading }}</h3>
                      @if($wItem->description)
                        <p class="text-secondary small mb-0" style="line-height: 1.65;">{{ Str::limit(strip_tags($wItem->description), 120) }}</p>
                      @endif
                    </div>
                  </div>
                  <div class="px-4 pb-4 pt-0">
                    <span class="text-success fw-semibold small">View Details &rarr;</span>
                  </div>
                </div>
              </a>
            </div>
          @endforeach
        </div>
      @endif

      @if($subcategories->isEmpty() && $directItems->isEmpty())
        <div class="text-center py-5">
          <p class="text-muted mb-3">No subcategories or work items added to this category yet.</p>
          <a href="{{ route('our-work') }}" class="btn-primary-forest">&larr; Back to Our Work</a>
        </div>
      @endif
    </div>
  </section>
@endsection
