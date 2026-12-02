@extends('website.layouts.app')

@section('title', 'Annual Reports | Conserve India')
@section('description', 'Access Conserve India\'s annual reports and learn about its programmes, activities and progress.')

@section('content')
  <!-- Hero Section -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('latest-updates') }}">Latest Updates</a> <span>/</span> Annual Reports
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'PUBLICATIONS & TRANSPARENCY' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Annual Reports' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Explore Conserve India’s annual reports to learn more about our work, activities, programmes and progress towards environmental conservation and inclusive development.' }}
      </p>
      @if(!empty($page->content))
        <div class="mt-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      @endif
    </div>
  </header>

  @php
    $fallbackReports = [
      [
        'title' => 'Annual Report 2022–23',
        'year' => '2022–23',
        'file' => 'assets/documents/annual-reports/Conserve-India-Annual-Report-2022-23.pdf',
        'download_name' => 'Conserve-India-Annual-Report-2022-23.pdf',
        'size' => '1.8 MB',
        'description' => null,
      ],
      [
        'title' => 'Annual Report 2021–22',
        'year' => '2021–22',
        'file' => 'assets/documents/annual-reports/Conserve-India-Annual-Report-2021-22.pdf',
        'download_name' => 'Conserve-India-Annual-Report-2021-22.pdf',
        'size' => '680 KB',
        'description' => null,
      ],
      [
        'title' => 'Annual Report 2020–21',
        'year' => '2020–21',
        'file' => 'assets/documents/annual-reports/Conserve-India-Annual-Report-2020-21.pdf',
        'download_name' => 'Conserve-India-Annual-Report-2020-21.pdf',
        'size' => '14.3 MB',
        'description' => null,
      ],
    ];
    $reportList = (isset($reports) && $reports->isNotEmpty())
      ? $reports->map(fn($r) => [
          'title' => $r->title,
          'year' => $r->financial_year,
          'file' => $r->file_path,
          'download_name' => $r->download_filename ?: basename($r->file_path),
          'size' => $r->file_size,
          'description' => $r->description,
        ])->all()
      : $fallbackReports;
  @endphp

  <!-- Annual Reports Archive (Descending Chronological Order) -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <div class="row g-4 justify-content-center">
        @foreach($reportList as $report)
          <div class="col-12 col-md-6 col-lg-4">
            <div class="ed-card justify-content-between">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="ed-icon-box mb-0">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                  </div>
                  <span class="ed-step-badge mb-0">FY {{ $report['year'] }}</span>
                </div>
                <h2 class="h4 fw-bold mb-2" style="font-family: var(--font-heading); color: var(--text-primary);">
                  {{ $report['title'] }}
                </h2>
                <p class="text-muted small mb-4">
                  Reporting Period: {{ $report['year'] }} &middot; PDF ({{ $report['size'] }})
                </p>
              </div>

              <div class="d-flex flex-wrap gap-2 pt-3 border-top border-light-subtle">
                <a href="{{ asset('website/' . $report['file']) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-sm btn-success px-3 py-2 fw-semibold flex-grow-1 text-center"
                   aria-label="View {{ $report['title'] }} PDF">
                  <i class="bi bi-eye me-1"></i> View Report
                </a>
                <a href="{{ asset('website/' . $report['file']) }}"
                   download="{{ $report['download_name'] }}"
                   class="btn btn-sm btn-outline-success px-3 py-2 fw-semibold flex-grow-1 text-center"
                   aria-label="Download {{ $report['title'] }} PDF">
                  <i class="bi bi-download me-1"></i> Download PDF
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endsection
