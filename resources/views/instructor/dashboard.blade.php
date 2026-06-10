@extends('layouts.instructor')
@section('title','Dashboard')
@section('content')
<div class="page-content">
  <div class="row g-3 mb-4">
    @foreach([['blue','fas fa-book',$stats['courses'],'Published Courses'],['purple','fas fa-users',number_format($stats['students']),'Total Students'],['green','fas fa-rupee-sign','₹'.number_format($stats['earnings']),'Earnings (70%)'],['yellow','fas fa-star',$stats['reviews'],'Reviews']] as [$c,$i,$v,$l])
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon {{ $c }}"><i class="{{ $i }}"></i></div><div class="stat-number">{{ $v }}</div><div class="stat-label">{{ $l }}</div><i class="{{ $i }} stat-bg-icon"></i></div></div>
    @endforeach
  </div>
  <div class="row g-4">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header"><h5>My Courses</h5><a href="{{ route('instructor.courses.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> New Course</a></div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Course</th><th>Students</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
              @forelse($courses as $c)
              <tr>
                <td><div style="display:flex;align-items:center;gap:8px"><img src="{{ $c->thumbnail_url }}" style="width:44px;height:33px;object-fit:cover;border-radius:6px;flex-shrink:0"><div><div class="fw-bold truncate" style="max-width:180px;font-size:13px">{{ $c->title }}</div><div style="font-size:11px;color:var(--gray)">{{ $c->is_free?'Free':'₹'.number_format($c->price,0) }}</div></div></div></td>
                <td><span class="badge badge-info">{{ $c->enrollments_count }}</span></td>
                <td><span class="badge badge-{{ ['published'=>'success','pending'=>'warning','draft'=>'secondary','rejected'=>'danger'][$c->status]??'secondary' }}">{{ ucfirst($c->status) }}</span></td>
                <td><a href="{{ route('instructor.courses.edit',$c->id) }}" class="btn btn-sm btn-light"><i class="fas fa-edit"></i></a></td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted p-4">No courses yet. <a href="{{ route('instructor.courses.create') }}">Create one</a></td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><h5>Recent Students</h5><a href="{{ route('instructor.students.index') }}" class="btn btn-sm btn-light">View All</a></div>
        <div class="card-body" style="padding:0">
          @forelse($recent_students as $e)
          <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid var(--gray-5)">
            <img src="{{ $e->user->avatar_url }}" class="avatar avatar-sm" alt="">
            <div style="flex:1;min-width:0"><div class="fw-bold" style="font-size:13px">{{ $e->user->name }}</div><div class="truncate" style="font-size:11px;color:var(--gray)">{{ $e->course->title }}</div></div>
            <div style="font-size:11px;color:var(--gray-2)">{{ $e->created_at->format('M d') }}</div>
          </div>
          @empty
          <div class="text-center text-muted p-4">No students yet</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
