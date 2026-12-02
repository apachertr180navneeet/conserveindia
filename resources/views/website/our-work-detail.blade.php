@extends('website.layouts.app')

@section('title', $item->heading . ' — Our Work | Conserve India')
@section('description', Str::limit(strip_tags($item->description ?? ''), 155))

@section('content')
  @php $imgs = $item->image_urls; @endphp

  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span>
        <a href="{{ route('our-work') }}">Our Work</a> <span>/</span>
        <a href="{{ route('our-work.category', $category->slug) }}">{{ $category->name }}</a>
        @if($subcategory)
          <span>/</span>
          <a href="{{ route('our-work.subcategory', [$category->slug, $subcategory->slug]) }}">{{ $subcategory->name }}</a>
        @endif
        <span>/</span> {{ $item->heading }}
      </nav>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="ed-section-tag mb-0">{{ $category->name }}</span>
        @if($subcategory)
          <span class="badge bg-light text-secondary border align-self-center">{{ $subcategory->name }}</span>
        @endif
      </div>
      <h1 class="ed-page-title">{{ $item->heading }}</h1>
    </div>
  </header>

  <section class="ed-content-section" style="background: #fff;">
    <div class="container px-lg-4">
      <div class="row g-5">
        <div class="col-lg-7">
          @if(count($imgs) > 1)
            <div id="workDetailCarousel" class="carousel slide rounded-4 overflow-hidden shadow-sm mb-3" data-bs-ride="false" style="background: #e8eee9;">
              <div class="carousel-inner" style="aspect-ratio: 16 / 10;">
                @foreach($imgs as $imgIdx => $imgUrl)
                  <div class="carousel-item h-100 {{ $imgIdx === 0 ? 'active' : '' }}">
                    <img src="{{ $imgUrl }}" alt="{{ $item->heading }}" class="d-block w-100 h-100 object-fit-cover" style="cursor: pointer;" onclick="openDetailLightbox('{{ $imgUrl }}')">
                  </div>
                @endforeach
              </div>
              <button class="carousel-control-prev" type="button" data-bs-target="#workDetailCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark bg-opacity-50 rounded-circle p-2" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#workDetailCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark bg-opacity-50 rounded-circle p-2" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
              </button>
            </div>

            <!-- Thumbnails -->
            <div class="row g-2">
              @foreach($imgs as $imgIdx => $imgUrl)
                <div class="col-3 col-sm-2">
                  <button type="button" class="btn p-0 border rounded overflow-hidden w-100" data-bs-target="#workDetailCarousel" data-bs-slide-to="{{ $imgIdx }}" style="aspect-ratio: 4 / 3;">
                    <img src="{{ $imgUrl }}" alt="{{ $item->heading }}" class="w-100 h-100 object-fit-cover">
                  </button>
                </div>
              @endforeach
            </div>
          @elseif(count($imgs) === 1)
            <div class="rounded-4 overflow-hidden shadow-sm" style="aspect-ratio: 16 / 10; background: #e8eee9;">
              <img src="{{ $imgs[0] }}" alt="{{ $item->heading }}" class="w-100 h-100 object-fit-cover" style="cursor: pointer;" onclick="openDetailLightbox('{{ $imgs[0] }}')">
            </div>
          @else
            <div class="rounded-4 border d-flex align-items-center justify-content-center text-muted" style="aspect-ratio: 16 / 10; background: #f8f7f3;">
              <i class="bi bi-image fs-1 opacity-50"></i>
            </div>
          @endif
        </div>

        <div class="col-lg-5">
          <div class="p-4 p-md-5 rounded-4 border border-light-subtle h-100 d-flex flex-column justify-content-between" style="background: #fcfbf8;">
            <div>
              <span class="ed-section-tag">PROJECT OVERVIEW</span>
              <h2 class="h4 fw-bold mb-3" style="color: var(--primary-forest);">{{ $item->heading }}</h2>
              @if($item->description)
                <div class="text-secondary small" style="line-height: 1.85; white-space: pre-line;">{{ $item->description }}</div>
              @else
                <p class="text-muted small">No description provided.</p>
              @endif
            </div>
            <div class="pt-4 mt-4 border-top border-light-subtle d-flex flex-wrap gap-2">
              @if($subcategory)
                <a href="{{ route('our-work.subcategory', [$category->slug, $subcategory->slug]) }}" class="btn btn-outline-success btn-sm">
                  &larr; Back to {{ $subcategory->name }}
                </a>
              @else
                <a href="{{ route('our-work.category', $category->slug) }}" class="btn btn-outline-success btn-sm">
                  &larr; Back to {{ $category->name }}
                </a>
              @endif
              <a href="{{ route('connect-with-us') }}" class="btn btn-success btn-sm">
                Connect With Us &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>

      @if(isset($relatedItems) && $relatedItems->isNotEmpty())
        <div class="mt-5 pt-5 border-top border-light-subtle">
          <h3 class="h4 fw-bold mb-4" style="color: var(--primary-forest);">More in {{ $subcategory ? $subcategory->name : $category->name }}</h3>
          <div class="row g-4">
            @foreach($relatedItems as $rel)
              @php $relImgs = $rel->image_urls; @endphp
              <div class="col-md-4">
                <a href="{{ route('our-work.detail', [$category->slug, $subcategory ? $subcategory->slug : 'general', $rel->resolved_slug]) }}" class="text-decoration-none d-block h-100">
                  <div class="rounded-3 border border-light-subtle overflow-hidden h-100 shadow-sm" style="background: #fcfbf8;">
                    <div style="aspect-ratio: 16 / 10; background: #e8eee9;">
                      @if(!empty($relImgs))
                        <img src="{{ $relImgs[0] }}" alt="{{ $rel->heading }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                      @endif
                    </div>
                    <div class="p-3">
                      <h4 class="h6 fw-bold mb-1" style="color: var(--primary-forest);">{{ $rel->heading }}</h4>
                      <span class="text-success small fw-semibold">View Details &rarr;</span>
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

  <!-- Lightbox Modal -->
  <div class="modal fade" id="workDetailLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-dark border-0">
        <div class="modal-header border-0 py-2">
          <h6 class="modal-title text-white small">{{ $item->heading }}</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-0 text-center">
          <img src="" id="workDetailLightboxImg" class="img-fluid rounded-bottom" style="max-height: 80vh;">
        </div>
      </div>
    </div>
  </div>

  <script>
    function openDetailLightbox(src) {
      document.getElementById('workDetailLightboxImg').src = src;
      new bootstrap.Modal(document.getElementById('workDetailLightboxModal')).show();
    }
  </script>
@endsection
