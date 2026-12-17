@extends('website.layouts.app')

@section('title', 'News & Blogs — Conserve India | Circular Economy News & Blogs')
@section('description', 'Read insightful articles, research, and stories on waste management, circular fashion, soil-less farming, and artisan livelihoods by Conserve India.')

@section('content')
<!-- Editorial Page Header -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ url('/') }}">Home</a> <span>/</span> News &amp; Blogs
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'NEWS & BLOGS' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'News & Blogs' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Field reports, circular material investigations, and policy perspectives from over two and a half decades on the frontlines of India\'s urban waste and social enterprise sectors.' }}
      </p>
    </div>
  </header>

  <!-- Articles Grid -->
  <section class="ed-content-section" style="background: #fff; padding: 70px 0 90px;">
    <div class="container px-lg-4">
      <div class="row g-4">

        @if(isset($newsArticles) && $newsArticles->isNotEmpty())
          @foreach($newsArticles as $article)
            <div class="col-md-6 col-lg-4">
              <div class="ed-work-card h-100 d-flex flex-column bg-white border border-light-subtle rounded-3 overflow-hidden shadow-sm">
                @if($article->image)
                  <div class="ed-work-img-box" style="aspect-ratio: 16 / 10; overflow: hidden; background: #e8eee9;">
                    <img src="{{ str_starts_with($article->image, 'http') ? $article->image : asset('website/' . $article->image) }}" alt="{{ $article->title }}" class="ed-work-img w-100 h-100 object-fit-cover" loading="lazy">
                  </div>
                @endif
                <div class="ed-work-body p-4 d-flex flex-column flex-grow-1">
                  <div>
                    <span class="ed-work-meta text-success small fw-semibold text-uppercase d-block mb-1">
                      {{ $article->category ?? 'Circular Economy' }} &middot; {{ $article->published_date ? \Carbon\Carbon::parse($article->published_date)->format('M d, Y') : $article->created_at->format('M d, Y') }}
                    </span>
                    <h3 class="ed-work-title h5 fw-bold mb-2" style="color: var(--primary-forest);">
                      <a href="{{ route('story.detail', $article->slug) }}" class="text-decoration-none" style="color: inherit;">
                        {{ $article->title }}
                      </a>
                    </h3>
                    <p class="ed-work-desc text-secondary small mb-3" style="line-height: 1.65;">
                      {{ $article->summary ?: Str::limit(strip_tags($article->content), 130) }}
                    </p>
                  </div>
                  <div class="mt-auto pt-3 border-top border-light-subtle">
                    <a href="{{ route('story.detail', $article->slug) }}" class="ed-work-card-link text-success fw-bold small text-decoration-none">
                      Read Full Article &rarr;
                    </a>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @else
          <div class="col-12">
            <div class="text-center py-5 text-muted">
              <p class="mb-0">No news or blog articles published yet. Check back soon.</p>
            </div>
          </div>
        @endif

      </div>
    </div>
  </section>
@endsection
