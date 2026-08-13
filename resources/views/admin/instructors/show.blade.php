@extends('layouts.admin')
@section('title', 'Instructor Detail')
@section('content')

<div class="page-content">
  
  <!-- Back Button -->
  <div class="mb-3">
    <a href="{{ route('admin.instructors.index') }}" class="btn btn-light btn-sm">
      <i class="fas fa-arrow-left me-1"></i> Back to Instructors
    </a>
  </div>

  <div class="row g-4">
    
    <!-- LEFT COLUMN - Profile Info -->
    <div class="col-lg-4">
      <div class="card mb-4" style="text-align:center;padding:28px 20px">
        
        <img src="{{ $instructor->avatar_url }}" 
             style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:4px solid var(--primary-light);margin:0 auto 14px" 
             alt="{{ $instructor->name }}">
        
        <h5>{{ $instructor->name }}</h5>
        <div style="color:var(--gray);font-size:13px;margin-bottom:8px">{{ $instructor->email }}</div>
        
        <div class="d-flex gap-2 justify-content-center flex-wrap">
          <span class="badge {{ $instructor->is_active ? 'bg-success' : 'bg-danger' }}">
            {{ $instructor->is_active ? 'Active' : 'Blocked' }}
          </span>
          <span class="badge {{ $instructor->is_approved ? 'bg-success' : 'bg-warning' }}">
            {{ $instructor->is_approved ? 'Approved' : 'Pending Approval' }}
          </span>
        </div>
        
        <div style="display:flex;gap:20px;justify-content:center;padding:14px 0;margin-top:14px;border-top:1px solid var(--gray-4)">
          <div style="text-align:center">
            <div style="font-size:1.3rem;font-weight:800;color:var(--primary)">{{ $instructor->courses->count() }}</div>
            <div style="font-size:11px;color:var(--gray)">Courses</div>
          </div>
          <div style="text-align:center">
            <div style="font-size:1.3rem;font-weight:800;color:var(--success)">{{ $instructor->students_count ?? 0 }}</div>
            <div style="font-size:11px;color:var(--gray)">Students</div>
          </div>
          <div style="text-align:center">
            <div style="font-size:1.3rem;font-weight:800;color:#f59e0b">{{ $instructor->reviews_count ?? 0 }}</div>
            <div style="font-size:11px;color:var(--gray)">Reviews</div>
          </div>
        </div>
        
        <div style="font-size:12px;color:var(--gray-2)">Member since {{ $instructor->created_at->format('M Y') }}</div>
        
        <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
          @if(!$instructor->is_approved)
          <a href="{{ route('admin.instructors.approve', $instructor->id) }}" 
             class="btn btn-success btn-sm"
             onclick="return confirm('Approve this instructor?')">
            <i class="fas fa-check me-1"></i> Approve
          </a>
          @endif
          <a href="{{ route('admin.users.toggle', $instructor->id) }}" 
             class="btn btn-{{ $instructor->is_active ? 'warning' : 'success' }} btn-sm">
            <i class="fas fa-{{ $instructor->is_active ? 'ban' : 'check' }} me-1"></i>
            {{ $instructor->is_active ? 'Block' : 'Activate' }}
          </a>
          <form action="{{ route('admin.users.destroy', $instructor->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-outline-danger btn-confirm-delete" 
                    data-msg="Delete this instructor?" 
                    title="Delete">
              <i class="fas fa-trash"></i>
            </button>
          </form>
        </div>
      </div>
    </div>

    <!-- RIGHT COLUMN - Courses & Students -->
    <div class="col-lg-8">
      
      <!-- Courses List -->
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5><i class="fas fa-book text-primary me-2"></i> Courses Created</h5>
          <span class="badge bg-primary">{{ $instructor->courses->count() }}</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Course</th>
                <th>Students</th>
                <th>Status</th>
                <th>Created</th>
              </tr>
            </thead>
            <tbody>
              @forelse($instructor->courses as $course)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td class="fw-bold">{{ $course->title }}</td>
                <td><span class="badge bg-info">{{ $course->enrollments_count ?? 0 }}</span></td>
                <td>
                  @if($course->status == 'published')
                    <span class="badge bg-success">Published</span>
                  @elseif($course->status == 'pending')
                    <span class="badge bg-warning">Pending</span>
                  @else
                    <span class="badge bg-secondary">{{ ucfirst($course->status) }}</span>
                  @endif
                </td>
                <td style="font-size:12px">{{ $course->created_at->format('M d, Y') }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted p-4">
                  <i class="fas fa-book fa-2x opacity-25 mb-2"></i>
                  <p class="mb-0">No courses created yet</p>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <!-- Recent Students -->
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5><i class="fas fa-users text-success me-2"></i> Recent Students</h5>
          <span class="badge bg-success">{{ $instructor->students_count ?? 0 }}</span>
        </div>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Student</th>
                <th>Email</th>
                <th>Course</th>
                <th>Enrolled</th>
              </tr>
            </thead>
            <tbody>
              @forelse($recent_students ?? [] as $student)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    {{-- <img src="{{ $student->avatar_url }}" 
                         style="width:28px;height:28px;border-radius:50%;object-fit:cover" 
                         alt=""> --}}
                    <span>{{ $student->name }}</span>
                  </div>
                </td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->course_title ?? 'N/A' }}</td>
                <td style="font-size:12px">{{ isset($student->enrolled_at) ? \Carbon\Carbon::parse($student->enrolled_at)->format('M d, Y') : 'N/A' }}</td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="text-center text-muted p-4">
                  <i class="fas fa-users fa-2x opacity-25 mb-2"></i>
                  <p class="mb-0">No students enrolled yet</p>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection