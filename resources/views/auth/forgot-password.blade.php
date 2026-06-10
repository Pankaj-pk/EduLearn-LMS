@extends('layouts.auth')
@section('title','Forgot Password')
@section('content')
<div class="auth-wrap">
  <div class="auth-left">
    <div style="position:relative;z-index:1;text-align:center">
      <div style="width:100px;height:100px;border-radius:50%;background:rgba(108,62,244,.2);display:flex;align-items:center;justify-content:center;margin:0 auto 24px;font-size:44px;color:#A78BFA"><i class="fas fa-key"></i></div>
      <h2 style="color:#fff;font-size:1.8rem;font-weight:900;margin-bottom:12px">Forgot Your Password?</h2>
      <p style="color:rgba(255,255,255,.7);font-size:15px">No worries! Enter your email and we'll send a reset link.</p>
    </div>
  </div>
  <div class="auth-right">
    <div class="auth-box">
      <div class="auth-logo"><div class="logo-icon"><i class="fas fa-graduation-cap"></i></div><h1>Edu<span>Learn</span></h1></div>
      <h2 class="auth-title">Reset Password</h2>
      <p class="auth-subtitle">Enter your email to receive a reset link</p>
      @if(session('success'))<div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
      <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-4"><label class="form-label">Email Address</label>
          <div class="input-wrap"><i class="fas fa-envelope inp-icon"></i><input type="email" name="email" class="form-control" placeholder="Your registered email" required></div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg btn-block"><i class="fas fa-paper-plane"></i> Send Reset Link</button>
      </form>
      <div class="auth-divider">or</div>
      <p style="text-align:center;font-size:14px"><a href="{{ route('login') }}" class="auth-link"><i class="fas fa-arrow-left me-1"></i>Back to Login</a></p>
    </div>
  </div>
</div>
@endsection
