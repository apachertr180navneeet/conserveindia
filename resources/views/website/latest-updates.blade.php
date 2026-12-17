@extends('website.layouts.app')

@section('title', 'Latest Updates — Conserve India | Awards, Blog & Publications')
@section('description', 'Stay updated with Conserve India: national and international awards, circular economy research blog, and downloadable annual reports and policy briefs.')

@section('content')
<!-- Page Header -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span> Latest Updates
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'NEWSROOM & ARCHIVE' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Awards, Stories & Publications' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Track our latest institutional milestones, field dispatches from artisan ateliers, and research publications shaping circular economy policies across India.' }}
      </p>
      @if(!empty($page->content))
        <div class="mt-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      @endif
    </div>
  </header>

  <!-- Section 1: Awards & Recognition -->
  <section class="ed-content-section" id="awards" style="background: #fff;">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">HONORS &amp; RECOGNITION</span>
        <h2 class="ed-section-title">Awards &amp; Accolades</h2>
        <p class="ed-section-desc mx-auto">
          Honored globally for material innovation, grassroots social inclusion, and sustainable enterprise leadership.
        </p>
      </div>

      <div class="row g-4">
        @forelse($awards->take(4) as $award)
          <div class="col-md-6 col-lg-3">
            <div class="p-4 rounded-3 border border-light-subtle h-100 bg-light d-flex flex-column justify-content-between">
              <div>
                @if(!empty($award->image))
                  <div class="mb-3 rounded-2 overflow-hidden bg-white border border-light-subtle" style="width: 56px; height: 56px;">
                    <img src="{{ Str::startsWith($award->image, 'http') ? $award->image : asset('website/' . ltrim($award->image, '/')) }}" alt="{{ $award->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                  </div>
                @else
                  <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 48px; height: 48px; border-radius: 10px; background: rgba(28, 59, 45, 0.1); color: var(--primary-forest); font-size: 22px;">
                    <i class="bi bi-trophy-fill"></i>
                  </div>
                @endif
                @if(!empty($award->category))
                  <div><span class="badge bg-success-subtle text-success small mb-2 px-2 py-1">{{ $award->category }}</span></div>
                @endif
                <h3 class="h5 fw-bold mb-2" style="color: var(--primary-forest);">{{ $award->title }}</h3>
                @if(!empty($award->description))
                  <p class="text-secondary small mb-0" style="line-height: 1.6;">
                    {{ Str::limit(trim(strip_tags(html_entity_decode($award->description))), 130) }}
                  </p>
                @endif
              </div>
              <div class="mt-3 pt-3 border-top border-light-subtle text-muted small">
                <i class="bi bi-calendar-check me-1"></i>
                @if(!empty($award->year))
                  {{ $award->year }}@if(!empty($award->awarding_organisation)) &middot; {{ $award->awarding_organisation }}@endif
                @elseif(!empty($award->awarding_organisation))
                  {{ $award->awarding_organisation }}
                @else
                  Recognition
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center py-4 text-muted">
            Awards and recognitions will be updated soon.
          </div>
        @endforelse
      </div>

      <div class="text-center mt-5">
        <a href="{{ url('/awards-and-recognitions') }}" class="btn-primary-forest">
          Read More &rarr;
        </a>
      </div>
    </div>
  </section>

  <!-- Section 2: Blog & Field Stories Spotlight -->
  <section class="ed-content-section" id="blog" style="background: #fbfaf6; border-top: 1px solid var(--border-subtle); border-bottom: 1px solid var(--border-subtle);">
    <div class="container px-lg-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4">
        <div>
          <span class="ed-section-tag">DISPATCHES &amp; ESSAYS</span>
          <h2 class="ed-section-title">Latest from Our Blog</h2>
          <p class="ed-section-desc">Insights on material science, informal worker rights, and circular living.</p>
        </div>
        <div class="mt-3 mt-md-0">
          <a href="{{ url('/news-and-blogs') }}" class="btn-primary-forest text-nowrap">
            View All Blog Articles &rarr;
          </a>
        </div>
      </div>

      <div class="row g-4">
        @if(isset($newsArticles) && $newsArticles->isNotEmpty())
          @foreach($newsArticles as $article)
            <div class="col-md-4">
              <div class="ed-work-card h-100 bg-white border border-light-subtle rounded-3 overflow-hidden shadow-sm d-flex flex-column">
                @if($article->image)
                  <div class="ed-work-img-box" style="aspect-ratio: 16 / 10; overflow: hidden; background: #e8eee9;">
                    <img src="{{ str_starts_with($article->image, 'http') ? $article->image : asset('website/' . $article->image) }}" alt="{{ $article->title }}" class="ed-work-img w-100 h-100 object-fit-cover" loading="lazy">
                  </div>
                @endif
                <div class="ed-work-body p-4 d-flex flex-column flex-grow-1">
                  <div>
                    <span class="ed-work-meta text-success small fw-semibold text-uppercase d-block mb-1">
                      {{ $article->category ?? 'Research' }} &middot; {{ $article->published_date ? \Carbon\Carbon::parse($article->published_date)->format('M d, Y') : $article->created_at->format('M d, Y') }}
                    </span>
                    <h3 class="ed-work-title h5 fw-bold mb-2" style="color: var(--primary-forest);">
                      <a href="{{ route('story.detail', $article->slug) }}" class="text-decoration-none" style="color: inherit;">
                        {{ $article->title }}
                      </a>
                    </h3>
                    <p class="ed-work-desc text-secondary small mb-3" style="line-height: 1.65;">
                      {{ $article->summary ?: Str::limit(strip_tags($article->content), 120) }}
                    </p>
                  </div>
                  <div class="mt-auto pt-3 border-top border-light-subtle">
                    <a href="{{ route('story.detail', $article->slug) }}" class="ed-work-card-link text-success fw-bold small text-decoration-none">
                      Read Story &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <!-- Fallback Story 1 -->
          <div class="col-md-4">
            <div class="ed-work-card h-100 bg-white border border-light-subtle rounded-3 overflow-hidden shadow-sm d-flex flex-column">
              <div class="ed-work-img-box" style="aspect-ratio: 16 / 10; overflow: hidden; background: #e8eee9;">
                <img src="{{ asset('website/assets/images/story-textile.jpg') }}" alt="Textile Waste Crisis" class="ed-work-img w-100 h-100 object-fit-cover" loading="lazy">
              </div>
              <div class="ed-work-body p-4 d-flex flex-column flex-grow-1">
                <div>
                  <span class="ed-work-meta text-success small fw-semibold text-uppercase d-block mb-1">Material Lifecycle &middot; 6 Min Read</span>
                  <h3 class="ed-work-title h5 fw-bold mb-2" style="color: var(--primary-forest);">Textile Waste: The Unnoticed Environmental Hazard</h3>
                  <p class="ed-work-desc text-secondary small mb-3">Investigating why fabric scraps overwhelm landfills and how design-led cutting reduces virgin cotton demand.</p>
                </div>
                <div class="mt-auto pt-3 border-top border-light-subtle">
                  <a href="{{ url('/news-and-blogs#textile') }}" class="ed-work-card-link text-success fw-bold small text-decoration-none">Read Story &rarr;</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Fallback Story 2 -->
          <div class="col-md-4">
            <div class="ed-work-card h-100 bg-white border border-light-subtle rounded-3 overflow-hidden shadow-sm d-flex flex-column">
              <div class="ed-work-img-box" style="aspect-ratio: 16 / 10; overflow: hidden; background: #e8eee9;">
                <img src="{{ asset('website/assets/images/circular-communities.jpg') }}" alt="Lifaffa Circular Economy" class="ed-work-img w-100 h-100 object-fit-cover" loading="lazy">
              </div>
              <div class="ed-work-body p-4 d-flex flex-column flex-grow-1">
                <div>
                  <span class="ed-work-meta text-success small fw-semibold text-uppercase d-block mb-1">Circular Economy &middot; 5 Min Read</span>
                  <h3 class="ed-work-title h5 fw-bold mb-2" style="color: var(--primary-forest);">How Lifaffa Innovates Circular Retail</h3>
                  <p class="ed-work-desc text-secondary small mb-3">Bridging zero-waste manufacturing with conscious urban consumers through everyday upcycled bags and organizers.</p>
                </div>
                <div class="mt-auto pt-3 border-top border-light-subtle">
                  <a href="{{ url('/news-and-blogs#lifaffa') }}" class="ed-work-card-link text-success fw-bold small text-decoration-none">Read Story &rarr;</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Fallback Story 3 -->
          <div class="col-md-4">
            <div class="ed-work-card h-100 bg-white border border-light-subtle rounded-3 overflow-hidden shadow-sm d-flex flex-column">
              <div class="ed-work-img-box" style="aspect-ratio: 16 / 10; overflow: hidden; background: #e8eee9;">
                <img src="{{ asset('website/assets/images/story-farming.jpg') }}" alt="Soil-less Farming" class="ed-work-img w-100 h-100 object-fit-cover" loading="lazy">
              </div>
              <div class="ed-work-body p-4 d-flex flex-column flex-grow-1">
                <div>
                  <span class="ed-work-meta text-success small fw-semibold text-uppercase d-block mb-1">Eco-Agriculture &middot; 4 Min Read</span>
                  <h3 class="ed-work-title h5 fw-bold mb-2" style="color: var(--primary-forest);">Soil-Less Farming: Rooftop Nutrition</h3>
                  <p class="ed-work-desc text-secondary small mb-3">Testing organic hydroponics and micro-farming modules on workshop rooftops to bolster food sovereignty.</p>
                </div>
                <div class="mt-auto pt-3 border-top border-light-subtle">
                  <a href="{{ url('/news-and-blogs#farming') }}" class="ed-work-card-link text-success fw-bold small text-decoration-none">Read Story &rarr;</a>
                </div>
              </div>
            </div>
          </div>
        @endif
      </div>

      @if(method_exists($newsArticles, 'hasPages') && $newsArticles->hasPages())
        <div class="d-flex justify-content-center mt-5 pt-3">
          {{ $newsArticles->links() }}
        </div>
      @endif
    </div>
  </section>

  <!-- Section 3: Annual Reports, Publications & Briefs (Teal Miro Box) -->
  <section class="ed-content-section" id="publications" style="background: #fff;">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <div class="d-inline-block px-3 py-1 rounded-pill mb-2 fw-semibold small" style="background: #e2f5ee; color: #156649;">
          MIRO BLUEPRINT &middot; DOCUMENT REPOSITORY
        </div>
        <h2 class="ed-section-title">Annual Reports, Publications &amp; Briefs</h2>
        <p class="ed-section-desc mx-auto">
          Download our transparent annual audits, policy briefs on informal worker inclusion, and peer-reviewed material science briefs.
        </p>
      </div>

      <div class="row g-4">
        @forelse($reports->take(4) as $report)
          @php
            $reportUrl = !empty($report->file_path)
              ? (Str::startsWith($report->file_path, 'http') ? $report->file_path : asset('website/' . ltrim($report->file_path, '/')))
              : null;
          @endphp
          <div class="col-md-6 col-lg-3">
            <div class="p-4 rounded-3 border border-light-subtle h-100 bg-light d-flex flex-column justify-content-between">
              <div>
                <div class="d-inline-flex align-items-center justify-content-center mb-3" style="width: 44px; height: 44px; border-radius: 8px; background: #1c3b2d; color: #fff; font-size: 20px;">
                  <i class="bi bi-file-earmark-bar-graph"></i>
                </div>
                @if(!empty($report->financial_year) || !empty($report->reporting_year))
                  <div><span class="badge bg-secondary-subtle text-secondary small mb-2">{{ $report->financial_year ?: $report->reporting_year }}</span></div>
                @endif
                <h3 class="h6 fw-bold mb-2" style="color: var(--primary-forest);">{{ $report->title }}</h3>
                @if(!empty($report->description))
                  <p class="text-secondary small mb-0" style="line-height: 1.6;">
                    {{ Str::limit(trim(strip_tags(html_entity_decode($report->description))), 130) }}
                  </p>
                @endif
              </div>
              <div class="pt-3 border-top border-light-subtle mt-3">
                @if($reportUrl)
                  <a href="{{ $reportUrl }}" class="btn btn-sm btn-outline-success w-100" target="_blank" rel="noopener noreferrer" @if(!empty($report->download_filename)) download="{{ $report->download_filename }}" @endif>
                    <i class="bi bi-download me-1"></i> Download PDF
                  </a>
                @else
                  <a href="{{ url('/contact-us?request=annual-report') }}" class="btn btn-sm btn-outline-success w-100">
                    <i class="bi bi-download me-1"></i> Request PDF
                  </a>
                @endif
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center py-4 text-muted">
            Annual reports and publications will be updated soon.
          </div>
        @endforelse
      </div>

      <div class="text-center mt-5">
        <a href="{{ url('/annual-reports') }}" class="btn-primary-forest">
          Read More &rarr;
        </a>
      </div>
    </div>
  </section>
@endsection
