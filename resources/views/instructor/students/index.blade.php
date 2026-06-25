@extends('layouts.instructor')
@section('title', 'My Students')
@section('content')

<div class="page-content">
  
  <!-- Stats Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon purple">
          <i class="fas fa-users"></i>
        </div>
        <div class="stat-number">{{ $enrollments->total() }}</div>
        <div class="stat-label">Total Students</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon blue">
          <i class="fas fa-book-open"></i>
        </div>
        <div class="stat-number">{{ $courses->count() }}</div>
        <div class="stat-label">My Courses</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon green">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-number">
          @php
            $avgProgress = $enrollments->avg(function($e) { 
                return $e->user->getCourseProgress($e->course_id); 
            });
          @endphp
          {{ round($avgProgress) }}%
        </div>
        <div class="stat-label">Avg. Progress</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon orange">
          <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-number">
          @php
            $completedCount = $enrollments->filter(function($e) { 
                return $e->user->getCourseProgress($e->course_id) >= 100; 
            })->count();
          @endphp
          {{ $completedCount }}
        </div>
        <div class="stat-label">Completed Courses</div>
      </div>
    </div>
  </div>

  <div class="card">
    <!-- Header -->
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">My Students</h5>
      <span class="badge bg-primary">{{ $enrollments->total() }} total</span>
    </div>

    <!-- Smart Filter Section -->
    <div class="card-body border-bottom">
      <form class="row g-3" method="GET" action="{{ route('instructor.students.index') }}">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="q" class="form-control" 
                   placeholder="Search by student name or email..." 
                   value="{{ request('q') }}">
          </div>
        </div>
        
        <div class="col-md-3">
          <select name="course" class="form-select">
            <option value="">All Courses</option>
            @foreach($courses as $c)
              <option value="{{ $c->id }}" {{ request('course') == $c->id ? 'selected' : '' }}>
                {{ Str::limit($c->title, 35) }}
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="col-md-2">
          <select name="progress" class="form-select">
            <option value="">All Progress</option>
            <option value="0-25" {{ request('progress') == '0-25' ? 'selected' : '' }}>0% - 25%</option>
            <option value="26-50" {{ request('progress') == '26-50' ? 'selected' : '' }}>26% - 50%</option>
            <option value="51-75" {{ request('progress') == '51-75' ? 'selected' : '' }}>51% - 75%</option>
            <option value="76-99" {{ request('progress') == '76-99' ? 'selected' : '' }}>76% - 99%</option>
            <option value="100" {{ request('progress') == '100' ? 'selected' : '' }}>100% (Completed)</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-filter me-1"></i> Filter
          </button>
        </div>
        <div class="col-md-1">
          <a href="{{ route('instructor.students.index') }}" class="btn btn-light w-100" title="Reset">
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
            <th>Progress</th>
            <th>Enrolled</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($enrollments as $e)
          @php
            $progress = $e->user->getCourseProgress($e->course_id);
          @endphp
          <tr>
            <td>
              {{ ($enrollments->currentPage() - 1) * $enrollments->perPage() + $loop->iteration }}
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <img src="{{ $e->user->avatar_url }}" class="rounded-circle" 
                     style="width:38px;height:38px;object-fit:cover" 
                     onerror="this.src='{{ asset('assets/images/default-avatar.svg') }}'">
                <div>
                  <div class="fw-bold">{{ $e->user->name }}</div>
                  <div class="text-muted small">{{ $e->user->email }}</div>
                </div>
              </div>
            </td>
            <td>
              <div class="fw-medium">{{ Str::limit($e->course->title, 50) }}</div>
              <span class="badge bg-secondary" style="font-size:10px">
                <i class="fas fa-chalkboard"></i> {{ ucfirst($e->course->level) }}
              </span>
            </td>
            <td class="progress-cell">
              <div class="d-flex align-items-center gap-2">
                <div class="flex-grow-1">
                  <div class="progress" style="height:8px; border-radius:10px;">
                    <div class="progress-bar bg-{{ $progress >= 100 ? 'success' : ($progress >= 50 ? 'primary' : 'warning') }}" 
                         role="progressbar" 
                         style="width: {{ $progress }}%; border-radius:10px;">
                    </div>
                  </div>
                </div>
                <span class="fw-bold small" style="min-width:45px">
                  @if($progress >= 100)
                    <span class="text-success"><i class="fas fa-check-circle"></i> {{ $progress }}%</span>
                  @else
                    <span class="text-primary">{{ $progress }}%</span>
                  @endif
                </span>
              </div>
              @if($progress >= 100)
                <div class="small text-success mt-1">
                  <i class="fas fa-trophy"></i> Completed
                </div>
              @endif
            </td>
            <td>
              <div class="small text-muted">
                <i class="fas fa-calendar-alt me-1"></i>
                {{ $e->created_at->format('d M Y') }}
              </div>
              <div class="small text-muted">
                <i class="fas fa-clock me-1"></i>
                {{ $e->created_at->diffForHumans() }}
              </div>
            </td>
            <td>
              @if($progress >= 100)
                <span class="badge bg-success">Completed</span>
              @elseif($progress > 0)
                <span class="badge bg-primary">In Progress</span>
              @else
                <span class="badge bg-secondary">Not Started</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center py-5 text-muted">
              <i class="fas fa-users fa-3x opacity-25 mb-3"></i>
              <h6>No students found</h6>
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
          Showing {{ $enrollments->firstItem() ?? 0 }} to {{ $enrollments->lastItem() ?? 0 }} of {{ $enrollments->total() }} students
        </div>
        <div>
          {{ $enrollments->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>

  </div>
</div>

<style>
.stat-card {
  background: white;
  padding: 20px;
  border-radius: 16px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}
.stat-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 20px rgba(108,62,244,0.1);
}
.stat-icon {
  width: 48px;
  height: 48px;
  border-radius: 14px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 12px;
}
.stat-icon i {
  font-size: 22px;
  color: white;
}
.stat-icon.purple { background: linear-gradient(135deg, #6C3EF4, #5328D4); }
.stat-icon.blue { background: linear-gradient(135deg, #2196F3, #1976D2); }
.stat-icon.green { background: linear-gradient(135deg, #4CAF50, #388E3C); }
.stat-icon.orange { background: linear-gradient(135deg, #FF9800, #F57C00); }
.stat-number {
  font-size: 28px;
  font-weight: 800;
  color: var(--dark);
  line-height: 1.2;
}
.stat-label {
  font-size: 13px;
  color: var(--gray);
  margin-top: 5px;
}
.progress {
  background-color: #e9ecef;
  border-radius: 10px;
}
.progress-bar {
  transition: width 0.5s ease;
}
.progress-cell {
  width: 220px;
}
</style>
@endsection