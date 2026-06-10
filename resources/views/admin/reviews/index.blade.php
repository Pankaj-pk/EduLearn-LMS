@extends('layouts.admin')
@section('title', 'Manage Reviews')

@section('content')
<div class="page-content">
  <div class="card">

    <!-- Header -->
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Manage Reviews</h5>
      <span class="badge bg-primary">{{ $reviews->total() }} total</span>
    </div>

    <!-- Filter -->
    <div class="card-body border-bottom">
      <form class="row g-3" method="GET" action="{{ route('admin.reviews.index') }}">
        <div class="col-md-5">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by student, course or review..." 
                   value="{{ request('search') }}">
          </div>
        </div>

        <div class="col-md-3">
          <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">All Reviews</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
          </select>
        </div>

        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-filter"></i> Filter
          </button>
        </div>
        <div class="col-md-2">
          <a href="{{ route('admin.reviews.index') }}" class="btn btn-light w-100">Reset</a>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:60px">S/N</th>
            <th>Student</th>
            <th>Course</th>
            <th>Rating</th>
            <th>Review</th>
            <th>Submitted</th>
            <th>Status</th>
            <th class="text-end" style="width:180px">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($reviews as $review)
          <tr>
            <td><strong>{{ ($reviews->currentPage() - 1) * $reviews->perPage() + $loop->iteration }}</strong></td>
            
            <td>
              <div class="d-flex align-items-center">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" 
                     style="width:38px;height:38px;font-size:14px">
                  👤
                </div>
                <div class="fw-bold">{{ $review->user->name ?? 'Deleted User' }}</div>
              </div>
            </td>
            
            <td class="fw-bold">{{ $review->course->title ?? 'Deleted Course' }}</td>
            
            <td>
              <div class="d-flex align-items-center">
                @for($i = 1; $i <= 5; $i++)
                  <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-muted' }}" style="font-size:15px"></i>
                @endfor
                <strong class="ms-2">{{ $review->rating }}.0</strong>
              </div>
            </td>
            
            <td style="max-width: 280px;">
              <em>"{{ Str::limit($review->review_text ?? $review->comment, 85) }}"</em>
            </td>
            
            <td>{{ $review->created_at->format('d M Y') }}</td>
            
            <td>
              @if($review->is_approved)
                <span class="badge bg-success">Approved</span>
              @elseif($review->is_rejected ?? false)
                <span class="badge bg-danger">Rejected</span>
              @else
                <span class="badge bg-warning">Pending</span>
              @endif
            </td>
            
            <td class="text-end">
              @if(!$review->is_approved && !($review->is_rejected ?? false))
                <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" style="display:inline;">
                  @csrf
                  <button class="btn btn-sm btn-success me-1" title="Approve">
                    <i class="fas fa-check"></i>
                  </button>
                </form>
                <form action="{{ route('admin.reviews.reject', $review->id) }}" method="POST" style="display:inline;">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-sm btn-danger" title="Reject">
                    <i class="fas fa-times"></i>
                  </button>
                </form>
              @else
                <span class="text-muted small">✓ Done</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-5 text-muted">
              <i class="fas fa-star fa-3x opacity-25 mb-3"></i>
              <h6>No reviews found</h6>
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
          Showing {{ $reviews->firstItem() ?? 0 }} to {{ $reviews->lastItem() ?? 0 }} 
          of {{ $reviews->total() }} reviews
        </div>
        
        <div>
          {{ $reviews->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>

  </div>
</div>
@endsection