@extends('layouts.instructor')
@section('title', 'Quizzes')
@section('content')

<div class="page-content">
  
  <!-- Stats Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon purple">
          <i class="fas fa-question-circle"></i>
        </div>
        <div class="stat-number">{{ $quizzes->total() }}</div>
        <div class="stat-label">Total Quizzes</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon blue">
          <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-number">{{ $quizzes->where('is_published', true)->count() }}</div>
        <div class="stat-label">Published</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon green">
          <i class="fas fa-database"></i>
        </div>
        <div class="stat-number">{{ $quizzes->sum('questions_count') }}</div>
        <div class="stat-label">Total Questions</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card">
        <div class="stat-icon orange">
          <i class="fas fa-users"></i>
        </div>
        <div class="stat-number">{{ $quizzes->sum('attempts_count') }}</div>
        <div class="stat-label">Total Attempts</div>
      </div>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 style="margin:0">Quiz Management</h4>
      <p style="color:var(--gray);margin:0">Create and manage course quizzes</p>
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
      
      <a href="{{ route('instructor.quizzes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Quiz
      </a>
    </div>
  </div>

  <!-- Filter Section -->
  <div class="card mb-4 border-0 shadow-sm" style="border-radius:16px">
    <div class="card-body">
      <form class="row g-3" method="GET" action="{{ route('instructor.quizzes.index') }}">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by quiz title..." 
                   value="{{ request('search') }}">
          </div>
        </div>
        
        <div class="col-md-3">
          <select name="course_id" class="form-select">
            <option value="">All Courses</option>
            @foreach($courses ?? [] as $course)
              <option value="{{ $course->id }}" {{ request('course_id') == $course->id ? 'selected' : '' }}>
                {{ Str::limit($course->title, 35) }}
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="col-md-2">
          <select name="status" class="form-select">
            <option value="">All Status</option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <div class="d-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">
              <i class="fas fa-filter me-1"></i> Filter
            </button>
            <a href="{{ route('instructor.quizzes.index') }}" class="btn btn-light" title="Reset">
              <i class="fas fa-undo-alt"></i>
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  @if($quizzes->isEmpty())
    <div class="empty-state">
      <div class="empty-icon"><i class="fas fa-question-circle"></i></div>
      <h5>No quizzes yet</h5>
      <p>Create your first quiz for any course.</p>
      <a href="{{ route('instructor.quizzes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Create Quiz
      </a>
    </div>
  @else
    <!-- Grid View -->
    <div id="gridView" class="row g-4">
      @foreach($quizzes as $q)
      <div class="col-md-6 col-xl-4">
        <div class="card quiz-card">
          <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
              <div style="width:44px;height:44px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:20px">
                📝
              </div>
              <span class="badge bg-{{ $q->is_published ? 'success' : 'secondary' }}">
                {{ $q->is_published ? 'Published' : 'Draft' }}
              </span>
            </div>
            <h5 style="font-size:15px;margin-bottom:4px">{{ Str::limit($q->title, 40) }}</h5>
            <div style="font-size:12px;color:var(--gray);margin-bottom:14px">
              <i class="fas fa-book me-1"></i> {{ Str::limit($q->course->title, 35) }}
            </div>
            
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;text-align:center;background:var(--gray-6);border-radius:8px;padding:12px">
              <div>
                <div style="font-weight:800;color:var(--primary)">{{ $q->questions_count }}</div>
                <div style="font-size:10px;color:var(--gray)">Questions</div>
              </div>
              <div>
                <div style="font-weight:800;color:var(--info)">{{ $q->attempts_count }}</div>
                <div style="font-size:10px;color:var(--gray)">Attempts</div>
              </div>
              <div>
                <div style="font-weight:800;color:var(--warning)">
                  {{ $q->time_limit ? $q->time_limit : '∞' }}
                </div>
                <div style="font-size:10px;color:var(--gray)">{{ $q->time_limit ? 'mins' : 'No limit' }}</div>
              </div>
            </div>
            
            <div class="mt-2">
              <span class="badge bg-light text-dark">
                Pass: {{ $q->passing_marks }}%
              </span>
              <span class="badge bg-light text-dark">
                Max Attempts: {{ $q->max_attempts ?? 'Unlimited' }}
              </span>
            </div>
          </div>
          <div class="card-footer bg-white d-flex gap-2">
            <a href="{{ route('instructor.quizzes.edit', $q->id) }}" class="btn btn-primary btn-sm flex-fill">
              <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('instructor.quizzes.destroy', $q->id) }}" method="POST" class="d-inline">
              @csrf 
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger btn-confirm-delete" data-msg="Delete this quiz?">
                <i class="fas fa-trash"></i>
              </button>
            </form>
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
            <th>Quiz Title</th>
            <th>Course</th>
            <th>Status</th>
            <th>Questions</th>
            <th>Attempts</th>
            <th>Time Limit</th>
            <th>Passing</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($quizzes as $q)
          <tr>
            <td>{{ ($quizzes->currentPage() - 1) * $quizzes->perPage() + $loop->iteration }}</td>
            <td><strong>{{ Str::limit($q->title, 40) }}</strong></td>
            <td>{{ Str::limit($q->course->title, 35) }}</td>
            <td>
              <span class="badge bg-{{ $q->is_published ? 'success' : 'secondary' }}">
                {{ $q->is_published ? 'Published' : 'Draft' }}
              </span>
            </td>
            <td><span class="badge bg-primary">{{ $q->questions_count }}</span></td>
            <td>{{ $q->attempts_count }}</td>
            <td>{{ $q->time_limit ? $q->time_limit.' min' : 'No limit' }}</td>
            <td>{{ $q->passing_marks }}%</td>
            <td class="text-end">
              <div class="d-flex gap-1 justify-content-end">
                <a href="{{ route('instructor.quizzes.edit', $q->id) }}" class="btn btn-sm btn-outline-primary">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('instructor.quizzes.destroy', $q->id) }}" method="POST" class="d-inline">
                  @csrf 
                  @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger btn-confirm-delete" data-msg="Delete this quiz?">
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
          Showing {{ $quizzes->firstItem() ?? 0 }} to {{ $quizzes->lastItem() ?? 0 }} of {{ $quizzes->total() }} quizzes
        </div>
        <div>
          {{ $quizzes->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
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
.quiz-card {
  border-radius: 16px;
  overflow: hidden;
  transition: all 0.3s ease;
  height: 100%;
}
.quiz-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px rgba(0,0,0,0.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');

    // Load saved preference
    const savedView = localStorage.getItem('instructorQuizzesView');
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
        localStorage.setItem('instructorQuizzesView', 'grid');
    });

    tableBtn.addEventListener('click', () => {
        tableBtn.classList.add('active');
        gridBtn.classList.remove('active');
        gridView.style.display = 'none';
        tableView.style.display = 'block';
        localStorage.setItem('instructorQuizzesView', 'table');
    });
});
</script>
@endsection