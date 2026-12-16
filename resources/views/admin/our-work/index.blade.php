@extends('admin.layouts.app')

@section('title', 'Our Work Management')
@section('page_heading', 'Our Work — Categories, Subcategories & Projects')

@section('content')
@php
  $activeTab = request('tab', 'items');
@endphp

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-0" style="color: var(--admin-forest);">Our Work Management</h5>
    <p class="text-muted small mb-0">Organize Our Work into Categories, Subcategories, and Multi-Image Work Items.</p>
  </div>
  <a href="{{ route('admin.our-work.items.create') }}" class="btn btn-admin-forest">
    <i class="bi bi-plus-circle me-1"></i> Add Work Item
  </a>
</div>

<ul class="nav nav-tabs mb-4" id="ourWorkTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold {{ $activeTab === 'items' ? 'active' : '' }}" id="items-tab" data-bs-toggle="tab" data-bs-target="#tabItems" type="button" role="tab">
      <i class="bi bi-images me-1"></i> Work Items ({{ $items->count() }})
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link fw-semibold {{ $activeTab === 'categories' ? 'active' : '' }}" id="categories-tab" data-bs-toggle="tab" data-bs-target="#tabCategories" type="button" role="tab">
      <i class="bi bi-folder me-1"></i> Categories ({{ $categories->count() }})
    </button>
  </li>
</ul>

<div class="tab-content">
  <!-- TAB 1: WORK ITEMS -->
  <div class="tab-pane fade {{ $activeTab === 'items' ? 'show active' : '' }}" id="tabItems" role="tabpanel">
    <div class="admin-card mb-3">
      <div class="admin-card-body py-3">
        <form method="GET" action="{{ route('admin.our-work.index') }}" class="row g-2 align-items-end">
          <div class="col-md-5">
            <label class="form-label small fw-semibold mb-1">Filter by Category</label>
            <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
              <option value="">All Categories</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) request('category_id') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-4">
            @if(request()->filled('category_id'))
              <a href="{{ route('admin.our-work.index') }}" class="btn btn-sm btn-outline-secondary">Reset Filter</a>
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
              <th style="width: 190px;">Category</th>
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
                  <div class="d-flex flex-wrap gap-1">
                    @forelse($item->all_categories as $cat)
                      <span class="badge bg-success-subtle text-success">{{ $cat->name }}</span>
                    @empty
                      <span class="badge bg-secondary-subtle text-secondary">N/A</span>
                    @endforelse
                  </div>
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
                  <a href="{{ route('admin.our-work.items.edit', $item->id) }}" class="btn btn-sm btn-light border" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="{{ route('admin.our-work.items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this work item?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center py-4 text-muted">
                  No work items found yet. Create a Category first, then click <strong>Add Work Item</strong>.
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
            <form action="{{ route('admin.our-work.categories.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              <div class="mb-3">
                <label class="form-label small fw-semibold">Category Name *</label>
                <input type="text" name="name" class="form-control" required placeholder="e.g. Circular Livelihoods">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Description</label>
                <textarea name="description" class="form-control js-ckeditor" rows="2" placeholder="Optional short description..."></textarea>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Gallery Heading / Line</label>
                <input type="text" name="gallery_heading" class="form-control" placeholder="e.g. Field Highlights & Community Stories">
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Thumbnail Image (Home Page)</label>
                <input type="file" name="thumbnail_image" class="form-control" accept="image/*">
                <div class="form-text small">Shown on the Home page Featured Initiatives card (max 5 MB).</div>
              </div>
              <div class="mb-3">
                <label class="form-label small fw-semibold">Images (Multiple)</label>
                <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                <div class="form-text small">You can select multiple images at once (max 5 MB each).</div>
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
                  @php
                    $catImgs = $cat->image_urls;
                    $catThumb = $cat->thumbnail_url ?? ($catImgs[0] ?? null);
                  @endphp
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-3">
                        @if($catThumb)
                          <img src="{{ $catThumb }}" alt="{{ $cat->name }}" class="rounded border" style="width: 48px; height: 36px; object-fit: cover; flex-shrink: 0;">
                        @endif
                        <div>
                          <div class="fw-bold text-dark">
                            {{ $cat->name }}
                            @if(count($catImgs) > 0)
                              <span class="badge bg-light text-secondary border ms-1">{{ count($catImgs) }} {{ Str::plural('Image', count($catImgs)) }}</span>
                            @endif
                          </div>
                          <div class="text-muted small">{{ Str::limit(strip_tags($cat->description), 140) }}</div>
                        </div>
                      </div>
                    </td>
                    <td>{{ $cat->order }}</td>
                    <td>
                      <span class="badge {{ $cat->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $cat->is_active ? 'Active' : 'Hidden' }}</span>
                    </td>
                    <td class="text-end text-nowrap">
                      <button type="button" class="btn btn-sm btn-light border" data-bs-toggle="modal" data-bs-target="#editCatModal{{ $cat->id }}">
                        <i class="bi bi-pencil"></i>
                      </button>
                      <form action="{{ route('admin.our-work.categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this category and its subcategories/items?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                      </form>
                    </td>
                  </tr>

                  <!-- Modal moved outside table -->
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
</div>

