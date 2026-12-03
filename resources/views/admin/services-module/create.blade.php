@extends('admin.layouts.app')

@section('title', 'Add Service')
@section('page_heading', 'Add Service')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Create Service (Heading, Description &amp; Multiple Images)</h6>
        <a href="{{ route('admin.services-module.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.services-module.items.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Heading *</label>
              <input type="text" name="heading" id="itemHeadingInput" class="form-control" value="{{ old('heading') }}" required placeholder="e.g. Consulting & Advisory">
            </div>
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Slug (Auto-generated if blank)</label>
              <input type="text" name="slug" id="itemSlugInput" class="form-control" value="{{ old('slug') }}" placeholder="e.g. consulting-advisory">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="description" class="form-control js-ckeditor" rows="4" placeholder="Detailed description of this service...">{{ old('description') }}</textarea>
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
            <button type="submit" class="btn btn-admin-forest">Save Service</button>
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
  const headingInput = document.getElementById('itemHeadingInput');
  const slugInput = document.getElementById('itemSlugInput');
  let slugEdited = slugInput.value.trim() !== '';
  slugInput.addEventListener('input', () => { slugEdited = slugInput.value.trim() !== ''; });
  headingInput.addEventListener('input', () => {
    if (!slugEdited) {
      slugInput.value = headingInput.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }
  });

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
