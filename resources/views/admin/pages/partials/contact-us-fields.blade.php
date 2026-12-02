@php
  $v = fn(string $key, string $default = ''): string => array_key_exists($key, $extra) ? (string)($extra[$key] ?? '') : $default;
  $vis = $extra['visibility'] ?? [];
  $secToggles = [
    'reassurance_badges' => '1. Header Reassurance Badges',
    'intent_cards' => '2. Quick Inquiry Intent Cards',
    'inquiry_form' => '3. Direct Inquiry Form',
    'hq_card' => '4. Headquarters & Innovation Lab Card',
    'retail_card' => '5. Direct Retail Card (Lifaffa)',
    'faq_card' => '6. Frequently Asked Questions (FAQ)',
  ];

  $parseLines = function (?string $text, int $parts = 2): array {
    if (!$text) return [];
    $rows = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    if ($parts === 1) return $rows;
    return array_map(function ($line) use ($parts) {
      return array_pad(array_map('trim', explode('|', $line, $parts)), $parts, '');
    }, $rows);
  };

  $defaultBadges = "Certified Fair Trade Ateliers\nDirect Response Within 24–48 Hours\nGlobal B2B Export Logistics (US, UK & EU)";
  $badgeItems = $parseLines($v('reassurance_badges', $defaultBadges), 1);

  $defaultIntents = "B2B Wholesale & Export | Upcycled bags, lifestyle accessories & patented HRP sheets for retailers. | B2B Wholesale & International Export\nCorporate Gifting | Custom-branded sustainable conference kits, laptop sleeves & gifts. | Corporate Gifting & Co-Branded Accessories\nWaste Audits & EPR | Campus audits, single-use plastic phaseout & ESG compliance advisory. | Sustainability Consulting, Waste Audits & EPR\nArtisan CSR Programs | Grassroots waste picker and refugee women livelihood incubation. | Artisan Capacity Building & CSR Collaboration";
  $intentItems = $parseLines($v('intent_cards', $defaultIntents), 3);

  $defaultSubjects = "B2B Wholesale & International Export\nCorporate Gifting & Co-Branded Accessories\nSustainability Consulting, Waste Audits & EPR\nArtisan Capacity Building & CSR Collaboration\nAcademic / Environmental Material Science\nPress, Media & General Inquiries";
  $subjectItems = $parseLines($v('subject_options', $defaultSubjects), 1);

  $defaultFaqs = "Can we order material swatches or HRP samples? | Yes. We dispatch physical sample swatch booklets showcasing various colors and textures of patented HRP sheets for fashion and corporate buyers.\nWhat are typical minimum order quantities (MOQs)? | For custom corporate gifting, our MOQs generally start at 50–100 units. For international wholesale export, orders typically start at 250 units per design.\nDo you provide Extended Producer Responsibility (EPR) reports? | Yes. Our consulting team performs certified solid waste audits and provides traceable material recovery documentation suitable for corporate ESG disclosures.";
  $faqItems = $parseLines($v('faq_list', $defaultFaqs), 2);
