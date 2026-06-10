@extends('layouts.student')
@section('title','Quiz')
@section('content')
<div class="page-content">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      @if(session('result'))
      @php $r = session('result') @endphp
      <div class="card" style="text-align:center;padding:40px 32px;margin-bottom:24px">
        <div style="width:100px;height:100px;border-radius:50%;background:{{ $r['passed'] ? 'var(--success-light)' : 'var(--danger-light)' }};display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:40px">{{ $r['passed'] ? '🏆' : '😔' }}</div>
        <h2 style="font-size:2.5rem;font-weight:900;color:{{ $r['passed'] ? 'var(--success)' : 'var(--danger)' }}">{{ $r['score'] }}%</h2>
        <h4>{{ $r['passed'] ? 'Congratulations! You Passed!' : 'Not Passed – Try Again' }}</h4>
        <p style="color:var(--gray)">You scored {{ $r['obtained'] }}/{{ $r['total'] }} marks. Passing: {{ $quiz->passing_marks }}%</p>
        <div style="display:flex;justify-content:center;gap:12px;margin-top:16px;flex-wrap:wrap">
          @if($attempt_count < $quiz->max_attempts && !$r['passed'])
          <a href="{{ route('student.quizzes.show',$quiz->id) }}" class="btn btn-primary"><i class="fas fa-redo"></i> Try Again</a>
          @endif
          <a href="{{ route('student.learn',$quiz->course_id) }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back to Course</a>
        </div>
      </div>
      @endif

      @if($attempt_count >= $quiz->max_attempts && !session('result'))
      <div class="card" style="text-align:center;padding:40px">
        <div style="font-size:48px;margin-bottom:16px">⚠️</div>
        <h4>Maximum Attempts Reached</h4>
        <p style="color:var(--gray)">You've used all {{ $quiz->max_attempts }} attempts.</p>
        <a href="{{ route('student.quizzes.index') }}" class="btn btn-primary">My Quizzes</a>
      </div>
      @else
      @if(!session('result'))
      <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
          <div>
            <h5 style="margin:0">{{ $quiz->title }}</h5>
            <div style="font-size:13px;color:var(--gray)">{{ $quiz->questions->count() }} questions · Pass: {{ $quiz->passing_marks }}% · Attempt {{ $attempt_count+1 }}/{{ $quiz->max_attempts }}</div>
          </div>
          @if($quiz->time_limit > 0)
          <div style="background:var(--danger-light);padding:10px 18px;border-radius:var(--radius-sm);font-size:1.1rem;font-weight:800;color:var(--danger)">
            <i class="fas fa-clock me-1"></i><span id="quizTimer" data-seconds="{{ $quiz->time_limit * 60 }}">{{ $quiz->time_limit }}:00</span>
          </div>
          @endif
        </div>
      </div>
      <form method="POST" action="{{ route('student.quizzes.submit',$quiz->id) }}" id="quizForm">
        @csrf
        @foreach($quiz->questions as $i => $q)
        <div class="card mb-3">
          <div class="card-body">
            <div style="display:flex;gap:10px;margin-bottom:14px">
              <div style="width:28px;height:28px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-weight:800;color:var(--primary);font-size:12px;flex-shrink:0">{{ $i+1 }}</div>
              <div><div class="fw-bold" style="font-size:15px">{{ $q->question_text }}</div><div style="font-size:11px;color:var(--gray)">{{ $q->marks }} mark(s) · {{ ucfirst($q->question_type) }} choice</div></div>
            </div>
            @foreach($q->options as $opt)
            <label style="display:flex;align-items:center;gap:10px;padding:10px 14px;border:1.5px solid var(--gray-4);border-radius:8px;margin-bottom:8px;cursor:pointer;transition:all .15s">
              <input type="{{ $q->question_type === 'multiple' ? 'checkbox' : 'radio' }}" name="answer_{{ $q->id }}{{ $q->question_type === 'multiple' ? '[]' : '' }}" value="{{ $opt->id }}" style="width:16px;height:16px">
              <span style="font-size:13.5px">{{ $opt->option_text }}</span>
            </label>
            @endforeach
          </div>
        </div>
        @endforeach
        <div class="card">
          <div class="card-body d-flex justify-content-between">
            <a href="{{ route('student.learn',$quiz->course_id) }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back</a>
            <button type="submit" class="btn btn-primary btn-lg" onclick="return confirm('Submit quiz? You cannot change answers.')"><i class="fas fa-paper-plane"></i> Submit Quiz</button>
          </div>
        </div>
      </form>
      @endif
      @endif
    </div>
  </div>
</div>
@endsection
