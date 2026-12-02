@extends('admin.layouts.app')

@section('title', 'Add Impact Metric')
@section('page_heading', 'Add Impact Metric')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h6 class="fw-bold mb-0">New Verified Impact Metric</h6>
        <a href="{{ route('admin.impact-metrics.index') }}" class="btn btn-sm btn-outline-secondary">Back to List</a>
      </div>
      <div class="admin-card-body">
        <form action="{{ route('admin.impact-metrics.store') }}" method="POST">
          @csrf
          <div class="row g-3 mb-3">
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Numeric Value *</label>
              <input type="number" name="value" class="form-control" value="{{ old('value') }}" min="0" placeholder="e.g. 360" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Suffix (Optional)</label>
              <input type="text" name="suffix" class="form-control" value="{{ old('suffix') }}" placeholder="e.g. % or +">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Unit Label (Optional)</label>
              <input type="text" name="unit" class="form-control" value="{{ old('unit') }}" placeholder="e.g. Tonnes, kg / year">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Metric Label *</label>
            <input type="text" name="label" class="form-control" value="{{ old('label') }}" placeholder="e.g. Tonnes of plastic upcycled to date" required>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Period / Category Badge</label>
              <input type="text" name="period" class="form-control" value="{{ old('period') }}" placeholder="e.g. Cumulative Impact">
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
            <a href="{{ route('admin.impact-metrics.index') }}" class="btn btn-light border me-2">Cancel</a>
            <button type="submit" class="btn btn-admin-forest">Save Metric</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
