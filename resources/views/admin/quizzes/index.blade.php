@extends('layouts.admin')
@section('title','Quizzes')
@section('content')
<div class="page-content">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">All Quizzes</h5>
      <span class="badge bg-primary">{{ $quizzes->total() }} total</span>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th style="width:50px">S/N</th>
            <th>Quiz</th>
            <th>Course</th>
            <th>Instructor</th>
            <th>Questions</th>
            <th>Attempts</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($quizzes as $q)
          <tr>
            <td>{{ ($quizzes->currentPage() - 1) * $quizzes->perPage() + $loop->iteration }}</td>
            <td class="fw-bold">{{ $q->title }}</td>
            <td>{{ $q->course->title }}</td>
            <td>{{ $q->course->instructor->name }}</td>
            <td><span class="badge bg-info">{{ $q->questions_count }}</span></td>
            <td>{{ $q->attempts_count }}</td>
            <td><span class="badge bg-{{ $q->is_published ? 'success' : 'secondary' }}">{{ $q->is_published ? 'Published' : 'Draft' }}</span></td>
            <td>
              <form action="{{ route('admin.quizzes.destroy',$q->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete this quiz?">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          @empty
          <td>
            <td colspan="8" class="text-center text-muted py-4">No quizzes found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="card-footer">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
          Showing {{ $quizzes->firstItem() ?? 0 }} to {{ $quizzes->lastItem() ?? 0 }} of {{ $quizzes->total() }} quizzes
        </div>
        <div>
          {{ $quizzes->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>
    
  </div>
</div>
@endsection