@extends('layouts.auth')
@section('title','Reset Password')
@section('content')
<div class="auth-wrap">
  <div class="auth-left">
    <div style="position:relative;z-index:1;text-align:center">
      <div style="width:100px;height:100px;border-radius:50%;background:rgba(108,62,244,.2);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:44px;color:#A78BFA"><i class="fas fa-lock"></i></div>
      <h2 style="color:#fff;font-weight:900;margin-bottom:12px">Create New Password</h2>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <div class="auth-logo"><div class="logo-icon"><i class="fas fa-graduation-cap"></i></div><h1>Edu<span>Learn</span></h1></div>
      <h2 class="auth-title">New Password</h2>
      @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
      <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">New Password</label>
          <div class="input-wrap"><i class="fas fa-lock inp-icon"></i><input type="password" name="password" id="pw1" class="form-control" minlength="8" required><span class="inp-icon-r toggle-pw" data-target="#pw1"><i class="fas fa-eye"></i></span></div>
        </div>
        <div class="mb-4"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fas fa-save"></i> Reset Password</button>
      </form>

      <!-- Back button (added) -->
      <div class="auth-divider">or</div>
      <p style="text-align:center;font-size:14px">
        <a href="{{ route('login') }}" class="auth-link">
          <i class="fas fa-arrow-left me-1"></i> Back to Login
        </a>
      </p>
    </div>
  </div>
</div>
@endsection