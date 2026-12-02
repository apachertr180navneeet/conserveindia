@extends('admin.layouts.app')

@section('title', 'Edit Annual Report')
@section('page_heading', 'Edit Annual Report')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">Edit: {{ $annualReport->title }}</h6>
        <a href="{{ route('admin.annual-reports.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.annual-reports.update', $annualReport->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="mb-3">
            <label class="form-label small fw-semibold">Report Title *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $annualReport->title) }}" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Financial Year *</label>
              <input type="text" name="financial_year" class="form-control" value="{{ old('financial_year', $annualReport->financial_year) }}" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Sort Year *</label>
              <input type="number" name="reporting_year" class="form-control" value="{{ old('reporting_year', $annualReport->reporting_year) }}" min="1990" max="2100" required>
            </div>
            <div class="col-md-4 d-flex align-items-end">
              <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ $annualReport->is_active ? 'checked' : '' }}>
                <label class="form-check-label small fw-semibold" for="is_active">Active on Site</label>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Short Description (Optional)</label>
            <textarea name="description" class="form-control" rows="2">{{ old('description', $annualReport->description) }}</textarea>
          </div>
          <div class="mb-4">
            <label class="form-label small fw-semibold">Replace PDF Document (Optional)</label>
            <input type="file" name="pdf_file" class="form-control" accept="application/pdf">
            <small class="text-muted">Current file: <a href="{{ asset('website/' . $annualReport->file_path) }}" target="_blank">{{ $annualReport->download_filename ?: basename($annualReport->file_path) }}</a></small>
          </div>
          <div class="text-end border-top pt-3">
            <a href="{{ route('admin.annual-reports.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Update Report</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