@foreach($categories as $cat)
  <div class="modal fade" id="editCatModal{{ $cat->id }}" tabindex="-1" data-bs-focus="false" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content bg-white shadow-lg border-0">
        <form action="{{ route('admin.our-work.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h6 class="modal-title fw-bold">Edit Category</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label small fw-semibold">Category Name *</label>
              <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Description</label>
              <textarea name="description" class="form-control js-ckeditor" rows="3">{{ $cat->description }}</textarea>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Gallery Heading / Line</label>
              <input type="text" name="gallery_heading" class="form-control" value="{{ $cat->gallery_heading }}" placeholder="e.g. Field Highlights & Community Stories">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Thumbnail Image (Home Page)</label>
              @if($cat->thumbnail_url)
                <div class="d-flex align-items-center gap-3 mb-2 p-2 border rounded bg-light">
                  <img src="{{ $cat->thumbnail_url }}" alt="{{ $cat->name }} thumbnail" class="rounded border" style="width: 72px; height: 52px; object-fit: cover;">
                  <div class="form-check m-0">
                    <input class="form-check-input" type="checkbox" name="remove_thumbnail" id="remove_thumb_{{ $cat->id }}" value="1">
                    <label class="form-check-label small text-danger fw-semibold" for="remove_thumb_{{ $cat->id }}">Remove current thumbnail</label>
                  </div>
                </div>
              @endif
              <input type="file" name="thumbnail_image" class="form-control" accept="image/*">
              <div class="form-text small">Shown on the Home page Featured Initiatives card (max 5 MB).</div>
            </div>
            @php
              $catRawImages = is_array($cat->images) ? $cat->images : [];
              $catUrls = $cat->image_urls;
            @endphp
            @if(count($catRawImages) > 0)
              <div class="mb-3">
                <label class="form-label small fw-semibold d-block">Current Images (check to remove)</label>
                <div class="d-flex flex-wrap gap-2">
                  @foreach($catRawImages as $idx => $rawPath)
                    <label class="border rounded p-1 text-center bg-light" style="width: 84px; cursor: pointer;">
                      <img src="{{ $catUrls[$idx] ?? '' }}" alt="" class="rounded mb-1" style="width: 100%; height: 54px; object-fit: cover;">
                      <div class="form-check form-check-inline m-0 small">
                        <input class="form-check-input" type="checkbox" name="remove_images[]" value="{{ $rawPath }}">
                        <span class="small text-danger">Remove</span>
                      </div>
                    </label>
                  @endforeach
                </div>
              </div>
            @endif
            <div class="mb-3">
              <label class="form-label small fw-semibold">Add More Images (Multiple)</label>
              <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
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
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-admin-forest">Update Category</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endforeach

@foreach($subcategories as $sub)
  <div class="modal fade" id="editSubModal{{ $sub->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-white shadow-lg border-0">
        <form action="{{ route('admin.our-work.subcategories.update', $sub->id) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h6 class="modal-title fw-bold">Edit Subcategory</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label small fw-semibold">Parent Category *</label>
              <select name="work_category_id" class="form-select" required>
                @foreach($categories as $cat)
                  <option value="{{ $cat->id }}" {{ $sub->work_category_id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Subcategory Name *</label>
              <input type="text" name="name" class="form-control" value="{{ $sub->name }}" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-semibold">Description</label>
              <textarea name="description" class="form-control" rows="3">{{ $sub->description }}</textarea>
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
          <div class="modal-footer bg-light">
            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-admin-forest">Update Subcategory</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endforeach
@endsection