@endphp
<div class="border-top pt-4 mt-4 mb-4">
  <h6 class="fw-bold mb-1" style="color: var(--admin-forest);">Contact Us Section Visibility (Show / Hide on Website)</h6>
  <p class="text-muted small mb-3">Turn sections on or off on the live Contact Us page.</p>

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

  <h6 class="fw-bold mb-1" style="color: var(--admin-forest);">Contact Us Dynamic Sections</h6>
  <p class="text-muted small mb-3">Edit every section, card, button, and FAQ of the Contact Us page below.</p>

  <div class="accordion" id="contactUsSectionsAccordion">
    <!-- 1. Header Reassurance Badges -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secBadges">
          1. Header Reassurance Badges
        </button>
      </h2>
      <div id="secBadges" class="accordion-collapse collapse show" data-bs-parent="#contactUsSectionsAccordion">
        <div class="accordion-body">
          <input type="hidden" name="extra_data[reassurance_badges]" id="input_reassurance_badges" value="{{ $v('reassurance_badges', $defaultBadges) }}">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small text-muted">Badges displayed below the page lead text.</span>
            <button type="button" class="btn btn-sm btn-outline-success add-cu-row-btn" data-target="badges">
              <i class="bi bi-plus-circle me-1"></i> Add Badge
            </button>
          </div>
          <div id="badgesRepeater" class="d-flex flex-column gap-2">
            @foreach($badgeItems as $idx => $badge)
              <div class="input-group input-group-sm cu-repeater-row">
                <span class="input-group-text bg-light fw-semibold row-label">Badge #{{ $idx + 1 }}</span>
                <input type="text" class="form-control field-part" data-part="0" value="{{ $badge }}">
                <button type="button" class="btn btn-outline-danger remove-cu-row-btn"><i class="bi bi-trash"></i></button>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <!-- 2. Quick Inquiry Intent Cards -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secIntents">
          2. Quick Inquiry Intent Cards
        </button>
      </h2>
      <div id="secIntents" class="accordion-collapse collapse" data-bs-parent="#contactUsSectionsAccordion">
        <div class="accordion-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Section Small Label</label>
            <input type="text" name="extra_data[intent_label]" class="form-control" value="{{ $v('intent_label', 'Select Your Primary Interest') }}">
          </div>
          <input type="hidden" name="extra_data[intent_cards]" id="input_intent_cards" value="{{ $v('intent_cards', $defaultIntents) }}">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label small fw-semibold mb-0">Intent Cards</label>
            <button type="button" class="btn btn-sm btn-outline-success add-cu-row-btn" data-target="intents">
              <i class="bi bi-plus-circle me-1"></i> Add Intent Card
            </button>
          </div>
          <div id="intentsRepeater" class="d-flex flex-column gap-2">
            @foreach($intentItems as $idx => $item)
              <div class="p-3 rounded border bg-light cu-repeater-row">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Card #{{ $idx + 1 }}</span>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-cu-row-btn"><i class="bi bi-trash"></i> Remove</button>
                </div>
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1">Card Title</label>
                    <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $item[0] }}">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold mb-1">Selects Dropdown Option</label>
                    <input type="text" class="form-control form-control-sm field-part" data-part="2" value="{{ $item[2] }}" placeholder="Must match an Inquiry Subject Option">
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

    <!-- 3. Direct Inquiry Form -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secForm">
          3. Direct Inquiry Form
        </button>
      </h2>
      <div id="secForm" class="accordion-collapse collapse" data-bs-parent="#contactUsSectionsAccordion">
        <div class="accordion-body">
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Form Tag</label>
              <input type="text" name="extra_data[form_tag]" class="form-control" value="{{ $v('form_tag', 'DIRECT INQUIRY') }}">
            </div>
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Form Heading</label>
              <input type="text" name="extra_data[form_title]" class="form-control" value="{{ $v('form_title', 'Send a Message to Our Leadership') }}">
            </div>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Form Description</label>
              <textarea name="extra_data[form_desc]" class="form-control" rows="2">{{ $v('form_desc', 'Please provide project details, delivery expectations, or technical questions. Our directors review and respond to each inquiry personally.') }}</textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Submit Button Text</label>
              <input type="text" name="extra_data[form_btn]" class="form-control" value="{{ $v('form_btn', 'Submit Inquiry') }}">
            </div>
          </div>
          <div>
            <input type="hidden" name="extra_data[subject_options]" id="input_subject_options" value="{{ $v('subject_options', $defaultSubjects) }}">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Nature of Inquiry Dropdown Options</label>
              <button type="button" class="btn btn-sm btn-outline-success add-cu-row-btn" data-target="subjects">
                <i class="bi bi-plus-circle me-1"></i> Add Option
              </button>
            </div>
            <div id="subjectsRepeater" class="d-flex flex-column gap-2">
              @foreach($subjectItems as $idx => $opt)
                <div class="input-group input-group-sm cu-repeater-row">
                  <span class="input-group-text bg-light fw-semibold row-label">Option #{{ $idx + 1 }}</span>
                  <input type="text" class="form-control field-part" data-part="0" value="{{ $opt }}">
                  <button type="button" class="btn btn-outline-danger remove-cu-row-btn"><i class="bi bi-trash"></i></button>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. Headquarters & Retail -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secSidebar">
          4. Headquarters &amp; Direct Retail Cards
        </button>
      </h2>
      <div id="secSidebar" class="accordion-collapse collapse" data-bs-parent="#contactUsSectionsAccordion">
        <div class="accordion-body">
          <h6 class="small fw-bold text-uppercase text-muted mb-2">Headquarters &amp; Innovation Lab</h6>
          <div class="row g-3 mb-3">
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Badge</label>
              <input type="text" name="extra_data[hq_badge]" class="form-control" value="{{ $v('hq_badge', 'Headquarters & Innovation Lab') }}">
            </div>
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[hq_title]" class="form-control" value="{{ $v('hq_title', 'Conserve India Ateliers') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="extra_data[hq_desc]" class="form-control" rows="2">{{ $v('hq_desc', 'Our master production units, material thermocompression laboratories, and artisan training centers are based in the Delhi-NCR national capital region.') }}</textarea>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Atelier Visit Note</label>
              <input type="text" name="extra_data[hq_address_note]" class="form-control" value="{{ $v('hq_address_note', 'Atelier tours & visits welcome by prior appointment') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Operating Hours</label>
              <input type="text" name="extra_data[hq_hours]" class="form-control" value="{{ $v('hq_hours', 'Monday – Saturday: 9:30 AM – 6:30 PM IST') }}">
            </div>
          </div>

          <hr>
          <h6 class="small fw-bold text-uppercase text-muted mb-2">Direct Retail Card (Lifaffa)</h6>
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Tag</label>
              <input type="text" name="extra_data[retail_tag]" class="form-control" value="{{ $v('retail_tag', 'DIRECT RETAIL') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Badge</label>
              <input type="text" name="extra_data[retail_badge]" class="form-control" value="{{ $v('retail_badge', 'Consumer Orders') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Heading</label>
              <input type="text" name="extra_data[retail_title]" class="form-control" value="{{ $v('retail_title', 'Lifaffa by Conserve') }}">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="extra_data[retail_desc]" class="form-control" rows="2">{{ $v('retail_desc', 'Looking to purchase individual patented upcycled handbags, laptop folios, kitchen aprons, or home decor items for personal use? Visit our official e-commerce storefront.') }}</textarea>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Button Text</label>
              <input type="text" name="extra_data[retail_btn]" class="form-control" value="{{ $v('retail_btn', 'Shop Online at Lifaffa.com') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Button Link</label>
              <input type="text" name="extra_data[retail_link]" class="form-control" value="{{ $v('retail_link', 'https://www.lifaffa.com') }}">
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 5. Frequently Asked Questions -->
    <div class="accordion-item">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#secFaqs">
          5. Frequently Asked Questions (FAQ)
        </button>
      </h2>
      <div id="secFaqs" class="accordion-collapse collapse" data-bs-parent="#contactUsSectionsAccordion">
        <div class="accordion-body">
          <div class="mb-3">
            <label class="form-label small fw-semibold">FAQ Heading</label>
            <input type="text" name="extra_data[faq_title]" class="form-control" value="{{ $v('faq_title', 'Frequently Asked Questions') }}">
          </div>
          <input type="hidden" name="extra_data[faq_list]" id="input_faq_list" value="{{ $v('faq_list', $defaultFaqs) }}">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label small fw-semibold mb-0">FAQ Items</label>
            <button type="button" class="btn btn-sm btn-outline-success add-cu-row-btn" data-target="faqs">
              <i class="bi bi-plus-circle me-1"></i> Add FAQ
            </button>
          </div>
          <div id="faqsRepeater" class="d-flex flex-column gap-2">
            @foreach($faqItems as $idx => $faq)
              <div class="p-3 rounded border bg-light cu-repeater-row">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">FAQ #{{ $idx + 1 }}</span>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-cu-row-btn"><i class="bi bi-trash"></i> Remove</button>
                </div>
                <div class="row g-2">
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1">Question</label>
                    <input type="text" class="form-control form-control-sm field-part" data-part="0" value="{{ $faq[0] }}">
                  </div>
                  <div class="col-12">
                    <label class="form-label small fw-semibold mb-1">Answer</label>
                    <textarea class="form-control form-control-sm field-part" data-part="1" rows="2">{{ $faq[1] }}</textarea>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const cuConfigs = {
    badges: {
      container: document.getElementById('badgesRepeater'),
      hidden: document.getElementById('input_reassurance_badges'),
      parts: 1,
      label: 'Badge',
      template: (n) => `
        <div class="input-group input-group-sm cu-repeater-row">
          <span class="input-group-text bg-light fw-semibold row-label">Badge #${n}</span>
          <input type="text" class="form-control field-part" data-part="0" value="">
          <button type="button" class="btn btn-outline-danger remove-cu-row-btn"><i class="bi bi-trash"></i></button>
        </div>`
    },
    intents: {
      container: document.getElementById('intentsRepeater'),
      hidden: document.getElementById('input_intent_cards'),
      parts: 3,
      label: 'Card',
      template: (n) => `
        <div class="p-3 rounded border bg-light cu-repeater-row">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">Card #${n}</span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-cu-row-btn"><i class="bi bi-trash"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-md-6"><label class="form-label small fw-semibold mb-1">Card Title</label><input type="text" class="form-control form-control-sm field-part" data-part="0" value=""></div>
            <div class="col-md-6"><label class="form-label small fw-semibold mb-1">Selects Dropdown Option</label><input type="text" class="form-control form-control-sm field-part" data-part="2" value=""></div>
            <div class="col-12"><label class="form-label small fw-semibold mb-1">Description</label><textarea class="form-control form-control-sm field-part" data-part="1" rows="2"></textarea></div>
          </div>
        </div>`
    },
    subjects: {
      container: document.getElementById('subjectsRepeater'),
      hidden: document.getElementById('input_subject_options'),
      parts: 1,
      label: 'Option',
      template: (n) => `
        <div class="input-group input-group-sm cu-repeater-row">
          <span class="input-group-text bg-light fw-semibold row-label">Option #${n}</span>
          <input type="text" class="form-control field-part" data-part="0" value="">
          <button type="button" class="btn btn-outline-danger remove-cu-row-btn"><i class="bi bi-trash"></i></button>
        </div>`
    },
    faqs: {
      container: document.getElementById('faqsRepeater'),
      hidden: document.getElementById('input_faq_list'),
      parts: 2,
      label: 'FAQ',
      template: (n) => `
        <div class="p-3 rounded border bg-light cu-repeater-row">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-success bg-opacity-10 text-success fw-semibold row-label">FAQ #${n}</span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 remove-cu-row-btn"><i class="bi bi-trash"></i> Remove</button>
          </div>
          <div class="row g-2">
            <div class="col-12"><label class="form-label small fw-semibold mb-1">Question</label><input type="text" class="form-control form-control-sm field-part" data-part="0" value=""></div>
            <div class="col-12"><label class="form-label small fw-semibold mb-1">Answer</label><textarea class="form-control form-control-sm field-part" data-part="1" rows="2"></textarea></div>
          </div>
        </div>`
    }
  };

  function syncCuRepeater(key) {
    const cfg = cuConfigs[key];
    if (!cfg || !cfg.container || !cfg.hidden) return;
    const rows = cfg.container.querySelectorAll('.cu-repeater-row');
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
        lines.push(cfg.parts === 1 ? vals[0] : vals.join(' | '));
      }
    });
    cfg.hidden.value = lines.join('\n');
  }

  Object.keys(cuConfigs).forEach(key => {
    const cfg = cuConfigs[key];
    if (!cfg.container) return;
    cfg.container.addEventListener('input', () => syncCuRepeater(key));
    cfg.container.addEventListener('click', (e) => {
      const btn = e.target.closest('.remove-cu-row-btn');
      if (btn) {
        btn.closest('.cu-repeater-row')?.remove();
        syncCuRepeater(key);
      }
    });
  });

  document.querySelectorAll('.add-cu-row-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.target;
      const cfg = cuConfigs[key];
      if (!cfg || !cfg.container) return;
      const count = cfg.container.querySelectorAll('.cu-repeater-row').length + 1;
      cfg.container.insertAdjacentHTML('beforeend', cfg.template(count));
      syncCuRepeater(key);
    });
  });

  const form = document.getElementById('contactUsSectionsAccordion')?.closest('form');
  if (form) {
    form.addEventListener('submit', () => Object.keys(cuConfigs).forEach(syncCuRepeater));
  }
});
</script>
@endpush