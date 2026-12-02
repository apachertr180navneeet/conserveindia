@php
  $v = fn(string $key, string $default = ''): string => array_key_exists($key, $extra) ? (string)($extra[$key] ?? '') : $default;
  $vis = $extra['visibility'] ?? [];
  $secToggles = [
    'contact_strip' => '1. Direct Contact Strip',
    'pathways' => '2. Action Pathway Cards',
    'partner' => '3. Partner With Conserve India',
    'testimonials' => '4. Partner Testimonials',
    'volunteer' => '5. Volunteer With Conserve India',
  ];

  $parseLines = function (?string $text, int $parts = 2): array {
    if (!$text) return [];
    $rows = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    return array_map(function ($line) use ($parts) {
      return array_pad(array_map('trim', explode('|', $line, $parts)), $parts, '');
    }, $rows);
  };

  $defaultPathways = "Contact Us | Direct message, showroom visits, media interviews, and general correspondence. | Send Inquiry | /contact-us\nVolunteer With Us | Lend your skills in design, photography, teaching, field surveys, or community health. | Volunteer Today | #volunteer\nPartner With Us | Corporate ESG, B2B wholesale, corporate gifting, waste audits, and institutional CSR. | Partner Details | #partner";
  $pathwaysItems = $parseLines($v('pathways_list', $defaultPathways), 4);

  $defaultPillars = "B2B Wholesale & Retail Export | Custom upcycled HRP collections, certified Fair Trade accessories for international boutiques and supermarkets.\nExtended Producer Responsibility (EPR) | Auditable, ethical plastic waste recovery verified with grassroots worker dignity and compliance filings.\nSustainable Corporate Gifting | Conference portfolios, eco-friendly laptop sleeves, and customized upcycled items with your brand story.";
  $pillarItems = $parseLines($v('partner_pillars', $defaultPillars), 2);

  $defaultAreas = "Design Mentorship | Help train youth and artisans in modern accessory patterns, cutting techniques & color matching.\nStorytelling & Media | Document field stories, capture photography of artisan hands, and assist with digital outreach.\nLiteracy & Tutoring | Teach basic Hindi/English, digital literacy, and smartphone skills to women recyclers and their children.\nHealth & Welfare Camps | Volunteer at community eye exams, tetanus immunization drives, and hygiene distribution days.";
  $areaItems = $parseLines($v('volunteer_areas', $defaultAreas), 2);
