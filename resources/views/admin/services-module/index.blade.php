@extends('admin.layouts.app')

@section('title', 'Services Management')
@section('page_heading', 'Services — Categories, Subcategories & Items')

@section('content')
@php
  $activeTab = request('tab', 'items');
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Services Management</h5>
    <p class="text-muted small mb-0">Organize Services into Categories, Subcategories, and Multi-Image Service Items.</p>
  </div>
  <a href="{{ route('admin.services-module.items.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-circle me-1"></i> Add Service Item
  </a>
</div>

<ul class="nav nav-tabs mb-4" id="servicesModuleTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold {{ $activeTab === 'items' ? 'active' : '' }}" id="items-tab" data-bs-toggle="tab" data-bs-target="#tabItems" type="button" role="tab">
      <i class="bi bi-images me-1"></i> Service Items ({{ $items->count() }})
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold {{ $activeTab === 'categories' ? 'active' : '' }}" id="categories-tab" data-bs-toggle="tab" data-bs-target="#tabCategories" type="button" role="tab">
      <i class="bi bi-folder me-1"></i> Categories ({{ $categories->count() }})
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold {{ $activeTab === 'subcategories' ? 'active' : '' }}" id="subcategories-tab" data-bs-toggle="tab" data-bs-target="#tabSubcategories" type="button" role="tab">
      <i class="bi bi-diagram-3 me-1"></i> Subcategories ({{ $subcategories->count() }})
    </button>
  </li>
</ul>

