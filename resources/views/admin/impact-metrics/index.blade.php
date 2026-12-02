@extends('admin.layouts.app')

@section('title', 'Verified Impact Metrics')
@section('page_heading', 'Verified Impact Metrics')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Verified Impact Counter</h5>
    <p class="text-muted small mb-0">Manage the numerical metrics displayed in the Verified Impact section on the homepage</p>
  </div>
  <a href="{{ route('admin.impact-metrics.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-lg me-1"></i> Add Metric
  </a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light small text-muted">
        <tr>
          <th style="width: 70px;">Order</th>
          <th>Figure</th>
          <th>Label &amp; Period</th>
          <th>Status</th>
          <th class="text-end" style="width: 130px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($metrics as $metric)
          <tr>
            <td class="fw-bold text-muted">#{{ $metric->order }}</td>
            <td>
              <span class="fw-bold fs-5 text-dark">{{ number_format($metric->value) }}{{ $metric->suffix }}</span>
              @if($metric->unit && !$metric->suffix)
                <span class="small text-success fw-semibold ms-1">{{ $metric->unit }}</span>
              @endif
            </td>
            <td>
              <div class="fw-semibold text-dark">{{ $metric->label }}</div>
              @if($metric->period)
                <span class="badge bg-light text-secondary border small">{{ $metric->period }}</span>
              @endif
            </td>
            <td>
              @if($metric->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Inactive</span>
              @endif
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.impact-metrics.edit', $metric->id) }}" class="btn btn-light border" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('admin.impact-metrics.destroy', $metric->id) }}" method="POST" onsubmit="return confirm('Delete this metric?');" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-light border text-danger" title="Delete">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center py-4 text-muted">No impact metrics added yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
