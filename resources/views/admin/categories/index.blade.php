@extends('layouts.admin')
@section('title','Categories')
@section('content')
<div class="page-content">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header"><h5>{{ isset($category) ? 'Edit' : 'Add' }} Category</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ isset($category) ? route('admin.categories.update',$category->id) : route('admin.categories.store') }}">
            @csrf @if(isset($category)) @method('PUT') @endif
            <div class="mb-3"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" value="{{ $category->name ?? '' }}" required placeholder="e.g. Web Development"></div>
            <div class="mb-3"><label class="form-label">Icon (FA class)</label><input type="text" name="icon" class="form-control" value="{{ $category->icon ?? 'fas fa-book' }}" placeholder="fas fa-code"><div class="form-text">e.g. fas fa-code, fas fa-chart-bar</div></div>
            <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ $category->description ?? '' }}</textarea></div>
            @if(isset($category))
            <label style="display:flex;align-items:center;gap:8px;margin-bottom:16px;cursor:pointer"><input type="checkbox" name="is_active" value="1" {{ $category->is_active?'checked':'' }}><span style="font-size:13px">Active</span></label>
            @endif
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-save"></i> Save</button>
            @if(isset($category))<a href="{{ route('admin.categories.index') }}" class="btn btn-light btn-block mt-2">Cancel</a>@endif
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">All Categories</h5>
          <span class="badge bg-primary">{{ $categories->total() }} total</span>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead>
              <tr>
                <th style="width:50px">S/N</th>
                <th>Icon</th>
                <th>Name</th>
                <th>Courses</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($categories as $c)
              <tr>
                <td>{{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}</td>
                <td><div style="width:36px;height:36px;background:var(--primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--primary)"><i class="{{ $c->icon }}"></i></div></td>
                <td class="fw-bold">{{ $c->name }}</td>
                <td><span class="badge badge-info">{{ $c->courses_count }}</span></td>
                <td><span class="badge badge-{{ $c->is_active?'success':'secondary' }}">{{ $c->is_active?'Active':'Inactive' }}</span></td>
                <td><div style="display:flex;gap:4px">
                  <a href="{{ route('admin.categories.edit',$c->id) }}" class="btn btn-sm btn-light"><i class="fas fa-edit"></i></a>
                  <form action="{{ route('admin.categories.destroy',$c->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')<button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this category?"><i class="fas fa-trash"></i></button></form>
                </div></td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center text-muted py-4">No categories found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="text-muted small">
              Showing {{ $categories->firstItem() ?? 0 }} to {{ $categories->lastItem() ?? 0 }} of {{ $categories->total() }} categories
            </div>
            <div>
              {{ $categories->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
            </div>
          </div>
        </div>
        
      </div>
    </div>
  </div>
</div>
@endsection