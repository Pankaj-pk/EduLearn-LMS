@extends('layouts.public')
@section('title','About Us')
@section('content')
<div style="background:linear-gradient(135deg,var(--dark) 0%,#2D1B69 100%);padding:80px 0;text-align:center">
  <div class="container-pub"><h1 style="color:#fff;font-size:2.8rem;font-weight:900;margin-bottom:16px">About <span style="color:#A78BFA">EduLearn</span></h1>
    <p style="color:rgba(255,255,255,.75);font-size:1.1rem;max-width:600px;margin:0 auto">We're on a mission to make quality education accessible to everyone, everywhere.</p>
  </div>
</div>
<div class="container-pub" style="padding:60px 0">
  <div class="row g-5 align-items-center mb-5">
    <div class="col-lg-6">
      <h2 style="font-weight:900;margin-bottom:16px">Our <span style="color:var(--primary)">Mission</span></h2>
      <p style="color:var(--gray);font-size:15px;line-height:1.8;margin-bottom:20px">EduLearn was founded with a simple belief: everyone deserves access to world-class education. We connect passionate instructors with eager learners around the globe.</p>
      <p style="color:var(--gray);font-size:15px;line-height:1.8">Our platform provides everything needed for effective online learning — from high-quality video courses and interactive quizzes to verified certificates and real-time progress tracking.</p>
    </div>
    <div class="col-lg-6">
      <div class="row g-3">
        @foreach([['50K+','Students worldwide'],['1200+','Courses available'],['200+','Expert instructors'],['98%','Satisfaction rate']] as [$v,$l])
        <div class="col-6"><div class="card" style="text-align:center;padding:28px 16px"><div style="font-size:2.2rem;font-weight:900;color:var(--primary)">{{ $v }}</div><div style="font-size:13px;color:var(--gray);margin-top:4px">{{ $l }}</div></div></div>
        @endforeach
      </div>
    </div>
  </div>
  <div style="text-align:center;padding:40px;background:linear-gradient(135deg,var(--primary),var(--primary-dark));border-radius:var(--radius-xl)">
    <h3 style="color:#fff;margin-bottom:12px">Ready to Join Our Community?</h3>
    <p style="color:rgba(255,255,255,.8);margin-bottom:24px">Start your learning journey today with thousands of courses.</p>
    <a href="{{ route('register') }}" class="btn btn-white btn-lg">🚀 Get Started Free</a>
  </div>
</div>
@endsection
