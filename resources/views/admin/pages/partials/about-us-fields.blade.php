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

  $parseLines = function (?string $text, string $sep = '|', int $parts = 2): array {
    if (!$text) return [];
    $rows = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    return array_map(function ($line) use ($sep, $parts) {
      return array_pad(array_map('trim', explode($sep, $line, $parts)), $parts, '');
    }, $rows);
  };

  $defaultHrpPoints = "Zero Chemical Dyes: Color patterns emerge solely from sorted plastic bags, preventing toxic wastewater runoff.\nDurable & Water-Resistant: High tensile strength engineered to substitute leather and virgin PVC.\nCertified Fair Trade: Complete traceability with verified living wages for every artisan.";
  $hrpItems = $parseLines($v('hrp_points', $defaultHrpPoints), ':', 2);

  $defaultValues = "Radical Dignity: Fair Trade living wages and social security.\nAuthentic Circularity: Zero chemical dye, zero greenwashing.\nInclusive Innovation: Design-led solutions empowering grassroots hands.\nTransparent Traceability: Complete auditability from waste pile to shelf.";
  $valueItems = $parseLines($v('values_list', $defaultValues), ':', 2);

  $defaultParadigms = "Circular Materials Paradigm | Treating post-consumer plastic waste not as refuse, but as an engineered raw material that substitutes leather and virgin synthetics.\nInformal Worker Integration | Transitioning unrecognized ragpickers into skilled artisans, technical sorters, and registered cooperative members with verified labor protections.\nFair Trade & Ethical Value Chains | Adhering strictly to WFTO standards: transparent wage premiums, safe atelier ergonomics, healthcare access, and zero child labor.";
  $paradigmItems = $parseLines($v('paradigms_list', $defaultParadigms), '|', 2);

  $defaultThematic = "Environmental Conservation | Urban plastic diversion, municipal waste segregation, and reduction of landfill leachate contamination.\nLivelihood Generation | Vocational skill building in master cutting, sewing, and material processing with above-minimum living incomes.\nWomen & Refugee Empowerment | Dedicated programs for UNHCR Afghan refugees (Akseer) and women waste collectors in health, hygiene & banking.\nPolicy & Advocacy | Championing informal sector inclusion in Extended Producer Responsibility (EPR) laws and national waste guidelines.";
  $thematicItems = $parseLines($v('thematic_list', $defaultThematic), '|', 2);

  $defaultBlueprint = "Invention: Patented HRP plastic upcycling technology\nInclusion: 3,000+ waste pickers organized into formal value chains\nIncubation: DDU-GKY design-led youth upcycling incubator\nIndependence: Sustainable revenue via certified B2B & retail trade";
  $blueprintItems = $parseLines($v('blueprint_steps', $defaultBlueprint), ':', 2);

  $defaultMilestones = "1997 | Foundation | Civic Movement | Established in New Delhi by Anita and Shalabh Ahuja, pioneering clean air, energy conservation legislation, and civic waste segregation programs. | New Delhi Urban Focus\n2003 | Patent Milestone | HRP Invention | Patented Handmade Recycled Plastic (HRP), launching our first artisan training atelier for Delhi ragpickers, turning discarded plastic bags into fashion textiles. | Patented IP Technology\n2006 | Global Reach | Global Retail Export | Formed distribution partnerships across the US through Whole Foods Market nationwide and expanded to over 1,000 independent design retailers across Europe. | Whole Foods US Partner\n2020 | National Honor | Project Sahyog Relief | Ranked in India's top 50 COVID-19 last-mile emergency responders, providing community kitchens, emergency food, and hygiene kits for migrant waste pickers. | Top 50 National Relief";
  $milestoneItems = $parseLines($v('milestones_list', $defaultMilestones), '|', 5);

  $defaultSummary = "1997 – Present | 25+ Years Dedicated Service\n500+ Tons | Verified Plastic Diverted\n3,000+ | Waste Collectors Organized\n1,000+ | Global Retail Stockists";
  $summaryItems = $parseLines($v('summary_strip', $defaultSummary), '|', 2);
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
            <label class="form-label small fw-semibold">Paragraphs (one paragraph per line)</label>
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
            <input type="hidden" name="extra_data[hrp_points]" id="input_hrp_points" value="{{ $v('hrp_points', $defaultHrpPoints) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Key Highlights</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="hrpPoints">
                <i class="bi bi-plus-circle me-1"></i> Add Highlight
              </button>
            </div>
            <div id="hrpPointsRepeater" class="d-flex flex-column gap-2">
              @foreach($hrpItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Highlight #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-4">
                      <label class="form-label small fw-semibold mb-1">Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}">
                    </div>
                    <div class="col-md-8">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="1" value="{{ $item[1] }}">
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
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
            <input type="hidden" name="extra_data[values_list]" id="input_values_list" value="{{ $v('values_list', $defaultValues) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Core Values</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="valuesList">
                <i class="bi bi-plus-circle me-1"></i> Add Core Value
              </button>
            </div>
            <div id="valuesListRepeater" class="d-flex flex-column gap-2">
              @foreach($valueItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Value #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-4">
                      <label class="form-label small fw-semibold mb-1">Value Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}">
                    </div>
                    <div class="col-md-8">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="1" value="{{ $item[1] }}">
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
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
          <div class="mb-4">
            <input type="hidden" name="extra_data[paradigms_list]" id="input_paradigms_list" value="{{ $v('paradigms_list', $defaultParadigms) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Paradigm Cards</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="paradigmsList">
                <i class="bi bi-plus-circle me-1"></i> Add Paradigm
              </button>
            </div>
            <div id="paradigmsListRepeater" class="d-flex flex-column gap-2">
              @foreach($paradigmItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Paradigm #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <textarea class="form-control form-control-sm field-part" data-part="1" rows="2">{{ $item[1] }}</textarea>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Thematic Areas Intro</label>
            <textarea name="extra_data[thematic_intro]" class="form-control" rows="2">{{ $v('thematic_intro', "Conserve India's operational roadmap addresses four interrelated thematic domains to achieve holistic, durable community transformation:") }}</textarea>
          </div>
          <div>
            <input type="hidden" name="extra_data[thematic_list]" id="input_thematic_list" value="{{ $v('thematic_list', $defaultThematic) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Thematic Pillars</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="thematicList">
                <i class="bi bi-plus-circle me-1"></i> Add Pillar
              </button>
            </div>
            <div id="thematicListRepeater" class="d-flex flex-column gap-2">
              @foreach($thematicItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Pillar #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <textarea class="form-control form-control-sm field-part" data-part="1" rows="2">{{ $item[1] }}</textarea>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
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
            <label class="form-label small fw-semibold">Narrative Paragraphs (one paragraph per line)</label>
            <textarea name="extra_data[social_body]" class="form-control" rows="3">{{ $v('social_body', "Traditional non-profits depend on fleeting donor cycles; traditional businesses often exploit informal labor. Conserve India breaks both moulds by fusing patented material IP with grassroots cooperative manufacturing.\nBy establishing high-margin, design-driven upcycled export channels (Whole Foods Market, Lifaffa), revenue is continually reinvested into free artisan vocational training, worker healthcare, and community education centers.") }}</textarea>
          </div>
          <div>
            <input type="hidden" name="extra_data[blueprint_steps]" id="input_blueprint_steps" value="{{ $v('blueprint_steps', $defaultBlueprint) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Blueprint Steps</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="blueprintSteps">
                <i class="bi bi-plus-circle me-1"></i> Add Step
              </button>
            </div>
            <div id="blueprintStepsRepeater" class="d-flex flex-column gap-2">
              @foreach($blueprintItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Step #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-4">
                      <label class="form-label small fw-semibold mb-1">Step Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}">
                    </div>
                    <div class="col-md-8">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="1" value="{{ $item[1] }}">
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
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
          <div class="alert alert-light border small mb-0 d-flex align-items-center justify-content-between">
            <span>Team member cards (photos, names, roles, bios, social links) are managed in the dedicated <strong>Core Team</strong> module.</span>
            <a href="{{ route('admin.team-members.index') }}" class="btn btn-sm btn-outline-success text-nowrap ms-2">Manage Core Team &rarr;</a>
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

          <div class="mb-4">
            <input type="hidden" name="extra_data[milestones_list]" id="input_milestones_list" value="{{ $v('milestones_list', $defaultMilestones) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Timeline Cards</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="milestonesList">
                <i class="bi bi-plus-circle me-1"></i> Add Milestone
              </button>
            </div>
            <div id="milestonesListRepeater" class="d-flex flex-column gap-2">
              @foreach($milestoneItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Milestone #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-3">
                      <label class="form-label small fw-semibold mb-1">Year</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}" placeholder="e.g. 2003">
                    </div>
                    <div class="col-md-3">
                      <label class="form-label small fw-semibold mb-1">Badge</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="1" value="{{ $item[1] }}" placeholder="e.g. Patent Milestone">
                    </div>
                    <div class="col-md-3">
                      <label class="form-label small fw-semibold mb-1">Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="2" value="{{ $item[2] }}" placeholder="e.g. HRP Invention">
                    </div>
                    <div class="col-md-3">
                      <label class="form-label small fw-semibold mb-1">Footer Note</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="4" value="{{ $item[4] }}" placeholder="e.g. Patented IP Technology">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <textarea class="form-control form-control-sm field-part" data-part="3" rows="2">{{ $item[3] }}</textarea>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="mb-4">
            <input type="hidden" name="extra_data[summary_strip]" id="input_summary_strip" value="{{ $v('summary_strip', $defaultSummary) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Summary Strip Items</label>
              <button type="button" class="btn btn-sm btn-outline-success add-about-row-btn" data-target="summaryStrip">
                <i class="bi bi-plus-circle me-1"></i> Add Stat
              </button>
            </div>
            <div id="summaryStripRepeater" class="d-flex flex-column gap-2">
              @foreach($summaryItems as $idx => $item)
                <div class="p-3 rounded border bg-light about-repeater-row">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Stat #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
                  </div>
                  <div class="row g-2">
                    <div class="col-md-4">
                      <label class="form-label small fw-semibold mb-1">Value / Number</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}" placeholder="e.g. 500+ Tons">
                    </div>
                    <div class="col-md-8">
                      <label class="form-label small fw-semibold mb-1">Label</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="1" value="{{ $item[1] }}" placeholder="e.g. Verified Plastic Diverted">
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const twoPartRow = (label, titleLabel, descLabel, num, useTextarea = false) => `
    <div class="p-3 rounded border bg-light about-repeater-row">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">${label} #${num}</span>
        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
      </div>
      <div class="row g-2">
        <div class="${useTextarea ? 'col-12' : 'col-md-4'}">
          <label class="form-label small fw-semibold mb-1">${titleLabel}</label>
          <input type="text" class="form-control form-control-sm field-part" data-part="0" value="">
        </div>
        <div class="${useTextarea ? 'col-12' : 'col-md-8'}">
          <label class="form-label small fw-semibold mb-1">${descLabel}</label>
          ${useTextarea ? '<textarea class="form-control form-control-sm field-part" data-part="1" rows="2"></textarea>' : '<input type="text" class="form-control form-control-sm field-part" data-part="1" value="">'}
        </div>
      </div>
    </div>`;

  const aboutConfigs = {
    hrpPoints: {
      container: document.getElementById('hrpPointsRepeater'),
      hidden: document.getElementById('input_hrp_points'),
      sep: ': ',
      parts: 2,
      label: 'Highlight',
      template: (n) => twoPartRow('Highlight', 'Title', 'Description', n, false)
    },
    valuesList: {
      container: document.getElementById('valuesListRepeater'),
      hidden: document.getElementById('input_values_list'),
      sep: ': ',
      parts: 2,
      label: 'Value',
      template: (n) => twoPartRow('Value', 'Value Title', 'Description', n, false)
    },
    paradigmsList: {
      container: document.getElementById('paradigmsListRepeater'),
      hidden: document.getElementById('input_paradigms_list'),
      sep: ' | ',
      parts: 2,
      label: 'Paradigm',
      template: (n) => twoPartRow('Paradigm', 'Title', 'Description', n, true)
    },
    thematicList: {
      container: document.getElementById('thematicListRepeater'),
      hidden: document.getElementById('input_thematic_list'),
      sep: ' | ',
      parts: 2,
      label: 'Pillar',
      template: (n) => twoPartRow('Pillar', 'Title', 'Description', n, true)
    },
    blueprintSteps: {
      container: document.getElementById('blueprintStepsRepeater'),
      hidden: document.getElementById('input_blueprint_steps'),
      sep: ': ',
      parts: 2,
      label: 'Step',
      template: (n) => twoPartRow('Step', 'Step Title', 'Description', n, false)
    },
    milestonesList: {
      container: document.getElementById('milestonesListRepeater'),
      hidden: document.getElementById('input_milestones_list'),
      sep: ' | ',
      parts: 5,
      label: 'Milestone',
      template: (n) => `
        <div class="p-3 rounded border bg-light about-repeater-row">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Milestone #${n}</span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-about-row-btn"><i class="bi bi-trash"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Year</label><input type="text" class="form-control form-control-sm field-part" data-part="0" placeholder="e.g. 2003"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Badge</label><input type="text" class="form-control form-control-sm field-part" data-part="1" placeholder="e.g. Patent Milestone"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Title</label><input type="text" class="form-control form-control-sm field-part" data-part="2" placeholder="e.g. HRP Invention"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold mb-1">Footer Note</label><input type="text" class="form-control form-control-sm field-part" data-part="4" placeholder="e.g. Patented IP Technology"></div>
            <div class="col-12"><label class="form-label small fw-semibold mb-1">Description</label><textarea class="form-control form-control-sm field-part" data-part="3" rows="2"></textarea></div>
          </div>
        </div>`
    },
    summaryStrip: {
      container: document.getElementById('summaryStripRepeater'),
      hidden: document.getElementById('input_summary_strip'),
      sep: ' | ',
      parts: 2,
      label: 'Stat',
      template: (n) => twoPartRow('Stat', 'Value / Number', 'Label', n, false)
    }
  };

  function syncAboutRepeater(key) {
    const cfg = aboutConfigs[key];
    if (!cfg || !cfg.container || !cfg.hidden) return;
    const rows = cfg.container.querySelectorAll('.about-repeater-row');
    const lines = [];
    rows.forEach((row, idx) => {
      const badge = row.querySelector('.row-label');
      if (badge) badge.textContent = `${cfg.label} #${idx + 1}`;
      const vals = [];
      for (let i = 0; i < cfg.parts; i++) {
        const el = row.querySelector(`.field-part[data-part="${i}"]`);
        let clean = (el ? el.value : '').replace(/[\r\n]+/g, ' ').trim();
        if (cfg.sep.includes('|')) {
          clean = clean.replace(/\|/g, '/');
        } else if (cfg.sep.includes(':') && i === 0) {
          clean = clean.replace(/:/g, '-');
        }
        vals.push(clean);
      }
      if (vals.some(v => v !== '')) {
        lines.push(vals.join(cfg.sep));
      }
    });
    cfg.hidden.value = lines.join('\n');
  }

  Object.keys(aboutConfigs).forEach(key => {
    const cfg = aboutConfigs[key];
    if (!cfg.container) return;
    cfg.container.addEventListener('input', () => syncAboutRepeater(key));
    cfg.container.addEventListener('click', (e) => {
      const btn = e.target.closest('.remove-about-row-btn');
      if (btn) {
        btn.closest('.about-repeater-row')?.remove();
        syncAboutRepeater(key);
      }
    });
  });

  document.querySelectorAll('.add-about-row-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.target;
      const cfg = aboutConfigs[key];
      if (!cfg || !cfg.container) return;
      const count = cfg.container.querySelectorAll('.about-repeater-row').length + 1;
      cfg.container.insertAdjacentHTML('beforeend', cfg.template(count));
      syncAboutRepeater(key);
    });
  });

  const form = document.getElementById('aboutUsSectionsAccordion')?.closest('form');
  if (form) {
    form.addEventListener('submit', () => Object.keys(aboutConfigs).forEach(syncAboutRepeater));
  }
});
</script>
@endpush