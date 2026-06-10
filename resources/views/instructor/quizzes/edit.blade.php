@extends('layouts.instructor')
@section('title','Edit Quiz')
@section('content')
<div class="page-content">
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="card mb-4">
        <div class="card-header"><h5>Quiz Details</h5></div>
        <div class="card-body">
          <div class="mb-2"><div style="font-size:11px;color:var(--gray)">Title</div><div class="fw-bold">{{ $quiz->title }}</div></div>
          <div class="mb-2"><div style="font-size:11px;color:var(--gray)">Course</div><div>{{ $quiz->course->title }}</div></div>
          <div style="display:flex;gap:16px;margin-top:12px">
            <div style="text-align:center"><div style="font-size:1.4rem;font-weight:800;color:var(--primary)">{{ $quiz->questions->count() }}</div><div style="font-size:11px;color:var(--gray)">Questions</div></div>
            <div style="text-align:center"><div style="font-size:1.4rem;font-weight:800;color:var(--warning)">{{ $quiz->time_limit ?: '∞' }}</div><div style="font-size:11px;color:var(--gray)">Time(min)</div></div>
            <div style="text-align:center"><div style="font-size:1.4rem;font-weight:800;color:var(--success)">{{ $quiz->passing_marks }}%</div><div style="font-size:11px;color:var(--gray)">Passing</div></div>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-header"><h5><i class="fas fa-plus text-primary me-2"></i>Add Question</h5></div>
        <div class="card-body">
          <form method="POST" action="{{ route('instructor.quizzes.addQuestion',$quiz->id) }}">
            @csrf
            <div class="mb-3"><label class="form-label">Question *</label><textarea name="question_text" class="form-control" rows="3" placeholder="Enter question..." required></textarea></div>
            <div class="row g-2 mb-3">
              <div class="col-8"><label class="form-label">Type</label><select name="question_type" class="form-select"><option value="single">Single Choice</option><option value="multiple">Multiple Choice</option></select></div>
              <div class="col-4"><label class="form-label">Marks</label><input type="number" name="marks" class="form-control" value="1" min="1"></div>
            </div>
            <div class="mb-3">
              <label class="form-label">Options <span class="text-muted fs-sm">(✓ = correct)</span></label>
              <div id="optContainer">
                @for($i=0;$i<4;$i++)
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
                  <input type="checkbox" name="correct[]" value="{{ $i }}" style="width:16px;height:16px;flex-shrink:0">
                  <input type="text" name="options[]" class="form-control" placeholder="Option {{ $i+1 }}">
                </div>
                @endfor
              </div>
              <button type="button" onclick="addOpt()" class="btn btn-sm btn-light mt-1"><i class="fas fa-plus"></i> Add Option</button>
            </div>
            <div class="mb-3"><label class="form-label">Explanation <span class="text-muted">(optional)</span></label><textarea name="explanation" class="form-control" rows="2" placeholder="Explain the correct answer..."></textarea></div>
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus"></i> Add Question</button>
          </form>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header"><h5>Questions ({{ $quiz->questions->count() }})</h5></div>
        <div class="card-body" style="padding:0">
          @forelse($quiz->questions as $idx => $q)
          <div style="padding:16px;border-bottom:1px solid var(--gray-5)">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:10px">
              <div style="display:flex;gap:10px;align-items:flex-start">
                <div style="width:28px;height:28px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:800;color:var(--primary);font-size:12px;flex-shrink:0">{{ $idx+1 }}</div>
                <div>
                  <div class="fw-bold">{{ $q->question_text }}</div>
                  <div style="font-size:11px;color:var(--gray)">{{ ucfirst($q->question_type) }} choice · {{ $q->marks }} mark(s)</div>
                </div>
              </div>
              <form action="{{ route('instructor.questions.destroy',$q->id) }}" method="POST">@csrf @method('DELETE')<button class="btn btn-sm btn-danger btn-confirm-delete" data-msg="Delete question?"><i class="fas fa-trash"></i></button></form>
            </div>
            <div style="padding-left:38px">
              @foreach($q->options as $opt)
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                <div style="width:18px;height:18px;border-radius:50%;background:{{ $opt->is_correct?'var(--success)':'var(--gray-4)' }};display:flex;align-items:center;justify-content:center;flex-shrink:0">
                  @if($opt->is_correct)<i class="fas fa-check" style="font-size:9px;color:#fff"></i>@endif
                </div>
                <span style="font-size:13px;color:{{ $opt->is_correct?'var(--success)':'var(--dark)' }};font-weight:{{ $opt->is_correct?'600':'400' }}">{{ $opt->option_text }}</span>
              </div>
              @endforeach
              @if($q->explanation)
              <div style="margin-top:8px;padding:8px;background:var(--info-light);border-radius:6px;font-size:12px;color:var(--info)"><i class="fas fa-lightbulb me-1"></i>{{ $q->explanation }}</div>
              @endif
            </div>
          </div>
          @empty
          <div class="empty-state"><div class="empty-icon"><i class="fas fa-question"></i></div><h5>No questions yet</h5><p>Add questions using the form on the left.</p></div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
<script>
let oc=4;
function addOpt(){oc++;const c=document.getElementById('optContainer');const d=document.createElement('div');d.style.cssText='display:flex;align-items:center;gap:8px;margin-bottom:8px';d.innerHTML=`<input type="checkbox" name="correct[]" value="${oc-1}" style="width:16px;height:16px;flex-shrink:0"><input type="text" name="options[]" class="form-control" placeholder="Option ${oc}">`;c.appendChild(d);}
</script>
@endsection
