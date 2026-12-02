@extends('admin.layouts.app')

@section('title', 'Global Partners')
@section('page_heading', 'Global Partners')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Global Partners</h5>
    <p class="text-muted small mb-0">Manage partner logos and verified links shown on the homepage</p>
  </div>
  <a href="{{ route('admin.partners.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-lg me-1"></i> Add Partner
  </a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light small text-muted">
        <tr>
          <th style="width: 70px;">Order</th>
          <th style="width: 130px;">Logo</th>
          <th>Partner Name &amp; Link</th>
          <th>Status</th>
          <th class="text-end" style="width: 130px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($partners as $partner)
          <tr>
            <td class="fw-bold text-muted">#{{ $partner->order }}</td>
            <td>
              <div class="rounded border bg-white p-2 d-flex align-items-center justify-content-center" style="width: 110px; height: 48px;">
                <img src="{{ asset('website/' . $partner->logo) }}" style="max-height: 34px; max-width: 94px; object-fit: contain;" alt="{{ $partner->name }}">
              </div>
            </td>
            <td>
              <div class="fw-bold text-dark">{{ $partner->name }}</div>
              @if($partner->url)
                <a href="{{ $partner->url }}" target="_blank" class="small text-muted text-decoration-none">{{ $partner->url }}</a>
              @else
                <span class="small text-muted">No external link</span>
              @endif
            </td>
            <td>
              @if($partner->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Inactive</span>
              @endif
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.partners.edit', $partner->id) }}" class="btn btn-light border" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" onsubmit="return confirm('Delete this partner?');" class="d-inline">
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
            <td colspan="5" class="text-center py-4 text-muted">No partners added yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
