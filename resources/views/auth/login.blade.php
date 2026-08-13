@extends('layouts.auth')
@section('title','Login')
@section('content') 
<div class="auth-wrap">
  <div class="auth-left">
    <div style="position:relative;z-index:1">
<a href="{{ url('/') }}" style="text-decoration:none;">
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:36px">
        <div style="width:44px;height:44px;background:var(--primary);border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px">
            <i class="fas fa-graduation-cap"></i>
        </div>

        <span style="color:#fff;font-size:1.4rem;font-weight:800"> 
            Edu<span style="color:#A78BFA">Learn</span>
        </span>
    </div>
</a>
      <h2 style="color:#fff;font-size:2rem;font-weight:900;margin-bottom:12px">Transform Your<br><span style="color:#A78BFA">Learning Journey</span></h2>
      <p style="color:rgba(255,255,255,.7);margin-bottom:32px;font-size:15px">Access expert-led courses, track progress, earn verified certificates.</p>
      @foreach([['fas fa-play-circle','1,200+ Video Courses','HD quality with progress tracking'],['fas fa-certificate','Verified Certificates','Industry-recognized credentials'],['fas fa-chart-line','Smart Analytics','Real-time progress dashboards'],['fas fa-users','Expert Instructors','Learn from professionals']] as [$icon,$title,$sub])
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:18px">
        <div style="width:42px;height:42px;border-radius:12px;background:rgba(108,62,244,.25);display:flex;align-items:center;justify-content:center;color:#A78BFA;font-size:18px;flex-shrink:0"><i class="{{ $icon }}"></i></div>
        <div><div style="color:#fff;font-size:14px;font-weight:600">{{ $title }}</div><div style="color:rgba(255,255,255,.55);font-size:12px">{{ $sub }}</div></div>
      </div>
      @endforeach
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
<a href="{{ url('/') }}" class="auth-logo" style="text-decoration:none;">
    <div class="logo-icon">
        <i class="fas fa-graduation-cap"></i>
    </div>
    <h1>Edu<span>Learn</span></h1>
</a>      <h2 class="auth-title">Welcome back 👋</h2>
      <p class="auth-subtitle">Sign in to continue your learning journey</p>
      @if(session('error'))<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
      @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="role-tabs">
          <button type="button" class="role-tab active" data-role="student"><i class="fas fa-user-graduate me-1"></i> Student</button>
          <button type="button" class="role-tab" data-role="instructor"><i class="fas fa-chalkboard-teacher me-1"></i> Instructor</button>
          {{-- <button type="button" class="role-tab" data-role="admin"><i class="fas fa-shield-alt me-1"></i> Admin</button> --}}
        </div>
        <input type="hidden" name="role" id="roleInput" value="student">

        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <div class="input-wrap"><i class="fas fa-envelope inp-icon"></i>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter your email" value="{{ old('email') }}" required>
          </div>
          @error('email')<div class="text-danger" style="font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
          <div class="d-flex justify-content-between mb-1">
            <label class="form-label mb-0">Password</label>
            <a href="{{ route('password.request') }}" class="auth-link" style="font-size:12px">Forgot password?</a>
          </div>
          <div class="input-wrap"><i class="fas fa-lock inp-icon"></i>
            <input type="password" name="password" id="pwField" class="form-control" placeholder="Enter your password" required>
            <span class="inp-icon-r toggle-pw" data-target="#pwField"><i class="fas fa-eye"></i></span>
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px">
          <input type="checkbox" name="remember" id="rememberMe" style="width:16px;height:16px">
          <label for="rememberMe" style="font-size:13px;color:var(--gray);cursor:pointer">Remember me</label>
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fas fa-sign-in-alt"></i> Sign In</button>
      </form>

      {{-- Divider --}}
      <div class="auth-divider">or</div>

      {{-- Google Sign In Button --}}
  {{-- Google Sign In Button --}}
<a href="#" id="googleLoginBtn" class="btn btn-outline-danger w-100 py-2 mb-3">
    <i class="fab fa-google me-2"></i> Sign in with Google
</a>

<script>
    document.getElementById('googleLoginBtn').addEventListener('click', function(e) {
        e.preventDefault();
        // Get selected role from the role tabs
        let selectedRole = document.querySelector('.role-tab.active')?.getAttribute('data-role') || 'student';
        window.location.href = "{{ route('auth.google') }}?role=" + selectedRole;
    });
</script>

      <p style="text-align:center;font-size:14px;color:var(--gray)">Don't have an account? <a href="{{ route('register') }}" class="auth-link">Create one free</a></p>
    </div>
  </div>
</div>
@endsection