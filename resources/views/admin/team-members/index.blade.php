@extends('admin.layouts.app')

@section('title', 'Core Team')
@section('page_heading', 'Core Team Members')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Core Team</h5>
    <p class="text-muted small mb-0">Manage team members displayed on the About Us page</p>
  </div>
  <a href="{{ route('admin.team-members.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-lg me-1"></i> Add Team Member
  </a>
</div>

<div class="admin-card">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light small text-muted">
        <tr>
          <th style="width: 70px;">Order</th>
          <th style="width: 80px;">Photo</th>
          <th>Name &amp; Role</th>
          <th>Bio</th>
          <th>Status</th>
          <th class="text-end" style="width: 130px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($members as $member)
          <tr>
            <td class="fw-bold text-muted">#{{ $member->order }}</td>
            <td>
              <div class="rounded-circle overflow-hidden border d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background: #e8eee9;">
                @if($member->photo)
                  <img src="{{ asset('website/' . $member->photo) }}" class="w-100 h-100 object-fit-cover" alt="{{ $member->name }}">
                @else
                  <i class="bi bi-person-fill text-success fs-4"></i>
                @endif
              </div>
            </td>
            <td>
              <div class="fw-bold text-dark">{{ $member->name }}</div>
              <div class="small text-success fw-semibold">{{ $member->role }}</div>
            </td>
            <td class="small text-muted">{{ Str::limit($member->bio, 80) }}</td>
            <td>
              @if($member->is_active)
                <span class="badge bg-success">Active</span>
              @else
                <span class="badge bg-secondary">Inactive</span>
              @endif
            </td>
            <td class="text-end">
              <div class="btn-group btn-group-sm">
                <a href="{{ route('admin.team-members.edit', $member->id) }}" class="btn btn-light border" title="Edit">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('admin.team-members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Delete this team member?');" class="d-inline">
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
            <td colspan="6" class="text-center py-4 text-muted">No team members added yet.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
