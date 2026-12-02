@extends('admin.layouts.app')

@section('title', 'Edit Partner')
@section('page_heading', 'Edit Global Partner')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Edit Partner: {{ $partner->name }}</h6>
        <a href="{{ route('admin.partners.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label class="form-label small fw-semibold">Partner Organisation Name *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $partner->name) }}" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Official Website URL (Optional)</label>
              <input type="url" name="url" class="form-control" value="{{ old('url', $partner->url) }}">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Display Order</label>
              <input type="number" name="order" class="form-control" value="{{ old('order', $partner->order) }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $partner->is_active ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="is_active">Active on Site</label>
              </div>
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Replace Logo (Optional)</label>
              <input type="file" name="logo" class="form-control" accept=".svg,.png,.jpg,.jpeg,.webp">
            </div>
            <div class="col-md-4 text-center">
              <label class="form-label small fw-semibold d-block text-start">Current Logo</label>
              <div class="rounded border bg-white p-2 d-inline-flex align-items-center justify-content-center" style="width: 130px; height: 60px;">
                <img src="{{ asset('website/' . $partner->logo) }}" style="max-height: 44px; max-width: 110px; object-fit: contain;" alt="{{ $partner->name }}">
              </div>
            </div>
          </div>
          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.partners.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Update Partner</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
