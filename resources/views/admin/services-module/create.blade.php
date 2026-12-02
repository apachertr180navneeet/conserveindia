@extends('admin.layouts.app')

@section('title', 'Add Service Item')
@section('page_heading', 'Add Service Item')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Create Service Item (Heading, Description &amp; Multiple Images)</h6>
        <a href="{{ route('admin.services-module.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        @if($categories->isEmpty())
          <div class="alert alert-warning">
            Please create at least one <strong>Category</strong> first on the <a href="{{ route('admin.services-module.index', ['tab' => 'categories']) }}">Categories tab</a>.
          </div>
        @endif

        <form action="{{ route('admin.services-module.items.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Category *</label>
              <select name="service_category_id" id="serviceCategorySelect" class="form-select" required>
                <option value="" disabled selected>Select Category</option>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ (string) old('service_category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Subcategory (Optional)</label>
              <select name="service_subcategory_id" id="serviceSubcategorySelect" class="form-select">
                <option value="">-- None --</option>
                @foreach($categories as $cat)
                  @foreach($cat->subcategories as $sub)
                    <option value="{{ $sub->id }}" data-category="{{ $cat->id }}" {{ (string) old('service_subcategory_id') === (string) $sub->id ? 'selected' : '' }}>
                      {{ $sub->name }}
                    </option>
                  @endforeach
                @endforeach
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Heading *</label>
            <input type="text" name="heading" class="form-control" value="{{ old('heading') }}" required placeholder="e.g. Corporate Waste Audits & EPR">
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Detailed description of this service item...">{{ old('description') }}</textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Multiple Images (Select 1 or more photos)</label>
            <input type="file" name="images[]" id="serviceImagesInput" class="form-control" accept="image/*" multiple>
            <small class="text-muted">You can select multiple JPG/PNG/WEBP files at once.</small>
            <div id="serviceImagesPreview" class="row g-2 mt-2"></div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Display Order</label>
              <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                <label class="form-check-label small fw-semibold" for="is_active">Active on Website</label>
              </div>
            </div>
          </div>

          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.services-module.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Save Service Item</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const catSelect = document.getElementById('serviceCategorySelect');
  const subSelect = document.getElementById('serviceSubcategorySelect');
  const allSubOptions = Array.from(subSelect.querySelectorAll('option[data-category]'));

  function filterSubcategories() {
    const selectedCat = catSelect.value;
    const currentSub = subSelect.value;
    allSubOptions.forEach(opt => {
      const match = !selectedCat || opt.dataset.category === selectedCat;
      opt.hidden = !match;
      opt.disabled = !match;
      if (!match && opt.value === currentSub) {
        subSelect.value = '';
      }
    });
  }

  catSelect.addEventListener('change', filterSubcategories);
  filterSubcategories();

  const imgInput = document.getElementById('serviceImagesInput');
  const preview = document.getElementById('serviceImagesPreview');
  imgInput.addEventListener('change', function () {
    preview.innerHTML = '';
    Array.from(this.files).forEach(file => {
      const reader = new FileReader();
      reader.onload = (e) => {
        preview.insertAdjacentHTML('beforeend', `
          <div class="col-6 col-md-3">
            <div class="border rounded overflow-hidden" style="height: 100px;">
              <img src="${e.target.result}" class="w-100 h-100 object-fit-cover">
            </div>
          </div>`);
      };
      reader.readAsDataURL(file);
    });
  });
});
</script>
@endpush
