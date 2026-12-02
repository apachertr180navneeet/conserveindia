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
          <label class="form-label small fw-semibold">Pathway Cards (Title | Description | Button Text | Link, one per line)</label>
          <textarea name="extra_data[pathways_list]" class="form-control" rows="4">{{ $v('pathways_list', "Contact Us | Direct message, showroom visits, media interviews, and general correspondence. | Send Inquiry | /contact-us\nVolunteer With Us | Lend your skills in design, photography, teaching, field surveys, or community health. | Volunteer Today | #volunteer\nPartner With Us | Corporate ESG, B2B wholesale, corporate gifting, waste audits, and institutional CSR. | Partner Details | #partner") }}</textarea>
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
            <label class="form-label small fw-semibold">Collaboration Pillars (Title | Description, one per line)</label>
            <textarea name="extra_data[partner_pillars]" class="form-control" rows="3">{{ $v('partner_pillars', "B2B Wholesale & Retail Export | Custom upcycled HRP collections, certified Fair Trade accessories for international boutiques and supermarkets.\nExtended Producer Responsibility (EPR) | Auditable, ethical plastic waste recovery verified with grassroots worker dignity and compliance filings.\nSustainable Corporate Gifting | Conference portfolios, eco-friendly laptop sleeves, and customized upcycled items with your brand story.") }}</textarea>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Form Heading</label>
              <input type="text" name="extra_data[partner_form_title]" class="form-control" value="{{ $v('partner_form_title', 'Partnership Request') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">CTA Button Text</label>
              <input type="text" name="extra_data[partner_cta]" class="form-control" value="{{ $v('partner_cta', 'Initiate a Partnership') }}">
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
            <label class="form-label small fw-semibold">Volunteer Areas (Title | Description, one per line)</label>
            <textarea name="extra_data[volunteer_areas]" class="form-control" rows="4">{{ $v('volunteer_areas', "Design Mentorship | Help train youth and artisans in modern accessory patterns, cutting techniques & color matching.\nStorytelling & Media | Document field stories, capture photography of artisan hands, and assist with digital outreach.\nLiteracy & Tutoring | Teach basic Hindi/English, digital literacy, and smartphone skills to women recyclers and their children.\nHealth & Welfare Camps | Volunteer at community eye exams, tetanus immunization drives, and hygiene distribution days.") }}</textarea>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">CTA Button Text</label>
              <input type="text" name="extra_data[volunteer_cta]" class="form-control" value="{{ $v('volunteer_cta', 'Apply to Volunteer') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Replace Volunteer Image (Optional)</label>
              <input type="file" name="extra_images[volunteer_image]" class="form-control" accept="image/*">
              <small class="text-muted">Current: <code>{{ $v('volunteer_image', 'assets/images/story-farming.jpg') }}</code></small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
