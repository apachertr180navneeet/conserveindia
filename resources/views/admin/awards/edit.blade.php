@extends('admin.layouts.app')

@section('title', 'Edit Award')
@section('page_heading', 'Edit Award / Recognition')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Edit: {{ $award->title }}</h6>
        <a href="{{ route('admin.awards.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.awards.update', $award->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label class="form-label small fw-semibold">Award / Recognition Title *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $award->title) }}" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Awarding Organisation *</label>
            <input type="text" name="awarding_organisation" class="form-control" value="{{ old('awarding_organisation', $award->awarding_organisation) }}" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Year *</label>
              <input type="number" name="year" class="form-control" value="{{ old('year', $award->year) }}" min="1990" max="2100" required>
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Era Filter</label>
              <input type="text" name="era" class="form-control" value="{{ old('era', $award->era) }}">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Display Order</label>
              <input type="number" name="order" class="form-control" value="{{ old('order', $award->order) }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $award->is_active ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="is_active">Active on Site</label>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Short Description (Optional)</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $award->description) }}</textarea>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Change Photo / Certificate</label>
              <input type="file" name="image" class="form-control" accept="image/*">
            </div>
            @if($award->image)
              <div class="col-md-4 text-center">
                <label class="form-label small fw-semibold d-block text-start">Current Photo</label>
                <img src="{{ asset('website/' . $award->image) }}" class="rounded border" style="max-height: 80px;" alt="{{ $award->title }}">
              </div>
            @endif
          </div>
          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.awards.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Update Award</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
