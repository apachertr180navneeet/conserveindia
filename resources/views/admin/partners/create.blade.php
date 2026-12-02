@extends('admin.layouts.app')

@section('title', 'Add Partner')
@section('page_heading', 'Add Global Partner')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">New Global Partner</h6>
        <a href="{{ route('admin.partners.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label class="form-label small fw-semibold">Partner Organisation Name *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Official Website URL (Optional)</label>
              <input type="url" name="url" class="form-control" value="{{ old('url') }}" placeholder="https://example.org/">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Display Order</label>
              <input type="number" name="order" class="form-control" value="{{ old('order', 0) }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                <label class="form-check-label small fw-semibold" for="is_active">Active on Site</label>
              </div>
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold">Official Logo (SVG / Transparent PNG) *</label>
            <input type="file" name="logo" class="form-control" accept=".svg,.png,.jpg,.jpeg,.webp" required>
          </div>
          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.partners.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Save Partner</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
