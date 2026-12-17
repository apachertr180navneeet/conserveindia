@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page_heading', 'Website Settings & Configuration')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-10">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0" style="color: var(--admin-forest);">General Website Settings</h6>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-4 p-3 rounded-3 border bg-light">
            <label class="form-label small fw-semibold d-block">Website Brand Logo</label>
            @php
              $currentLogo = !empty($settings['site_logo'])
                ? (Str::startsWith($settings['site_logo'], 'http') ? $settings['site_logo'] : asset('website/' . ltrim($settings['site_logo'], '/')))
                : asset('website/assets/images/conserve-logo.png');
            @endphp
            <div class="d-flex flex-wrap align-items-center gap-3 mb-2">
              <div class="p-2 bg-white border rounded">
                <img src="{{ $currentLogo }}" alt="Current Site Logo" style="height: 48px; width: auto; object-fit: contain;">
              </div>
              <div class="flex-grow-1" style="min-width: 240px;">
                <input type="file" name="site_logo" class="form-control form-control-sm" accept="image/*">
                <div class="form-text small">Upload a PNG/SVG/JPG logo (max 5 MB). Shown in the website header and footer.</div>
              </div>
            </div>
            @if(!empty($settings['site_logo']) && $settings['site_logo'] !== 'assets/images/conserve-logo.png')
              <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" name="reset_logo" id="reset_logo" value="1">
                <label class="form-check-label small text-danger" for="reset_logo">Reset to default Conserve India logo</label>
              </div>
            @endif

            <div class="row g-3 mt-2 pt-2 border-top">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Header Logo Height (px)</label>
                <input type="number" name="site_logo_height" class="form-control form-control-sm" min="20" max="160" value="{{ old('site_logo_height', $settings['site_logo_height'] ?? 46) }}">
                <div class="form-text small">Default: 46px (width adjusts automatically).</div>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Footer Logo Height (px)</label>
                <input type="number" name="footer_logo_height" class="form-control form-control-sm" min="20" max="180" value="{{ old('footer_logo_height', $settings['footer_logo_height'] ?? 50) }}">
                <div class="form-text small">Default: 50px (width adjusts automatically).</div>
              </div>
            </div>

            <div class="mt-3 pt-3 border-top">
              <label class="form-label small fw-semibold d-block">Website Favicon</label>
              @php
                $currentFavicon = !empty($settings['site_favicon'])
                  ? (Str::startsWith($settings['site_favicon'], 'http') ? $settings['site_favicon'] : asset('website/' . ltrim($settings['site_favicon'], '/')))
                  : $currentLogo;
              @endphp
              <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="p-2 bg-white border rounded">
                  <img src="{{ $currentFavicon }}" alt="Current Favicon" style="height: 32px; width: 32px; object-fit: contain;">
                </div>
                <div class="flex-grow-1" style="min-width: 240px;">
                  <input type="file" name="site_favicon" class="form-control form-control-sm" accept=".ico,.png,.svg,.jpg,.jpeg,.webp">
                  <div class="form-text small">Upload a square PNG/ICO/SVG favicon (max 2 MB). Defaults to the site logo if not set.</div>
                </div>
              </div>
              @if(!empty($settings['site_favicon']))
                <div class="form-check mt-1">
                  <input class="form-check-input" type="checkbox" name="reset_favicon" id="reset_favicon" value="1">
                  <label class="form-check-label small text-danger" for="reset_favicon">Reset favicon to default</label>
                </div>
              @endif
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Website Title</label>
              <input type="text" name="site_title" class="form-control" value="{{ old('site_title', $settings['site_title'] ?? 'Conserve India') }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Official Contact Email</label>
              <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $settings['contact_email'] ?? 'info@conserveindia.org') }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Contact Phone Number</label>
              <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $settings['contact_phone'] ?? '+91 98100 12345') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Headquarters / Physical Address</label>
              <input type="text" name="contact_address" class="form-control" value="{{ old('contact_address', $settings['contact_address'] ?? 'Conserve HRP, New Delhi, India') }}">
            </div>
          </div>

          <h6 class="fw-bold pb-2 border-bottom mb-3" style="color: var(--admin-forest);">About Us &amp; Impact Figures</h6>
          <div class="mb-4">
            <label class="form-label small fw-semibold">About Us Editorial Intro Lead</label>
            <textarea name="about_intro_lead" class="form-control" rows="3" placeholder="Conserve India operates at the intersection of environmental conservation and social justice...">{{ old('about_intro_lead', $settings['about_intro_lead'] ?? 'Conserve India operates at the intersection of environmental conservation and social justice—diverting urban plastic waste while empowering marginalized waste pickers and refugee women with dignified, employable opportunities.') }}</textarea>
            <small class="text-muted">Displayed prominently under the page title on the About Us page.</small>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Plastic Diverted</label>
              <input type="text" name="impact_plastic_tons" class="form-control" value="{{ old('impact_plastic_tons', $settings['impact_plastic_tons'] ?? '500+ Tons') }}" placeholder="500+ Tons">
              <small class="text-muted">Landfill diversion stat</small>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Ragpickers Organized</label>
              <input type="text" name="impact_ragpickers" class="form-control" value="{{ old('impact_ragpickers', $settings['impact_ragpickers'] ?? '3,000+') }}" placeholder="3,000+">
              <small class="text-muted">Waste collectors count</small>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Women Recyclers Trained</label>
              <input type="text" name="impact_women_trained" class="form-control" value="{{ old('impact_women_trained', $settings['impact_women_trained'] ?? '100+') }}" placeholder="100+">
              <small class="text-muted">Women empowered</small>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Retail Partners Worldwide</label>
              <input type="text" name="impact_retail_partners" class="form-control" value="{{ old('impact_retail_partners', $settings['impact_retail_partners'] ?? '1,000+') }}" placeholder="1,000+">
              <small class="text-muted">Export stockists</small>
            </div>
          </div>

          <h6 class="fw-bold pb-2 border-bottom mb-3" style="color: var(--admin-forest);">Social Media Links</h6>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-facebook text-primary me-1"></i> Facebook URL</label>
              <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-instagram text-danger me-1"></i> Instagram URL</label>
              <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}">
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold"><i class="bi bi-linkedin text-info me-1"></i> LinkedIn URL</label>
              <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $settings['linkedin_url'] ?? '') }}">
            </div>
          </div>

          <div class="text-end border-top pt-3">
            <button type="submit" class="btn btn-admin-forest px-4">
              <i class="bi bi-save me-1"></i> Save Settings
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Change / Reset CMS Password -->
    <div class="admin-card mt-4" id="change-password">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0" style="color: var(--admin-forest);"><i class="bi bi-shield-lock me-1"></i> Reset / Change CMS Password</h6>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.settings.password') }}" method="POST">
          @csrf
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Current Password *</label>
              <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required placeholder="Enter current password">
              @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">New Password *</label>
              <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" placeholder="Minimum 8 characters">
              @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Confirm New Password *</label>
              <input type="password" name="password_confirmation" class="form-control" required minlength="8" placeholder="Re-enter new password">
            </div>
          </div>
          <div class="text-end border-top pt-3">
            <button type="submit" class="btn btn-admin-forest px-4">
              <i class="bi bi-key me-1"></i> Update CMS Password
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