<div class="tab-content">
  <!-- TAB 1: SERVICE ITEMS -->
  <div class="tab-pane fade {{ $activeTab === 'items' ? 'show active' : '' }}" id="tabItems" role="tabpanel">
    <div class="admin-card mb-3">
      <div class="admin-card-body py-3">
        <form method="GET" action="{{ route('admin.services-module.index') }}" class="row g-2 align-items-end">
          <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Filter by Category</label>
            <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">All Categories</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Filter by Subcategory</label>
            <select name="subcategory_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">All Subcategories</option>
              @foreach($subcategories as $sub)
                <option value="{{ $sub->id }}" {{ (string) request('subcategory_id') === (string) $sub->id ? 'selected' : '' }}>{{ $sub->category->name ?? '' }} &rarr; {{ $sub->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            @if(request()->filled('category_id') || request()->filled('subcategory_id'))
              <a href="{{ route('admin.services-module.index') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
            @endif
          </div>
        </form>
      </div>
    </div>

    <div class="admin-card">
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light small text-muted">
            <tr>
              <th style="width: 110px;">Photos</th>
              <th>Heading &amp; Description</th>
              <th style="width: 210px;">Category / Subcategory</th>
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
                  <div class="text-muted small">{{ Str::limit(strip_tags($item->description), 90) }}</div>
                </td>
                <td>
                  <span class="badge bg-success-subtle text-success">{{ $item->category->name ?? 'N/A' }}</span>
                  @if($item->subcategory)
                    <div class="mt-1"><span class="badge bg-light text-dark border">{{ $item->subcategory->name }}</span></div>
                  @endif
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
                  <form action="{{ route('admin.services-module.items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this service item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                  No service items found yet. Create a Category first, then click <strong>Add Service Item</strong>.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TAB 2: CATEGORIES -->
  <div class="tab-pane fade {{ $activeTab === 'categories' ? 'show active' : '' }}" id="tabCategories" role="tabpanel">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="admin-card">
          <div class="admin-card-header">
            <h6 class="fw-bold mb-0">Add Category</h6>
          </div>
          <div class="admin-card-body">
            <form action="{{ route('admin.services-module.categories.store') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label small fw-semibold">Category Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Consulting & Advisory">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Optional short description..."></textarea>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label small fw-semibold">Order</label>
                  <input type="number" name="order" class="form-control" value="0">
                </div>
                <div class="col-6 d-flex align-items-end">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="cat_active" value="1" checked>
                    <label class="form-check-label small fw-semibold" for="cat_active">Active</label>
                  </div>
                </div>
              </div>
              <button type="submit" class="btn btn-admin-forest w-100">Save Category</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="admin-card">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light small text-muted">
                <tr>
                  <th>Category</th>
                  <th style="width: 80px;">Order</th>
                  <th style="width: 90px;">Status</th>
                  <th class="text-end" style="width: 120px;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($categories as $cat)
                  <tr>
                    <td>
                      <div class="fw-bold text-dark">{{ $cat->name }}</div>
                      <div class="text-muted small">{{ $cat->description }}</div>
                    </td>
                    <td>{{ $cat->order }}</td>
                    <td>
                      <span class="badge {{ $cat->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $cat->is_active ? 'Active' : 'Hidden' }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                      <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $cat->id }}">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <form action="{{ route('admin.services-module.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category and its subcategories/items?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                      </form>
                    </td>
                  </tr>

                  <!-- Edit Category Modal -->
                  <div class="modal fade" id="editCatModal{{ $cat->id }}" tabindex="-1">
                    <div class="modal-dialog">
                      <form action="{{ route('admin.services-module.categories.update', $cat->id) }}" method="POST" class="modal-content">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h6 class="modal-title fw-bold">Edit Category</h6>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Category Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="2">{{ $cat->description }}</textarea>
                          </div>
                          <div class="row g-2">
                            <div class="col-6">
                              <label class="form-label small fw-semibold">Order</label>
                              <input type="number" name="order" class="form-control" value="{{ $cat->order }}">
                            </div>
                            <div class="col-6 d-flex align-items-end">
                              <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="cat_active_{{ $cat->id }}" value="1" {{ $cat->is_active ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="cat_active_{{ $cat->id }}">Active</label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                          <button type="submit" class="btn btn-admin-forest">Update Category</button>
                        </div>
                      </form>
                    </div>
                  </div>
                @empty
                  <tr><td colspan="4" class="text-center py-4 text-muted">No categories yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB 3: SUBCATEGORIES -->
  <div class="tab-pane fade {{ $activeTab === 'subcategories' ? 'show active' : '' }}" id="tabSubcategories" role="tabpanel">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="admin-card">
          <div class="admin-card-header">
            <h6 class="fw-bold mb-0">Add Subcategory</h6>
          </div>
          <div class="admin-card-body">
            <form action="{{ route('admin.services-module.subcategories.store') }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label small fw-semibold">Parent Category *</label>
                <select name="service_category_id" class="form-select" required>
                  <option value="" disabled selected>Select Category</option>
                  @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Subcategory Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Waste Audits & EPR">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Optional short description..."></textarea>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label small fw-semibold">Order</label>
                  <input type="number" name="order" class="form-control" value="0">
                </div>
                <div class="col-6 d-flex align-items-end">
                  <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="is_active" id="sub_active" value="1" checked>
                    <label class="form-check-label small fw-semibold" for="sub_active">Active</label>
                  </div>
                </div>
              </div>
              <button type="submit" class="btn btn-admin-forest w-100">Save Subcategory</button>
            </form>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="admin-card">
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light small text-muted">
                <tr>
                  <th>Subcategory</th>
                  <th style="width: 170px;">Parent Category</th>
                  <th style="width: 80px;">Order</th>
                  <th style="width: 90px;">Status</th>
                  <th class="text-end" style="width: 120px;">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse($subcategories as $sub)
                  <tr>
                    <td>
                      <div class="fw-bold text-dark">{{ $sub->name }}</div>
                      <div class="text-muted small">{{ $sub->description }}</div>
                    </td>
                    <td><span class="badge bg-success-subtle text-success">{{ $sub->category->name ?? 'N/A' }}</span></td>
                    <td>{{ $sub->order }}</td>
                    <td>
                      <span class="badge {{ $sub->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $sub->is_active ? 'Active' : 'Hidden' }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                      <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#editSubModal{{ $sub->id }}">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <form action="{{ route('admin.services-module.subcategories.destroy', $sub->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this subcategory?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                      </form>
                    </td>
                  </tr>

                  <!-- Edit Subcategory Modal -->
                  <div class="modal fade" id="editSubModal{{ $sub->id }}" tabindex="-1">
                    <div class="modal-dialog">
                      <form action="{{ route('admin.services-module.subcategories.update', $sub->id) }}" method="POST" class="modal-content">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h6 class="modal-title fw-bold">Edit Subcategory</h6>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Parent Category *</label>
                            <select name="service_category_id" class="form-select" required>
                              @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $sub->service_category_id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                              @endforeach
                            </select>
                          </div>
                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Subcategory Name *</label>
                            <input type="text" name="name" class="form-control" value="{{ $sub->name }}" required>
                          </div>
                          <div class="mb-3">
                            <label class="form-label small fw-semibold">Description</label>
                            <textarea name="description" class="form-control" rows="2">{{ $sub->description }}</textarea>
                          </div>
                          <div class="row g-2">
                            <div class="col-6">
                              <label class="form-label small fw-semibold">Order</label>
                              <input type="number" name="order" class="form-control" value="{{ $sub->order }}">
                            </div>
                            <div class="col-6 d-flex align-items-end">
                              <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" id="sub_active_{{ $sub->id }}" value="1" {{ $sub->is_active ? 'checked' : '' }}>
                                <label class="form-check-label small fw-semibold" for="sub_active_{{ $sub->id }}">Active</label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                          <button type="submit" class="btn btn-admin-forest">Update Subcategory</button>
                        </div>
                      </form>
                    </div>
                  </div>
                @empty
                  <tr><td colspan="5" class="text-center py-4 text-muted">No subcategories yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
