@extends('admin.layouts.app')

@section('title', 'Add Team Member')
@section('page_heading', 'Add Core Team Member')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">New Team Member</h6>
        <a href="{{ route('admin.team-members.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.team-members.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Full Name *</label>
              <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Role / Designation *</label>
              <input type="text" name="role" class="form-control" value="{{ old('role') }}" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Short Bio</label>
            <textarea name="bio" class="form-control" rows="3">{{ old('bio') }}</textarea>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">LinkedIn URL (Optional)</label>
              <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Instagram URL (Optional)</label>
              <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url') }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Email (Optional)</label>
              <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Profile Photo (Optional)</label>
              <input type="file" name="photo" class="form-control" accept="image/*">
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
          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.team-members.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Save Team Member</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
