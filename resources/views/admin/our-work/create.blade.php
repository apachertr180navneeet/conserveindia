@extends('admin.layouts.app')

@section('title', 'Add Work Item')
@section('page_heading', 'Add Our Work Item')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Create Work Item (Heading, Description &amp; Multiple Images)</h6>
        <a href="{{ route('admin.our-work.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        @if($categories->isEmpty())
          <div class="alert alert-warning">
            Please create at least one <strong>Category</strong> first on the <a href="{{ route('admin.our-work.index', ['tab' => 'categories']) }}">Categories tab</a>.
          </div>
        @endif

        <form action="{{ route('admin.our-work.items.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          @php
            $selectedCatIds = collect(old('work_category_ids', []))->map(fn ($id) => (int) $id)->all();
          @endphp
          <div class="mb-3">
            <label class="form-label small fw-semibold">Categories * <span class="text-muted fw-normal">(select one or more)</span></label>
            <div class="border rounded p-3 bg-light-subtle" style="max-height: 200px; overflow-y: auto;">
              <div class="row g-2">
                @foreach($categories as $cat)
                  <div class="col-md-6">
                    <div class="form-check">
                      <input class="form-check-input work-cat-checkbox" type="checkbox" name="work_category_ids[]" value="{{ $cat->id }}" id="cat_create_{{ $cat->id }}" {{ in_array($cat->id, $selectedCatIds, true) ? 'checked' : '' }}>
                      <label class="form-check-label small" for="cat_create_{{ $cat->id }}">{{ $cat->name }}</label>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
            @error('work_category_ids')
              <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-7">
              <label class="form-label small fw-semibold">Heading *</label>
              <input type="text" name="heading" id="itemHeadingInput" class="form-control" value="{{ old('heading') }}" required placeholder="e.g. Akseer Women Artisan Studio">
            </div>
            <div class="col-md-5">
              <label class="form-label small fw-semibold">Slug (Auto-generated if blank)</label>
              <input type="text" name="slug" id="itemSlugInput" class="form-control" value="{{ old('slug') }}" placeholder="e.g. akseer-women-artisan-studio">
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="description" class="form-control js-ckeditor" rows="4" placeholder="Detailed description of this work item...">{{ old('description') }}</textarea>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Multiple Images (Select 1 or more photos)</label>
            <input type="file" name="images[]" id="workImagesInput" class="form-control" accept="image/*" multiple>
            <small class="text-muted">You can select multiple JPG/PNG/WEBP files at once.</small>
            <div id="workImagesPreview" class="row g-2 mt-2"></div>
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
            <a href="{{ route('admin.our-work.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Save Work Item</button>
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

  const imgInput = document.getElementById('workImagesInput');
  const preview = document.getElementById('workImagesPreview');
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
