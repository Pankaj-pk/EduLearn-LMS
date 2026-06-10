@extends('layouts.public')
@section('title','Browse Courses')
@section('content')

{{-- Hero --}}
<div style="background:linear-gradient(135deg,var(--dark) 0%,#2D1B69 100%);padding:50px 0 30px">
  <div class="container-pub" style="text-align:center">
    <h1 style="color:#fff;font-size:2.5rem;font-weight:900;margin-bottom:12px">Explore <span style="color:#A78BFA">{{ $courses->total() }}</span> Courses</h1>
    <p style="color:rgba(255,255,255,.7);margin-bottom:28px">Learn from industry experts at your own pace</p>
    <form method="GET" action="{{ route('courses.index') }}" style="max-width:560px;margin:0 auto;display:flex;gap:8px">
      <div style="flex:1;position:relative">
        <i class="fas fa-search" style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--gray)"></i>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search courses..." style="padding-left:40px;height:48px;border-radius:var(--radius)">
      </div>
      <button type="submit" class="btn btn-primary" style="height:48px;padding:0 24px"><i class="fas fa-search"></i> Search</button>
    </form>
  </div>
</div>

{{-- Filters --}}
<div style="background:#fff;padding:14px 0;border-bottom:1px solid var(--gray-4);position:sticky;top:58px;z-index:90">
  <div class="container-pub">
    <form method="GET" action="{{ route('courses.index') }}" class="d-flex gap-2 flex-wrap align-items-center">
      <input type="hidden" name="q" value="{{ request('q') }}">
      <select name="cat" class="form-select" style="width:auto">
        <option value="">All Categories</option>
        @foreach($categories as $cat)<option value="{{ $cat->id }}" {{ request('cat')==$cat->id?'selected':'' }}>{{ $cat->name }}</option>@endforeach
      </select>
      <select name="level" class="form-select" style="width:auto">
        <option value="">All Levels</option>
        @foreach(['beginner','intermediate','advanced'] as $l)<option value="{{ $l }}" {{ request('level')===$l?'selected':'' }}>{{ ucfirst($l) }}</option>@endforeach
      </select>
      <select name="price" class="form-select" style="width:auto">
        <option value="">All Prices</option>
        <option value="free" {{ request('price')==='free'?'selected':'' }}>Free</option>
        <option value="paid" {{ request('price')==='paid'?'selected':'' }}>Paid</option>
      </select>
      <select name="sort" class="form-select" style="width:auto">
        <option value="popular" {{ request('sort','popular')==='popular'?'selected':'' }}>Most Popular</option>
        <option value="newest" {{ request('sort')==='newest'?'selected':'' }}>Newest</option>
        <option value="rating" {{ request('sort')==='rating'?'selected':'' }}>Highest Rated</option>
        <option value="price_low" {{ request('sort')==='price_low'?'selected':'' }}>Price: Low to High</option>
        <option value="price_high" {{ request('sort')==='price_high'?'selected':'' }}>Price: High to Low</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
      <a href="{{ route('courses.index') }}" class="btn btn-light btn-sm">Reset</a>
      <span style="color:var(--gray);font-size:13px;margin-left:auto">{{ $courses->total() }} course(s)</span>
    </form>
  </div>
</div>

{{-- Grid --}}
<div class="container-pub" style="padding-top:32px;padding-bottom:40px">
  @if($courses->isEmpty())
  <div class="empty-state"><div class="empty-icon"><i class="fas fa-search"></i></div><h5>No courses found</h5><p>Try adjusting your search or filters.</p><a href="{{ route('courses.index') }}" class="btn btn-primary">View All Courses</a></div>
  @else
  <div class="row g-4">
    @foreach($courses as $c)
    <div class="col-sm-6 col-lg-4 col-xl-3">
      <div class="course-card h-100">
        <div style="position:relative">
          <img src="{{ $c->thumbnail_url }}" class="course-thumb" onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
          @if($c->is_featured)<div style="position:absolute;top:10px;left:10px;background:var(--warning);color:#fff;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700">⭐ Featured</div>@endif
          @auth
          <button class="wishlist-btn" data-course-id="{{ $c->id }}" style="position:absolute;top:10px;right:10px;background:#fff;border:none;width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:var(--shadow-sm)">
            <i class="{{ in_array($c->id,$wishlistIds) ? 'fas' : 'far' }} fa-heart" style="color:{{ in_array($c->id,$wishlistIds) ? 'var(--danger)' : 'var(--gray)' }}"></i>
          </button>
          @endauth
        </div>
        <div class="course-body" style="flex:1">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px">
            <span class="course-badge badge-{{ $c->level }}">{{ ucfirst($c->level) }}</span>
            <span style="font-size:11px;color:var(--gray)">{{ $c->category->name }}</span>
          </div>
          <h5>{{ $c->title }}</h5>
          <div style="font-size:12px;color:var(--gray);margin-bottom:8px">By {{ $c->instructor->name }}</div>
          <div class="course-meta">
            <span><i class="fas fa-users"></i> {{ number_format($c->total_enrolled) }}</span>
            <span><i class="fas fa-clock"></i> {{ $c->formatted_duration }}</span>
            <span><i class="fas fa-book"></i> {{ $c->total_lessons }}</span>
          </div>
          @if($c->average_rating > 0)
          <div style="margin-top:6px;font-size:12px">
            <span class="stars">{{ str_repeat('★', round($c->average_rating)) }}{{ str_repeat('☆', 5 - round($c->average_rating)) }}</span>
            <span style="color:var(--gray)"> {{ number_format($c->average_rating,1) }} ({{ $c->total_reviews }})</span>
          </div>
          @endif
        </div>
        <div class="course-footer">
          <div>
            @if($c->is_free)<span class="course-price" style="color:var(--success)">FREE</span>
            @elseif($c->discount_price > 0)
              <span class="course-price">₹{{ number_format($c->discount_price,0) }}</span>
              <span class="price-original">₹{{ number_format($c->price,0) }}</span>
            @else<span class="course-price">₹{{ number_format($c->price,0) }}</span>@endif
          </div>
          <a href="{{ route('courses.show',$c->slug) }}" class="btn btn-primary btn-sm">Enroll Now</a>
        </div>
      </div>
    </div>
    @endforeach
  </div>
  <div class="mt-4">{{ $courses->links() }}</div>
  @endif
</div>
@endsection
