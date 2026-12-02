@extends('website.layouts.app')

@section('title', $subcategory->name . ' — ' . $category->name . ' | Conserve India')
@section('description', $subcategory->description ?: 'Explore all work items under ' . $subcategory->name . ' at Conserve India.')

@section('content')
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span>
        <a href="{{ route('our-work') }}">Our Work</a> <span>/</span>
        <a href="{{ route('our-work.category', $category->slug) }}">{{ $category->name }}</a> <span>/</span>
        {{ $subcategory->name }}
      </nav>
      <span class="ed-section-tag">{{ $category->name }}</span>
      <h1 class="ed-page-title">{{ $subcategory->name }}</h1>
      @if($subcategory->description)
        <p class="ed-page-lead">{{ $subcategory->description }}</p>
      @endif
    </div>
  </header>

  <section class="ed-content-section" style="background: #fff;">
    <div class="container px-lg-4">
      @if($items->isNotEmpty())
        <div class="row g-4">
          @foreach($items as $wItem)
            @php $imgs = $wItem->image_urls; @endphp
            <div class="col-md-6 col-lg-4">
              <a href="{{ route('our-work.detail', [$category->slug, $subcategory->slug, $wItem->resolved_slug]) }}" class="text-decoration-none d-block h-100">
                <div class="rounded-4 h-100 border border-light-subtle overflow-hidden shadow-sm d-flex flex-column justify-content-between" style="background: #fcfbf8;">
                  <div>
                    <div class="position-relative" style="aspect-ratio: 16 / 10; background: #e8eee9; overflow: hidden;">
                      @if(!empty($imgs))
                        <img src="{{ $imgs[0] }}" alt="{{ $wItem->heading }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                        @if(count($imgs) > 1)
                          <span class="position-absolute bottom-0 end-0 m-2 badge bg-dark bg-opacity-75">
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
                      <span class="badge bg-success-subtle text-success mb-2">{{ $subcategory->name }}</span>
                      <h2 class="h5 fw-bold mb-2" style="color: var(--primary-forest);">{{ $wItem->heading }}</h2>
                      @if($wItem->description)
                        <p class="text-secondary small mb-0" style="line-height: 1.65;">{{ Str::limit(strip_tags($wItem->description), 130) }}</p>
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
      @else
        <div class="text-center py-5">
          <p class="text-muted mb-3">No work items found in this subcategory yet.</p>
          <a href="{{ route('our-work.category', $category->slug) }}" class="btn-primary-forest">&larr; Back to {{ $category->name }}</a>
        </div>
      @endif
    </div>
  </section>
@endsection
