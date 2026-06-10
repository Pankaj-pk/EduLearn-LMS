@extends('layouts.public')
@section('title','Features')
@section('content')
<div style="background:linear-gradient(135deg,var(--dark),#2D1B69);padding:80px 0;text-align:center">
  <div class="container-pub">
    <h1 style="color:#fff;font-size:2.8rem;font-weight:900;margin-bottom:16px">Platform <span style="color:#A78BFA">Features</span></h1>
    <p style="color:rgba(255,255,255,.75);font-size:1.1rem">Everything you need for a complete learning experience</p>
  </div>
</div>
<div class="container-pub" style="padding:60px 0">
  <div class="row g-4">
    @foreach([
      ['fas fa-play-circle','purple','Video Learning','HD video lessons with support for YouTube, Vimeo, and direct uploads. Built-in progress tracking.'],
      ['fas fa-file-pdf','danger','PDF Lessons','Upload and display PDF course materials directly in the browser with a built-in viewer.'],
      ['fas fa-question-circle','blue','Smart Quizzes','MCQ quizzes with timers, multiple attempts, auto-grading, and detailed result reviews.'],
      ['fas fa-certificate','warning','Certificates','Auto-generated verifiable certificates with unique IDs upon course completion.'],
      ['fas fa-chart-line','green','Progress Tracking','Real-time lesson-by-level progress bars and course completion percentage.'],
      ['fas fa-crown','orange','Subscriptions','Monthly, yearly, and lifetime subscription plans for unlimited course access.'],
      ['fas fa-credit-card','purple','Payments','Integrated Stripe and Razorpay for secure course and subscription payments.'],
      ['fas fa-users','blue','Role-Based Access','Separate dashboards for Admins, Instructors, and Students with role-specific features.'],
      ['fas fa-heart','danger','Wishlist','Students can save courses to wishlist and access them later easily.'],
    ] as [$i,$c,$t,$d])
    <div class="col-md-6 col-lg-4">
      <div class="card h-100" style="padding:24px">
        <div class="stat-icon {{ $c }}" style="margin-bottom:14px"><i class="{{ $i }}"></i></div>
        <h5 style="margin-bottom:8px">{{ $t }}</h5>
        <p style="color:var(--gray);font-size:13.5px;margin:0">{{ $d }}</p>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection
