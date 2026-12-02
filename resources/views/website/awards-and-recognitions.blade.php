@extends('website.layouts.app')

@section('title', 'Awards & Recognitions | Conserve India')
@section('description', 'Explore the awards and recognitions received by Conserve India for its work in environmental conservation, circularity and inclusive livelihoods.')

@push('styles')
<style>
  .award-card {
    background: #ffffff;
    border: 1px solid var(--border-light);
    border-radius: 10px;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
  }
  .award-card:hover {
    transform: translateY(-4px);
    border-color: #c4d4ca;
    box-shadow: 0 12px 26px -6px rgba(20, 25, 22, 0.09);
  }
  .award-img-wrap {
    position: relative;
    background: #f4f3ee;
    aspect-ratio: 16 / 10;
    overflow: hidden;
    cursor: pointer;
    border-bottom: 1px solid var(--border-light);
  }
  .award-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform 0.35s ease;
  }
  .award-img-wrap:hover img {
    transform: scale(1.03);
  }
  .award-zoom-hint {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(16, 23, 20, 0.8);
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }
  .award-year-pill {
    font-family: var(--font-body);
    font-size: 11.5px;
    font-weight: 700;
    letter-spacing: 0.8px;
    color: var(--primary-forest);
    background: #edf2ef;
    padding: 4px 10px;
    border-radius: 4px;
    display: inline-block;
  }
</style>
@endpush

