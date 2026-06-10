@extends('layouts.instructor')
@section('title','Quizzes')
@section('content')
<div class="page-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="margin:0">Quiz Management</h4>
    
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

  @if($quizzes->isEmpty())
    <div class="empty-state">
      <div class="empty-icon"><i class="fas fa-question-circle"></i></div>
      <h5>No quizzes yet</h5>
      <a href="{{ route('instructor.quizzes.create') }}" class="btn btn-primary">Create Quiz</a>
    </div>
  @else
    <!-- Grid View -->
    <div id="gridView" class="row g-4">
      @foreach($quizzes as $q)
      <div class="col-md-6 col-xl-4">
        <div class="card">
          <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
              <div style="width:44px;height:44px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:20px">📝</div>
              <span class="badge badge-{{ $q->is_published?'success':'secondary' }}">
                {{ $q->is_published?'Published':'Draft' }}
              </span>
            </div>
            <h5 style="font-size:15px;margin-bottom:4px">{{ $q->title }}</h5>
            <div style="font-size:12px;color:var(--gray);margin-bottom:14px">{{ $q->course->title }}</div>
            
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
                <div style="font-weight:800;color:var(--warning)">{{ $q->time_limit ?: '∞' }}</div>
                <div style="font-size:10px;color:var(--gray)">{{ $q->time_limit ? 'mins' : 'No limit' }}</div>
              </div>
            </div>
          </div>
          <div class="card-footer d-flex gap-2">
            <a href="{{ route('instructor.quizzes.edit',$q->id) }}" class="btn btn-primary btn-sm flex-fill">
              <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('instructor.quizzes.destroy',$q->id) }}" method="POST">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete quiz?">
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
            <th>Quiz Title</th>
            <th>Course</th>
            <th>Status</th>
            <th>Questions</th>
            <th>Attempts</th>
            <th>Time Limit</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($quizzes as $q)
          <tr>
            <td><strong>{{ $q->title }}</strong></td>
            <td>{{ $q->course->title }}</td>
            <td>
              <span class="badge badge-{{ $q->is_published?'success':'secondary' }}">
                {{ $q->is_published?'Published':'Draft' }}
              </span>
            </td>
            <td><strong>{{ $q->questions_count }}</strong></td>
            <td>{{ $q->attempts_count }}</td>
            <td>{{ $q->time_limit ? $q->time_limit.' mins' : 'No limit' }}</td>
            <td class="text-end">
              <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('instructor.quizzes.edit',$q->id) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('instructor.quizzes.destroy',$q->id) }}" method="POST" style="display:inline;">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete quiz?">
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