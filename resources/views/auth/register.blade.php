@extends('layouts.auth')
@section('title','Register')
@section('content')
<div class="auth-wrap">
  <div class="auth-left">
    <div style="position:relative;z-index:1">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:36px">
        <div style="width:44px;height:44px;background:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px"><i class="fas fa-graduation-cap"></i></div>
        <span style="color:#fff;font-size:1.4rem;font-weight:800">Edu<span style="color:#A78BFA">Learn</span></span>
      </div>
      <h2 style="color:#fff;font-size:2rem;font-weight:900;margin-bottom:12px">Join 50,000+<br><span style="color:#A78BFA">Learners Today</span></h2>
      <p style="color:rgba(255,255,255,.7);margin-bottom:32px;font-size:15px">Start your free account and access premium courses, quizzes, and certificates.</p>
      <div style="background:rgba(255,255,255,.06);border-radius:16px;padding:24px">
        <div style="color:#A78BFA;font-size:13px;font-weight:700;margin-bottom:14px">✨ What you get for free</div>
        @foreach(['Access to 100+ free courses','Progress tracking & analytics','Quiz attempts & results','Certificate generation','Community support'] as $f)
        <div style="display:flex;align-items:center;gap:10px;color:#CBD5E1;font-size:13.5px;margin-bottom:10px"><i class="fas fa-check-circle" style="color:var(--success)"></i> {{ $f }}</div>
        @endforeach
      </div>
    </div>
  </div>
  <div class="auth-right" style="overflow-y:auto">
    <div class="auth-box">
      <div class="auth-logo"><div class="logo-icon"><i class="fas fa-graduation-cap"></i></div><h1>Edu<span>Learn</span></h1></div>
      <h2 class="auth-title">Create Account</h2>
      <p class="auth-subtitle">Join our learning community today</p>
      @if(session('error'))<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
      @if($errors->any())<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>@endif

      <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div class="mb-3">
          <label class="form-label">I want to register as</label>
          <div style="display:flex;gap:10px">
            @foreach([['student','fas fa-user-graduate','Student','Learn courses'],['instructor','fas fa-chalkboard-teacher','Instructor','Teach & earn']] as [$r,$icon,$label,$sub])
            <label id="lbl-{{ $r }}" style="flex:1;border:2px solid {{ old('role','student')===$r?'var(--primary)':'var(--gray-4)' }};background:{{ old('role','student')===$r?'var(--primary-light)':'#fff' }};border-radius:var(--radius-sm);padding:12px;cursor:pointer;display:flex;align-items:center;gap:8px;transition:all .2s">
              <input type="radio" name="role" value="{{ $r }}" {{ old('role','student')===$r?'checked':'' }} onchange="selectRole('{{ $r }}')" style="display:none">
              <i class="{{ $icon }}" style="color:var(--primary)"></i>
              <div><div style="font-weight:600;font-size:13px">{{ $label }}</div><div style="font-size:11px;color:var(--gray)">{{ $sub }}</div></div>
            </label>
            @endforeach
          </div>
        </div>
        <div class="mb-3"><label class="form-label">Full Name</label>
          <div class="input-wrap"><i class="fas fa-user inp-icon"></i><input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Your full name" value="{{ old('name') }}" required></div>
        </div>
        <div class="mb-3"><label class="form-label">Email Address</label>
          <div class="input-wrap"><i class="fas fa-envelope inp-icon"></i><input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="your@email.com" value="{{ old('email') }}" required></div>
        </div>
        <div class="row g-2 mb-3">
          <div class="col-6"><label class="form-label">Password</label>
            <div class="input-wrap"><i class="fas fa-lock inp-icon"></i><input type="password" name="password" id="pw1" class="form-control" placeholder="Min 8 chars" required minlength="8"><span class="inp-icon-r toggle-pw" data-target="#pw1"><i class="fas fa-eye"></i></span></div>
          </div>
          <div class="col-6"><label class="form-label">Confirm</label>
            <div class="input-wrap"><i class="fas fa-lock inp-icon"></i><input type="password" name="password_confirmation" class="form-control" placeholder="Repeat" required></div>
          </div>
        </div>
        <label style="display:flex;align-items:flex-start;gap:8px;margin-bottom:16px;cursor:pointer">
          <input type="checkbox" name="agree" style="margin-top:3px" required>
          <span style="font-size:13px;color:var(--gray)">I agree to the <a href="#" class="auth-link">Terms</a> and <a href="#" class="auth-link">Privacy Policy</a></span>
        </label>
        <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fas fa-user-plus"></i> Create Account</button>
      </form>
      <div class="auth-divider">or</div>
      <p style="text-align:center;font-size:14px;color:var(--gray)">Already have an account? <a href="{{ route('login') }}" class="auth-link">Sign in</a></p>
    </div>
  </div>
</div>
<script>
function selectRole(r){['student','instructor'].forEach(x=>{const l=document.getElementById('lbl-'+x);l.style.borderColor=x===r?'var(--primary)':'var(--gray-4)';l.style.background=x===r?'var(--primary-light)':'#fff';});}
</script>
@endsection
