@extends('layouts.student')
@section('title','My Quizzes')
@section('content')
<div class="page-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 style="margin:0">My Quizzes</h4>
      <p style="color:var(--gray);margin:0">{{ $quizzes->count() }} available</p>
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
    </div>
  </div>

  @if($quizzes->isEmpty())
    <div class="empty-state">
      <div class="empty-icon"><i class="fas fa-question-circle"></i></div>
      <h5>No quizzes available</h5>
      <p>Enroll in courses that have quizzes.</p>
      <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse Courses</a>
    </div>
  @else
    <!-- Grid View -->
    <div id="gridView" class="row g-4">
      @foreach($quizzes as $q)
      <div class="col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px">
              <div style="width:44px;height:44px;border-radius:12px;background:{{ $q->last_passed ? 'var(--success-light)' : ($q->attempt_count > 0 ? 'var(--warning-light)' : 'var(--primary-light)') }};display:flex;align-items:center;justify-content:center;font-size:20px">
                {{ $q->last_passed ? '✅' : ($q->attempt_count > 0 ? '⏳' : '📝') }}
              </div>
              @if($q->last_passed)
                <span class="badge badge-success">Passed</span>
              @elseif($q->attempt_count > 0)
                <span class="badge badge-warning">Attempted</span>
              @else
                <span class="badge badge-secondary">Not Attempted</span>
              @endif
            </div>
            
            <h5 style="font-size:15px;margin-bottom:6px">{{ $q->title }}</h5>
            <div style="font-size:12px;color:var(--gray);margin-bottom:14px">{{ $q->course->title }}</div>
            
            <div style="display:flex;gap:16px;font-size:12px;color:var(--dark-3);margin-bottom:14px">
              <span><i class="fas fa-clock me-1" style="color:var(--warning)"></i>{{ $q->time_limit ? $q->time_limit.'min' : 'No limit' }}</span>
              <span><i class="fas fa-redo me-1" style="color:var(--info)"></i>{{ $q->attempt_count }}/{{ $q->max_attempts }}</span>
              <span><i class="fas fa-bullseye me-1" style="color:var(--success)"></i>{{ $q->passing_marks }}%</span>
            </div>
            
            @if($q->best_score !== null)
              <div style="margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px">
                  <span>Best Score</span>
                  <span class="fw-bold" style="color:{{ $q->best_score >= $q->passing_marks ? 'var(--success)' : 'var(--danger)' }}">
                    {{ round($q->best_score) }}%
                  </span>
                </div>
                <div class="progress-wrap">
                  <div class="progress-fill {{ $q->best_score >= $q->passing_marks ? 'success' : '' }}" 
                       data-width="{{ $q->best_score }}"></div>
                </div>
              </div>
            @endif
          </div>
          
          <div class="card-footer">
            @if($q->attempt_count < $q->max_attempts && !$q->last_passed)
              <a href="{{ route('student.quizzes.show',$q->id) }}" class="btn btn-primary btn-block">
                <i class="fas fa-play"></i> {{ $q->attempt_count > 0 ? 'Retry' : 'Start' }} Quiz
              </a>
            @elseif($q->last_passed)
              <a href="{{ route('student.quizzes.show',$q->id) }}" class="btn btn-success btn-block">
                <i class="fas fa-trophy"></i> View Results
              </a>
            @else
              <button class="btn btn-secondary btn-block" disabled>
                <i class="fas fa-lock"></i> No Attempts Left
              </button>
            @endif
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
            <th>Quiz</th>
            <th>Course</th>
            <th>Status</th>
            <th>Attempts</th>
            <th>Best Score</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($quizzes as $q)
          <tr>
            <td>
              <strong>{{ $q->title }}</strong>
            </td>
            <td>{{ $q->course->title }}</td>
            <td>
              @if($q->last_passed)
                <span class="badge badge-success">Passed</span>
              @elseif($q->attempt_count > 0)
                <span class="badge badge-warning">Attempted</span>
              @else
                <span class="badge badge-secondary">Not Attempted</span>
              @endif
            </td>
            <td>
              <small>{{ $q->attempt_count }} / {{ $q->max_attempts }}</small><br>
              <small class="text-muted">{{ $q->time_limit ? $q->time_limit.' min' : 'No limit' }}</small>
            </td>
            <td>
              @if($q->best_score !== null)
                <div style="width:140px">
                  <div class="d-flex justify-content-between mb-1">
                    <small>{{ round($q->best_score) }}%</small>
                  </div>
                  <div class="progress" style="height:6px">
                    <div class="progress-bar {{ $q->best_score >= $q->passing_marks ? 'bg-success' : 'bg-danger' }}" 
                         style="width: {{ $q->best_score }}%"></div>
                  </div>
                </div>
              @else
                <span class="text-muted">—</span>
              @endif
            </td>
            <td class="text-end">
              @if($q->attempt_count < $q->max_attempts && !$q->last_passed)
                <a href="{{ route('student.quizzes.show',$q->id) }}" class="btn btn-primary btn-sm">
                  <i class="fas fa-play"></i> {{ $q->attempt_count > 0 ? 'Retry' : 'Start' }}
                </a>
              @elseif($q->last_passed)
                <a href="{{ route('student.quizzes.show',$q->id) }}" class="btn btn-success btn-sm">
                  <i class="fas fa-trophy"></i> View Results
                </a>
              @else
                <button class="btn btn-secondary btn-sm" disabled>
                  <i class="fas fa-lock"></i> No Attempts
                </button>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');

    gridBtn.addEventListener('click', () => {
        gridBtn.classList.add('active');
        tableBtn.classList.remove('active');
        gridView.style.display = 'flex';
        tableView.style.display = 'none';
    });

    tableBtn.addEventListener('click', () => {
        tableBtn.classList.add('active');
        gridBtn.classList.remove('active');
        gridView.style.display = 'none';
        tableView.style.display = 'block';
    });
});
</script>
@endsection