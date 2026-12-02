@php
  $v = fn(string $key, string $default = ''): string => array_key_exists($key, $extra) ? (string)($extra[$key] ?? '') : $default;
  $vis = $extra['visibility'] ?? [];
  $secToggles = [
    'genesis' => '1. The Genesis & Founders',
    'hrp' => '2. Patented HRP Section',
    'mission_vision' => '3. Mission, Vision & Core Values',
    'impact' => '4. Impact Numbers at a Glance',
    'paradigms' => '5. Supporting Paradigms & Thematic Areas',
    'social_enterprise' => '6. Redesigning Social Enterprise',
    'team' => '7. Meet The Core Team',
    'milestones' => '8. Milestones & Record',
    'testimonials' => '9. Global Partner Testimonials',
    'stories' => '10. Latest Green Stories',
    'quote_banner' => '11. Bottom Quote Banner',
  ];
@endphp
<div class="border-top pt-4 mt-4 mb-4">
  <h6 class="fw-bold mb-1" style="color: var(--admin-forest);">About Us Section Visibility (Show / Hide on Website)</h6>
  <p class="text-muted small mb-3">Turn sections on or off on the live About Us page.</p>

  <div class="row g-2 mb-4 p-3 rounded border bg-light">
    @foreach($secToggles as $secKey => $secLabel)
      <input type="hidden" name="section_visibility_keys[]" value="{{ $secKey }}">
      <div class="col-md-4 col-sm-6">
        <div class="form-check form-switch">
          <input class="form-check-input" type="checkbox" name="section_visibility[{{ $secKey }}]" id="vis_{{ $secKey }}" value="1" {{ (!array_key_exists($secKey, $vis) || $vis[$secKey]) ? 'checked' : '' }}>
          <label class="form-check-label small fw-semibold" for="vis_{{ $secKey }}">{{ $secLabel }}</label>
        </div>
      </div>
    @endforeach
  </div>

  <h6 class="fw-bold mb-1" style="color: var(--admin-forest);">About Us Dynamic Sections</h6>
  <p class="text-muted small mb-3">Edit every section of the About Us page below.</p>

  <div class="accordion" id="aboutUsSectionsAccordion">
    <!-- 1. Genesis & Founders -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secGenesis">
          1. The Genesis &amp; Founders
        </button>
      </h2>
      <div id="secGenesis" class="accordion-collapse collapse show" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Section Tag</label>
              <input type="text" name="extra_data[genesis_tag]" class="form-control" value="{{ $v('genesis_tag', "THE FOUNDERS' VISION") }}">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[genesis_title]" class="form-control" value="{{ $v('genesis_title', 'From Overflowing Landfills to Dignified Livelihoods') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Paragraphs (one per line)</label>
            <textarea name="extra_data[genesis_body]" class="form-control" rows="5">{{ $v('genesis_body', "In 1997, founders Anita Ahuja and Shalabh Ahuja set out to address urban ecological crises in Delhi. Initially focused on energy conservation and clean air lobbying, their field work quickly led them to the acute challenge of urban solid waste management.\nAt the time, Delhi's landfills were suffocating under mountains of discarded polythene bags that contaminated soil and choked drains. Meanwhile, in surrounding informal settlements, thousands of ragpickers lived in dangerous conditions without legal recognition or fair income.\nAnita envisioned a transformative model: converting discarded plastic into a premium raw material, and training informal waste collectors into respected master artisans.") }}</textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Replace Section Image (Optional)</label>
            <input type="file" name="extra_images[genesis_image]" class="form-control" accept="image/*">
            <small class="text-muted">Current: <code>{{ $v('genesis_image', 'assets/images/hero-artisan.jpg') }}</code></small>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Patented HRP -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secHrp">
          2. Patented Handmade Recycled Plastic (HRP)
        </button>
      </h2>
      <div id="secHrp" class="accordion-collapse collapse" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Section Tag</label>
              <input type="text" name="extra_data[hrp_tag]" class="form-control" value="{{ $v('hrp_tag', 'MATERIAL ENGINEERING') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[hrp_title]" class="form-control" value="{{ $v('hrp_title', 'Patented Handmade Recycled Plastic (HRP)') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="extra_data[hrp_body]" class="form-control" rows="3">{{ $v('hrp_body', 'After years of hands-on material research, Conserve engineered and patented Handmade Recycled Plastic (HRP) — a revolutionary material produced by washing, sorting, and thermocompressing discarded polythene bags into durable, leather-like sheets.') }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Key Highlights (Title: Description, one per line)</label>
            <textarea name="extra_data[hrp_points]" class="form-control" rows="3">{{ $v('hrp_points', "Zero Chemical Dyes: Color patterns emerge solely from sorted plastic bags, preventing toxic wastewater runoff.\nDurable & Water-Resistant: High tensile strength engineered to substitute leather and virgin PVC.\nCertified Fair Trade: Complete traceability with verified living wages for every artisan.") }}</textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Replace Section Image (Optional)</label>
            <input type="file" name="extra_images[hrp_image]" class="form-control" accept="image/*">
            <small class="text-muted">Current: <code>{{ $v('hrp_image', 'assets/images/upcycling-innovation.jpg') }}</code></small>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. Mission, Vision & Core Values -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secMission">
          3. Mission, Vision &amp; Core Values
        </button>
      </h2>
      <div id="secMission" class="accordion-collapse collapse" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Section Heading</label>
              <input type="text" name="extra_data[mv_title]" class="form-control" value="{{ $v('mv_title', 'Mission, Vision & Core Values') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Section Subtitle</label>
              <input type="text" name="extra_data[mv_desc]" class="form-control" value="{{ $v('mv_desc', "Driving systemic ecological regeneration while establishing equitable, dignified social inclusion for India's informal waste workforce.") }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Our Mission</label>
            <textarea name="extra_data[mission_text]" class="form-control" rows="2">{{ $v('mission_text', 'To eliminate urban plastic pollution through patented, design-led circular upcycling, while transforming underprivileged waste pickers and refugee women into skilled artisans with fair wages, financial security, and social dignity.') }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Our Vision</label>
            <textarea name="extra_data[vision_text]" class="form-control" rows="2">{{ $v('vision_text', 'A regenerative world where zero post-consumer waste reaches landfills, and where informal waste collectors are formally recognized, celebrated, and economically empowered partners in the global green transition.') }}</textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Core Values (Title: Description, one per line)</label>
            <textarea name="extra_data[values_list]" class="form-control" rows="4">{{ $v('values_list', "Radical Dignity: Fair Trade living wages and social security.\nAuthentic Circularity: Zero chemical dye, zero greenwashing.\nInclusive Innovation: Design-led solutions empowering grassroots hands.\nTransparent Traceability: Complete auditability from waste pile to shelf.") }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. Paradigms & Thematic Areas -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secParadigms">
          4. Supporting Paradigms &amp; Thematic Areas
        </button>
      </h2>
      <div id="secParadigms" class="accordion-collapse collapse" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Supporting Paradigms Intro</label>
            <textarea name="extra_data[paradigms_intro]" class="form-control" rows="2">{{ $v('paradigms_intro', 'Our approach synthesizes modern industrial ecology with grassroots human rights, moving away from charitable handouts toward autonomous, self-sustaining economic engines.') }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Paradigm Cards (Title | Description, one per line)</label>
            <textarea name="extra_data[paradigms_list]" class="form-control" rows="3">{{ $v('paradigms_list', "Circular Materials Paradigm | Treating post-consumer plastic waste not as refuse, but as an engineered raw material that substitutes leather and virgin synthetics.\nInformal Worker Integration | Transitioning unrecognized ragpickers into skilled artisans, technical sorters, and registered cooperative members with verified labor protections.\nFair Trade & Ethical Value Chains | Adhering strictly to WFTO standards: transparent wage premiums, safe atelier ergonomics, healthcare access, and zero child labor.") }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Thematic Areas Intro</label>
            <textarea name="extra_data[thematic_intro]" class="form-control" rows="2">{{ $v('thematic_intro', "Conserve India's operational roadmap addresses four interrelated thematic domains to achieve holistic, durable community transformation:") }}</textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Thematic Pillars (Title | Description, one per line)</label>
            <textarea name="extra_data[thematic_list]" class="form-control" rows="4">{{ $v('thematic_list', "Environmental Conservation | Urban plastic diversion, municipal waste segregation, and reduction of landfill leachate contamination.\nLivelihood Generation | Vocational skill building in master cutting, sewing, and material processing with above-minimum living incomes.\nWomen & Refugee Empowerment | Dedicated programs for UNHCR Afghan refugees (Akseer) and women waste collectors in health, hygiene & banking.\nPolicy & Advocacy | Championing informal sector inclusion in Extended Producer Responsibility (EPR) laws and national waste guidelines.") }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- 5. Social Enterprise Blueprint -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secSocialEnt">
          5. Redesigning Social Enterprise &amp; Hybrid Blueprint
        </button>
      </h2>
      <div id="secSocialEnt" class="accordion-collapse collapse" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Heading</label>
            <input type="text" name="extra_data[social_title]" class="form-control" value="{{ $v('social_title', 'Redesigning Social Enterprise for Lasting Impact') }}">
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Narrative Paragraphs (one per line)</label>
            <textarea name="extra_data[social_body]" class="form-control" rows="3">{{ $v('social_body', "Traditional non-profits depend on fleeting donor cycles; traditional businesses often exploit informal labor. Conserve India breaks both moulds by fusing patented material IP with grassroots cooperative manufacturing.\nBy establishing high-margin, design-driven upcycled export channels (Whole Foods Market, Lifaffa), revenue is continually reinvested into free artisan vocational training, worker healthcare, and community education centers.") }}</textarea>
          </div>
          <div>
            <label class="form-label small fw-semibold">Blueprint Steps (Title: Description, one per line)</label>
            <textarea name="extra_data[blueprint_steps]" class="form-control" rows="4">{{ $v('blueprint_steps', "Invention: Patented HRP plastic upcycling technology\nInclusion: 3,000+ waste pickers organized into formal value chains\nIncubation: DDU-GKY design-led youth upcycling incubator\nIndependence: Sustainable revenue via certified B2B & retail trade") }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- 6. Core Team -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secTeam">
          6. Meet The Core Team
        </button>
      </h2>
      <div id="secTeam" class="accordion-collapse collapse" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Section Heading</label>
              <input type="text" name="extra_data[team_title]" class="form-control" value="{{ $v('team_title', 'Meet The Core Team') }}">
            </div>
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Section Description</label>
              <input type="text" name="extra_data[team_desc]" class="form-control" value="{{ $v('team_desc', "Passionate innovators, designers, community organizers, and master artisans steering Conserve India's multi-decade mission.") }}">
            </div>
          </div>
          <div>
            <label class="form-label small fw-semibold">Team Members (Name | Role | Bio, one per line)</label>
            <textarea name="extra_data[team_members]" class="form-control" rows="4">{{ $v('team_members', "Anita Ahuja | Co-Founder & Creative Director | Pioneer of patented HRP technology, artist, designer, and social activist leading material research and artisan ateliers.\nShalabh Ahuja | Co-Founder & Strategy Lead | Environmental engineer driving corporate partnerships, policy advocacy, waste diagnostic audits, and EPR frameworks.\nAtelier Master Team | Design, Cutting & Stitching | Veteran craft leads mentoring batches of informal waste pickers and UNHCR refugees in high-precision upcycled fashion.\nCommunity Mobilizers | Field & Association Leads | Managing the Delhi/Haryana Waste Collectors Association, health camps, and women's financial literacy sessions.") }}</textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- 7. Milestones & Quote Banner -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secMilestones">
          7. Milestones, Summary Strip &amp; Quote Banner
        </button>
      </h2>
      <div id="secMilestones" class="accordion-collapse collapse" data-bs-parent="#aboutUsSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Milestones Heading</label>
              <input type="text" name="extra_data[milestones_title]" class="form-control" value="{{ $v('milestones_title', 'Over 25 Years of Groundbreaking Impact') }}">
            </div>
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Milestones Description</label>
              <input type="text" name="extra_data[milestones_desc]" class="form-control" value="{{ $v('milestones_desc', 'Key turning points in our evolution from a civic advocacy initiative into an internationally recognized circular enterprise.') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Timeline Cards (Year | Badge | Title | Description | Footer, one per line)</label>
            <textarea name="extra_data[milestones_list]" class="form-control" rows="4">{{ $v('milestones_list', "1997 | Foundation | Civic Movement | Established in New Delhi by Anita and Shalabh Ahuja, pioneering clean air, energy conservation legislation, and civic waste segregation programs. | New Delhi Urban Focus\n2003 | Patent Milestone | HRP Invention | Patented Handmade Recycled Plastic (HRP), launching our first artisan training atelier for Delhi ragpickers, turning discarded plastic bags into fashion textiles. | Patented IP Technology\n2006 | Global Reach | Global Retail Export | Formed distribution partnerships across the US through Whole Foods Market nationwide and expanded to over 1,000 independent design retailers across Europe. | Whole Foods US Partner\n2020 | National Honor | Project Sahyog Relief | Ranked in India's top 50 COVID-19 last-mile emergency responders, providing community kitchens, emergency food, and hygiene kits for migrant waste pickers. | Top 50 National Relief") }}</textarea>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Summary Strip (Value | Label, one per line)</label>
            <textarea name="extra_data[summary_strip]" class="form-control" rows="4">{{ $v('summary_strip', "1997 – Present | 25+ Years Dedicated Service\n500+ Tons | Verified Plastic Diverted\n3,000+ | Waste Collectors Organized\n1,000+ | Global Retail Stockists") }}</textarea>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Quote Banner Headline</label>
              <input type="text" name="extra_data[quote_title]" class="form-control" value="{{ $v('quote_title', 'When waste becomes a resource, communities become stronger.') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Quote Banner Subtitle</label>
              <input type="text" name="extra_data[quote_desc]" class="form-control" value="{{ $v('quote_desc', 'Every meter of upcycled material and every corporate collaboration directly finances dignified livelihoods for marginalized artisans.') }}">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
