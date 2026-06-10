@extends('layouts.instructor')
@section('title','My Courses')
@section('content')
<div class="page-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 style="margin:0">My Courses</h4>
      <p style="color:var(--gray);margin:0">{{ $courses->total() }} course(s)</p>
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
            <span class="badge badge-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$c->status]??'secondary' }}" 
                  style="position:absolute;top:10px;left:10px">
              {{ ucfirst($c->status) }}
            </span>
          </div>
          <div class="course-body">
            <h5>{{ $c->title }}</h5>
            <div class="course-meta">
              <span><i class="fas fa-users"></i> {{ $c->enrollments_count }} students</span>
              <span><i class="fas fa-book"></i> {{ $c->total_lessons }} lessons</span>
              <span><i class="fas fa-star"></i> {{ number_format($c->average_rating,1) }}</span>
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
            <th>Course</th>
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
            <td>
              <div class="d-flex align-items-center">
                <img src="{{ $c->thumbnail_url }}" width="50" height="35" class="me-3 rounded" 
                     onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'" style="object-fit:cover">
                <strong>{{ $c->title }}</strong>
              </div>
            </td>
            <td>
              <span class="badge badge-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$c->status]??'secondary' }}">
                {{ ucfirst($c->status) }}
              </span>
            </td>
            <td>{{ $c->enrollments_count }}</td>
            <td>{{ $c->total_lessons }}</td>
            <td><i class="fas fa-star text-warning"></i> {{ number_format($c->average_rating,1) }}</td>
            <td><strong>{{ $c->is_free ? 'FREE' : '₹'.number_format($c->price,0) }}</strong></td>
            <td class="text-end">
              <div style="display: flex; gap: 6px; justify-content: end;">
                <a href="{{ route('instructor.courses.edit',$c->id) }}" class="btn btn-sm btn-primary">
                  <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('instructor.courses.destroy',$c->id) }}" method="POST" style="display:inline;">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this course?">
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

    <div class="mt-4">{{ $courses->links() }}</div>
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