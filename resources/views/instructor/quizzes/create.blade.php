@extends('layouts.instructor')
@section('title','Create Quiz')
@section('content')
<div class="page-content">
  <div class="row justify-content-center">
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header"><h5><i class="fas fa-question-circle text-primary me-2"></i>Create New Quiz</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('instructor.quizzes.store') }}">
            @csrf
            <div class="mb-3"><label class="form-label">Select Course *</label><select name="course_id" class="form-select" required><option value="">-- Select Course --</option>@foreach($courses as $c)<option value="{{ $c->id }}" {{ request('course_id')==$c->id?'selected':'' }}>{{ $c->title }}</option>@endforeach</select></div>
            <div class="mb-3"><label class="form-label">Quiz Title *</label><input type="text" name="title" class="form-control" placeholder="e.g. Chapter 1 Assessment" required></div>
            <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3" placeholder="Brief description..."></textarea></div>
            <div class="row g-3 mb-3">
              <div class="col-md-4"><label class="form-label">Time Limit (mins)</label><input type="number" name="time_limit" class="form-control" placeholder="0 = no limit" min="0" value="30"></div>
              <div class="col-md-4"><label class="form-label">Passing Marks (%)</label><input type="number" name="passing_marks" class="form-control" value="60" min="1" max="100"></div>
              <div class="col-md-4"><label class="form-label">Max Attempts</label><input type="number" name="max_attempts" class="form-control" value="3" min="1"></div>
            </div>
            <label style="display:flex;align-items:center;gap:8px;margin-bottom:20px;cursor:pointer"><input type="checkbox" name="shuffle_questions" value="1"><span style="font-size:13px">Shuffle questions randomly</span></label>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Create Quiz & Add Questions</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
