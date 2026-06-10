@extends('layouts.student')
@section('title','My Dashboard')
@section('content')
<div class="page-content">
  {{-- Welcome Banner --}}
  <div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);border-radius:var(--radius-xl);padding:28px 32px;margin-bottom:24px;position:relative;overflow:hidden">
    <div style="position:absolute;right:-20px;top:-20px;width:180px;height:180px;border-radius:50%;background:rgba(255,255,255,.08)"></div>
    <div style="position:absolute;right:60px;bottom:-40px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
    <div style="position:relative;z-index:1">
      <h3 style="color:#fff;margin-bottom:6px">👋 Welcome back, {{ explode(' ', auth()->user()->name)[0] }}!</h3>
      <p style="color:rgba(255,255,255,.75);margin-bottom:20px">Continue your learning journey. You have {{ $stats['enrolled'] }} courses enrolled.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="{{ route('student.courses.index') }}" class="btn btn-white btn-sm"><i class="fas fa-play"></i> Continue Learning</a>
        <a href="{{ route('courses.index') }}" class="btn btn-sm" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3)"><i class="fas fa-search"></i> Browse Courses</a>
      </div>
    </div>
  </div>

  {{-- Stats --}}
  <div class="row g-3 mb-4">
    @foreach([['purple','fas fa-book-open',$stats['enrolled'],'Enrolled'],['green','fas fa-check-circle',$stats['completed'],'Completed'],['yellow','fas fa-certificate',$stats['certs'],'Certificates'],['blue','fas fa-question-circle',$stats['quizzes'],'Quiz Attempts']] as [$c,$i,$v,$l])
    <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon {{ $c }}"><i class="{{ $i }}"></i></div><div class="stat-number">{{ $v }}</div><div class="stat-label">{{ $l }}</div><i class="{{ $i }} stat-bg-icon"></i></div></div>
    @endforeach
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header"><h5>Continue Learning</h5><a href="{{ route('student.courses.index') }}" class="btn btn-sm btn-light">View All</a></div>
        <div class="card-body" style="padding:0">
          @forelse($enrollments as $e)
          <div style="display:flex;gap:14px;padding:16px;border-bottom:1px solid var(--gray-5);align-items:flex-start">
            <img src="{{ $e->course->thumbnail_url }}" onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'" style="width:80px;height:56px;object-fit:cover;border-radius:8px;flex-shrink:0">
            <div style="flex:1;min-width:0">
              <div class="fw-bold truncate" style="font-size:14px;margin-bottom:4px">{{ $e->course->title }}</div>
              <div style="font-size:12px;color:var(--gray);margin-bottom:8px">{{ $e->course->instructor->name }}</div>
              <div style="display:flex;align-items:center;gap:10px">
                <div style="flex:1"><div class="progress-wrap"><div class="progress-fill {{ $e->progress >= 100 ? 'success' : '' }}" data-width="{{ $e->progress }}"></div></div></div>
                <span style="font-size:12px;font-weight:700;color:{{ $e->progress >= 100 ? 'var(--success)' : 'var(--primary)' }};white-space:nowrap">{{ $e->progress }}%</span>
              </div>
            </div>
            <a href="{{ route('student.learn',$e->course_id) }}" class="btn btn-primary btn-sm" style="white-space:nowrap"><i class="fas fa-play"></i> {{ $e->progress > 0 ? 'Continue' : 'Start' }}</a>
          </div>
          @empty
          <div class="empty-state"><div class="empty-icon"><i class="fas fa-book"></i></div><h5>No courses enrolled yet</h5><p>Browse our catalog and start learning.</p><a href="{{ route('courses.index') }}" class="btn btn-primary"><i class="fas fa-search"></i> Browse Courses</a></div>
          @endforelse
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      @if($subscription)
      <div class="card mb-4" style="background:linear-gradient(135deg,#F59E0B,#D97706);border:none">
        <div class="card-body">
          <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px">
            <i class="fas fa-crown" style="color:#fff;font-size:24px"></i>
            <div><div style="color:#fff;font-weight:800;font-size:16px">{{ $subscription->plan->name }} Plan</div><div style="color:rgba(255,255,255,.8);font-size:12px">Active Subscription</div></div>
          </div>
          <div style="color:rgba(255,255,255,.9);font-size:13px">{{ $subscription->expires_at ? 'Expires: '.$subscription->expires_at->format('M d, Y') : 'Lifetime Access ♾️' }}</div>
        </div>
      </div>
      @else
      <div class="card mb-4" style="border:2px dashed var(--primary-light)">
        <div class="card-body" style="text-align:center">
          <i class="fas fa-crown" style="color:var(--warning);font-size:32px;margin-bottom:10px;display:block"></i>
          <h6>Upgrade to Premium</h6>
          <p style="font-size:13px;color:var(--gray)">Unlock unlimited courses & certificates</p>
          <a href="{{ route('student.subscription.index') }}" class="btn btn-primary btn-sm btn-block"><i class="fas fa-arrow-up"></i> View Plans</a>
        </div>
      </div>
      @endif

      <div class="card">
        <div class="card-header"><h5>Certificates</h5><a href="{{ route('student.certificates.index') }}" class="btn btn-sm btn-light">View All</a></div>
        <div class="card-body" style="padding:0">
          @forelse($certificates as $cert)
          <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;border-bottom:1px solid var(--gray-5)">
            <div style="width:36px;height:36px;background:var(--warning-light);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0"><i class="fas fa-certificate" style="color:var(--warning)"></i></div>
            <div style="flex:1;min-width:0"><div class="fw-bold truncate" style="font-size:13px">{{ $cert->course->title }}</div><div style="font-size:11px;color:var(--gray)">{{ $cert->created_at->format('M d, Y') }}</div></div>
            <a href="{{ route('student.certificates.download',$cert->id) }}" class="btn btn-sm btn-light"><i class="fas fa-download"></i></a>
          </div>
          @empty
          <div style="padding:20px;text-align:center;color:var(--gray);font-size:13px"><i class="fas fa-certificate" style="font-size:24px;color:var(--gray-3);margin-bottom:8px;display:block"></i>No certificates yet</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
