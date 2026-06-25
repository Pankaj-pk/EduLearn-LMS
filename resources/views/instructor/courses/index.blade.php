@extends('layouts.instructor')
@section('title', 'My Courses')
@section('content')

<div class="page-content">
  
  <!-- Stats Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon purple">
          <i class="fas fa-book-open"></i>
        </div>
        <div class="stat-number">{{ $courses->total() }}</div>
        <div class="stat-label">Total Courses</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon blue">
          <i class="fas fa-users"></i>
        </div>
        <div class="stat-number">{{ $courses->sum('total_enrolled') }}</div>
        <div class="stat-label">Total Students</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon green">
          <i class="fas fa-star"></i>
        </div>
        <div class="stat-number">{{ number_format($courses->avg('average_rating'), 1) }}</div>
        <div class="stat-label">Avg Rating</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon orange">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-number">{{ $courses->where('status', 'published')->count() }}</div>
        <div class="stat-label">Published</div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 style="margin:0">My Courses</h4>
      <p style="color:var(--gray);margin:0">Manage your course content</p>
    </div>
    
    <div class="d-flex align-items-center gap-3">
      <!-- View Toggle -->
      <div class="btn-group" role="group">
        <button id="gridViewBtn" class="btn btn-outline-primary active" title="Grid View">
          <i class="fas fa-th"></i>
        </button>
        <button id="tableViewBtn" class="btn btn-outline-primary" title="Table View">
          <i class="fas fa-list"></i>
        </button>
      </div>
      
      <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> New Course
      </a>
    </div>
  </div>

  <!-- Filter Section -->
  <div class="card mb-4 border-0 shadow-sm" style="border-radius:16px">
    <div class="card-body">
      <form class="row g-3" method="GET" action="{{ route('instructor.courses.index') }}">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by course title..." 
                   value="{{ request('search') }}">
          </div>
        </div>
        
        <div class="col-md-2">
          <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories ?? [] as $cat)
              <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="col-md-2">
          <select name="level" class="form-select">
            <option value="">All Levels</option>
            <option value="beginner" {{ request('level') == 'beginner' ? 'selected' : '' }}>Beginner</option>
            <option value="intermediate" {{ request('level') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
            <option value="advanced" {{ request('level') == 'advanced' ? 'selected' : '' }}>Advanced</option>
            <option value="all" {{ request('level') == 'all' ? 'selected' : '' }}>All Levels</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <div class="d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">
              <i class="fas fa-filter me-1"></i> Filter
            </button>
            <a href="{{ route('instructor.courses.index') }}" class="btn btn-light" title="Reset">
              <i class="fas fa-undo-alt"></i>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  @if($courses->isEmpty())
    <div class="empty-state">
      <div class="empty-icon"><i class="fas fa-book-open"></i></div>
      <h5>No courses yet</h5>
      <p>Create your first course and start teaching.</p>
      <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Course
      </a>
    </div>
  @else
    <!-- Grid View -->
    <div id="gridView" class="row g-4">
      @foreach($courses as $c)
      <div class="col-md-6 col-xl-4">
        <div class="course-card">
          <div style="position:relative">
            <img src="{{ $c->thumbnail_url }}" class="course-thumb" 
                 onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
            <span class="badge bg-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$c->status] ?? 'secondary' }}" 
                  style="position:absolute;top:10px;left:10px">
              {{ ucfirst($c->status) }}
            </span>
          </div>
          <div class="course-body">
            <h5>{{ Str::limit($c->title, 40) }}</h5>
            <div class="course-meta">
              <span><i class="fas fa-users"></i> {{ $c->total_enrolled }} students</span>
              <span><i class="fas fa-book"></i> {{ $c->total_lessons }} lessons</span>
              <span><i class="fas fa-star text-warning"></i> {{ number_format($c->average_rating,1) }}</span>
            </div>
            <div class="mt-2">
              <span class="badge bg-light text-dark">{{ ucfirst($c->level) }}</span>
              <span class="badge bg-light text-dark">{{ $c->category->name ?? 'Uncategorized' }}</span>
            </div>
          </div>
          <div class="course-footer">
            <div class="course-price">{{ $c->is_free ? 'FREE' : '₹'.number_format($c->price,0) }}</div>
            <div style="display:flex;gap:6px">
              <a href="{{ route('instructor.courses.edit',$c->id) }}" class="btn btn-sm btn-primary">
                <i class="fas fa-edit"></i>
              </a>
              <form action="{{ route('instructor.courses.destroy',$c->id) }}" method="POST">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this course?">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Table View -->
    <div id="tableView" class="table-responsive" style="display: none;">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th style="width:50px">S/N</th>
            <th>Course</th>
            <th>Category</th>
            <th>Level</th>
            <th>Status</th>
            <th>Students</th>
            <th>Lessons</th>
            <th>Rating</th>
            <th>Price</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($courses as $c)
          <tr>
            <td>{{ ($courses->currentPage() - 1) * $courses->perPage() + $loop->iteration }}</td>
            <td>
              <div class="d-flex align-items-center">
                <img src="{{ $c->thumbnail_url }}" width="45" height="30" class="me-3 rounded" 
                     style="object-fit:cover"
                     onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
                <div>
                  <strong>{{ Str::limit($c->title, 40) }}</strong>
                  <div class="small text-muted">Created: {{ $c->created_at->format('d M Y') }}</div>
                </div>
              </div>
            </td>
            <td><span class="badge bg-secondary">{{ $c->category->name ?? '—' }}</span></td>
            <td><span class="badge bg-light text-dark">{{ ucfirst($c->level) }}</span></td>
            <td>
              <span class="badge bg-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$c->status] ?? 'secondary' }}">
                {{ ucfirst($c->status) }}
              </span>
            </td>
            <td>{{ $c->total_enrolled }}</td>
            <td>{{ $c->total_lessons }}</td>
            <td><i class="fas fa-star text-warning"></i> {{ number_format($c->average_rating,1) }}</td>
            <td><strong>{{ $c->is_free ? 'FREE' : '₹'.number_format($c->price,0) }}</strong></td>
            <td class="text-end">
              <div class="d-flex gap-1 justify-content-end">
                <a href="{{ route('instructor.courses.edit',$c->id) }}" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('instructor.courses.destroy',$c->id) }}" method="POST" style="display:inline;">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger btn-confirm-delete" data-msg="Delete this course?">
                    <i class="fas fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
          Showing {{ $courses->firstItem() ?? 0 }} to {{ $courses->lastItem() ?? 0 }} of {{ $courses->total() }} courses
        </div>
        <div>
          {{ $courses->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>
  @endif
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
.course-card {
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
  height: 100%;
}
.course-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.1);
}
.course-thumb {
  width: 100%;
  height: 160px;
  object-fit: cover;
}
.course-body {
  padding: 16px;
}
.course-meta {
  display: flex;
  gap: 12px;
  font-size: 12px;
  color: var(--gray);
  margin-top: 8px;
}
.course-footer {
  padding: 12px 16px;
  border-top: 1px solid var(--gray-5);
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.course-price {
  font-size: 18px;
  font-weight: 800;
  color: var(--primary);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');

    // Load saved preference
    const savedView = localStorage.getItem('instructorCoursesView');
    if (savedView === 'table') {
        gridView.style.display = 'none';
        tableView.style.display = 'block';
        gridBtn.classList.remove('active');
        tableBtn.classList.add('active');
    } else {
        gridView.style.display = 'flex';
        tableView.style.display = 'none';
        gridBtn.classList.add('active');
        tableBtn.classList.remove('active');
    }

    gridBtn.addEventListener('click', () => {
        gridBtn.classList.add('active');
        tableBtn.classList.remove('active');
        gridView.style.display = 'flex';
        tableView.style.display = 'none';
        localStorage.setItem('instructorCoursesView', 'grid');
    });

    tableBtn.addEventListener('click', () => {
        tableBtn.classList.add('active');
        gridBtn.classList.remove('active');
        gridView.style.display = 'none';
        tableView.style.display = 'block';
        localStorage.setItem('instructorCoursesView', 'table');
    });
});
</script>
@endsection