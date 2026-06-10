@extends('layouts.admin')
@section('title','Student Detail')
@section('content')
<div class="page-content">
  <div class="mb-3"><a href="{{ route('admin.students.index') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left me-1"></i>Back to Students</a></div>
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card mb-4" style="text-align:center;padding:28px 20px">
        <img src="{{ $student->avatar_url }}" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:4px solid var(--primary-light);margin:0 auto 14px">
        <h5>{{ $student->name }}</h5>
        <div style="color:var(--gray);font-size:13px;margin-bottom:8px">{{ $student->email }}</div>
        <span class="badge badge-{{ $student->is_active?'success':'danger' }}">{{ $student->is_active?'Active':'Blocked' }}</span>
        <div style="display:flex;gap:20px;justify-content:center;padding:14px 0;margin-top:14px;border-top:1px solid var(--gray-4)">
          <div style="text-align:center"><div style="font-size:1.3rem;font-weight:800;color:var(--primary)">{{ $student->enrollments->count() }}</div><div style="font-size:11px;color:var(--gray)">Enrolled</div></div>
          <div style="text-align:center"><div style="font-size:1.3rem;font-weight:800;color:var(--success)">{{ $student->certificates->count() }}</div><div style="font-size:11px;color:var(--gray)">Certs</div></div>
        </div>
        <div style="font-size:12px;color:var(--gray-2)">Member since {{ $student->created_at->format('M Y') }}</div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-header"><h5>Enrolled Courses</h5></div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Course</th><th>Progress</th><th>Enrolled</th></tr></thead>
            <tbody>
              @forelse($student->enrollments as $e)
              <tr>
                <td class="fw-bold">{{ $e->course->title }}</td>
                <td>
                  @php $p = auth()->user()->getCourseProgress($e->course_id) @endphp
                  <div style="display:flex;align-items:center;gap:8px">
                    <div style="flex:1"><div class="progress-wrap"><div class="progress-fill" data-width="{{ $p }}"></div></div></div>
                    <span style="font-size:12px;font-weight:700">{{ $p }}%</span>
                  </div>
                </td>
                <td style="font-size:12px">{{ $e->created_at->format('M d, Y') }}</td>
              </tr>
              @empty
              <tr><td colspan="3" class="text-center text-muted p-4">No enrollments</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h5>Quiz History</h5></div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Quiz</th><th>Score</th><th>Result</th><th>Date</th></tr></thead>
            <tbody>
              @forelse($student->quizAttempts as $a)
              <tr>
                <td>{{ $a->quiz->title }}</td>
                <td>{{ $a->obtained_marks }}/{{ $a->total_marks }} ({{ round($a->score) }}%)</td>
                <td><span class="badge badge-{{ $a->passed?'success':'danger' }}">{{ $a->passed?'Passed':'Failed' }}</span></td>
                <td style="font-size:12px">{{ $a->created_at->format('M d, Y') }}</td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted p-3">No quiz attempts</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
