@extends('admin.layouts.app')

@section('title', 'Awards & Recognitions')
@section('page_heading', 'Awards & Recognitions')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Awards &amp; Recognitions</h5>
    <p class="text-muted small mb-0">Manage awards, honours, and certificates shown on /awards-and-recognitions</p>
  </div>
  <a href="{{ route('admin.awards.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-lg me-1"></i> Add Award
  </a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light small text-muted">
        <tr>
          <th style="width: 80px;">Year</th>
          <th style="width: 90px;">Image</th>
          <th>Award Title &amp; Organisation</th>
          <th>Era</th>
          <th>Status</th>
          <th class="text-end" style="width: 130px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($awards as $award)
          <tr>
            <td class="fw-bold">{{ $award->year }}</td>
            <td>
              @if($award->image)
                <div class="rounded border overflow-hidden" style="width: 72px; height: 48px;">
                  <img src="{{ asset('website/' . $award->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $award->title }}">
                </div>
              @else
                <span class="text-muted small">&mdash;</span>
              @endif
            </td>
            <td>
              <div class="fw-bold text-dark">{{ $award->title }}</div>
              <div class="text-muted small">{{ $award->awarding_organisation }}</div>
            </td>
            <td class="small"><code>{{ $award->era }}</code></td>
            <td>
              @if($award->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Inactive</span>
              @endif
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.awards.edit', $award->id) }}" class="btn btn-light border" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('admin.awards.destroy', $award->id) }}" method="POST" onsubmit="return confirm('Delete this award?');" class="d-inline">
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
            <td colspan="6" class="text-center py-4 text-muted">No awards added yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
