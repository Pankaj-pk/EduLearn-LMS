@extends('layouts.public')
@section('title','Home')
@section('content')

{{-- Coupon Popup --}}
@include('components.coupon-popup')
{{-- Hero --}}
<section class="hero-section">
  <div class="container-pub">
    <div class="row align-items-center">
      <div class="col-lg-6" style="position:relative;z-index:1;padding:40px 0">
        <div style="display:inline-flex;align-items:center;gap:8px;background:rgba(108,62,244,.2);border:1px solid rgba(108,62,244,.4);border-radius:20px;padding:6px 14px;font-size:12px;color:#A78BFA;font-weight:600;margin-bottom:20px">
          <i class="fas fa-bolt"></i> #1 Learning Management System
        </div>
        <h1 style="color:#fff;font-size:3.2rem;font-weight:900;line-height:1.2;margin-bottom:20px">
          Learn Without<br><span style="color:#A78BFA">Limits</span> with<br>Expert Courses
        </h1>
        <p style="color:rgba(255,255,255,.7);font-size:1.1rem;margin-bottom:32px;line-height:1.7">
          Access 1,200+ expert-led courses in tech, business, design & more. Learn at your own pace and earn verified certificates.
        </p>
        <div style="display:flex;gap:12px;flex-wrap:wrap">
          <a href="{{ route('register') }}" class="btn btn-primary btn-lg" style="padding:14px 32px"><i class="fas fa-rocket me-2"></i>Start Learning Free</a>
          <a href="{{ route('courses.index') }}" class="btn btn-lg" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.3);padding:14px 32px"><i class="fas fa-search me-2"></i>Browse Courses</a>
        </div>
        <div style="display:flex;gap:32px;margin-top:40px;flex-wrap:wrap">
          @foreach([[$stats['students'].'K+','Students'],[$stats['courses'].'+','Courses'],['98%','Satisfaction']] as [$v,$l])
          <div style="text-align:center">
            <div style="font-size:2rem;font-weight:900;color:var(--primary);line-height:1">{{ $v }}</div>
            <div style="font-size:12px;color:rgba(255,255,255,.5);margin-top:4px">{{ $l }}</div>
          </div>
          @endforeach
        </div>
      </div>
      <div class="col-lg-6 d-none d-lg-flex justify-content-center" style="padding:40px">
        <div style="display:grid;gap:16px;max-width:380px;width:100%">
          @foreach([['🎯','Interactive Learning','Videos, PDFs & quizzes'],['🏆','Verified Certificates','Industry recognized'],['📈','Track Progress','Smart dashboards']] as [$e,$t,$s])
          <div style="background:#fff;border-radius:16px;padding:16px 20px;box-shadow:0 20px 60px rgba(0,0,0,.2);display:flex;align-items:center;gap:12px">
            <div style="width:44px;height:44px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">{{ $e }}</div>
            <div><div style="font-weight:700;font-size:14px;color:var(--dark)">{{ $t }}</div><div style="font-size:12px;color:var(--gray)">{{ $s }}</div></div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>

{{-- Categories --}}
<section style="padding:60px 0;background:#fff">
  <div class="container-pub">
    <div style="text-align:center;margin-bottom:40px">
      <h2 style="font-size:2.2rem;font-weight:900;margin-bottom:10px">Browse by <span style="color:var(--primary)">Category</span></h2>
      <p style="color:var(--gray)">Find courses in your area of interest</p>
    </div>
    <div class="row g-3">
      @foreach($categories as $cat)
      <div class="col-6 col-md-4 col-lg-3">
        <a href="{{ route('courses.index',['cat'=>$cat->id]) }}" style="display:flex;align-items:center;gap:12px;padding:16px;background:var(--gray-6);border-radius:var(--radius);text-decoration:none;transition:all .2s;border:1.5px solid transparent" onmouseover="this.style.borderColor='var(--primary)';this.style.background='var(--primary-light)'" onmouseout="this.style.borderColor='transparent';this.style.background='var(--gray-6)'">
          <div style="width:42px;height:42px;border-radius:12px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:18px;flex-shrink:0"><i class="{{ $cat->icon }}"></i></div>
          <div><div style="font-weight:600;font-size:14px;color:var(--dark)">{{ $cat->name }}</div><div style="font-size:12px;color:var(--gray)">{{ $cat->courses_count }} courses</div></div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Features --}}
