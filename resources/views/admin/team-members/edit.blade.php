@extends('admin.layouts.app')

@section('title', 'Edit Team Member')
@section('page_heading', 'Edit Core Team Member')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Edit: {{ $teamMember->name }}</h6>
        <a href="{{ route('admin.team-members.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.team-members.update', $teamMember->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Full Name *</label>
              <input type="text" name="name" class="form-control" value="{{ old('name', $teamMember->name) }}" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Role / Designation *</label>
              <input type="text" name="role" class="form-control" value="{{ old('role', $teamMember->role) }}" required>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Short Bio</label>
            <textarea name="bio" class="form-control" rows="3">{{ old('bio', $teamMember->bio) }}</textarea>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">LinkedIn URL (Optional)</label>
              <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $teamMember->linkedin_url) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Instagram URL (Optional)</label>
              <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $teamMember->instagram_url) }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Email (Optional)</label>
              <input type="email" name="email" class="form-control" value="{{ old('email', $teamMember->email) }}">
            </div>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Replace Photo (Optional)</label>
              <input type="file" name="photo" class="form-control" accept="image/*">
              @if($teamMember->photo)
                <div class="form-check mt-2">
                  <input class="form-check-input" type="checkbox" name="remove_photo" id="remove_photo" value="1">
                  <label class="form-check-label small text-danger" for="remove_photo">Remove current photo</label>
                </div>
              @endif
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Display Order</label>
              <input type="number" name="order" class="form-control" value="{{ old('order', $teamMember->order) }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $teamMember->is_active ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="is_active">Active on Site</label>
              </div>
            </div>
          </div>
          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.team-members.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Update Team Member</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
