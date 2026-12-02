@extends('admin.layouts.app')

@section('title', 'Services Management')
@section('page_heading', 'Services Management')

@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Services</h5>
    <p class="text-muted small mb-0">Manage Services with Heading, Description, and Multiple Images.</p>
  </div>
  <a href="{{ route('admin.services-module.items.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-circle me-1"></i> Add Service
  </a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light small text-muted">
        <tr>
          <th style="width: 110px;">Photos</th>
          <th>Heading &amp; Description</th>
          <th style="width: 80px;">Order</th>
          <th style="width: 90px;">Status</th>
          <th class="text-end" style="width: 130px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $item)
          @php $imgs = $item->image_urls; @endphp
          <tr>
            <td>
              <div class="position-relative rounded border overflow-hidden" style="width: 84px; height: 56px; background: #f1f5f2;">
                @if(count($imgs) > 0)
                  <img src="{{ $imgs[0] }}" class="w-100 h-100 object-fit-cover" alt="{{ $item->heading }}">
                  <span class="position-absolute bottom-0 end-0 badge bg-dark bg-opacity-75 m-1" style="font-size: 10px;">{{ count($imgs) }} img</span>
                @else
                  <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted small">No img</div>
                @endif
              </div>
            </td>
            <td>
              <div class="fw-bold text-dark">{{ $item->heading }}</div>
              <div class="text-muted small">{{ Str::limit(strip_tags($item->description), 110) }}</div>
            </td>
            <td>{{ $item->order }}</td>
            <td>
              @if($item->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Hidden</span>
              @endif
            </td>
            <td class="text-end text-nowrap">
              <a href="{{ route('admin.services-module.items.edit', $item->id) }}" class="btn btn-sm btn-light border" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <form action="{{ route('admin.services-module.items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
              </form>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="text-center py-4 text-muted">
              No services found yet. Click <strong>Add Service</strong> to create one.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