<section style="padding:80px 0;background:var(--gray-6)" id="features">
  <div class="container-pub">
    <div style="text-align:center;margin-bottom:48px">
      <h2 style="font-size:2.2rem;font-weight:900;margin-bottom:12px">Everything You Need to <span style="color:var(--primary)">Succeed</span></h2>
      <p style="color:var(--gray);max-width:500px;margin:0 auto">A complete learning ecosystem for students, instructors, and administrators.</p>
    </div>
    <div class="row g-4">
      @foreach([
        ['purple','fas fa-play-circle','Video Lessons','HD quality with progress tracking and bookmarks.'],
        ['blue','fas fa-question-circle','Smart Quizzes','MCQ quizzes with timer, auto-grading and reviews.'],
        ['green','fas fa-certificate','Certificates','Auto-generated PDF certificates with unique IDs.'],
        ['orange','fas fa-chart-line','Analytics','Real-time progress tracking and performance insights.'],
        ['yellow','fas fa-crown','Subscriptions','Flexible monthly, yearly or lifetime plans.'],
        ['purple','fas fa-chalkboard-teacher','Instructor Tools','Create courses, manage students and earnings.'],
      ] as [$c,$i,$t,$d])
      <div class="col-md-6 col-lg-4">
        <div style="background:#fff;border-radius:16px;padding:28px;border:1px solid var(--gray-4);transition:all .3s;height:100%" onmouseover="this.style.transform='translateY(-6px)';this.style.boxShadow='0 20px 40px rgba(108,62,244,.15)';this.style.borderColor='var(--primary)'" onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='var(--gray-4)'">
          <div class="stat-icon {{ $c }}" style="margin-bottom:16px"><i class="{{ $i }}"></i></div>
          <h5 style="margin-bottom:8px">{{ $t }}</h5>
          <p style="color:var(--gray);font-size:13.5px;margin:0">{{ $d }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

{{-- Popular Courses --}}
@if($popular->isNotEmpty())
<section style="padding:80px 0;background:#fff">
  <div class="container-pub">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:40px;flex-wrap:wrap;gap:12px">
      <h2 style="font-size:2rem;font-weight:900;margin:0">Popular Courses</h2>
      <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">View All <i class="fas fa-arrow-right ms-1"></i></a>
    </div>
    <div class="row g-4">
      @foreach($popular as $c)
      <div class="col-sm-6 col-lg-4 col-xl-3">
        <a href="{{ route('courses.show',$c->slug) }}" style="text-decoration:none">
          <div class="course-card h-100">
            <img src="{{ $c->thumbnail_url }}" class="course-thumb" onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
            <div class="course-body" style="flex:1">
              <span class="course-badge badge-{{ $c->level }}">{{ ucfirst($c->level) }}</span>
              <h5 style="margin-top:8px">{{ $c->title }}</h5>
              <div style="font-size:12px;color:var(--gray);margin-bottom:8px">By {{ $c->instructor->name }}</div>
              <div class="course-meta">
                <span><i class="fas fa-users"></i> {{ number_format($c->total_enrolled) }}</span>
                <span><i class="fas fa-star" style="color:var(--warning)"></i> {{ number_format($c->average_rating,1) }}</span>
              </div>
            </div>
            <div class="course-footer">
              <span class="course-price">{{ $c->is_free ? 'FREE' : '₹'.number_format($c->price,0) }}</span>
              <span class="btn btn-primary btn-sm">Enroll</span>
            </div>
          </div>
        </a>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- Pricing --}}
