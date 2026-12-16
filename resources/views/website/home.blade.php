@extends('website.layouts.app')

@section('title', 'Conserve India — Circular Economy, Patented Materials & Artisan Livelihoods')
@section('description', 'Since 1997, Conserve India has pioneered patented plastic upcycling (HRP), verified circular economy consulting, and dignified Fair Trade artisan livelihoods.')

@push('styles')
<style>
/* ========================================================
   Interactive India Map Presence Section
   Harmonized with Conserve India Design System
   ======================================================== */
.iw-section {
  --iw-primary: var(--primary-forest, #1c3b2d);
  --iw-primary-hover: var(--primary-forest-hover, #132a20);
  --iw-accent: #2e714f;
  --iw-text: var(--text-primary, #141716);
  --iw-muted: var(--text-muted, #5e6b64);
  --iw-border: var(--border-light, #e2ded5);
  width: 100%;
  padding: 85px 0;
  background: #fbfaf6;
  border-top: 1px solid var(--border-subtle, #eeece5);
  border-bottom: 1px solid var(--border-subtle, #eeece5);
  font-family: var(--font-body, 'Inter', sans-serif);
  box-sizing: border-box;
  overflow: hidden;
}
.iw-section *, .iw-section *::before, .iw-section *::after {
  box-sizing: border-box;
}
.iw-wrap {
  display: grid;
  grid-template-columns: .85fr 1.15fr;
  align-items: center;
  gap: 55px;
}
.iw-tag {
  display: inline-block;
  color: var(--sage-accent, #5e846f);
  font-family: var(--font-heading, 'Manrope', sans-serif);
  font-size: 11.5px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  padding: 8px 16px;
  border: 1px solid var(--iw-border);
  border-radius: 30px;
  background: #fff;
  margin-bottom: 8px;
}
.iw-section h2 {
  margin: 18px 0 16px;
  color: var(--iw-text);
  font-family: var(--font-heading, 'Manrope', sans-serif);
  font-size: clamp(32px, 3.8vw, 48px);
  line-height: 1.15;
  font-weight: 750;
  letter-spacing: -0.02em;
}
.iw-section h2 span {
  color: var(--iw-primary);
}
.iw-desc {
  max-width: 460px;
  color: var(--iw-muted);
  font-size: 15px;
  line-height: 1.75;
  margin: 0;
}
.iw-stats {
  display: flex;
  gap: 48px;
  margin-top: 32px;
}
.iw-stat h3 {
  color: var(--iw-primary);
  font-family: var(--font-heading, 'Manrope', sans-serif);
  font-size: 34px;
  margin: 0 0 4px;
  font-weight: 750;
}
.iw-stat p {
  margin: 0;
  color: var(--iw-muted);
  font-size: 12.5px;
  letter-spacing: .3px;
}
.iw-hint {
  margin-top: 32px;
  display: flex;
  align-items: center;
  gap: 10px;
  color: var(--iw-muted);
  font-size: 12.5px;
  line-height: 1.6;
}
.iw-pulse {
  flex-shrink: 0;
  width: 9px;
  height: 9px;
  background: var(--iw-accent);
  border-radius: 50%;
  box-shadow: 0 0 0 5px rgba(46, 113, 79, 0.18);
}
.iw-mapbox {
  position: relative;
  min-width: 0;
}
.iw-mhead {
  text-align: right;
  margin-bottom: 12px;
}
.iw-mhead > span {
  display: block;
  color: var(--sage-accent, #5e846f);
  font-size: 10.5px;
  letter-spacing: 2.2px;
  font-weight: 700;
  text-transform: uppercase;
}
.iw-mhead h3 {
  margin: 6px 0 0;
  color: var(--iw-text);
  font-family: var(--font-heading, 'Manrope', sans-serif);
  font-size: 18px;
  font-weight: 650;
}
.iw-map {
  position: relative;
  width: 100%;
  max-width: 600px;
  margin: 0 auto;
  aspect-ratio: 0.896;
}
.iw-svg {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  display: block;
  filter: drop-shadow(0 10px 18px rgba(28, 59, 45, .12));
}
.iw-st {
  fill: #e9eee9;
  stroke: #24382d;
  stroke-width: 0.7;
  stroke-linejoin: round;
  transition: fill 0.25s ease;
}
.iw-lbl {
  fill: #5f7065;
  font-size: 16px;
  font-weight: 600;
  letter-spacing: 0.3px;
  pointer-events: none;
}
.iw-on {
  fill: url(#iwGrad);
}
.iw-loc {
  position: absolute;
  z-index: 3;
  width: 24px;
  height: 24px;
  transform: translate(-50%, -50%);
}
.iw-loc:hover, .iw-loc.iw-open, .iw-loc:focus-within {
  z-index: 30;
}
.iw-dot {
  width: 24px;
  height: 24px;
  display: flex;
  justify-content: center;
  align-items: center;
  border: 3px solid #fff;
  border-radius: 50%;
  background: #fff;
  box-shadow: 0 0 0 2px #fff, 0 4px 12px rgba(28, 59, 45, .25);
  cursor: pointer;
  padding: 0;
  transition: transform .25s ease, box-shadow .25s ease;
}
.iw-dot span {
  width: 8px;
  height: 8px;
  display: block;
  background: #d94336;
  border-radius: 50%;
}
.iw-dot:focus-visible {
  outline: 2px solid #d94336;
  outline-offset: 3px;
}
.iw-delhi .iw-dot {
  box-shadow: 0 0 0 2px #fff, 0 0 0 6px rgba(46, 113, 79, .32), 0 4px 12px rgba(28, 59, 45, .3);
}
.iw-loc:hover .iw-dot, .iw-loc.iw-open .iw-dot, .iw-loc:focus-within .iw-dot {
  transform: scale(1.22);
}
.iw-tip {
  position: absolute;
  left: 34px;
  top: -28px;
  width: 235px;
  padding: 18px;
  border-radius: 12px;
  background: #fff;
  border: 1px solid var(--border-light, #e2ded5);
  box-shadow: 0 15px 35px rgba(28, 59, 45, .12);
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
  transform: translateY(8px);
  transition: opacity .25s ease, transform .25s ease, visibility .25s ease;
  text-align: left;
}
.iw-left .iw-tip { left: auto; right: 34px; }
.iw-up .iw-tip { top: auto; bottom: -20px; }
.iw-loc:hover .iw-tip, .iw-loc.iw-open .iw-tip, .iw-loc:focus-within .iw-tip {
  opacity: 1;
  visibility: visible;
  pointer-events: auto;
  transform: translateY(0);
}
.iw-lab {
  display: block;
  color: var(--sage-accent, #5e846f);
  font-size: 9.5px;
  font-weight: 700;
  letter-spacing: 1.8px;
  margin-bottom: 6px;
  text-transform: uppercase;
}
.iw-tip h4 {
  margin: 0 0 6px;
  color: var(--iw-primary);
  font-family: var(--font-heading, 'Manrope', sans-serif);
  font-size: 19px;
  font-weight: 750;
  line-height: 1.2;
}
.iw-tip p {
  margin: 0;
  color: var(--text-secondary, #4a544e);
  font-size: 12.5px;
  line-height: 1.6;
}
.iw-foot {
  display: flex;
  align-items: center;
  gap: 8px;
  border-top: 1px solid var(--border-subtle, #edf0f5);
  padding-top: 10px;
  margin-top: 12px;
  color: var(--iw-muted);
  font-size: 11.5px;
  line-height: 1.5;
}
.iw-foot i {
  width: 6px;
  height: 6px;
  flex-shrink: 0;
  background: var(--iw-primary);
  border-radius: 50%;
}
.iw-legend {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 10px;
  margin-top: 14px;
  color: var(--iw-muted);
  font-size: 11.5px;
}
.iw-legend i {
  width: 14px;
  height: 14px;
  border-radius: 3px;
  background: linear-gradient(135deg, #3b8460, #1c3b2d);
}
@media (max-width: 991px) {
  .iw-section { padding: 65px 0; }
  .iw-wrap { grid-template-columns: 1fr; gap: 40px; }
  .iw-content { max-width: 650px; margin: 0 auto; width: 100%; text-align: center; }
  .iw-desc { max-width: 100%; margin: 0 auto; }
  .iw-stats { justify-content: center; }
  .iw-hint { justify-content: center; }
  .iw-map { max-width: 520px; }
  .iw-mhead { text-align: center; }
}
@media (max-width: 576px) {
  .iw-section { padding: 50px 0; }
  .iw-section h2 { font-size: 30px; letter-spacing: -0.5px; }
  .iw-desc { font-size: 14px; }
  .iw-stats { gap: 32px; margin-top: 24px; }
  .iw-stat h3 { font-size: 28px; }
  .iw-mhead h3 { font-size: 16px; }
  .iw-loc, .iw-dot { width: 18px; height: 18px; }
  .iw-dot { border-width: 2px; }
  .iw-dot span { width: 6px; height: 6px; }
  .iw-tip { width: 190px; padding: 14px; left: 24px; top: -16px; }
  .iw-left .iw-tip { left: auto; right: 24px; }
  .iw-tip h4 { font-size: 16px; }
  .iw-tip p { font-size: 11px; }
  .iw-legend { font-size: 10.5px; }
}
@media (prefers-reduced-motion: reduce) {
  .iw-section * { transition: none !important; }
}
.iw-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
  margin-top: 48px;
}
@media (max-width: 991px) {
  .iw-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 575px) {
  .iw-grid { grid-template-columns: 1fr; }
}
.iw-card {
  background: #ffffff;
  border: 1px solid var(--iw-border, #e2ded5);
  border-radius: 10px;
  padding: 20px 22px;
  transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
  display: flex;
  flex-direction: column;
}
.iw-card:hover, .iw-card.iw-card-active {
  transform: translateY(-3px);
  border-color: var(--iw-accent, #2e714f);
  box-shadow: 0 10px 24px -6px rgba(28, 59, 45, 0.12);
}
.iw-card-head {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 10px;
  margin-bottom: 6px;
}
.iw-card-state {
  font-family: var(--font-heading, 'Manrope', sans-serif);
  font-size: 16.5px;
  font-weight: 750;
  color: var(--iw-primary, #1c3b2d);
  margin: 0;
}
.iw-card-locs {
  font-size: 12px;
  font-weight: 600;
  color: var(--iw-accent, #2e714f);
  margin-bottom: 10px;
}
.iw-card-list {
  list-style: none;
  padding: 0;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 5px;
}
.iw-card-list li {
  font-size: 13px;
  color: var(--text-secondary, #4a544e);
  line-height: 1.5;
  padding-left: 14px;
  position: relative;
}
.iw-card-list li::before {
  content: '';
  position: absolute;
  left: 0;
  top: 7px;
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--iw-accent, #2e714f);
}
.iw-card-pending {
  background: #f5f3ec;
  border-style: dashed;
}
.iw-pending-badge {
  font-size: 10px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.8px;
  color: #6c7871;
  background: #e6e3d8;
  padding: 3px 8px;
  border-radius: 4px;
}

/* ========================================================
   Featured Initiatives Responsive Card Slider
   ======================================================== */
.ed-work-slider-wrap {
  position: relative;
}
.ed-work-viewport {
  overflow: hidden;
  padding: 6px 2px 14px;
}
.ed-work-track {
  display: flex;
  gap: 24px;
  transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1);
  will-change: transform;
}
.ed-work-slide {
  flex: 0 0 calc((100% - 48px) / 3);
  min-width: 0;
}
@media (max-width: 991.98px) {
  .ed-work-slide {
    flex: 0 0 calc((100% - 24px) / 2);
  }
}
@media (max-width: 767.98px) {
  .ed-work-slide {
    flex: 0 0 100%;
  }
}
.ed-work-nav-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: 1px solid var(--border-light, #e2ded5);
  background: #ffffff;
  color: var(--primary-forest, #1c3b2d);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 2px 8px rgba(20, 23, 22, 0.06);
}
.ed-work-nav-btn:hover {
  background: var(--primary-forest, #1c3b2d);
  border-color: var(--primary-forest, #1c3b2d);
  color: #ffffff;
}
.ed-work-dots {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-top: 20px;
}
.ed-work-dot {
  width: 24px;
  height: 4px;
  border-radius: 2px;
  border: none;
  padding: 0;
  background: #d5dcd7;
  cursor: pointer;
  transition: all 0.25s ease;
}
.ed-work-dot.active {
  width: 40px;
  background: var(--primary-forest, #1c3b2d);
}
@media (prefers-reduced-motion: reduce) {
  .ed-work-track { transition: none !important; }
}
</style>
@endpush

@section('content')
<!-- ========================================================
       SECTION 1: HERO SLIDER
       Reference: Patagonia Activism (patagonia.com/activism)
       Full-width editorial image slider with standout CTA and improved headline typography
       ======================================================== -->
  <section class="ed-hero-section" id="hero" aria-label="Conserve India Mission & Work">
    <div id="heroCarousel" class="carousel slide carousel-fade ed-hero-slider" data-bs-ride="carousel" data-bs-interval="6500" data-bs-pause="hover">
      
      <!-- Slide Indicators -->
      <div class="carousel-indicators ed-hero-indicators">
        @foreach($sliders as $idx => $slide)
          <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $idx }}" class="{{ $idx === 0 ? 'active' : '' }}" aria-current="{{ $idx === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $idx + 1 }}"></button>
        @endforeach
      </div>

      <div class="carousel-inner">
        @foreach($sliders as $idx => $slide)
          <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
            <img src="{{ asset('website/' . $slide->image) }}" alt="{{ $slide->title }}" class="ed-hero-bg">
            <div class="ed-hero-scrim"></div>
            <div class="container px-lg-4 ed-hero-content-wrap">
              <div class="row w-100">
                <div class="col-12 col-xl-11">
                  @if($slide->tag)
                    <span class="ed-hero-tag">{{ $slide->tag }}</span>
                  @endif
                  <h1 class="ed-hero-headline">{{ $slide->title }}</h1>
                  @if($slide->subtitle)
                    <p class="ed-hero-lead">{{ $slide->subtitle }}</p>
                  @endif
                  <div class="d-flex flex-wrap gap-3">
                    @if($slide->button_text)
                      <a href="{{ Str::startsWith($slide->button_link, ['http', '#']) ? $slide->button_link : url($slide->button_link) }}" class="ed-hero-cta">
                        {{ $slide->button_text }}
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor" aria-hidden="true">
                          <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                        </svg>
                      </a>
                    @endif
                    @if($slide->secondary_button_text)
                      <a href="{{ Str::startsWith($slide->secondary_button_link, ['http', '#']) ? $slide->secondary_button_link : url($slide->secondary_button_link) }}" class="ed-hero-cta" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.4);">
                        {{ $slide->secondary_button_text }}
                      </a>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <!-- Arrow Controls -->
      <div class="ed-hero-controls">
        <button class="ed-hero-arrow" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous Slide">
          <i class="bi bi-arrow-left"></i>
        </button>
        <button class="ed-hero-arrow" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next Slide">
          <i class="bi bi-arrow-right"></i>
        </button>
      </div>
    </div>
  </section>

  <!-- ========================================================
       SECTION 2: FEATURED INITIATIVES
       5 featured project cards in a responsive horizontal slider
       ======================================================== -->
  <section class="ed-work-section" id="our-work">
    <div class="container px-lg-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
        <div>
          <span class="ed-section-tag">FEATURED INITIATIVES</span>
          <h2 class="ed-section-title">Work that connects ideas with action</h2>
          <p class="ed-section-desc">
            From community training and artisan production to material research and relief work, our initiatives respond to different challenges with a common goal: creating practical environmental and social value.
          </p>
        </div>
        <div class="d-flex align-items-center gap-3 flex-shrink-0">
          <div class="d-flex align-items-center gap-2">
            <button type="button" class="ed-work-nav-btn" id="workPrevBtn" aria-label="Previous Initiative">
              <i class="bi bi-arrow-left"></i>
            </button>
            <button type="button" class="ed-work-nav-btn" id="workNextBtn" aria-label="Next Initiative">
              <i class="bi bi-arrow-right"></i>
            </button>
          </div>
          <a href="{{ route('our-work') }}" class="ed-link-arrow text-nowrap">
            View All Projects &rarr;
          </a>
        </div>
      </div>

      <div class="ed-work-slider-wrap" id="workSliderWrap">
        <div class="ed-work-viewport">
          <div class="ed-work-track" id="workSliderTrack">
            @if(isset($featuredWorkCategories) && $featuredWorkCategories->isNotEmpty())
              @foreach($featuredWorkCategories as $wCat)
                @php
                  $wImgUrl = $wCat->cover_image_url ?? asset('website/assets/images/upcycling-innovation.jpg');
                  $wLink = route('our-work.category', $wCat->slug);
                @endphp
                <div class="ed-work-slide">
                  <div class="ed-work-card h-100 d-flex flex-column">
                    <div class="ed-work-img-box">
                      <img src="{{ $wImgUrl }}" alt="{{ $wCat->name }}" class="ed-work-img" loading="lazy">
                    </div>
                    <div class="ed-work-body d-flex flex-column flex-grow-1">
                      <div>
                        <h3 class="ed-work-title">{{ $wCat->name }}</h3>
                        <p class="ed-work-desc">
                          {{ Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<\/(p|div|li|h[1-6])>|<br\s*\/?>/i', ' ', html_entity_decode($wCat->description ?? ''))))), 125) }}
                        </p>
                      </div>
                      <a href="{{ $wLink }}" class="ed-work-card-link mt-auto">
                        Explore Category &rarr;
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            @else
              @foreach($initiatives as $item)
                <div class="ed-work-slide">
                  <div class="ed-work-card h-100 d-flex flex-column">
                    <div class="ed-work-img-box">
                      <img src="{{ asset('website/' . $item->image) }}" alt="{{ $item->title }}" class="ed-work-img" loading="lazy">
                    </div>
                    <div class="ed-work-body d-flex flex-column flex-grow-1">
                      <div>
                        @if($item->meta)
                          <span class="ed-work-meta">{{ $item->meta }}</span>
                        @endif
                        <h3 class="ed-work-title">{{ $item->title }}</h3>
                        <p class="ed-work-desc">
                          {{ $item->short_description }}
                        </p>
                      </div>
                      <a href="{{ Str::startsWith($item->link, ['http', '#']) ? $item->link : url($item->link) }}"
                         @if(Str::startsWith($item->link, 'http')) target="_blank" rel="noopener noreferrer" @endif
                         class="ed-work-card-link mt-auto">
                        Explore Project &rarr;
                      </a>
                    </div>
                  </div>
                </div>
              @endforeach
            @endif
          </div>
        </div>
        <div class="ed-work-dots" id="workSliderDots" aria-label="Initiatives slider pagination"></div>
      </div>
    </div>
  </section>

  <!-- ========================================================
       SECTION 3: VERIFIED IMPACT
       Impact Calculator metrics verified from conserveindia.org
       ======================================================== -->
  <section class="ed-impact-section" id="impact">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">VERIFIED IMPACT</span>
        <h2 class="ed-section-title">Measuring Circular &amp; Social Value</h2>
        <p class="ed-section-desc mx-auto">
          Environmental recovery and dignified livelihoods tracked through Conserve India&rsquo;s Impact Calculator.
        </p>
      </div>

      @php
        $fallbackMetrics = [
          ['value' => 360, 'suffix' => '', 'unit' => 'Tonnes', 'label' => 'Tonnes of plastic upcycled to date', 'period' => 'Cumulative Impact'],
          ['value' => 2800, 'suffix' => '', 'unit' => 'People', 'label' => 'Number of people trained in upcycling processes', 'period' => 'Capacity Building'],
          ['value' => 150, 'suffix' => '%', 'unit' => 'Income Growth', 'label' => 'Percentage increase in income of waste pickers', 'period' => 'Livelihood Upliftment'],
          ['value' => 24000, 'suffix' => '', 'unit' => 'kg / year', 'label' => 'Kilograms of plastic recycled per year', 'period' => 'Annual Recovery'],
          ['value' => 3600, 'suffix' => '', 'unit' => 'Bags / year', 'label' => 'Plastic bags upcycled per year', 'period' => 'Annual Upcycling'],
          ['value' => 53000, 'suffix' => '', 'unit' => 'kg CO₂', 'label' => 'Kilograms of CO₂ avoided', 'period' => 'Climate Impact'],
        ];
        $displayMetrics = (isset($impactMetrics) && $impactMetrics->isNotEmpty())
          ? $impactMetrics->map(fn($m) => [
              'value' => $m->value,
              'suffix' => $m->suffix ?? '',
              'unit' => $m->unit ?? '',
              'label' => $m->label,
              'period' => $m->period ?? '',
            ])->all()
          : $fallbackMetrics;
      @endphp

      <div class="ed-impact-grid">
        @foreach($displayMetrics as $metric)
          <div class="ed-impact-item">
            <div class="ed-impact-stat">
              <span class="js-impact-counter" data-target="{{ $metric['value'] }}" data-suffix="{{ $metric['suffix'] }}">{{ number_format($metric['value']) }}{{ $metric['suffix'] }}</span>
              @if($metric['unit'] && $metric['suffix'] === '')
                <span style="font-size: 0.45em; font-weight: 600; color: var(--primary-forest);">{{ $metric['unit'] }}</span>
              @endif
            </div>
            <div class="ed-impact-label">{{ $metric['label'] }}</div>
            @if(!empty($metric['period']))
              <span class="ed-impact-period">{{ $metric['period'] }}</span>
            @endif
          </div>
        @endforeach
      </div>

    </div>
  </section>

  <!-- ========================================================
       SECTION 4: GLOBAL PARTNERS
       Verified official partner & institution logos
       ======================================================== -->
  <section class="ed-partners-section" id="partners">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">GLOBAL PARTNERS</span>
        <h2 class="ed-section-title">Global Partners</h2>
        <p class="ed-section-desc mx-auto">
          Collaborating with international agencies, research institutions, fair trade networks, and circular innovation partners.
        </p>
      </div>

      @php
        $fallbackPartners = [
          ['name' => 'UNHCR', 'logo' => 'assets/images/partners/verified/unhcr.png', 'url' => 'https://www.unhcr.org/'],
          ['name' => 'MADE51', 'logo' => 'assets/images/partners/verified/made51.png', 'url' => 'https://www.made51.org/'],
          ['name' => 'World Fair Trade Organisation (WFTO)', 'logo' => 'assets/images/partners/verified/wfto.png', 'url' => 'https://wfto.com/'],
          ['name' => 'WFTO Asia', 'logo' => 'assets/images/partners/verified/wfto-asia.jpeg', 'url' => 'https://wfto-asia.com/'],
          ['name' => 'International Trade Centre (ITC)', 'logo' => 'assets/images/partners/verified/itc.svg', 'url' => null],
          ['name' => 'Utrecht University', 'logo' => 'assets/images/partners/verified/utrecht-university.svg', 'url' => 'https://www.uu.nl/en'],
          ['name' => 'European Commission', 'logo' => 'assets/images/partners/verified/european-commission.svg', 'url' => null],
          ['name' => 'Fair Trade Advocacy Office', 'logo' => 'assets/images/partners/verified/fair-trade-advocacy-office.svg', 'url' => null],
          ['name' => 'Ashoka', 'logo' => 'assets/images/partners/verified/ashoka.png', 'url' => 'https://www.ashoka.org/'],
          ['name' => 'British Council', 'logo' => 'assets/images/partners/verified/british-council.svg', 'url' => null],
          ['name' => 'University of the Arts London (UAL)', 'logo' => 'assets/images/partners/verified/ual.svg', 'url' => 'https://www.arts.ac.uk/'],
          ['name' => 'Khadi London', 'logo' => 'assets/images/partners/verified/khadi-london.png', 'url' => 'https://khadi.london/'],
          ['name' => 'Perrier', 'logo' => 'assets/images/partners/verified/perrier.svg', 'url' => null],
          ['name' => 'Precious Plastic', 'logo' => 'assets/images/partners/verified/precious-plastic.png', 'url' => null],
          ['name' => 'WASP', 'logo' => 'assets/images/partners/verified/wasp.svg', 'url' => null],
        ];
        $globalPartners = (isset($partners) && $partners->isNotEmpty())
          ? $partners->map(fn($p) => [
              'name' => $p->name,
              'logo' => $p->logo,
              'url' => $p->url,
            ])->all()
          : $fallbackPartners;
      @endphp

      <div class="row g-3 g-md-4 justify-content-center">
        @foreach($globalPartners as $partner)
          <div class="col-6 col-sm-4 col-md-3 col-lg-2">
            @if($partner['url'])
              <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="ed-partner-card text-decoration-none" title="{{ $partner['name'] }}">
                <div class="ed-partner-logo-box">
                  <img src="{{ asset('website/' . $partner['logo']) }}" alt="{{ $partner['name'] }}" class="ed-partner-logo" loading="lazy">
                </div>
              </a>
            @else
              <div class="ed-partner-card" title="{{ $partner['name'] }}">
                <div class="ed-partner-logo-box">
                  <img src="{{ asset('website/' . $partner['logo']) }}" alt="{{ $partner['name'] }}" class="ed-partner-logo" loading="lazy">
                </div>
              </div>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ========================================================
       SECTION 5: SERVICES & CAPABILITIES
       Consulting, Outreach, Education, Immersion
       ======================================================== -->
  <section class="ed-services-section" id="services">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">SERVICES &amp; CAPABILITIES</span>
        <h2 class="ed-section-title">Explore ways to work with us</h2>
        <p class="ed-section-desc mx-auto">
          Whether you are a business looking for circularity support, an institution planning a learning programme, or a group interested in community engagement, we can explore an approach that fits your objectives.
        </p>
      </div>

      <div class="row g-4 justify-content-center">
        @foreach($services as $item)
          <div class="col-12 col-sm-6 col-lg-3">
            <a href="{{ Str::startsWith($item->link, ['http', '#']) ? $item->link : url($item->link) }}" class="ed-action-card" aria-label="Explore {{ $item->title }}">
              <div class="ed-action-img-box">
                <img src="{{ asset('website/' . $item->image) }}" alt="{{ $item->title }}" class="ed-action-img" loading="lazy">
                <div class="ed-action-scrim"></div>
                <div class="ed-action-bar">
                  <div class="ed-action-icon-circle">
                    <i class="bi bi-arrow-up-right-circle-fill"></i>
                  </div>
                  <span class="ed-action-label">{{ $item->title }}</span>
                  <i class="bi bi-arrow-right ed-action-chevron"></i>
                </div>
              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ========================================================
       SECTION 6: OUR PRESENCE
       Interactive SVG Map + Responsive State & Location Cards
       ======================================================== -->
  <section class="iw-section" id="where-we-work">
    <div class="container px-lg-4">
      <div class="iw-wrap">
        <div class="iw-content">
          <span class="iw-tag">OUR PRESENCE</span>
          <h2>Our <span>Work</span> Across India</h2>
          <p class="iw-desc">From circular textile value chains and cluster assessments to plastic waste upcycling, environmental education, and waste worker skilling, our programmes span key regions across India.</p>
          <div class="iw-stats">
            <div class="iw-stat"><h3>11</h3><p>States &amp; UTs Covered</p></div>
            <div class="iw-stat"><h3>15+</h3><p>Cities &amp; Clusters</p></div>
          </div>
          <div class="iw-hint"><span class="iw-pulse"></span>Click or hover over any map marker—or explore the state cards below—to view locations and areas of work.</div>
        </div>
        <div class="iw-mapbox">
          <div class="iw-mhead"><span>REGIONAL FOOTPRINT</span></div>
          <div class="iw-map">
            <svg class="iw-svg" viewBox="0 0 1000 1116" preserveAspectRatio="xMidYMid meet" role="img" aria-label="Map of India highlighting the states where we have worked"><defs><linearGradient id="iwGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3b8460"/><stop offset="1" stop-color="#1c3b2d"/></linearGradient></defs><path class="iw-st" d="M812,490L814,487L814,477L813,475L817,475L818,478L821,478L822,475L824,475L824,472L826,471L829,466L830,469L833,470L837,469L837,476L836,480L843,482L849,486L850,501L849,502L850,505L848,508L849,511L848,517L846,519L843,517L840,519L841,522L840,527L839,530L841,534L841,538L843,540L843,545L842,548L838,548L836,553L834,554L827,549L826,553L823,554L820,528L818,524L816,521L816,517L815,511L817,510L813,496L812,490Z"/><path class="iw-st" d="M169,631L169,628L172,626L171,623L176,617L179,618L179,621L185,622L189,621L190,618L194,618L194,612L196,608L196,605L194,603L196,600L201,603L202,605L205,605L208,603L209,600L211,600L211,596L208,590L202,585L207,584L207,580L211,579L212,576L215,574L224,572L222,570L219,570L208,572L207,567L209,565L207,563L207,560L218,556L222,557L227,554L228,556L230,558L230,564L232,566L239,568L241,568L248,570L250,574L253,575L259,577L282,577L284,581L284,587L291,587L294,585L295,583L299,583L300,580L299,578L304,574L304,570L307,568L308,569L312,565L314,565L318,566L321,563L327,563L329,565L330,571L327,571L328,577L338,576L341,576L345,575L352,570L356,569L358,570L359,572L361,571L364,573L374,572L374,569L384,567L385,565L393,566L395,571L401,569L407,571L412,570L414,568L419,568L424,574L430,579L432,578L430,582L425,584L424,587L425,592L428,592L429,602L427,605L430,605L429,611L431,614L423,617L424,620L427,620L428,622L427,628L425,631L428,632L428,634L432,636L433,639L439,642L438,648L435,651L430,650L429,647L426,649L423,654L421,656L419,663L421,666L419,669L419,671L414,672L407,667L409,665L408,660L405,657L408,655L409,647L408,644L404,640L402,639L393,643L389,640L386,640L383,644L380,642L375,641L376,638L373,636L372,634L363,632L359,632L357,630L355,629L356,633L356,635L353,636L355,644L351,646L350,652L346,651L343,649L340,650L340,654L338,658L339,664L343,666L339,668L337,672L336,673L336,676L331,677L331,680L329,683L330,686L327,687L325,685L325,682L322,680L320,681L314,691L310,690L309,692L310,695L309,696L309,699L303,700L305,702L302,704L301,707L296,705L295,708L290,710L290,715L291,716L291,720L286,719L277,720L275,717L273,718L267,715L265,718L266,721L267,722L267,725L268,727L268,732L261,732L255,733L255,736L252,737L249,733L243,736L243,740L236,742L234,746L232,747L231,744L224,747L224,755L225,758L229,758L229,762L226,764L228,765L225,775L221,776L220,775L217,777L217,779L213,781L211,776L203,776L200,770L197,769L192,754L192,745L189,735L190,727L188,722L188,720L186,718L186,711L179,692L179,688L181,687L178,684L177,680L178,677L176,671L176,668L174,664L175,659L173,656L174,650L169,631Z"/><path class="iw-st" d="M456,703L456,700L459,697L460,688L464,684L467,684L468,681L473,676L472,673L479,670L481,668L481,664L484,664L481,654L482,646L480,646L479,642L477,643L478,633L475,632L475,630L471,629L471,627L472,624L474,622L476,624L478,623L482,626L484,626L487,631L490,629L493,630L495,633L498,631L499,626L489,623L488,620L489,618L489,613L490,610L487,605L488,603L487,594L491,596L492,593L494,592L497,587L497,585L507,584L511,586L515,585L517,577L521,578L521,576L519,572L521,568L524,567L524,565L528,561L526,553L529,547L537,542L542,541L543,538L542,536L545,538L548,541L551,542L555,542L559,539L566,540L568,539L573,539L576,537L577,546L575,550L580,552L582,554L583,552L587,549L596,553L599,552L600,555L603,555L607,551L608,548L606,546L608,543L607,540L606,537L609,535L611,537L616,539L619,542L621,543L623,542L631,547L634,551L638,552L641,553L640,558L643,559L643,557L648,556L648,560L649,562L654,563L655,568L653,571L644,572L638,577L635,582L635,587L639,595L639,597L635,598L640,598L641,600L633,606L631,609L632,613L624,619L619,626L614,629L596,634L586,640L573,650L566,658L564,657L562,658L561,660L558,659L552,668L549,668L544,669L542,667L538,667L534,660L533,661L533,664L530,657L524,659L523,662L520,660L519,662L522,665L515,669L513,668L508,675L510,677L509,680L511,682L507,683L502,680L501,684L495,686L495,683L491,677L487,681L488,683L486,689L487,690L486,695L484,696L481,694L477,694L475,696L469,698L463,702L456,703Z"/><path class="iw-st" d="M304,803L305,799L311,802L315,801L317,797L316,794L317,792L314,791L313,787L313,780L314,779L312,773L314,770L320,768L333,771L338,771L341,770L347,772L350,772L353,767L358,764L362,765L364,764L369,767L375,763L374,760L378,758L382,759L384,759L384,749L386,747L391,746L392,745L403,741L408,744L412,741L412,733L416,731L420,732L421,736L429,740L430,734L428,733L422,732L429,726L438,730L439,729L439,726L441,724L443,725L448,723L449,720L452,720L453,717L443,713L440,709L439,705L442,704L445,705L446,703L448,701L452,703L463,702L469,698L475,696L477,694L481,694L484,696L486,694L487,690L486,690L488,683L487,681L492,677L495,683L495,686L501,684L502,680L507,683L511,682L509,680L510,677L508,675L513,668L515,669L522,665L519,662L520,660L523,662L524,660L530,657L533,663L533,661L534,660L538,667L542,667L544,669L549,668L552,668L558,659L561,660L562,658L564,657L566,658L553,676L546,683L545,685L530,693L522,701L520,706L514,712L493,723L486,729L484,734L484,736L487,737L486,747L466,756L456,755L452,757L450,760L448,768L443,772L443,776L441,777L437,777L435,772L432,771L428,772L420,777L418,780L417,785L414,789L411,802L414,811L416,817L414,830L415,836L418,845L418,850L419,853L417,856L413,856L411,854L408,860L404,862L403,864L400,865L400,863L395,863L395,861L391,861L392,866L386,869L385,868L385,869L383,872L374,870L369,871L365,873L364,881L358,886L354,885L352,881L353,878L355,878L356,875L360,874L364,863L356,860L357,852L351,853L351,851L348,848L348,843L344,842L343,839L338,841L337,844L327,849L327,846L326,843L322,843L318,842L317,844L314,847L311,844L313,840L309,837L310,834L308,832L312,831L313,835L317,837L322,837L325,841L326,839L324,837L324,831L328,832L327,827L325,826L324,828L316,826L315,830L312,829L308,825L308,820L305,819L304,816L307,803L304,803ZM482,741L484,742L484,741L482,741Z"/><path class="iw-st" d="M216,806L220,805L223,801L222,799L224,796L222,794L224,792L224,789L222,788L221,785L222,784L221,779L217,779L217,777L220,775L221,776L225,775L228,766L225,764L229,762L229,758L225,758L224,755L224,747L231,744L232,747L234,746L236,742L243,739L243,736L249,733L252,737L255,736L255,733L261,732L268,732L268,727L267,725L267,722L266,721L265,718L267,715L273,718L275,717L277,720L286,719L291,720L291,716L290,715L290,710L295,708L296,705L301,707L302,704L305,702L303,700L304,700L309,699L308,696L310,695L309,692L310,689L314,691L320,681L322,680L325,682L325,685L327,687L330,686L331,686L330,689L331,693L330,694L333,697L326,707L326,711L334,713L328,716L324,724L324,726L327,728L328,730L327,736L327,739L326,741L326,745L325,749L320,750L321,752L331,755L328,759L328,769L320,768L314,770L312,773L314,779L313,780L313,787L314,791L317,792L316,794L317,797L315,801L311,802L305,799L304,803L307,803L304,816L305,819L308,820L308,825L312,829L315,830L316,826L323,828L325,826L327,827L328,832L324,832L324,837L326,839L325,841L322,837L317,837L313,835L312,831L308,832L310,834L309,837L313,840L311,844L314,847L317,844L318,842L322,843L326,843L327,846L327,849L337,844L338,841L343,839L344,842L348,842L348,848L351,851L351,853L358,852L356,860L359,862L364,863L360,874L356,875L355,878L353,878L352,881L349,881L346,878L344,879L342,877L339,878L336,885L331,885L331,890L332,891L332,895L327,900L328,901L332,901L336,903L337,904L334,910L328,910L326,917L321,915L315,916L312,915L309,916L306,921L307,923L297,922L296,919L292,920L292,917L289,917L286,913L283,913L282,909L279,911L275,910L272,906L265,903L262,898L260,898L260,895L258,894L260,891L255,890L250,884L242,882L240,878L235,851L232,840L230,838L226,823L222,815L222,812L217,810L216,806Z"/><path class="iw-st" d="M242,882L250,884L255,890L260,891L258,894L260,895L260,898L262,898L265,903L272,906L275,910L279,911L283,909L283,913L286,913L289,917L292,917L292,920L291,922L287,925L297,931L296,934L294,937L299,937L302,935L302,938L304,941L300,946L306,948L309,951L306,958L306,967L308,970L311,971L318,966L321,971L319,983L320,986L317,993L320,994L322,993L325,996L321,1004L320,1009L317,1014L320,1019L317,1024L320,1029L320,1032L315,1040L297,1018L289,997L288,987L282,966L276,951L273,939L269,929L266,927L264,919L258,913L254,908L253,908L242,882ZM264,918L264,918L264,918L264,918Z"/><path class="iw-st" d="M320,750L325,749L326,745L326,741L327,739L327,736L328,730L327,728L324,726L324,724L328,716L334,713L326,711L326,707L333,697L330,694L331,693L330,689L331,686L330,686L329,683L331,680L331,677L336,676L336,673L337,672L339,668L343,666L339,664L338,658L340,654L340,650L343,649L346,651L350,652L351,646L355,644L353,636L356,635L356,633L354,628L357,630L359,632L363,632L372,634L373,636L376,638L375,641L380,642L383,644L385,640L389,640L393,643L402,639L408,644L409,647L408,655L405,657L408,660L409,665L407,667L414,672L419,671L422,674L425,674L431,678L433,681L435,690L438,689L438,691L442,690L442,694L443,703L446,703L445,706L442,704L439,705L440,709L443,713L453,717L452,720L449,720L448,723L443,725L441,724L439,726L439,729L438,730L429,726L422,732L428,733L430,734L429,740L421,736L420,732L416,731L412,732L412,741L408,744L403,741L392,745L391,746L386,747L384,749L384,759L382,759L378,758L374,760L375,763L369,767L364,764L362,765L358,764L353,767L350,772L347,772L341,770L338,771L333,771L328,769L328,759L331,755L321,752L320,750Z"/><path class="iw-st" d="M601,510L603,507L602,504L603,502L608,502L609,499L612,499L613,503L617,505L619,500L623,497L633,494L634,492L633,490L637,488L642,490L644,489L647,489L649,487L647,483L651,483L654,484L660,478L661,475L663,475L666,470L666,463L669,464L669,458L667,457L671,451L671,449L666,445L665,440L663,439L666,440L667,438L665,436L665,434L668,431L671,429L674,431L673,427L674,424L671,423L669,418L667,417L667,415L667,412L682,401L680,397L676,394L679,386L676,379L672,374L674,370L676,373L677,374L682,373L686,375L690,371L692,371L701,374L701,379L703,378L708,382L709,385L714,385L717,383L720,385L723,384L730,388L733,388L734,391L733,400L731,401L728,405L729,407L726,405L725,408L727,411L723,413L717,413L713,409L710,408L708,399L705,397L702,400L705,401L703,403L697,401L686,393L685,391L683,395L688,397L689,400L686,401L684,405L678,408L675,416L676,419L677,420L681,421L687,425L687,427L694,432L699,430L700,436L705,439L702,442L687,441L687,446L685,450L682,452L680,450L677,451L678,453L675,457L673,459L677,466L683,468L691,473L695,472L697,475L697,479L695,480L697,483L696,487L692,489L691,494L692,497L697,503L696,511L699,510L703,512L701,520L704,525L702,528L704,530L703,532L705,539L705,544L707,547L707,556L705,558L703,557L701,557L703,558L703,563L699,557L697,556L697,554L693,556L690,560L687,558L685,558L684,562L681,564L682,566L681,570L677,556L679,554L680,551L678,548L675,545L672,546L673,547L677,548L679,551L675,554L671,561L665,565L655,568L654,563L649,562L648,556L643,557L643,559L640,558L640,553L638,552L634,551L631,547L634,543L635,541L632,540L633,537L632,534L628,534L628,531L621,527L621,522L623,519L615,519L608,514L603,513L601,510ZM697,567L695,563L696,558L698,559L699,566L697,567ZM673,566L676,560L678,561L678,564L677,566L673,566Z"/><path class="iw-st" d="M789,355L791,353L791,349L798,349L800,352L803,350L805,351L809,348L812,347L814,350L822,349L828,343L825,340L826,338L830,335L833,335L837,332L844,330L842,327L846,325L848,320L853,318L857,319L868,317L869,313L874,309L875,306L879,302L881,302L883,299L888,299L888,297L891,295L898,300L910,303L911,305L917,306L920,299L931,293L933,293L938,291L943,299L948,298L946,301L942,302L940,305L943,309L946,306L949,306L952,308L952,311L955,314L954,317L950,318L951,320L946,324L947,325L945,329L957,326L960,329L964,329L967,331L971,330L973,332L980,335L978,337L978,340L980,342L980,346L976,346L969,351L964,356L963,356L965,360L964,362L973,373L970,374L967,372L963,371L964,369L961,365L955,365L951,367L945,367L936,371L933,376L928,377L926,381L924,381L922,384L918,384L916,388L912,390L910,389L909,383L910,380L908,377L911,377L917,373L918,369L920,368L923,370L930,368L935,365L933,362L931,362L931,358L928,356L927,352L934,344L922,344L919,347L914,348L912,347L906,349L897,352L884,358L877,355L876,356L878,359L869,366L863,372L864,375L858,379L852,380L849,379L837,381L833,378L826,377L822,379L807,382L807,377L805,375L804,372L806,368L804,360L802,361L792,361L789,357L789,355Z"/><path class="iw-st" d="M728,405L731,401L733,400L733,387L740,387L744,386L746,383L749,383L752,381L756,384L762,386L773,385L774,384L782,385L784,383L787,385L794,384L800,381L805,383L807,382L822,379L826,377L833,378L837,381L858,379L864,375L863,372L869,366L878,359L876,356L877,355L884,358L897,352L906,349L912,347L914,348L919,347L922,344L934,344L927,352L928,356L931,358L931,362L933,362L935,365L930,368L923,370L920,368L918,369L917,373L901,381L899,380L893,387L888,387L882,391L882,394L880,397L878,393L875,397L875,401L873,402L869,407L868,414L869,416L865,419L862,418L862,414L859,416L859,418L847,429L851,433L852,438L849,440L842,456L840,455L839,464L838,465L837,469L833,470L830,469L829,466L826,471L824,472L824,475L822,475L821,478L818,478L817,475L813,475L811,474L812,471L811,466L813,458L811,452L813,451L816,454L820,453L818,447L819,445L824,444L825,442L828,441L830,438L825,433L822,432L825,428L823,429L818,423L811,423L809,425L809,420L810,416L809,414L812,411L799,412L798,409L795,412L794,414L790,412L785,419L782,419L778,423L776,418L771,419L772,417L769,415L762,415L759,416L752,413L744,415L742,415L735,423L739,427L734,429L733,432L734,427L732,423L733,417L734,415L728,405Z"/><path class="iw-st" d="M847,429L859,418L859,416L862,414L862,418L865,419L868,416L868,414L869,407L873,402L875,401L875,397L879,393L880,397L882,394L882,391L888,387L893,387L900,380L901,381L908,377L910,380L909,383L910,389L904,397L906,401L906,409L908,410L902,417L903,422L900,425L896,431L891,433L887,431L887,428L885,427L883,430L880,431L876,431L875,429L873,430L869,428L862,429L863,432L856,441L853,440L851,433L847,429Z"/><path class="iw-st" d="M732,435L734,432L734,429L739,427L735,423L742,415L744,415L752,413L759,416L762,415L769,415L772,417L771,419L776,418L778,423L782,419L785,419L790,412L794,414L795,412L798,409L799,412L813,411L809,414L810,416L809,420L809,425L811,423L818,423L823,429L825,428L822,432L825,433L830,438L824,444L819,445L818,447L806,442L795,442L792,444L791,442L787,444L783,442L782,440L779,441L773,441L766,443L764,442L755,442L753,443L749,442L742,441L737,438L733,438L732,435Z"/><path class="iw-st" d="M836,480L837,476L837,469L838,465L839,464L840,455L842,456L849,440L852,438L853,440L856,441L863,432L861,429L869,428L873,430L875,429L876,431L880,431L883,430L885,427L887,428L887,431L891,433L888,441L891,444L893,444L894,447L892,452L890,454L890,457L887,459L887,461L882,466L883,468L879,476L874,489L870,486L866,485L863,486L861,484L857,483L853,486L849,481L845,483L836,480Z"/><path class="iw-st" d="M776,493L778,493L779,490L778,488L781,484L791,480L792,477L795,479L795,475L801,480L801,472L803,470L806,471L808,469L809,465L811,466L812,471L811,474L813,475L814,477L814,487L812,490L812,494L809,494L808,493L806,496L802,495L803,502L802,504L799,503L797,501L798,506L796,510L798,514L797,517L794,520L790,520L786,510L781,509L779,502L776,498L776,493Z"/><path class="iw-st" d="M65,385L66,377L68,371L83,358L86,349L94,342L99,341L101,342L104,345L104,348L107,352L112,353L122,348L127,347L137,347L143,344L144,345L145,338L154,328L157,319L161,315L179,306L190,287L193,273L207,269L212,265L212,267L210,270L210,273L230,274L232,276L229,278L229,280L233,280L232,287L234,288L232,291L233,294L239,294L241,293L244,294L245,297L248,297L249,299L257,297L259,298L259,305L260,305L263,308L262,310L264,321L266,321L268,324L275,329L281,335L279,338L278,345L277,345L278,348L285,349L286,348L284,346L284,342L287,340L289,342L291,338L289,336L297,341L297,343L301,342L301,339L305,337L307,335L311,337L309,343L310,348L308,352L311,354L313,349L321,349L323,355L323,359L333,369L333,372L330,374L333,379L325,384L326,387L329,384L335,382L337,380L344,382L348,381L349,380L353,381L352,384L348,385L347,389L344,389L341,390L339,394L336,394L329,399L326,399L320,404L308,410L305,415L302,417L300,416L297,419L295,425L296,430L301,436L304,437L307,437L310,438L314,437L319,437L319,435L322,433L324,434L325,441L324,444L322,446L320,444L317,445L314,447L312,446L308,447L307,450L310,453L305,455L307,458L310,457L313,459L314,464L311,468L307,464L306,465L306,471L309,476L308,479L305,480L301,477L300,474L298,476L289,475L283,477L283,481L280,482L277,487L272,489L269,493L265,491L264,489L261,487L263,483L269,485L273,482L271,479L273,475L270,470L272,468L276,468L276,465L272,457L266,460L264,459L261,460L252,457L257,450L257,448L252,447L250,450L250,453L247,454L245,453L243,451L240,452L241,456L245,457L246,459L242,461L240,458L239,460L239,463L236,467L240,467L241,469L239,472L238,475L242,475L243,476L242,478L245,482L243,488L244,492L243,496L241,500L239,500L232,504L231,508L237,511L230,516L226,515L224,517L221,513L217,513L218,510L213,507L212,506L210,507L208,504L201,503L202,497L199,496L198,498L192,490L193,487L194,486L194,482L191,482L188,484L187,481L183,477L185,471L183,470L183,466L180,467L179,471L171,471L170,467L165,466L164,469L159,464L159,461L153,462L149,459L136,461L135,460L131,460L124,462L118,460L113,451L111,443L104,434L104,425L102,423L95,425L91,423L85,415L85,410L88,404L88,394L84,392L75,392L66,387L65,385Z"/><path class="iw-st" d="M674,370L674,361L679,350L679,344L688,342L693,339L697,340L700,343L700,345L702,347L700,349L700,354L697,358L698,363L703,366L702,368L699,369L698,371L696,373L692,371L690,371L686,375L682,373L677,374L676,373L674,370Z"/><path class="iw-st" d="M519,480L522,474L521,473L522,466L537,465L539,464L541,461L544,465L550,465L552,467L552,470L557,474L560,470L568,465L570,467L571,471L575,469L577,471L583,465L585,466L586,464L592,465L596,463L596,460L598,455L605,458L609,456L611,459L611,462L617,464L616,467L622,471L623,466L627,462L628,464L632,462L637,464L638,462L641,462L643,454L645,453L644,448L645,446L649,445L650,441L655,442L658,437L662,437L663,439L665,440L666,445L671,449L671,451L667,457L669,458L669,464L666,463L666,470L663,475L661,475L660,478L654,484L651,483L647,483L649,487L647,489L644,489L642,491L637,488L633,490L634,492L633,494L623,497L619,500L617,505L613,503L612,499L610,499L608,502L603,502L602,504L603,507L601,510L603,513L608,514L615,519L623,519L621,522L621,527L628,531L628,534L632,534L633,537L632,540L635,540L634,543L631,547L623,542L621,543L619,542L616,539L611,537L609,535L606,537L607,540L608,543L606,546L608,548L607,551L603,555L600,555L599,552L596,553L587,549L583,552L582,554L580,552L575,550L577,545L576,537L573,539L568,539L566,540L559,539L555,542L551,542L548,541L545,538L542,536L542,534L544,532L546,532L549,530L554,522L553,520L547,520L543,515L542,513L544,507L540,506L542,501L542,497L539,499L534,498L532,490L527,489L523,481L519,480Z"/><path class="iw-st" d="M165,57L167,50L173,48L176,46L176,44L180,43L184,38L185,35L195,33L203,35L207,34L209,32L204,30L203,27L209,28L215,31L218,30L219,27L222,28L227,24L231,24L232,22L236,21L237,23L241,23L243,27L247,25L249,26L253,23L257,22L257,25L260,25L262,31L266,32L271,39L276,42L281,43L287,47L290,47L293,48L295,52L298,53L300,53L302,56L305,58L303,61L305,65L309,67L315,67L317,69L326,72L327,74L326,76L332,78L338,77L341,78L343,74L346,74L349,76L351,71L353,69L357,69L358,67L361,68L366,64L371,64L376,63L378,65L381,65L384,63L384,60L390,60L391,63L406,67L410,65L413,71L419,73L421,78L416,89L416,95L412,101L412,105L405,106L403,108L403,113L397,112L394,113L397,120L394,123L393,125L389,129L378,128L374,131L381,144L377,144L374,145L375,150L377,154L381,155L392,156L390,163L391,167L398,175L392,182L388,180L384,184L382,184L381,187L378,187L377,189L372,185L370,181L369,178L366,178L359,180L357,182L355,181L358,179L357,174L352,177L349,177L348,179L345,179L342,176L342,175L336,167L331,167L327,170L325,170L323,172L317,166L312,166L309,164L304,157L295,147L289,145L287,139L284,137L279,130L274,131L269,124L260,120L258,116L256,115L258,111L254,108L247,108L244,107L237,106L232,103L224,102L232,99L232,94L229,91L221,93L207,86L204,87L203,82L206,78L206,76L201,74L194,75L185,69L185,65L183,64L178,65L177,64L170,65L165,62L167,58L165,57Z"/><path class="iw-st" d="M266,198L268,196L267,192L271,191L275,187L276,187L273,183L276,178L276,174L272,170L274,168L277,170L282,167L282,165L286,165L292,159L297,158L300,160L303,159L304,157L309,164L312,166L317,166L323,172L325,170L327,170L331,167L336,167L342,175L342,176L345,179L348,179L349,177L352,177L357,174L358,179L355,181L362,186L360,189L360,191L364,193L364,195L370,201L368,209L369,212L372,215L369,217L371,221L369,223L370,225L373,226L377,232L373,233L371,229L366,229L364,228L360,229L357,226L348,230L343,230L340,232L338,241L335,245L338,252L338,254L331,257L331,258L329,256L325,256L318,254L316,252L317,250L317,247L312,245L309,240L307,241L299,236L300,229L298,227L295,227L292,222L288,225L285,225L283,219L279,214L276,203L266,198Z"/><path class="iw-st" d="M330,257L338,254L338,252L335,245L338,241L340,232L343,230L348,230L357,226L360,229L364,228L366,229L371,229L373,233L377,232L377,230L373,226L380,220L382,221L383,223L385,224L385,227L387,229L388,231L394,235L397,239L401,237L406,237L406,239L412,242L413,244L416,243L418,245L417,251L424,253L428,256L430,255L436,260L443,262L444,264L440,265L432,273L430,273L428,277L424,279L422,281L423,286L418,291L420,296L418,300L415,303L411,316L409,317L404,311L396,312L391,311L391,309L386,307L382,305L382,303L378,301L375,303L373,300L369,298L375,291L365,287L362,284L361,281L355,279L351,281L345,286L342,282L338,283L335,276L338,268L340,268L343,263L335,260L333,257L330,257Z"/><path class="iw-st" d="M176,615L176,615L176,615L176,615L176,615L176,615L177,614L177,614L177,614L177,614L177,614L177,614L177,613L177,613L177,613L177,613L178,613L178,613L181,612L182,612L182,612L182,612L182,612L182,612L182,612L186,613L187,613L187,613L187,614L187,614L187,614L187,614L187,614L187,614L187,614L187,614L188,615L188,615L188,615L188,615L188,615L188,615L188,616L188,616L187,618L189,620L189,620L189,620L189,620L189,620L189,620L189,621L189,621L189,621L189,621L189,621L189,621L189,622L189,622L189,622L189,622L189,622L189,622L189,622L188,623L188,623L188,623L186,624L185,624L185,624L185,624L185,624L185,624L185,624L185,624L179,623L179,623L178,623L178,622L178,622L178,622L178,622L178,622L178,622L178,622L178,622L178,621L178,621L178,621L177,618L176,616L176,615ZM177,607L177,607L177,607L177,607L177,607L178,607L178,607L178,608L178,608L178,608L178,608L178,608L178,608L178,609L178,609L178,609L178,609L178,609L178,609L178,610L178,610L178,610L178,610L176,613L176,613L176,614L176,614L176,614L176,614L176,614L175,614L175,614L175,614L175,614L175,614L175,614L174,614L174,614L174,614L174,614L174,614L174,614L174,614L173,614L173,614L173,613L173,613L173,613L173,613L173,613L173,613L173,612L173,612L173,612L173,609L173,609L173,609L173,609L173,608L174,608L174,608L174,608L174,608L174,608L174,608L174,608L174,608L175,608L176,607L177,607L177,607ZM111,600L111,600L111,600L111,600L111,600L110,600L110,600L110,599L110,599L110,599L110,599L110,599L111,598L111,598L111,598L111,598L111,598L111,598L111,598L111,598L111,597L111,597L112,597L112,597L112,597L112,597L115,597L115,597L115,597L115,597L115,597L116,597L116,597L116,598L116,598L116,598L116,598L116,598L116,598L116,598L116,599L117,599L117,599L117,599L117,599L117,599L117,600L116,600L116,600L116,600L115,602L115,602L115,602L115,602L115,602L115,602L115,602L115,602L114,602L114,602L114,602L114,602L114,602L114,602L114,602L113,602L113,602L113,602L111,601L111,601L111,600Z"/><path class="iw-st" d="M400,948L400,948L400,948L400,947L399,947L399,947L399,947L399,947L399,947L399,946L399,946L399,946L399,946L399,946L399,946L400,943L400,943L400,943L400,943L401,943L401,942L401,942L401,942L401,942L401,942L401,942L402,942L402,942L402,942L405,942L406,942L406,942L406,943L406,943L406,943L406,943L406,943L406,943L407,943L407,943L407,943L407,944L407,944L407,944L407,944L407,950L407,950L407,950L407,950L407,951L407,951L407,951L406,951L406,951L406,951L406,951L406,952L406,952L406,952L405,952L405,952L405,952L405,952L405,952L405,952L404,952L404,952L404,951L404,951L404,951L404,951L404,951L404,951L403,949L400,948L400,948L400,948ZM266,917L266,917L266,918L266,918L266,918L266,918L266,918L266,918L266,919L266,919L266,919L266,919L266,919L266,919L265,920L265,920L265,920L265,920L265,920L265,920L265,920L264,920L264,920L263,920L263,920L263,920L263,920L263,920L263,920L263,920L262,920L262,920L262,920L262,919L262,919L262,919L262,919L262,919L262,919L262,918L262,918L262,918L262,917L262,917L262,917L262,917L262,917L262,916L262,916L263,916L263,916L263,916L263,916L263,916L263,916L264,916L264,916L264,916L264,916L264,916L264,916L264,916L265,916L265,916L265,916L265,916L265,916L266,917L266,917L266,917ZM399,914L399,914L399,914L398,914L398,914L398,914L398,914L398,913L398,913L398,913L398,913L398,913L398,913L398,912L398,912L398,912L398,912L398,912L398,912L398,911L398,911L398,911L399,911L402,908L402,908L402,908L402,908L402,908L403,908L403,908L403,908L403,908L405,908L405,908L405,908L405,908L406,908L406,908L406,908L406,909L406,909L406,909L406,909L406,909L406,909L406,909L406,910L407,910L406,910L406,910L406,910L405,914L405,915L405,915L405,915L405,915L405,915L405,915L405,915L405,916L404,916L404,916L404,916L404,916L404,916L404,916L403,916L403,916L399,914L399,914L399,914ZM480,742L480,742L480,741L480,741L480,741L480,741L480,741L480,740L480,740L480,740L480,740L480,740L480,740L480,739L481,739L481,739L481,739L481,739L481,739L481,739L481,739L482,739L482,739L482,739L485,739L485,739L485,740L485,740L485,740L486,740L486,740L486,740L486,740L486,740L486,740L486,741L486,741L486,741L486,741L486,741L486,741L486,742L486,743L486,743L486,743L486,743L486,743L486,743L486,744L486,744L485,744L485,744L485,744L485,744L485,744L485,744L485,744L484,744L484,744L484,744L484,744L484,744L484,744L483,744L483,744L483,743L482,743L482,743L482,743L481,743L481,743L481,743L481,743L481,743L481,743L480,742L480,742L480,742Z"/><path class="iw-st" d="M864,1076L864,1076L864,1076L864,1076L864,1076L864,1076L864,1076L864,1076L864,1076L865,1076L866,1077L866,1077L866,1077L866,1077L866,1078L866,1078L866,1078L868,1087L868,1087L868,1087L868,1087L867,1087L866,1093L866,1093L866,1093L866,1093L866,1093L866,1093L866,1093L866,1093L866,1094L866,1094L866,1094L863,1095L863,1095L863,1095L863,1095L863,1095L862,1095L862,1095L862,1095L862,1095L862,1095L862,1095L862,1094L862,1094L862,1094L862,1094L862,1094L862,1094L862,1094L859,1086L858,1085L858,1085L857,1085L857,1085L857,1085L857,1085L857,1085L857,1085L857,1085L856,1081L856,1081L856,1081L856,1081L856,1081L857,1080L857,1080L858,1078L858,1078L858,1078L858,1078L858,1078L858,1078L858,1078L858,1078L857,1078L857,1078L857,1078L857,1078L857,1078L857,1078L857,1078L857,1078L857,1078L857,1078L857,1077L856,1077L856,1077L856,1077L856,1077L855,1075L855,1074L855,1074L855,1074L855,1074L855,1074L855,1074L855,1074L855,1074L855,1074L855,1074L859,1069L859,1069L859,1069L859,1069L859,1068L859,1068L859,1068L859,1068L859,1068L859,1068L859,1068L859,1068L860,1068L860,1068L860,1068L860,1068L860,1069L860,1069L860,1069L860,1069L860,1069L860,1069L862,1071L862,1072L862,1072L862,1072L862,1072L862,1072L862,1072L862,1072L862,1072L862,1072L862,1072L861,1075L861,1075L861,1075L861,1075L861,1075L858,1077L858,1077L858,1077L858,1077L864,1076L864,1076L864,1076ZM830,1005L830,1005L830,1005L830,1005L830,1005L830,1005L830,1005L830,1005L830,1005L830,1005L831,1005L831,1005L831,1006L831,1006L832,1009L832,1009L832,1009L832,1010L832,1010L832,1010L832,1010L832,1010L832,1010L832,1010L832,1010L832,1010L831,1010L831,1010L831,1011L831,1011L831,1011L831,1011L831,1011L828,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L827,1011L826,1010L826,1010L826,1010L826,1007L826,1007L826,1007L826,1006L826,1006L826,1006L826,1006L826,1006L826,1006L826,1006L827,1006L827,1006L827,1006L827,1006L827,1006L829,1005L829,1005L830,1005L830,1005ZM820,946L820,946L820,946L821,946L821,946L821,946L821,946L821,946L821,946L821,946L821,946L821,946L821,946L821,947L822,947L822,947L822,947L824,951L824,951L824,951L824,951L824,951L824,955L824,955L824,955L824,955L824,955L824,955L822,961L822,961L822,961L822,961L822,962L822,962L822,962L822,962L821,962L821,962L821,962L821,962L821,962L821,962L821,962L821,962L821,962L817,961L817,961L817,961L817,961L817,961L817,960L817,960L817,960L817,960L817,960L815,956L815,956L815,956L815,955L815,952L815,951L815,951L815,951L815,951L815,951L815,951L815,951L815,951L815,951L815,951L820,946L820,946L820,946L820,946ZM824,925L821,919L821,919L821,919L821,919L821,918L820,912L820,911L820,911L820,911L820,911L820,911L820,911L820,911L820,911L820,911L820,911L821,910L821,910L821,910L821,910L821,910L821,910L821,910L821,910L821,910L821,910L821,910L822,910L822,910L822,910L822,911L822,911L822,911L823,905L823,905L823,904L824,900L824,900L824,900L824,900L824,900L825,900L825,900L825,900L825,900L825,900L825,900L825,900L825,900L825,900L825,900L825,900L826,900L826,900L827,900L827,900L827,900L827,900L827,900L827,900L827,900L827,900L827,899L827,899L827,899L827,899L827,899L827,899L827,899L827,899L827,899L827,899L827,899L827,899L827,899L826,899L826,899L826,897L826,897L826,897L825,897L825,897L825,897L825,897L825,897L826,889L826,889L827,883L826,879L826,879L826,879L826,879L826,879L826,878L827,878L827,878L827,878L827,878L827,878L827,878L827,878L827,878L827,878L827,878L828,877L828,872L828,872L828,872L828,872L828,872L829,869L830,859L830,859L830,859L830,859L831,856L831,856L831,856L831,856L831,855L831,855L831,855L832,855L832,855L833,854L835,852L835,852L835,852L835,852L835,852L835,852L836,852L836,852L836,852L836,851L836,851L836,851L836,851L836,852L836,852L836,852L837,852L837,852L837,852L839,853L839,854L839,854L839,854L839,854L839,854L839,854L839,854L839,854L839,854L839,854L839,861L840,863L840,863L840,863L840,863L840,863L840,863L840,863L840,864L840,864L839,867L839,870L839,870L839,870L839,870L839,870L839,871L838,871L838,871L838,871L838,871L836,873L836,873L836,873L835,874L835,874L835,874L835,874L835,874L835,874L835,874L835,874L835,874L835,874L835,873L834,873L834,873L833,876L834,876L834,876L834,876L835,876L835,876L835,876L835,876L835,876L835,877L835,877L835,877L836,882L836,882L836,882L836,882L836,882L836,886L837,889L837,889L837,889L837,889L837,889L837,889L837,890L837,890L833,897L833,897L833,897L833,897L833,897L833,898L833,898L833,898L833,900L833,900L833,903L833,903L833,903L833,903L833,903L833,903L832,904L832,904L832,904L832,904L832,904L832,904L832,904L832,904L832,904L832,904L832,904L831,904L829,903L829,905L830,906L830,906L830,906L830,906L830,906L830,906L830,906L830,906L830,906L830,907L830,907L830,907L830,907L830,907L830,907L830,907L830,907L830,907L830,907L830,907L828,909L830,912L830,912L831,912L831,912L831,912L831,912L831,912L831,912L831,912L831,913L831,913L829,919L829,919L829,919L829,919L829,920L829,920L829,920L829,920L829,920L829,920L828,921L829,921L829,921L829,921L829,921L829,921L829,921L829,922L829,922L829,922L829,922L829,922L829,922L829,922L829,922L829,922L829,923L829,923L829,923L829,923L829,923L826,927L826,927L827,930L827,930L827,930L827,930L827,931L827,931L827,931L827,931L827,931L827,931L827,931L827,931L827,931L827,931L827,931L827,932L827,932L823,933L823,933L823,933L823,933L823,933L823,933L823,933L823,933L823,933L823,933L823,932L823,932L822,932L822,932L822,932L822,932L822,932L822,932L822,932L822,930L822,930L822,930L822,929L822,929L822,929L822,929L822,929L824,925L824,925L824,925L824,925Z"/><path class="iw-st" d="M311,248L311,249L310,249L310,250L310,250L310,251L309,251L309,251L309,252L309,252L308,252L308,252L307,252L307,252L306,253L306,253L305,253L302,252L302,252L302,252L301,252L301,252L300,251L300,251L300,251L299,250L299,250L299,249L299,249L298,246L298,246L297,246L297,245L297,245L297,244L297,244L298,243L298,243L298,242L298,242L298,241L299,241L299,241L299,240L300,240L300,240L300,240L301,240L301,240L302,240L302,240L307,240L307,240L308,240L308,240L308,240L309,241L309,241L309,241L310,241L310,242L310,242L311,243L311,243L311,243L311,244L311,244L311,245L311,245L311,246L311,248Z"/><path class="iw-st" d="M169,962L168,962L168,962L168,962L168,962L168,962L167,962L167,962L167,962L167,961L167,961L166,961L166,961L166,961L166,961L166,960L166,960L166,960L166,960L166,959L166,959L166,959L166,959L166,958L166,958L166,958L166,958L167,958L167,957L167,957L168,957L168,957L168,956L168,956L169,956L169,956L169,956L169,956L169,956L170,956L170,957L170,957L170,957L170,957L170,957L171,957L171,957L171,958L171,958L171,958L171,958L171,958L171,959L171,959L171,959L171,959L171,960L171,960L171,960L171,960L171,961L171,961L170,961L170,961L170,961L169,962L169,962L169,962L169,962ZM166,954L166,954L166,954L166,954L165,954L165,954L165,954L165,954L165,954L164,954L164,954L164,954L164,954L164,953L163,953L163,953L163,953L163,953L163,952L163,952L163,952L163,952L163,951L163,951L163,951L163,951L163,951L163,950L164,950L164,950L164,950L164,950L164,949L164,949L165,949L165,949L165,949L165,949L165,949L166,949L166,949L166,949L166,949L167,949L167,949L167,950L167,950L167,950L167,950L168,950L168,951L168,951L168,951L168,951L168,951L168,952L168,952L168,952L168,952L168,953L168,953L167,953L167,953L167,953L167,954L167,954L166,954L166,954ZM152,947L152,946L153,946L153,946L153,946L153,946L153,946L154,946L154,946L154,946L154,946L155,946L155,946L155,946L155,946L155,946L156,946L156,946L156,946L156,947L156,947L156,947L156,947L156,948L156,948L156,948L156,949L156,949L156,949L156,949L156,949L156,950L155,952L155,952L155,952L155,952L155,952L155,953L154,953L154,953L154,953L154,953L154,953L153,953L153,953L153,953L153,953L152,953L152,953L152,953L152,952L152,952L151,952L151,952L151,952L151,951L151,951L151,951L151,951L151,951L151,950L151,950L151,949L151,949L151,949L152,948L152,948L152,947L152,947ZM171,942L171,942L171,942L171,942L170,942L170,942L170,941L170,941L170,941L170,941L170,941L170,940L170,940L170,940L170,940L170,939L170,939L170,939L170,939L170,939L170,938L170,938L170,938L170,938L171,938L171,938L171,937L171,937L171,937L171,937L171,936L171,936L171,935L171,935L171,935L171,934L171,933L172,933L172,933L172,933L172,933L172,932L172,932L173,932L173,932L173,932L173,932L173,932L174,932L174,932L174,932L174,932L175,932L175,932L175,932L175,933L175,933L175,933L176,933L176,933L176,934L176,934L176,934L176,934L176,934L176,935L176,935L176,935L176,935L176,936L176,936L176,936L176,937L176,937L175,938L175,938L175,938L175,939L175,939L175,939L174,939L174,939L174,939L174,940L174,940L174,940L174,940L174,940L174,941L174,941L174,941L174,941L174,942L174,942L173,942L173,942L173,942L173,942L173,942L172,942L172,942L172,942L172,942L171,942L171,942ZM171,917L172,917L172,917L172,917L172,917L172,917L173,917L173,917L173,918L173,918L173,918L173,918L173,919L173,919L173,919L173,919L173,919L173,920L173,920L173,920L173,920L173,921L173,921L173,921L172,921L172,921L172,921L172,922L171,922L171,922L171,922L171,922L171,922L170,922L170,922L170,922L170,922L169,922L169,921L169,921L169,921L169,921L169,921L169,921L168,920L168,920L168,920L168,920L168,919L168,919L168,919L168,919L168,918L169,918L169,918L169,918L169,918L169,917L169,917L169,917L170,917L170,917L170,917L170,917L171,917L171,917L171,917L171,917ZM181,1037L181,1037L182,1037L182,1037L182,1036L182,1036L182,1036L183,1036L183,1036L183,1036L183,1036L183,1036L184,1036L184,1036L184,1037L184,1037L185,1037L185,1037L185,1037L185,1037L185,1038L185,1038L185,1038L185,1038L185,1039L185,1039L185,1039L185,1039L185,1040L185,1040L185,1040L185,1041L185,1042L184,1042L184,1042L184,1042L184,1042L184,1043L183,1043L183,1043L183,1043L183,1043L182,1043L182,1043L182,1044L182,1044L181,1044L181,1044L181,1043L181,1043L181,1043L180,1043L180,1043L180,1043L180,1043L180,1043L179,1042L179,1042L179,1042L179,1042L179,1042L179,1041L179,1041L179,1040L179,1040L179,1040L179,1040L179,1039L179,1039L179,1039L179,1039L179,1039L180,1038L180,1038L180,1038L180,1038L180,1038L180,1038L181,1038L181,1038L181,1038L181,1037L181,1037L181,1037ZM203,979L202,979L202,979L202,979L202,979L202,980L201,980L201,980L201,980L201,980L200,979L200,979L200,979L200,979L200,979L199,979L199,979L199,978L199,978L199,978L199,978L199,977L199,977L199,977L199,976L199,976L199,976L199,976L199,975L199,975L200,974L200,974L200,974L200,974L200,974L200,974L200,973L200,973L200,973L200,973L200,973L200,972L200,972L200,972L201,972L201,972L201,972L201,972L201,972L202,972L202,972L202,972L202,972L203,972L203,972L203,972L203,972L203,972L204,972L204,972L204,973L204,973L204,973L204,973L204,973L204,974L204,974L204,974L204,974L204,975L204,975L204,975L204,975L204,975L204,976L204,976L204,976L204,976L204,977L204,977L204,977L204,977L203,978L203,978L203,979L203,979L203,979L203,979ZM201,952L201,952L201,952L201,952L201,952L201,951L200,951L200,951L200,951L200,950L200,950L200,950L200,950L200,950L200,949L200,949L200,949L200,949L200,948L201,948L201,948L201,948L201,948L201,948L201,947L202,947L202,947L202,947L202,947L203,947L203,947L203,947L203,947L204,948L204,948L204,948L204,948L204,948L205,948L205,948L205,949L205,949L205,949L205,949L205,949L205,950L205,950L205,950L205,950L205,951L205,951L205,951L205,951L205,951L204,952L204,952L204,952L204,952L204,952L203,952L203,952L203,952L203,952L203,952L202,952L202,952L202,952L202,952L202,952L201,952ZM182,928L182,929L182,929L182,929L182,929L181,929L181,929L181,929L181,929L180,929L180,929L180,929L180,929L180,929L179,929L179,929L179,929L179,928L179,928L179,928L178,928L178,928L178,927L178,927L178,927L178,927L178,926L178,926L178,925L178,925L179,925L179,925L179,925L179,924L179,924L179,924L179,924L180,924L180,924L180,924L180,924L180,924L181,924L181,924L181,924L181,924L182,924L182,924L182,924L182,924L182,924L183,924L183,924L183,925L183,925L183,925L183,925L183,926L183,926L183,926L183,926L183,927L183,927L183,928L183,928L183,928L182,928L182,928Z"/><path class="iw-st iw-on" d="M209,259L212,257L212,254L220,247L225,240L233,235L236,234L236,232L230,232L231,223L235,220L230,210L232,209L232,207L235,204L240,202L243,199L252,198L258,194L258,191L257,189L263,190L266,187L269,187L270,185L273,183L277,187L275,187L271,191L267,192L268,196L266,198L276,203L279,214L283,219L285,225L288,225L292,222L295,227L298,227L300,229L299,236L307,242L306,245L302,245L303,247L306,247L309,250L309,257L303,256L302,260L297,263L300,266L298,268L294,268L292,266L287,268L284,274L286,277L282,278L280,281L277,281L272,278L265,281L261,278L257,282L256,287L252,283L254,280L252,277L250,278L246,276L244,273L240,272L236,272L234,275L210,273L210,270L212,267L212,262L209,259Z"/><path class="iw-st iw-on" d="M229,281L229,278L232,276L230,274L234,275L236,272L240,272L244,273L246,276L250,278L252,277L254,280L252,283L256,287L257,282L261,278L265,281L272,278L277,281L280,281L282,278L286,277L284,274L287,268L292,266L294,268L298,268L300,266L297,263L302,260L303,256L309,256L309,250L306,247L307,242L304,240L307,241L309,240L312,245L317,247L317,250L316,252L318,254L325,256L329,256L331,258L331,261L319,274L317,279L316,280L317,283L315,285L317,296L316,301L317,306L319,310L319,312L316,312L310,314L311,318L308,320L307,323L308,325L312,323L315,324L317,328L320,325L323,324L328,329L327,339L329,343L329,345L321,349L313,349L311,355L308,352L310,348L309,343L311,337L307,335L301,339L301,342L296,343L297,341L290,337L291,338L289,342L287,340L284,342L284,346L286,348L285,349L278,348L277,345L278,345L279,338L281,334L275,329L268,324L266,321L264,321L262,310L263,308L261,305L259,305L259,298L257,297L249,299L248,297L245,297L244,294L241,293L239,294L233,294L232,291L234,288L232,287L233,280L229,281Z"/><path class="iw-st iw-on" d="M193,117L195,110L201,109L205,102L212,100L216,97L215,93L218,91L222,93L229,91L232,94L232,99L228,100L225,102L232,103L237,106L244,107L247,108L254,108L258,111L257,115L258,116L260,120L269,124L274,131L280,130L284,137L287,139L289,145L295,147L304,157L303,159L300,160L297,158L292,159L286,165L282,165L282,167L277,170L274,168L272,170L276,174L276,178L273,183L270,185L269,187L266,187L263,190L257,189L250,185L244,185L242,183L242,184L236,183L234,179L235,173L230,175L228,173L226,174L219,170L215,169L212,166L201,162L202,158L199,153L201,145L199,143L200,140L199,138L200,134L197,131L197,122L193,117Z"/><path class="iw-st iw-on" d="M203,776L211,776L213,781L221,779L222,784L221,785L222,788L224,789L224,792L222,794L224,796L222,799L223,801L220,805L216,806L213,800L209,790L211,787L206,785L203,776Z"/><path class="iw-st iw-on" d="M215,544L215,542L219,543L220,539L217,540L215,535L218,536L222,532L226,532L228,526L228,523L226,523L224,517L226,515L230,516L237,512L231,508L232,504L239,500L241,500L243,496L244,492L243,488L245,482L242,478L243,476L242,475L238,475L239,472L241,469L240,467L236,467L239,463L239,460L240,458L242,461L246,459L245,457L241,456L240,452L243,451L245,453L247,454L250,453L250,450L252,447L258,448L257,450L252,457L261,460L264,459L266,460L272,457L276,465L276,468L272,468L270,470L273,475L271,479L273,482L269,485L263,483L261,487L265,489L265,491L269,493L272,489L277,487L280,482L283,481L283,477L289,475L297,476L300,474L301,477L305,480L308,479L309,476L306,471L306,465L307,464L311,467L314,464L313,459L310,457L307,458L305,455L310,453L307,450L308,447L312,446L314,447L317,445L320,444L322,446L324,444L325,441L324,434L322,433L319,435L319,437L314,437L310,438L307,437L304,437L301,436L296,430L295,425L297,419L300,416L302,417L305,415L308,410L320,404L326,399L329,399L336,394L339,394L341,390L344,389L347,389L348,385L356,382L357,384L362,386L370,386L373,388L377,389L377,393L382,398L382,401L377,406L378,410L376,412L375,415L369,423L371,427L368,427L366,429L359,428L357,433L356,433L356,437L359,444L355,445L356,448L350,453L353,460L353,468L356,471L355,472L357,474L361,470L364,471L367,476L371,477L376,472L377,468L374,468L376,464L373,461L369,463L370,459L370,453L367,452L365,450L365,446L361,439L366,435L370,436L368,432L373,430L375,431L373,435L376,436L373,443L375,441L379,441L381,445L385,444L388,443L386,439L386,437L389,437L392,439L390,442L391,445L393,446L396,442L399,444L402,444L405,445L405,442L411,436L417,434L420,435L420,438L423,440L424,442L419,448L421,448L423,446L426,449L426,447L429,445L433,446L434,444L438,442L439,446L437,447L438,451L441,450L447,452L448,452L451,447L452,443L456,444L459,443L461,442L463,443L465,446L472,449L474,454L483,456L485,462L489,463L489,461L498,459L499,461L501,461L502,463L499,470L501,471L500,478L497,479L502,485L498,487L496,490L492,491L482,489L478,490L473,488L469,491L467,490L465,487L463,488L466,494L463,496L463,501L468,500L470,501L473,500L475,505L479,505L482,508L480,516L474,516L474,520L471,523L468,524L469,528L464,533L463,536L458,537L454,536L451,538L449,537L446,539L447,544L444,546L443,553L440,551L437,563L435,563L433,567L434,573L432,578L430,579L424,574L419,568L414,568L412,570L407,571L401,569L395,571L393,566L385,565L385,567L375,569L374,572L364,573L361,571L359,572L358,570L356,569L352,570L345,575L341,576L338,576L328,577L327,570L330,571L329,565L327,563L321,563L318,566L314,565L311,566L308,569L307,568L304,570L304,574L299,578L301,580L299,583L295,583L291,587L284,587L284,581L282,577L259,577L253,575L250,574L248,570L242,568L239,568L232,566L230,564L230,558L228,556L227,554L222,557L218,556L216,554L217,547L215,544Z"/><path class="iw-st iw-on" d="M315,285L317,283L316,280L317,278L319,274L331,261L330,257L333,257L335,260L343,263L340,268L338,268L335,276L338,283L342,282L345,286L351,281L355,279L361,281L362,284L365,287L371,291L375,291L369,298L373,300L375,303L378,301L382,303L382,305L386,307L391,309L391,311L396,312L404,311L409,317L411,316L412,313L419,317L420,320L425,320L428,318L432,320L433,322L450,330L450,332L453,335L457,336L458,339L472,347L474,345L478,345L480,347L482,348L490,354L497,352L499,353L500,357L500,360L506,360L510,362L515,362L518,366L520,366L522,363L521,361L529,361L536,365L541,372L540,375L543,376L543,382L550,385L552,389L555,391L550,392L545,391L543,394L538,395L538,397L546,400L547,404L544,405L543,410L551,415L553,415L562,420L561,423L559,424L552,422L552,425L548,425L546,423L544,424L544,426L539,429L536,433L526,438L520,442L521,456L524,458L526,461L526,464L522,466L521,473L522,474L519,480L515,487L511,488L507,488L502,485L497,479L500,478L501,471L499,470L502,463L501,461L499,461L498,459L489,461L489,463L485,462L483,456L474,454L472,449L465,446L463,443L461,442L459,443L456,444L452,443L451,447L448,452L447,452L441,450L438,451L437,447L439,446L438,442L434,444L433,446L429,445L426,447L426,449L423,446L421,448L419,448L424,442L423,440L420,438L420,435L417,434L411,436L405,442L405,445L402,444L399,444L396,442L393,446L391,445L390,442L391,439L389,437L386,437L386,439L388,443L381,445L379,441L375,441L373,443L376,436L373,435L375,431L373,430L368,432L370,436L366,435L361,439L365,446L365,450L367,452L370,453L370,459L369,462L373,461L376,464L374,468L377,468L376,472L371,478L361,470L357,475L355,472L356,471L353,468L353,460L350,453L356,448L355,445L359,444L356,437L356,433L357,433L359,428L366,429L371,427L369,423L375,415L376,412L378,410L377,406L382,401L382,398L377,393L377,389L373,388L370,386L362,386L357,384L356,382L352,384L353,381L349,380L348,381L344,382L337,380L335,382L329,384L327,387L325,384L333,379L330,374L333,372L333,369L323,359L323,355L321,349L329,345L329,343L327,339L328,329L321,322L323,321L321,317L318,314L319,310L317,306L316,301L317,296L315,285Z"/><path class="iw-st iw-on" d="M520,442L526,438L536,433L539,429L544,426L544,424L546,423L548,425L552,425L552,422L559,424L562,421L553,415L551,415L543,410L544,405L547,404L546,400L538,397L538,395L543,394L545,391L550,392L555,391L552,389L550,385L543,382L543,376L540,375L541,372L537,366L536,363L542,362L544,359L550,362L550,364L562,366L564,370L562,376L566,378L568,377L573,379L575,382L580,382L580,385L582,386L585,387L595,383L598,384L598,389L602,393L605,390L608,390L625,394L626,396L631,398L635,397L641,393L643,397L645,399L652,399L655,398L661,400L667,398L674,399L676,397L676,394L680,397L682,401L668,412L667,415L667,417L669,418L671,423L674,424L673,427L675,431L671,429L665,434L665,436L667,438L666,440L663,439L662,437L658,437L655,442L650,441L649,445L645,446L644,448L645,453L643,454L641,462L638,462L637,464L632,462L628,464L627,462L623,466L622,471L616,467L617,464L611,462L611,459L609,456L605,458L598,455L596,460L596,463L592,465L586,464L577,471L575,469L571,471L570,467L567,465L560,470L557,474L552,470L552,466L550,465L544,465L542,461L539,464L537,465L532,466L525,465L526,461L524,458L521,456L520,442Z"/><path class="iw-st iw-on" d="M286,925L291,922L292,920L296,919L297,922L306,923L306,921L309,916L312,915L315,916L321,915L326,917L328,910L334,910L337,904L336,903L332,901L328,901L327,900L332,895L332,891L331,890L331,885L336,885L339,878L342,877L344,879L346,878L349,881L352,881L354,885L358,886L364,881L365,873L374,870L383,872L385,869L385,867L387,869L392,866L391,861L395,861L395,863L400,863L400,865L403,865L404,862L408,860L411,854L413,856L417,856L419,853L421,857L421,863L418,881L415,894L405,907L405,910L403,910L400,913L404,914L402,922L405,937L405,944L402,944L401,946L404,948L405,950L405,969L390,968L386,971L385,974L385,977L377,990L374,998L379,1004L388,1003L387,1006L384,1005L373,1005L363,1010L357,1011L352,1015L350,1019L350,1021L351,1023L349,1026L349,1032L346,1036L339,1041L338,1044L331,1045L330,1047L326,1047L319,1043L315,1040L320,1032L320,1029L317,1024L320,1019L316,1014L320,1009L321,1004L325,996L322,993L320,994L317,993L320,986L319,983L321,971L317,967L311,971L308,970L306,964L306,958L309,951L306,948L300,946L303,941L302,938L302,935L299,937L293,937L296,934L297,931L286,925Z"/><path class="iw-st iw-on" d="M20,495L22,495L23,488L28,485L41,485L41,473L44,475L47,473L49,476L52,474L56,475L59,474L65,474L69,473L73,478L83,478L86,473L101,469L101,475L108,476L114,471L116,471L118,469L115,468L114,463L118,460L124,462L126,460L127,462L130,460L135,460L136,461L149,459L153,462L159,462L159,464L162,466L162,467L164,469L165,465L170,467L172,471L179,471L180,467L183,466L183,470L185,471L183,477L187,481L188,484L191,482L194,482L194,487L193,487L192,490L198,498L199,496L202,497L201,503L205,503L208,504L210,507L212,506L213,507L218,510L217,513L221,513L226,523L228,523L228,526L226,529L226,532L222,532L218,536L215,535L217,540L220,539L219,543L216,542L215,544L217,547L216,554L218,556L207,560L207,563L209,565L207,567L208,572L219,570L222,570L224,572L215,574L212,576L211,579L207,580L207,584L202,585L208,590L211,596L210,600L209,600L208,603L205,605L202,605L201,603L196,600L194,603L196,605L196,608L194,612L194,618L190,618L189,621L187,621L185,618L186,615L182,614L178,615L179,618L176,617L173,621L172,617L173,613L177,609L177,605L171,588L172,588L168,586L168,583L167,579L169,578L170,574L172,573L171,571L168,569L170,567L165,564L168,561L164,557L166,548L169,547L172,548L176,547L178,544L169,545L165,543L163,546L160,544L154,558L156,561L154,563L158,568L155,574L151,579L151,583L132,592L129,595L116,599L112,599L109,601L97,595L85,586L72,571L61,561L62,559L61,560L56,556L48,546L47,544L49,539L55,542L55,547L60,544L65,543L67,541L70,541L77,538L81,535L86,535L89,531L89,529L95,523L97,525L100,518L105,515L105,513L99,513L96,512L92,512L87,517L85,522L70,526L63,526L53,524L37,513L34,509L34,507L30,504L30,502L27,502L26,499L21,498L20,495ZM157,556L160,554L162,557L159,562L158,560L157,556Z"/><path class="iw-st iw-on" d="M419,663L421,656L423,654L426,649L429,647L430,650L435,651L438,648L439,642L433,639L432,636L428,634L428,632L425,631L427,628L428,622L427,620L424,621L423,617L430,614L429,611L430,605L427,605L429,601L428,592L425,592L424,587L425,584L430,582L434,573L433,567L435,563L437,563L440,551L443,552L444,546L447,544L446,539L449,537L451,538L454,536L458,537L463,536L464,533L469,528L468,524L471,523L474,520L474,516L480,516L482,508L479,505L475,505L473,500L470,501L468,500L463,501L463,496L466,494L463,488L465,487L467,490L469,491L473,488L478,490L482,489L492,491L496,490L498,487L502,485L507,488L511,488L515,487L519,480L523,481L527,489L532,490L534,498L539,499L542,497L542,501L540,506L544,507L542,513L543,515L547,520L553,520L554,522L549,530L546,532L544,532L542,534L543,538L542,541L537,542L529,547L526,553L528,561L524,565L524,567L521,568L519,572L521,576L521,578L517,577L515,585L511,586L507,584L497,585L497,587L494,592L492,593L491,596L487,595L488,603L487,605L490,610L489,613L489,618L488,620L489,623L499,626L498,631L495,633L493,630L490,629L487,631L484,626L482,626L478,623L476,624L474,622L472,624L471,627L471,629L475,630L475,632L478,633L477,643L479,642L480,646L482,646L481,654L484,664L481,664L481,668L479,670L472,673L473,676L468,681L467,684L464,684L460,688L459,697L456,700L456,703L451,703L448,701L446,703L443,703L442,690L438,691L438,689L435,690L433,681L431,678L425,674L422,674L419,671L419,669L421,666L419,663Z"/><path class="iw-st iw-on" d="M307,323L308,320L311,318L310,314L316,312L319,312L318,314L321,317L323,321L321,322L323,324L320,325L317,328L315,324L312,323L308,325L307,323Z"/><text class="iw-lbl" x="874" y="915" aria-hidden="true"><tspan x="874">Andaman &amp;</tspan><tspan x="874" dy="19">Nicobar Islands</tspan></text><text class="iw-lbl" x="131" y="954" text-anchor="end" aria-hidden="true">Lakshadweep</text></svg>
            <div class="iw-loc iw-delhi" data-state="delhi" style="left:32.3%;top:29.1%">
              <button type="button" class="iw-dot" aria-label="Delhi - Plastic Waste Upcycling &amp; Skilling"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Delhi</h4><p>Plastic Waste Upcycling &middot; Waste Worker Skilling &middot; Health Camps</p><div class="iw-foot"><i></i>Social Upliftment &amp; Upcycling</div></div>
            </div>
            <div class="iw-loc iw-punjab" data-state="punjab" style="left:25.6%;top:20.8%">
              <button type="button" class="iw-dot" aria-label="Punjab - Ludhiana, Sahnewal, Amritsar"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Punjab</h4><p>Ludhiana &middot; Sahnewal &middot; Amritsar</p><div class="iw-foot"><i></i>Plastic Waste Upcycling &amp; Ethical Trade</div></div>
            </div>
            <div class="iw-loc iw-haryana" data-state="haryana" style="left:27.6%;top:26.2%">
              <button type="button" class="iw-dot" aria-label="Haryana - Panipat"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Haryana</h4><p>Panipat</p><div class="iw-foot"><i></i>Inclusive Textile Circularity &amp; Cluster Assessment</div></div>
            </div>
            <div class="iw-loc iw-jk" data-state="jk" style="left:23.9%;top:11.3%">
              <button type="button" class="iw-dot" aria-label="Jammu &amp; Kashmir - Kashmir"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Jammu &amp; Kashmir</h4><p>Kashmir</p><div class="iw-foot"><i></i>Plastic Upcycling, Handicrafts &amp; Wool Circularity</div></div>
            </div>
            <div class="iw-loc iw-goa iw-up" data-state="goa" style="left:21.3%;top:70.6%">
              <button type="button" class="iw-dot" aria-label="Goa - All 3 Districts"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Goa</h4><p>All 3 Districts</p><div class="iw-foot"><i></i>Environmental Education &amp; Circular Economy</div></div>
            </div>
            <div class="iw-loc iw-mp" data-state="mp" style="left:34.4%;top:45.3%">
              <button type="button" class="iw-dot" aria-label="Madhya Pradesh - Indore, Katni, Rewa"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Madhya Pradesh (MP)</h4><p>Indore &middot; Katni &middot; Rewa</p><div class="iw-foot"><i></i>Textile Circularity &amp; Plastic Upcycling</div></div>
            </div>
            <div class="iw-loc iw-up" data-state="up" style="left:43.6%;top:34.2%">
              <button type="button" class="iw-dot" aria-label="Uttar Pradesh - Amroha"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Uttar Pradesh</h4><p>Amroha</p><div class="iw-foot"><i></i>Textile Recycling &amp; Sustainable Manufacturing</div></div>
            </div>
            <div class="iw-loc iw-bihar iw-left" data-state="bihar" style="left:59.4%;top:38.0%">
              <button type="button" class="iw-dot" aria-label="Bihar - Muzaffarpur"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Bihar</h4><p>Muzaffarpur</p><div class="iw-foot"><i></i>Textile waste upcycling and social upliftment</div></div>
            </div>
            <div class="iw-loc iw-tn iw-up" data-state="tn" style="left:35.8%;top:84.3%">
              <button type="button" class="iw-dot" aria-label="Tamil Nadu - Coimbatore, Tiruppur"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Tamil Nadu</h4><p>Coimbatore &middot; Tiruppur</p><div class="iw-foot"><i></i>Cluster Assessment</div></div>
            </div>
            <div class="iw-loc iw-gujarat" data-state="gujarat" style="left:13.4%;top:47.5%">
              <button type="button" class="iw-dot" aria-label="Gujarat - Bhuj, Kachchh"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Gujarat</h4><p>Bhuj &middot; Kachchh</p><div class="iw-foot"><i></i>Circular Handspun &amp; Circular Textiles</div></div>
            </div>
            <div class="iw-loc iw-cg" data-state="cg" style="left:47.6%;top:51.9%">
              <button type="button" class="iw-dot" aria-label="Chhattisgarh - Durg"><span></span></button>
              <div class="iw-tip" role="tooltip"><span class="iw-lab">OUR PRESENCE</span><h4>Chhattisgarh</h4><p>Durg</p><div class="iw-foot"><i></i>Plastic Waste Upcycling &amp; Worker Skilling</div></div>
            </div>
          </div>
          <div class="iw-legend"><i></i><span>States &amp; regions where Conserve India works</span></div>
        </div>
      </div>

      @php
        $presenceStates = [
          ['id' => 'mp', 'state' => 'Madhya Pradesh (MP)', 'locations' => 'Indore, Katni, Rewa', 'work' => ['Textile Industry & Circular Economy', 'Plastic Waste Management & Upcycling']],
          ['id' => 'punjab', 'state' => 'Punjab', 'locations' => 'Ludhiana, Sahnewal, Amritsar', 'work' => ['Plastic Waste Management & Upcycling', 'International Trade & Ethical Trade']],
          ['id' => 'jk', 'state' => 'Jammu & Kashmir', 'locations' => 'Kashmir', 'work' => ['Plastic Waste Management & Upcycling', 'Handicrafts & Handloom', 'Wool Industry & Circular Economy']],
          ['id' => 'goa', 'state' => 'Goa', 'locations' => 'All 3 Districts', 'work' => ['Environmental Education', 'Circular Economy']],
          ['id' => 'up', 'state' => 'Uttar Pradesh', 'locations' => 'Amroha', 'work' => ['Textile Recycling', 'Sustainable Manufacturing']],
          ['id' => 'gujarat', 'state' => 'Gujarat', 'locations' => 'Bhuj, Kachchh', 'work' => ['Circular Handspun', 'Innovating for circular textiles']],
          ['id' => 'cg', 'state' => 'Chhattisgarh', 'locations' => 'Durg', 'work' => ['Plastic Waste Upcycling', 'Waste Worker Skilling']],
          ['id' => 'haryana', 'state' => 'Haryana', 'locations' => 'Panipat', 'work' => ['Inclusive Textile Circularity', 'Cluster Assessment', 'Sustainable Production Practices']],
          ['id' => 'delhi', 'state' => 'Delhi', 'locations' => null, 'work' => ['Plastic Waste Upcycling', 'Waste Worker Skilling and Social Upliftment', 'Health and Well-being Camps']],
          ['id' => 'tn', 'state' => 'Tamil Nadu', 'locations' => 'Coimbatore, Tiruppur', 'work' => ['Cluster Assessment']],
          ['id' => 'bihar', 'state' => 'Bihar', 'locations' => 'Muzaffarpur', 'work' => ['Textile waste upcycling and social upliftment']],
        ];
      @endphp

      <div class="iw-grid">
        @foreach($presenceStates as $region)
          <div class="iw-card" data-state-card="{{ $region['id'] }}">
            <div class="iw-card-head">
              <h4 class="iw-card-state">{{ $region['state'] }}</h4>
            </div>
            @if($region['locations'])
              <div class="iw-card-locs"><i class="bi bi-geo-alt-fill me-1"></i>{{ $region['locations'] }}</div>
            @endif
            <ul class="iw-card-list">
              @foreach($region['work'] as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ========================================================
       SECTION 7: WHAT OUR GLOBAL PARTNERS SAY / TESTIMONIALS
       ======================================================== -->
  <section class="ed-testimonials-section" id="testimonials">
    <div class="container px-lg-4">
      <div class="text-center mb-5">
        <span class="ed-section-tag">GLOBAL TRUST &amp; RECOGNITION</span>
        <h2 class="ed-section-title">What Our Global Partners Say</h2>
        <p class="ed-section-desc mx-auto">
          Endorsements from international retail partners, certifiers, and grassroots development allies.
        </p>
      </div>

      <div class="row g-4 justify-content-center">
        @foreach($testimonials as $item)
          <div class="col-md-6 col-lg-4">
            <div class="bg-white rounded-3 p-4 border border-light-subtle h-100 shadow-sm d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <div class="text-success fs-3"><i class="bi bi-quote"></i></div>
                  @if($item->logo)
                    <div style="height: 36px; max-width: 110px;">
                      <img src="{{ asset('website/' . $item->logo) }}" class="h-100 w-auto object-fit-contain" alt="{{ $item->author }}" loading="lazy">
                    </div>
                  @endif
                </div>
                <p class="text-secondary small fst-italic mb-3" style="line-height: 1.7;">
                  &ldquo;{{ $item->quote }}&rdquo;
                </p>
              </div>
              <div class="pt-3 border-top border-light-subtle">
                <h4 class="h6 fw-bold mb-0" style="color: var(--primary-forest);">{{ $item->author }}</h4>
                @if($item->designation)
                  <span class="text-muted small" style="font-size: 12px;">{{ $item->designation }}</span>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ========================================================
       SECTION 7: CONTACT SECTION (REPLACES THE LAST INSTAGRAM SECTION)
       Divided into two responsive columns:
       - Left column: Social media icons and official profile links
       - Right column: Interactive contact and enquiry form
       ======================================================== -->
  <section class="ed-contact-home-section" id="contact-section">
    <div class="container px-lg-4">
      <div class="row g-5 align-items-stretch">
        
        <!-- Left Column: Official Social Media Profiles & Organization Information -->
        <div class="col-lg-5">
          <div class="ed-contact-card d-flex flex-column justify-content-between">
            <div>
              <span class="ed-section-tag">GET IN TOUCH</span>
              <h2 class="ed-section-title" style="font-size: 28px; line-height: 1.25; margin-bottom: 14px;">Connect With Conserve India</h2>
              <p class="text-secondary small" style="line-height: 1.65; margin-bottom: 20px;">
                {{ $settings['about_intro_lead'] ?? 'Whether you represent an international retail brand seeking certified Fair Trade merchandise, a corporation exploring Extended Producer Responsibility (EPR) advisory, or an institution interested in circular research, our team is eager to collaborate.' }}
              </p>

              <!-- Official Social Media Links -->
              <span class="text-muted small fw-bold text-uppercase" style="letter-spacing: 1px; font-size: 11px;">Official Social Channels</span>
              <div class="ed-social-list">
                <!-- Instagram -->
                <a href="{{ $settings['instagram_url'] ?? 'https://www.instagram.com/conserveindia/' }}" target="_blank" rel="noopener noreferrer" class="ed-social-item" aria-label="Visit Conserve India on Instagram">
                  <div class="ed-social-icon-box" style="color: #e1306c;">
                    <i class="bi bi-instagram"></i>
                  </div>
                  <div>
                    <div class="ed-social-item-name">Instagram</div>
                    <div class="ed-social-item-handle">@conserveindia &middot; Workshop &amp; Stories</div>
                  </div>
                  <i class="bi bi-arrow-up-right ed-social-item-arrow"></i>
                </a>

                <!-- LinkedIn -->
                <a href="{{ $settings['linkedin_url'] ?? 'https://www.linkedin.com/company/conserve-india/' }}" target="_blank" rel="noopener noreferrer" class="ed-social-item" aria-label="Visit Conserve India on LinkedIn">
                  <div class="ed-social-icon-box" style="color: #0a66c2;">
                    <i class="bi bi-linkedin"></i>
                  </div>
                  <div>
                    <div class="ed-social-item-name">LinkedIn</div>
                    <div class="ed-social-item-handle">Conserve India &middot; Corporate &amp; Research</div>
                  </div>
                  <i class="bi bi-arrow-up-right ed-social-item-arrow"></i>
                </a>

                <!-- Facebook -->
                <a href="{{ $settings['facebook_url'] ?? 'https://www.facebook.com/conserveindia' }}" target="_blank" rel="noopener noreferrer" class="ed-social-item" aria-label="Visit Conserve India on Facebook">
                  <div class="ed-social-icon-box" style="color: #1877f2;">
                    <i class="bi bi-facebook"></i>
                  </div>
                  <div>
                    <div class="ed-social-item-name">Facebook</div>
                    <div class="ed-social-item-handle">@conserveindia &middot; Community Outreach</div>
                  </div>
                  <i class="bi bi-arrow-up-right ed-social-item-arrow"></i>
                </a>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Interactive Enquiry Form -->
        <div class="col-lg-7">
          <div class="ed-contact-card">
            <span class="ed-section-tag">ONLINE INQUIRY</span>
            <h3 class="ed-section-title" style="font-size: 24px; margin-bottom: 8px;">Send an Inquiry to Our Team</h3>
            <p class="text-secondary small mb-4" style="line-height: 1.6;">
              Please complete the form below. We typically respond within 24 to 48 business hours with verified information and proposal specifications.
            </p>

            @if(session('inquiry_success'))
              <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>
                  <strong>Inquiry Received!</strong><br>
                  {{ session('inquiry_success') }}
                </div>
              </div>
            @endif

            <form action="{{ route('inquiry.submit') }}" method="POST" id="homepageContactForm" class="ed-contact-form">
              @csrf
              <div class="row g-3">
                <!-- Name -->
                <div class="col-md-6">
                  <label for="contactName" class="form-label">Full Name *</label>
                  <input type="text" class="form-control" id="contactName" name="name" placeholder="Anita Sharma" required>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                  <label for="contactEmail" class="form-label">Email Address *</label>
                  <input type="email" class="form-control" id="contactEmail" name="email" placeholder="name@company.com" required>
                </div>

                <!-- Phone -->
                <div class="col-md-6">
                  <label for="contactPhone" class="form-label">Phone / WhatsApp</label>
                  <input type="text" class="form-control" id="contactPhone" name="phone" placeholder="+91 98765 43210">
                </div>

                <!-- Subject / Nature of Inquiry -->
                <div class="col-md-6">
                  <label for="contactSubject" class="form-label">Subject / Inquiry Area *</label>
                  <select class="form-select" id="contactSubject" name="subject" required>
                    <option value="" selected disabled>Select an inquiry area</option>
                    <option value="B2B Wholesale & Retail Supply">B2B Wholesale &amp; Retail Supply</option>
                    <option value="Corporate Sustainable Gifting">Corporate Sustainable Gifting</option>
                    <option value="Circularity Audits & EPR Compliance">Circularity Audits &amp; EPR Compliance</option>
                    <option value="Artisan Livelihoods & CSR Project">Artisan Livelihoods &amp; CSR Project</option>
                    <option value="Academic & Material Science Research">Academic &amp; Material Science Research</option>
                    <option value="General Media & Partnerships">General Media &amp; Partnerships</option>
                  </select>
                </div>

                <!-- Message -->
                <div class="col-12">
                  <label for="contactMessage" class="form-label">Project Details &amp; Message *</label>
                  <textarea class="form-control" id="contactMessage" name="message" rows="5" placeholder="Please outline your objectives, product requirements, estimated volume, or collaboration ideas..." required>{{ old('message') }}</textarea>
                </div>

                @include('website.partials.inquiry-captcha')

                <!-- Submit Button -->
                <div class="col-12 pt-2">
                  <button type="submit" id="contactSubmitBtn" class="ed-btn-primary" style="padding: 13px 32px; font-size: 14.5px;">
                    <span class="btn-text">Send Inquiry &rarr;</span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>

@endsection

@push('scripts')
<script>
(function(){
  var root = document.getElementById('where-we-work');
  if(!root) return;
  var locs = root.querySelectorAll('.iw-loc');
  var cards = root.querySelectorAll('.iw-card[data-state-card]');

  function closeAll(){
    for(var i = 0; i < locs.length; i++) locs[i].classList.remove('iw-open');
    for(var j = 0; j < cards.length; j++) cards[j].classList.remove('iw-card-active');
  }

  function activateState(stateId){
    var targetCard = root.querySelector('.iw-card[data-state-card="' + stateId + '"]');
    if(targetCard) targetCard.classList.add('iw-card-active');
  }

  for(var i = 0; i < locs.length; i++){
    (function(el){
      var dot = el.querySelector('.iw-dot');
      if(dot){
        dot.addEventListener('click', function(e){
          e.stopPropagation();
          var was = el.classList.contains('iw-open');
          closeAll();
          if(!was){
            el.classList.add('iw-open');
            var st = el.getAttribute('data-state');
            if(st) activateState(st);
          }
        });
      }
    })(locs[i]);
  }
  document.addEventListener('click', closeAll);
  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape') closeAll();
  });
})();

(function(){
  var counters = document.querySelectorAll('.js-impact-counter');
  if(!counters.length) return;
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if(reduced || !('IntersectionObserver' in window)) return;

  var animateCounter = function(el){
    var target = parseInt(el.getAttribute('data-target'), 10);
    var suffix = el.getAttribute('data-suffix') || '';
    if(isNaN(target)) return;
    var duration = 1200;
    var start = null;
    var step = function(ts){
      if(!start) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      var current = Math.round(eased * target);
      el.textContent = current.toLocaleString('en-US') + suffix;
      if(progress < 1) window.requestAnimationFrame(step);
    };
    window.requestAnimationFrame(step);
  };

  var observer = new IntersectionObserver(function(entries, obs){
    entries.forEach(function(entry){
      if(entry.isIntersecting){
        animateCounter(entry.target);
        obs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.25 });

  counters.forEach(function(c){ observer.observe(c); });
})();

(function(){
  var wrap = document.getElementById('workSliderWrap');
  var track = document.getElementById('workSliderTrack');
  var prevBtn = document.getElementById('workPrevBtn');
  var nextBtn = document.getElementById('workNextBtn');
  var dotsBox = document.getElementById('workSliderDots');
  if(!wrap || !track) return;

  var slides = track.querySelectorAll('.ed-work-slide');
  var total = slides.length;
  if(!total) return;

  var index = 0;
  var gap = 24;
  var timer = null;
  var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function perView(){
    if(window.innerWidth < 768) return 1;
    if(window.innerWidth < 992) return 2;
    return 3;
  }

  function maxIndex(){
    return Math.max(0, total - perView());
  }

  function buildDots(){
    if(!dotsBox) return;
    dotsBox.innerHTML = '';
    var count = maxIndex() + 1;
    for(var i = 0; i < count; i++){
      (function(pageIdx){
        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'ed-work-dot' + (pageIdx === index ? ' active' : '');
        btn.setAttribute('aria-label', 'Show initiatives slide ' + (pageIdx + 1));
        btn.addEventListener('click', function(){
          index = pageIdx;
          update();
          restartAuto();
        });
        dotsBox.appendChild(btn);
      })(i);
    }
  }

  function update(){
    var m = maxIndex();
    if(index > m) index = 0;
    if(index < 0) index = m;
    var slideWidth = slides[0].getBoundingClientRect().width;
    track.style.transform = 'translate3d(' + (-index * (slideWidth + gap)) + 'px, 0, 0)';
    if(dotsBox){
      var dots = dotsBox.querySelectorAll('.ed-work-dot');
      for(var i = 0; i < dots.length; i++){
        dots[i].classList.toggle('active', i === index);
      }
    }
  }

  function next(){ index = index >= maxIndex() ? 0 : index + 1; update(); }
  function prev(){ index = index <= 0 ? maxIndex() : index - 1; update(); }

  function startAuto(){
    if(reduced || timer) return;
    timer = setInterval(next, 5000);
  }
  function stopAuto(){
    if(timer){ clearInterval(timer); timer = null; }
  }
  function restartAuto(){ stopAuto(); startAuto(); }

  if(prevBtn) prevBtn.addEventListener('click', function(){ prev(); restartAuto(); });
  if(nextBtn) nextBtn.addEventListener('click', function(){ next(); restartAuto(); });

  var touchStartX = 0;
  track.addEventListener('touchstart', function(e){ touchStartX = e.changedTouches[0].screenX; stopAuto(); }, { passive: true });
  track.addEventListener('touchend', function(e){
    var diff = touchStartX - e.changedTouches[0].screenX;
    if(Math.abs(diff) > 40){ diff > 0 ? next() : prev(); }
    startAuto();
  }, { passive: true });

  wrap.addEventListener('mouseenter', stopAuto);
  wrap.addEventListener('mouseleave', startAuto);

  window.addEventListener('resize', function(){
    buildDots();
    update();
  });

  buildDots();
  update();
  startAuto();
})();
</script>
@endpush
