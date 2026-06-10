@extends('layouts.admin')
@section('title','Quizzes')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header"><h5>All Quizzes</h5></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Quiz</th><th>Course</th><th>Instructor</th><th>Questions</th><th>Attempts</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
          @forelse($quizzes as $q)
          <tr>
            <td class="fw-bold">{{ $q->title }}</td>
            <td>{{ $q->course->title }}</td>
            <td>{{ $q->course->instructor->name }}</td>
            <td><span class="badge badge-info">{{ $q->questions_count }}</span></td>
            <td>{{ $q->attempts_count }}</td>
            <td><span class="badge badge-{{ $q->is_published?'success':'secondary' }}">{{ $q->is_published?'Published':'Draft' }}</span></td>
            <td>
              <form action="{{ route('admin.quizzes.destroy',$q->id) }}" method="POST" style="display:inline">@csrf @method('DELETE')
                <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this quiz?"><i class="fas fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center text-muted p-4">No quizzes found</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $quizzes->links() }}</div>
  </div>
</div>
@endsection