@if($plans->isNotEmpty())
<section style="padding:80px 0;background:var(--gray-6)" id="pricing">
  <div class="container-pub">
    <div style="text-align:center;margin-bottom:48px">
      <h2 style="font-size:2.2rem;font-weight:900;margin-bottom:12px">Simple, Transparent <span style="color:var(--primary)">Pricing</span></h2>
      <p style="color:var(--gray)">Choose a plan that works for you. Cancel anytime.</p>
    </div>
    <div class="row g-4 justify-content-center">
      @foreach($plans as $p)
      <div class="col-md-6 col-lg-3">
        <div style="border-radius:20px;border:{{ $p->is_popular ? '2px solid var(--primary)' : '1px solid var(--gray-4)' }};overflow:hidden;background:#fff;height:100%;display:flex;flex-direction:column;{{ $p->is_popular ? 'transform:scale(1.03);box-shadow:var(--shadow-lg)' : '' }}">
          @if($p->is_popular)<div style="background:var(--primary);color:#fff;text-align:center;padding:8px;font-size:12px;font-weight:700">⭐ MOST POPULAR</div>@endif
          <div style="padding:28px;flex:1">
            <h4 style="margin-bottom:6px">{{ $p->name }}</h4>
            <div style="font-size:2.4rem;font-weight:900;color:var(--primary);margin:12px 0;line-height:1">₹{{ number_format($p->price,0) }}</div>
            <div style="font-size:13px;color:var(--gray);margin-bottom:20px">{{ $p->duration_label }}</div>
            @foreach($p->features ?? [] as $f)
            <div style="display:flex;gap:8px;font-size:13.5px;margin-bottom:10px"><i class="fas fa-check-circle" style="color:var(--success);flex-shrink:0;margin-top:2px"></i>{{ $f }}</div>
            @endforeach
          </div>
          <div style="padding:20px 28px"><a href="{{ route('register') }}" class="btn btn-{{ $p->is_popular ? 'primary' : 'outline-primary' }} btn-block btn-lg">Get Started</a></div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif


{{-- For Students --}}
<section style="padding:90px 0;background:var(--gray-6)">
  <div class="container-pub">
    <div style="text-align:center;margin-bottom:50px">
      <h2 style="font-size:2.3rem;font-weight:900">Built for <span style="color:var(--primary)">Student Success</span></h2>
    </div>

    <div class="row g-4">
      @foreach([
        ['🎓','Career-Ready Skills','Courses designed with industry experts & updated regularly'],
        ['📱','Mobile Learning App','Learn on-the-go with offline access & push notifications'],
        ['👥','Student Community','Discuss, collaborate and grow with 1,20,000+ learners'],
        ['🏆','Certificates & Badges','Shareable LinkedIn certificates + digital badges'],
        ['📈','Job Placement Support','Resume building, interview prep & job alerts'],
        ['🔄','Lifetime Access','One-time payment = lifetime access to course updates']
      ] as [$emoji,$title,$desc])
      <div class="col-lg-4 col-md-6">
        <div style="background:#fff;padding:28px;border-radius:20px;height:100%;box-shadow:0 10px 30px rgba(0,0,0,.06)">
          <div style="font-size:38px;margin-bottom:16px">{{ $emoji }}</div>
          <h5 style="margin-bottom:10px">{{ $title }}</h5>
          <p style="color:var(--gray)">{{ $desc }}</p>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>



{{-- CTA --}}
<section style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));padding:80px 0;text-align:center">
  <div class="container-pub">
    <h2 style="color:#fff;font-size:2.4rem;font-weight:900;margin-bottom:16px">Ready to Start Learning?</h2>
    <p style="color:rgba(255,255,255,.8);margin-bottom:32px;font-size:1.1rem">Join 50,000+ students already learning on EduLearn</p>
    <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
      <a href="{{ route('register') }}" class="btn btn-white btn-lg" style="padding:14px 36px;font-weight:700">🚀 Create Free Account</a>
      <a href="{{ route('courses.index') }}" class="btn btn-lg" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.4);padding:14px 36px">Browse Courses</a>
    </div>
  </div>
</section>
@endsection