@endphp
<div class="border-top pt-4 mt-4 mb-4">
  <h6 class="fw-bold mb-1" style="color: var(--admin-forest);">Connect With Us Section Visibility (Show / Hide on Website)</h6>
  <p class="text-muted small mb-3">Turn sections on or off on the live Connect With Us page.</p>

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

  <h6 class="fw-bold mb-1" style="color: var(--admin-forest);">Connect With Us Dynamic Sections</h6>
  <p class="text-muted small mb-3">Edit every section of the Connect With Us page below.</p>

  <div class="accordion" id="connectSectionsAccordion">
    <!-- 1. Action Pathway Cards -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secPathways">
          1. Action Pathway Cards (Contact, Volunteer, Partner)
        </button>
      </h2>
      <div id="secPathways" class="accordion-collapse collapse show" data-bs-parent="#connectSectionsAccordion">
        <div class="accordion-body">
          <input type="hidden" name="extra_data[pathways_list]" id="input_pathways_list" value="{{ $v('pathways_list', $defaultPathways) }}">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="small text-muted">Manage the pathway cards shown at the top of the Connect With Us page.</span>
            <button type="button" class="btn btn-sm btn-outline-success" id="addPathwayBtn">
              <i class="bi bi-plus-circle me-1"></i> Add Card
            </button>
          </div>
          <div id="pathwaysRepeater" class="d-flex flex-column gap-3">
            @foreach($pathwaysItems as $idx => $pw)
              <div class="p-3 rounded border bg-light repeater-row" data-repeater="pathways">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Card #{{ $idx + 1 }}</span>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-row-btn" title="Remove Card">
                    <i class="bi bi-trash"></i> Remove
                  </button>
                </div>
                <div class="row g-2">
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Card Title</label>
                    <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $pw[0] }}" placeholder="e.g. Contact Us">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Button Text</label>
                    <input type="text" class="form-control form-control-sm field-part" data-part="2" value="{{ $pw[2] }}" placeholder="e.g. Send Inquiry">
                  </div>
                  <div class="col-md-4">
                    <label class="form-label small fw-semibold mb-1">Button Link</label>
                    <input type="text" class="form-control form-control-sm field-part" data-part="3" value="{{ $pw[3] }}" placeholder="e.g. /contact-us or #partner">
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1">Description</label>
                    <textarea class="form-control form-control-sm field-part" data-part="1" rows="2" placeholder="Short description for this card...">{{ $pw[1] }}</textarea>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Partner With Us -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secPartner">
          2. Partner With Conserve India (#partner)
        </button>
      </h2>
      <div id="secPartner" class="accordion-collapse collapse" data-bs-parent="#connectSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Section Tag</label>
              <input type="text" name="extra_data[partner_tag]" class="form-control" value="{{ $v('partner_tag', 'INSTITUTIONAL COLLABORATION') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[partner_title]" class="form-control" value="{{ $v('partner_title', 'Partner With Conserve India') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="extra_data[partner_desc]" class="form-control" rows="2">{{ $v('partner_desc', 'We collaborate with global retailers, forward-thinking brands, FMCG conglomerates, and philanthropic foundations to pioneer high-integrity circular ecosystems.') }}</textarea>
          </div>

          <div class="mb-3">
            <input type="hidden" name="extra_data[partner_pillars]" id="input_partner_pillars" value="{{ $v('partner_pillars', $defaultPillars) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Collaboration Pillars</label>
              <button type="button" class="btn btn-sm btn-outline-success" id="addPillarBtn">
                <i class="bi bi-plus-circle me-1"></i> Add Pillar
              </button>
            </div>
            <div id="pillarsRepeater" class="d-flex flex-column gap-2">
              @foreach($pillarItems as $idx => $pp)
                <div class="p-3 rounded border bg-light repeater-row" data-repeater="pillars">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Pillar #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-row-btn">
                      <i class="bi bi-trash"></i> Remove
                    </button>
                  </div>
                  <div class="row g-2">
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Pillar Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $pp[0] }}" placeholder="e.g. B2B Wholesale & Retail Export">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <textarea class="form-control form-control-sm field-part" data-part="1" rows="2" placeholder="Describe this collaboration pillar...">{{ $pp[1] }}</textarea>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Form Heading</label>
              <input type="text" name="extra_data[partner_form_title]" class="form-control" value="{{ $v('partner_form_title', 'Partnership Request') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Form Submit Button Text</label>
              <input type="text" name="extra_data[partner_form_btn]" class="form-control" value="{{ $v('partner_form_btn', 'Submit Partnership Request') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">CTA Button Text</label>
              <input type="text" name="extra_data[partner_cta]" class="form-control" value="{{ $v('partner_cta', 'Initiate a Partnership') }}">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">CTA Button Link</label>
              <input type="text" name="extra_data[partner_cta_link]" class="form-control" value="{{ $v('partner_cta_link', '/contact-us?topic=partner') }}" placeholder="e.g. /contact-us?topic=partner or https://...">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. Volunteer With Us -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secVolunteer">
          3. Volunteer With Conserve India (#volunteer)
        </button>
      </h2>
      <div id="secVolunteer" class="accordion-collapse collapse" data-bs-parent="#connectSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Section Tag</label>
              <input type="text" name="extra_data[volunteer_tag]" class="form-control" value="{{ $v('volunteer_tag', 'COMMUNITY PARTICIPATION') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[volunteer_title]" class="form-control" value="{{ $v('volunteer_title', 'Volunteer With Conserve India') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="extra_data[volunteer_desc]" class="form-control" rows="2">{{ $v('volunteer_desc', "Whether you are a student, designer, educator, photographer, or environmental enthusiast, your time and talent can create real-world impact for Delhi's waste-picking community.") }}</textarea>
          </div>

          <div class="mb-3">
            <input type="hidden" name="extra_data[volunteer_areas]" id="input_volunteer_areas" value="{{ $v('volunteer_areas', $defaultAreas) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Volunteer Areas</label>
              <button type="button" class="btn btn-sm btn-outline-success" id="addAreaBtn">
                <i class="bi bi-plus-circle me-1"></i> Add Area
              </button>
            </div>
            <div id="areasRepeater" class="d-flex flex-column gap-2">
              @foreach($areaItems as $idx => $va)
                <div class="p-3 rounded border bg-light repeater-row" data-repeater="areas">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Area #{{ $idx + 1 }}</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-row-btn">
                      <i class="bi bi-trash"></i> Remove
                    </button>
                  </div>
                  <div class="row g-2">
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Area Title</label>
                      <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $va[0] }}" placeholder="e.g. Design Mentorship">
                    </div>
                    <div class="col-12">
                      <label class="form-label small fw-semibold mb-1">Description</label>
                      <textarea class="form-control form-control-sm field-part" data-part="1" rows="2" placeholder="Describe how volunteers help in this area...">{{ $va[1] }}</textarea>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">CTA Button Text</label>
              <input type="text" name="extra_data[volunteer_cta]" class="form-control" value="{{ $v('volunteer_cta', 'Apply to Volunteer') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">CTA Button Link</label>
              <input type="text" name="extra_data[volunteer_cta_link]" class="form-control" value="{{ $v('volunteer_cta_link', '/contact-us?topic=volunteer') }}" placeholder="e.g. /contact-us?topic=volunteer or https://...">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Replace Volunteer Image (Optional)</label>
              <input type="file" name="extra_images[volunteer_image]" class="form-control" accept="image/*">
              <small class="text-muted">Current: <code>{{ $v('volunteer_image', 'assets/images/story-farming.jpg') }}</code></small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. Partner Testimonials Heading -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secTestimonials">
          4. Partner Testimonials Heading
        </button>
      </h2>
      <div id="secTestimonials" class="accordion-collapse collapse" data-bs-parent="#connectSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Section Tag</label>
              <input type="text" name="extra_data[testimonials_tag]" class="form-control" value="{{ $v('testimonials_tag', 'PARTNER TRUST') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[testimonials_title]" class="form-control" value="{{ $v('testimonials_title', 'What Our Collaborators Say') }}">
            </div>
          </div>
          <div>
            <label class="form-label small fw-semibold">Description</label>
            <input type="text" name="extra_data[testimonials_desc]" class="form-control" value="{{ $v('testimonials_desc', 'Endorsements from organizations working with Conserve India on fair trade and ethical upcycling.') }}">
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const configs = {
    pathways: {
      container: document.getElementById('pathwaysRepeater'),
      hidden: document.getElementById('input_pathways_list'),
      parts: 4,
      label: 'Card',
      template: (num) => `
        <div class="p-3 rounded border bg-light repeater-row" data-repeater="pathways">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Card #${num}</span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-row-btn" title="Remove Card">
              <i class="bi bi-trash"></i> Remove
            </button>
          </div>
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label small fw-semibold mb-1">Card Title</label>
              <input type="text" class="form-control form-control-sm field-part" data-part="0" value="" placeholder="e.g. Contact Us">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold mb-1">Button Text</label>
              <input type="text" class="form-control form-control-sm field-part" data-part="2" value="" placeholder="e.g. Send Inquiry">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold mb-1">Button Link</label>
              <input type="text" class="form-control form-control-sm field-part" data-part="3" value="" placeholder="e.g. /contact-us or #partner">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold mb-1">Description</label>
              <textarea class="form-control form-control-sm field-part" data-part="1" rows="2" placeholder="Short description for this card..."></textarea>
            </div>
          </div>
        </div>`
    },
    pillars: {
      container: document.getElementById('pillarsRepeater'),
      hidden: document.getElementById('input_partner_pillars'),
      parts: 2,
      label: 'Pillar',
      template: (num) => `
        <div class="p-3 rounded border bg-light repeater-row" data-repeater="pillars">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Pillar #${num}</span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-row-btn">
              <i class="bi bi-trash"></i> Remove
            </button>
          </div>
          <div class="row g-2">
            <div class="col-12">
              <label class="form-label small fw-semibold mb-1">Pillar Title</label>
              <input type="text" class="form-control form-control-sm field-part" data-part="0" value="" placeholder="e.g. B2B Wholesale & Retail Export">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold mb-1">Description</label>
              <textarea class="form-control form-control-sm field-part" data-part="1" rows="2" placeholder="Describe this collaboration pillar..."></textarea>
            </div>
          </div>
        </div>`
    },
    areas: {
      container: document.getElementById('areasRepeater'),
      hidden: document.getElementById('input_volunteer_areas'),
      parts: 2,
      label: 'Area',
      template: (num) => `
        <div class="p-3 rounded border bg-light repeater-row" data-repeater="areas">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Area #${num}</span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-row-btn">
              <i class="bi bi-trash"></i> Remove
            </button>
          </div>
          <div class="row g-2">
            <div class="col-12">
              <label class="form-label small fw-semibold mb-1">Area Title</label>
              <input type="text" class="form-control form-control-sm field-part" data-part="0" value="" placeholder="e.g. Design Mentorship">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold mb-1">Description</label>
              <textarea class="form-control form-control-sm field-part" data-part="1" rows="2" placeholder="Describe how volunteers help in this area..."></textarea>
            </div>
          </div>
        </div>`
    }
  };

  function syncRepeater(key) {
    const cfg = configs[key];
    if (!cfg || !cfg.container || !cfg.hidden) return;
    const rows = cfg.container.querySelectorAll('.repeater-row');
    const lines = [];
    rows.forEach((row, idx) => {
      const badge = row.querySelector('.row-label');
      if (badge) badge.textContent = `${cfg.label} #${idx + 1}`;
      const vals = [];
      for (let i = 0; i < cfg.parts; i++) {
        const el = row.querySelector(`.field-part[data-part="${i}"]`);
        const clean = (el ? el.value : '').replace(/[\r\n]+/g, ' ').replace(/\|/g, '/').trim();
        vals.push(clean);
      }
      if (vals.some(v => v !== '')) {
        lines.push(vals.join(' | '));
      }
    });
    cfg.hidden.value = lines.join('\n');
  }

  function syncAll() {
    Object.keys(configs).forEach(syncRepeater);
  }

  Object.keys(configs).forEach(key => {
    const cfg = configs[key];
    if (!cfg.container) return;
    cfg.container.addEventListener('input', () => syncRepeater(key));
    cfg.container.addEventListener('click', (e) => {
      const removeBtn = e.target.closest('.remove-row-btn');
      if (removeBtn) {
        const row = removeBtn.closest('.repeater-row');
        if (row) {
          row.remove();
          syncRepeater(key);
        }
      }
    });
  });

  const addButtons = {
    addPathwayBtn: 'pathways',
    addPillarBtn: 'pillars',
    addAreaBtn: 'areas'
  };

  Object.entries(addButtons).forEach(([btnId, key]) => {
    const btn = document.getElementById(btnId);
    if (!btn) return;
    btn.addEventListener('click', () => {
      const cfg = configs[key];
      const count = cfg.container.querySelectorAll('.repeater-row').length + 1;
      cfg.container.insertAdjacentHTML('beforeend', cfg.template(count));
      syncRepeater(key);
    });
  });

  const form = document.getElementById('connectSectionsAccordion')?.closest('form');
  if (form) {
    form.addEventListener('submit', syncAll);
  }
});
</script>
@endpush