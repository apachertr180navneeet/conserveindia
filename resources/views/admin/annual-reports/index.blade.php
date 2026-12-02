@extends('admin.layouts.app')

@section('title', 'Annual Reports')
@section('page_heading', 'Annual Reports')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Annual Reports</h5>
    <p class="text-muted small mb-0">Upload and manage downloadable PDF annual reports shown on /annual-reports</p>
  </div>
  <a href="{{ route('admin.annual-reports.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-lg me-1"></i> Upload Report
  </a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light small text-muted">
        <tr>
          <th>Financial Year</th>
          <th>Report Title</th>
          <th>PDF File &amp; Size</th>
          <th>Status</th>
          <th class="text-end" style="width: 150px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($reports as $report)
          <tr>
            <td class="fw-bold">{{ $report->financial_year }}</td>
            <td>
              <div class="fw-bold text-dark">{{ $report->title }}</div>
              @if($report->description)
                <div class="text-muted small">{{ Str::limit($report->description, 80) }}</div>
              @endif
            </td>
            <td class="small">
              <a href="{{ asset('website/' . $report->file_path) }}" target="_blank" class="text-decoration-none">
                <i class="bi bi-file-earmark-pdf text-danger me-1"></i>{{ $report->download_filename ?: basename($report->file_path) }}
              </a>
              @if($report->file_size)
                <span class="text-muted ms-1">({{ $report->file_size }})</span>
              @endif
            </td>
            <td>
              @if($report->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Inactive</span>
              @endif
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.annual-reports.edit', $report->id) }}" class="btn btn-light border" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('admin.annual-reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Delete this annual report?');" class="d-inline">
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
            <td colspan="5" class="text-center py-4 text-muted">No annual reports uploaded yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
