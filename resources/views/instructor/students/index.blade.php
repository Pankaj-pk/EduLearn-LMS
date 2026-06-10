@extends('layouts.instructor')
@section('title','My Students')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header"><h5>My Students <span class="badge badge-primary ms-2">{{ $enrollments->total() }}</span></h5></div>
    <div class="card-body" style="padding-bottom:0;border-bottom:1px solid var(--gray-4)">
      <form class="row g-2" method="GET">
        <div class="col-md-4"><div class="input-wrap"><i class="fas fa-search inp-icon"></i><input type="text" name="q" class="form-control" placeholder="Search student..." value="{{ request('q') }}"></div></div>
        <div class="col-md-4"><select name="course" class="form-select"><option value="">All Courses</option>@foreach($courses as $c)<option value="{{ $c->id }}" {{ request('course')==$c->id?'selected':'' }}>{{ $c->title }}</option>@endforeach</select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="fas fa-filter"></i></button></div>
      </form>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Student</th><th>Course</th><th>Progress</th><th>Enrolled</th></tr></thead>
        <tbody>
          @forelse($enrollments as $e)
          <tr>
            <td><div style="display:flex;align-items:center;gap:8px"><img src="{{ $e->user->avatar_url }}" class="avatar avatar-sm" alt=""><div><div class="fw-bold">{{ $e->user->name }}</div><div style="font-size:11px;color:var(--gray)">{{ $e->user->email }}</div></div></div></td>
            <td class="truncate" style="max-width:180px">{{ $e->course->title }}</td>
            <td style="min-width:140px">
              @php $p = $e->user->getCourseProgress($e->course_id) @endphp
              <div style="display:flex;align-items:center;gap:8px"><div style="flex:1"><div class="progress-wrap"><div class="progress-fill" data-width="{{ $p }}"></div></div></div><span style="font-size:12px;font-weight:700">{{ $p }}%</span></div>
            </td>
            <td style="font-size:12px">{{ $e->created_at->format('M d, Y') }}</td>
          </tr>
          @empty
          <tr><td colspan="4" class="text-center text-muted p-4">No students found</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $enrollments->links() }}</div>
  </div>
</div>
@endsection
