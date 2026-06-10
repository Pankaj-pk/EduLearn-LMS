@extends('layouts.student')
@section('title','My Wishlist')
@section('content')
<div class="page-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h4 style="margin:0">My Wishlist</h4>
      <p style="color:var(--gray);margin:0">{{ $wishlist->count() }} saved</p>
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

  @if($wishlist->isEmpty())
    <div class="empty-state">
      <div class="empty-icon"><i class="fas fa-heart"></i></div>
      <h5>Wishlist is empty</h5>
      <p>Browse courses and save the ones you want to take later.</p>
      <a href="{{ route('courses.index') }}" class="btn btn-primary">Browse Courses</a>
    </div>
  @else
    <!-- Grid View -->
    <div id="gridView" class="row g-4">
      @foreach($wishlist as $w)
      @php $c = $w->course @endphp
      <div class="col-md-6 col-xl-4">
        <div class="course-card">
          <img src="{{ $c->thumbnail_url }}" class="course-thumb" 
               onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
          
          <div class="course-body" style="flex:1">
            <div style="display:flex;justify-content:space-between;margin-bottom:8px">
              <span class="course-badge badge-{{ $c->level }}">{{ ucfirst($c->level) }}</span>
              <form action="{{ route('student.wishlist.remove',$w->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--danger);font-size:16px">
                  <i class="fas fa-heart"></i>
                </button>
              </form>
            </div>
            <h5>{{ $c->title }}</h5>
            <div style="font-size:12px;color:var(--gray)">By {{ $c->instructor->name }}</div>
          </div>
          
          <div class="course-footer">
            <div class="course-price">
              {{ $c->is_free ? '<span style="color:var(--success)">FREE</span>' : '₹'.number_format($c->price,0) }}
            </div>
            <a href="{{ route('courses.show',$c->slug) }}" class="btn btn-primary btn-sm">Enroll Now</a>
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
            <th>Instructor</th>
            <th>Level</th>
            <th>Price</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($wishlist as $w)
          @php $c = $w->course @endphp
          <tr>
            <td>
              <div class="d-flex align-items-center">
                <img src="{{ $c->thumbnail_url }}" width="50" height="35" class="me-3 rounded" 
                     onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'" style="object-fit:cover">
                <strong>{{ $c->title }}</strong>
              </div>
            </td>
            <td>{{ $c->instructor->name }}</td>
            <td>
              <span class="course-badge badge-{{ $c->level }}">{{ ucfirst($c->level) }}</span>
            </td>
            <td>
              <strong>{{ $c->is_free ? '<span style="color:var(--success)">FREE</span>' : '₹'.number_format($c->price,0) }}</strong>
            </td>
            <td class="text-end">
              <form action="{{ route('student.wishlist.remove',$w->id) }}" method="POST" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger me-2">
                  <i class="fas fa-heart"></i> Remove
                </button>
              </form>
              <a href="{{ route('courses.show',$c->slug) }}" class="btn btn-primary btn-sm">
                Enroll Now
              </a>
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