@section('content')
  <!-- Hero Section -->
  <header class="ed-page-header">
    <div class="container px-lg-4">
      <nav class="ed-breadcrumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a> <span>/</span> <a href="{{ route('latest-updates') }}">Latest Updates</a> <span>/</span> Awards &amp; Recognitions
      </nav>
      <span class="ed-section-tag">{{ $page->subtitle ?? 'HONOURS & MILESTONES' }}</span>
      <h1 class="ed-page-title">{{ $page->title ?? 'Awards & Recognitions' }}</h1>
      <p class="ed-page-lead">
        {{ $page->lead_text ?? 'Our work towards environmental conservation, circularity and inclusive livelihoods has received recognition from organisations and institutions that share our commitment to positive social and environmental change.' }}
      </p>
      @if(!empty($page->content))
        <div class="mt-4 p-4 bg-white rounded-3 border border-light-subtle shadow-sm text-secondary" style="line-height: 1.8;">
          {!! $page->content !!}
        </div>
      @endif
    </div>
  </header>

  @php
    $fallbackAwards = [
      ['sno' => 1, 'title' => 'Sustainable Product Innovation Award', 'org' => 'CASCA (Climate Action & Sustainability Conference & Awards)', 'year' => '2024', 'era' => '2020-2024', 'image' => null],
      ['sno' => 2, 'title' => 'Textile Sustainability Awards 2024, 1st Runner up, Best Alternate Materials Use', 'org' => 'Ministry of Textile and CITI', 'year' => '2024', 'era' => '2020-2024', 'image' => null],
      ['sno' => 3, 'title' => 'Awarded for Contribution to the Environment, Kashmir', 'org' => 'The Indian Army', 'year' => '2023', 'era' => '2020-2024', 'image' => null],
      ['sno' => 4, 'title' => 'Winner for Circular Economy - Non Profit Category', 'org' => 'FICCI', 'year' => '2022', 'era' => '2020-2024', 'image' => 'assets/images/awards/ficci-circular-economy-award-2022.png', 'alt' => 'FICCI Circular Economy Award 2022 presented to Conserve India'],
      ['sno' => 5, 'title' => 'Winner for Circular Economy - Non Profit Category', 'org' => 'International Council of Circular Economy and Niti Aayog', 'year' => '2022', 'era' => '2020-2024', 'image' => null],
      ['sno' => 6, 'title' => 'Winner in Community Engagement', 'org' => 'UN Women', 'year' => '2021', 'era' => '2020-2024', 'image' => null],
      ['sno' => 7, 'title' => 'Winner Green Skills Challenge', 'org' => 'Ashoka and HSBC', 'year' => '2021', 'era' => '2020-2024', 'image' => null],
      ['sno' => 8, 'title' => 'Top 50 Last Mile Covid Responders', 'org' => 'World Economic Forum', 'year' => '2021', 'era' => '2020-2024', 'image' => null],
      ['sno' => 9, 'title' => 'Runner Up in Youth Leadership Category', 'org' => 'UN Women', 'year' => '2021', 'era' => '2020-2024', 'image' => null],
      ['sno' => 10, 'title' => 'Fair Trade Ambassador', 'org' => 'World Fair Trade Organization', 'year' => '2021', 'era' => '2020-2024', 'image' => null],
      ['sno' => 11, 'title' => 'Top 20 Industry Disruptor Sustainable Businesses in India', 'org' => 'The DO School and UN Women', 'year' => '2020', 'era' => '2020-2024', 'image' => null],
      ['sno' => 12, 'title' => 'Social Enterprise Creation Training', 'org' => 'International Labour Organization', 'year' => '2020', 'era' => '2020-2024', 'image' => null],
      ['sno' => 13, 'title' => 'Top Brand at Circular Design Challenge', 'org' => 'Lakme Fashion Week', 'year' => '2019', 'era' => '2015-2019', 'image' => null],
      ['sno' => 14, 'title' => 'Incubated at Nexus, American Center', 'org' => 'ACIR and US State Department', 'year' => '2019', 'era' => '2015-2019', 'image' => null],
      ['sno' => 15, 'title' => 'Social brand', 'org' => 'Power Brands - Bharatiya Manavta Vikas Puruskar', 'year' => '2018', 'era' => '2015-2019', 'image' => null],
      ['sno' => 16, 'title' => 'Fellowship for Environmental Impact', 'org' => 'Earthwatch Institute and Fair Trade Forum-India', 'year' => '2018', 'era' => '2015-2019', 'image' => null],
      ['sno' => 17, 'title' => 'Certification for Livelihoods Training', 'org' => 'UNHCR', 'year' => '2018', 'era' => '2015-2019', 'image' => null],
      ['sno' => 18, 'title' => 'Spark Strategy Award', 'org' => 'C&A Foundation', 'year' => '2017', 'era' => '2015-2019', 'image' => null],
      ['sno' => 19, 'title' => 'Mentor of Change', 'org' => 'Atal Tinkering Lab, Niti Aayog, Government of India', 'year' => '2017', 'era' => '2015-2019', 'image' => null],
      ['sno' => 20, 'title' => 'Spark Strategy Award', 'org' => 'C&A Foundation', 'year' => '2017', 'era' => '2015-2019', 'image' => null],
      ['sno' => 21, 'title' => 'ISO 9001:2008', 'org' => 'Otabu Certification Ltd, UK', 'year' => '2015', 'era' => '2015-2019', 'image' => null],
      ['sno' => 22, 'title' => 'Best Upcycled Material', 'org' => 'Consortium of Green fashion', 'year' => '2013', 'era' => '2000-2013', 'image' => null],
      ['sno' => 23, 'title' => 'Contribution to Green Fashion', 'org' => 'Consortium of Green fashion', 'year' => '2013', 'era' => '2000-2013', 'image' => null],
      ['sno' => 24, 'title' => 'Case Study', 'org' => 'Sitaram Rao Livelihoods India', 'year' => '2012', 'era' => '2000-2013', 'image' => null],
      ['sno' => 25, 'title' => 'Letter of Appreciation', 'org' => 'William Jefferson Clinton', 'year' => '2012', 'era' => '2000-2013', 'image' => null],
      ['sno' => 26, 'title' => 'Top 100 small businesses of the Year', 'org' => 'Franchise India', 'year' => '2011', 'era' => '2000-2013', 'image' => null],
      ['sno' => 27, 'title' => 'Award for women empowerment', 'org' => 'Dr. Sadhna International Trust', 'year' => '2010', 'era' => '2000-2013', 'image' => null],
      ['sno' => 28, 'title' => 'Contribution to Environment', 'org' => 'Plast India Foundation', 'year' => '2009', 'era' => '2000-2013', 'image' => null],
      ['sno' => 29, 'title' => 'Best Green Material', 'org' => 'Hong Kong Leather Fair', 'year' => '2008', 'era' => '2000-2013', 'image' => null],
      ['sno' => 30, 'title' => 'Member', 'org' => 'Fair Trade Forum, India', 'year' => '2006', 'era' => '2000-2013', 'image' => null],
      ['sno' => 31, 'title' => 'Member Clean Air Initiative', 'org' => 'Clean Air Initiative - Asia Centre, United Nations', 'year' => '2004', 'era' => '2000-2013', 'image' => null],
      ['sno' => 32, 'title' => 'Best Upcycling Initiative', 'org' => 'Plast India Foundation', 'year' => '2000', 'era' => '2000-2013', 'image' => null],
    ];
    $awardList = (isset($awards) && $awards->isNotEmpty())
      ? $awards->map(fn($a) => [
          'title' => $a->title,
          'org' => $a->awarding_organisation,
          'year' => (string)$a->year,
          'era' => $a->era ?: ($a->year >= 2020 ? '2020-2024' : ($a->year >= 2015 ? '2015-2019' : '2000-2013')),
          'image' => $a->image,
          'description' => $a->description,
          'alt' => $a->title . ' — ' . $a->awarding_organisation,
        ])->all()
      : $fallbackAwards;
  @endphp

  <!-- Awards Listing -->
  <section class="ed-content-section">
    <div class="container px-lg-4">
      <!-- Era Filter Buttons -->
      <div class="d-flex flex-wrap justify-content-center gap-2 mb-5" id="awardFilters">
        <button type="button" class="btn btn-sm btn-success px-3 py-2 award-filter-btn active" data-era="all">All Recognitions ({{ count($awardList) }})</button>
        <button type="button" class="btn btn-sm btn-outline-success px-3 py-2 award-filter-btn" data-era="2020-2024">2020 &ndash; 2024</button>
        <button type="button" class="btn btn-sm btn-outline-success px-3 py-2 award-filter-btn" data-era="2015-2019">2015 &ndash; 2019</button>
        <button type="button" class="btn btn-sm btn-outline-success px-3 py-2 award-filter-btn" data-era="2000-2013">2000 &ndash; 2013</button>
      </div>

      <div class="row g-4" id="awardsGrid">
        @foreach($awardList as $award)
          <div class="col-12 col-md-6 col-lg-4 award-grid-item" data-era="{{ $award['era'] }}">
            <div class="award-card">
              @if(!empty($award['image']))
                <div class="award-img-wrap" role="button" tabindex="0"
                     data-bs-toggle="modal" data-bs-target="#awardImageModal"
                     data-img="{{ asset('website/' . $award['image']) }}"
                     data-title="{{ $award['title'] }}"
                     data-org="{{ $award['org'] }} ({{ $award['year'] }})"
                     aria-label="View larger image for {{ $award['title'] }}">
                  <img src="{{ asset('website/' . $award['image']) }}" alt="{{ $award['alt'] ?? $award['title'] }}" loading="lazy">
                  <span class="award-zoom-hint"><i class="bi bi-arrows-fullscreen"></i> View</span>
                </div>
              @endif
              <div class="p-4 d-flex flex-column flex-grow-1 justify-content-between">
                <div>
                  <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                    <span class="award-year-pill">{{ $award['year'] }}</span>
                    <span class="text-muted small"><i class="bi bi-award text-success"></i></span>
                  </div>
                  <h2 class="h5 fw-bold mb-2" style="font-family: var(--font-heading); color: var(--text-primary); line-height: 1.35;">
                    {{ $award['title'] }}
                  </h2>
                </div>
                <div class="pt-3 mt-3 border-top border-light-subtle">
                  <div class="small text-muted text-uppercase fw-semibold" style="font-size: 10.5px; letter-spacing: 0.8px;">Awarded By</div>
                  <div class="small fw-semibold text-dark mt-1">{{ $award['org'] }}</div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Lightbox Modal for Award Photographs -->
  <div class="modal fade" id="awardImageModal" tabindex="-1" aria-labelledby="awardModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg">
        <div class="modal-header border-bottom">
          <div>
            <h3 class="modal-title h5 fw-bold mb-0" id="awardModalTitle"></h3>
            <p class="text-muted small mb-0" id="awardModalOrg"></p>
          </div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body p-3 text-center bg-light">
          <img src="" alt="" id="awardModalImg" class="img-fluid rounded" style="max-height: 75vh; object-fit: contain;">
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script>
(function(){
  var btns = document.querySelectorAll('.award-filter-btn');
  var items = document.querySelectorAll('.award-grid-item');
  btns.forEach(function(btn){
    btn.addEventListener('click', function(){
      var era = btn.getAttribute('data-era');
      btns.forEach(function(b){
        b.classList.remove('btn-success', 'active');
        b.classList.add('btn-outline-success');
      });
      btn.classList.remove('btn-outline-success');
      btn.classList.add('btn-success', 'active');
      items.forEach(function(item){
        item.style.display = (era === 'all' || item.getAttribute('data-era') === era) ? '' : 'none';
      });
    });
  });

  var modal = document.getElementById('awardImageModal');
  if (modal) {
    modal.addEventListener('show.bs.modal', function(event){
      var trigger = event.relatedTarget;
      if (!trigger) return;
      document.getElementById('awardModalImg').src = trigger.getAttribute('data-img') || '';
      document.getElementById('awardModalImg').alt = trigger.getAttribute('data-title') || '';
      document.getElementById('awardModalTitle').textContent = trigger.getAttribute('data-title') || '';
      document.getElementById('awardModalOrg').textContent = trigger.getAttribute('data-org') || '';
    });
  }
})();
</script>
@endpush
