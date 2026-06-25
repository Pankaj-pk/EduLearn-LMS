@extends('layouts.admin')
@section('title','Manage Courses')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">All Courses</h5>
      <span class="badge bg-primary">{{ $courses->total() }} total</span>
    </div>
    <div class="card-body" style="padding-bottom:0;border-bottom:1px solid var(--gray-4)">
      <form class="row g-2" method="GET">
        <div class="col-md-5">
          <div class="input-wrap"><i class="fas fa-search inp-icon"></i>
            <input type="text" name="q" class="form-control" placeholder="Search courses or instructors..." value="{{ request('q') }}">
          </div>
        </div>
        <div class="col-md-3">
          <select name="status" class="form-select">
            <option value="">All Status</option>
            @foreach(['published','pending','draft','rejected'] as $s)
              <option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button></div>
        <div class="col-md-2"><a href="{{ route('admin.courses.index') }}" class="btn btn-light w-100">Reset</a></div>
      </form>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th style="width:50px">S/N</th>
            <th>Course</th>
            <th>Instructor</th>
            <th>Category</th>
            <th>Price</th>
            <th>Enrolled</th>
            <th>Rating</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($courses as $c)
          <tr>
            <td>{{ ($courses->currentPage() - 1) * $courses->perPage() + $loop->iteration }}</td>
            <td>
              <div style="display:flex;align-items:center;gap:10px;max-width:250px">
                <img src="{{ $c->thumbnail_url }}" onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'" style="width:48px;height:36px;object-fit:cover;border-radius:6px;flex-shrink:0">
                <div>
                  <div class="fw-bold truncate" style="max-width:170px;font-size:13px">{{ $c->title }}</div>
                  <span class="badge badge-{{ $c->level }}" style="font-size:10px">{{ ucfirst($c->level) }}</span>
                </div>
              </div>
            </td>
            <td style="font-size:13px">{{ $c->instructor->name }}</td>
            <td><span class="badge bg-info">{{ $c->category->name }}</span></td>
            <td class="fw-bold">
              @if($c->is_free)<span class="badge bg-success">FREE</span>
              @else ₹{{ number_format($c->price,0) }}@endif
            </td>
            <td>{{ number_format($c->total_enrolled) }}</td>
            <td><span class="stars">★</span> {{ number_format($c->average_rating,1) }}</td>
            <td>
              <span class="badge bg-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$c->status] ?? 'secondary' }}">
                {{ ucfirst($c->status) }}
              </span>
            </td>
            <td>
              <div style="display:flex;gap:4px;flex-wrap:wrap">
                @if($c->status === 'pending')
                  <a href="{{ route('admin.courses.approve',$c->id) }}" class="btn btn-sm btn-success" title="Approve"><i class="fas fa-check"></i></a>
                  <a href="{{ route('admin.courses.reject',$c->id) }}" class="btn btn-sm btn-warning btn-confirm-delete" data-msg="Reject this course?" title="Reject"><i class="fas fa-times"></i></a>
                @endif
                <form action="{{ route('admin.courses.destroy',$c->id) }}" method="POST" style="display:inline">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this course permanently?"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" class="text-center text-muted" style="padding:40px">
              <i class="fas fa-book" style="font-size:32px;display:block;margin-bottom:10px;color:var(--gray-3)"></i>No courses found
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="card-footer">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
          Showing {{ $courses->firstItem() ?? 0 }} to {{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} courses
        </div>
        <div>
          {{ $courses->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>
    
  </div>
</div>
@endsection