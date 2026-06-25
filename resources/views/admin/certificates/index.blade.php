@extends('layouts.admin')
@section('title','Certificates')
@section('content')
<div class="page-content">
  <div class="card">
    
    <!-- Header -->
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">All Certificates</h5>
      <span class="badge bg-primary">{{ $certificates->total() }} total</span>
    </div>
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
      <form class="row g-3" method="GET" action="{{ route('admin.certificates.index') }}">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by student name, email or certificate ID..." 
                   value="{{ request('search') }}">
          </div>
        </div>
        
        <div class="col-md-3">
          <select name="course_id" class="form-select">
            <option value="">All Courses</option>
            @foreach($courses ?? [] as $course)
              <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                {{ Str::limit($course->title, 40) }}
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="col-md-2">
          <select name="date_filter" class="form-select">
            <option value="">All Time</option>
            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Today</option>
            <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>This Week</option>
            <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>This Month</option>
            <option value="year" {{ request('date_filter') == 'year' ? 'selected' : '' }}>This Year</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-filter me-1"></i> Filter
          </button>
        </div>
        <div class="col-md-1">
          <a href="{{ route('admin.certificates.index') }}" class="btn btn-light w-100" title="Reset">
            <i class="fas fa-undo-alt"></i>
          </a>
        </div>
      </form>
    </div>
    
    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:50px">S/N</th>
            <th>Student</th>
            <th>Course</th>
            <th>Certificate ID</th>
            <th>Issued</th>
            <th class="text-end" style="width:100px">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($certificates as $c)
          <tr>
            <td>
              {{ ($certificates->currentPage() - 1) * $certificates->perPage() + $loop->iteration }}
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="{{ $c->user->avatar_url ?? asset('assets/images/default-avatar.svg') }}" 
                     class="rounded-circle" style="width:32px;height:32px;object-fit:cover" 
                     onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'">
                <div>
                  <div class="fw-bold">{{ $c->user->name }}</div>
                  <div class="text-muted small">{{ $c->user->email }}</div>
                </div>
              </div>
            </td>
            <td>
              <div class="fw-medium">{{ Str::limit($c->course->title, 45) }}</div>
            </td>
            <td>
              <span style="font-family:monospace;font-size:11px;background:var(--gray-5);padding:4px 8px;border-radius:6px">
                {{ $c->certificate_uid }}
              </span>
            </td>
            <td class="small">{{ $c->created_at->format('d M Y') }}</td>
            <td class="text-end">
              <a href="{{ route('student.certificates.download', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="View Certificate">
                <i class="fas fa-eye"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="fas fa-certificate fa-3x opacity-25 mb-3"></i>
              <h6>No certificates found</h6>
              <p class="small mb-0">Try changing your search or filter criteria</p>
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
          Showing {{ $certificates->firstItem() ?? 0 }} to {{ $certificates->lastItem() ?? 0 }} of {{ $certificates->total() }} certificates
        </div>
        <div>
          {{ $certificates->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>
    
  </div>
</div>
@endsection