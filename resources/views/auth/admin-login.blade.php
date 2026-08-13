@extends('layouts.auth')
@section('title','Admin Login')
@section('content')

<div class="auth-wrap">
  <div class="auth-left" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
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
      <h2 style="color:#fff;font-size:2rem;font-weight:900;margin-bottom:12px">Admin<br><span style="color:#A78BFA">Control Panel</span></h2>
      <p style="color:rgba(255,255,255,.7);margin-bottom:32px;font-size:15px">Manage courses, users, and system settings.</p>
      @foreach([['fas fa-users-cog','User Management','Manage students & instructors'],['fas fa-book','Course Control','Create & manage courses'],['fas fa-chart-pie','Analytics','View platform statistics'],['fas fa-cog','System Settings','Configure your LMS']] as [$icon,$title,$sub])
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
      </a>
      <h2 class="auth-title">Admin Login 🔐</h2>
      <p class="auth-subtitle">Sign in to manage your platform</p>
      
      @if(session('error'))
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
      @endif
      @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
      @endif

      <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        <input type="hidden" name="role" value="admin">

        <div class="mb-3">
          <label class="form-label">Admin Email Address</label>
          <div class="input-wrap">
            <i class="fas fa-envelope inp-icon"></i>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Enter admin email" value="{{ old('email') }}" required>
          </div>
          @error('email')
            <div class="text-danger" style="font-size:12px;margin-top:4px">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-4">
          <div class="d-flex justify-content-between mb-1">
            <label class="form-label mb-0">Password</label>
            <a href="{{ route('password.request') }}" class="auth-link" style="font-size:12px">Forgot password?</a>
          </div>
          <div class="input-wrap">
            <i class="fas fa-lock inp-icon"></i>
            <input type="password" name="password" id="pwField" class="form-control" placeholder="Enter your password" required>
            <span class="inp-icon-r toggle-pw" data-target="#pwField"><i class="fas fa-eye"></i></span>
          </div>
        </div> 

        <div style="display:flex;align-items:center;gap:8px;margin-bottom:16px">
          <input type="checkbox" name="remember" id="rememberMe" style="width:16px;height:16px">
          <label for="rememberMe" style="font-size:13px;color:var(--gray);cursor:pointer">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary btn-lg btn-block">
          <i class="fas fa-shield-alt"></i> Admin Sign In
        </button>
      </form>

      <div class="auth-divider">or</div>
      
      <a href="{{ route('login') }}" class="btn btn-outline-secondary w-100 py-2 mb-3">
        <i class="fas fa-user-graduate me-2"></i> Student / Instructor Login
      </a>

      <p style="text-align:center;font-size:14px;color:var(--gray)">Back to <a href="{{ url('/') }}" class="auth-link">Homepage</a></p>
    </div>
  </div>
</div>

@endsection