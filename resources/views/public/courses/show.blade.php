@extends('layouts.public')
@section('title', $course->title)
@section('content')

{{-- Course Hero --}}
<div style="background:linear-gradient(135deg,var(--dark) 0%,#2D1B69 100%);padding:48px 0 0">
  <div class="container-pub">
    <div class="row">
      <div class="col-lg-8" style="padding-bottom:32px">
        <div style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap">
          <span class="badge badge-primary">{{ $course->category->name }}</span>
          <span class="badge badge-{{ $course->level }}">{{ ucfirst($course->level) }}</span>
          @if($course->is_free)<span class="badge badge-success">FREE</span>@endif
        </div>
        <h1 style="color:#fff;font-size:2rem;font-weight:800;margin-bottom:14px;line-height:1.3">{{ $course->title }}</h1>
        <p style="color:rgba(255,255,255,.75);font-size:1rem;margin-bottom:20px">{{ $course->short_description }}</p>
        <div style="display:flex;gap:20px;flex-wrap:wrap;color:rgba(255,255,255,.75);font-size:13.5px">
          <span><i class="fas fa-star" style="color:var(--warning)"></i> {{ number_format($course->average_rating,1) }} ({{ $course->total_reviews }} reviews)</span>
          <span><i class="fas fa-users"></i> {{ number_format($course->total_enrolled) }} students</span>
          <span><i class="fas fa-book"></i> {{ $course->total_lessons }} lessons</span>
          <span><i class="fas fa-clock"></i> {{ $course->formatted_duration }}</span>
          <span><i class="fas fa-language"></i> {{ $course->language }}</span>
        </div>
        <div style="margin-top:16px;display:flex;align-items:center;gap:10px">
          <img src="{{ $course->instructor->avatar_url }}" style="width:32px;height:32px;border-radius:50%;object-fit:cover">
          <span style="color:rgba(255,255,255,.7);font-size:13px">By <strong style="color:#fff">{{ $course->instructor->name }}</strong></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="container-pub" style="padding-top:32px;padding-bottom:40px">
  <div class="row g-4">
    {{-- Main Content --}}
    <div class="col-lg-8">
      @if($course->what_you_learn)
      <div class="card mb-4">
        <div class="card-header"><h5>What You'll Learn</h5></div>
        <div class="card-body">
          <div class="row g-2">
            @foreach(explode("\n",trim($course->what_you_learn)) as $item)
            @if(trim($item))
            <div class="col-md-6" style="display:flex;align-items:flex-start;gap:8px">
              <i class="fas fa-check-circle" style="color:var(--success);margin-top:2px;flex-shrink:0"></i>
              <span style="font-size:13.5px">{{ trim($item) }}</span>
            </div>
            @endif
            @endforeach
          </div>
        </div>
      </div>
      @endif

      <div class="card mb-4">
        <div class="card-header"><h5>Course Curriculum</h5><span style="font-size:13px;color:var(--gray)">{{ $course->total_lessons }} lessons</span></div>
        <div class="card-body" style="padding:0">
          @foreach($course->sections as $sec)
          <div style="border-bottom:1px solid var(--gray-4)">
            <button style="width:100%;padding:14px 20px;background:var(--gray-6);border:none;text-align:left;cursor:pointer;display:flex;align-items:center;justify-content:space-between;font-weight:700;font-size:14px" onclick="this.nextElementSibling.classList.toggle('d-none')">
              <span>{{ $sec->title }}</span>
              <span style="font-size:12px;color:var(--gray);font-weight:400">{{ $sec->lessons->count() }} lessons <i class="fas fa-chevron-down ms-1"></i></span>
            </button>
            <div>
              @foreach($sec->lessons->where('is_published',true)->sortBy('order_no') as $lesson)
              <div style="display:flex;align-items:center;gap:10px;padding:10px 20px;border-bottom:1px solid var(--gray-5)">
                <div style="width:28px;height:28px;border-radius:8px;background:{{ ['video'=>'var(--info-light)','pdf'=>'var(--danger-light)','text'=>'var(--success-light)'][$lesson->type] }};display:flex;align-items:center;justify-content:center;font-size:11px;color:{{ ['video'=>'var(--info)','pdf'=>'var(--danger)','text'=>'var(--success)'][$lesson->type] }};flex-shrink:0"><i class="fas fa-{{ ['video'=>'play','pdf'=>'file-pdf','text'=>'align-left'][$lesson->type] }}"></i></div>
                <span style="flex:1;font-size:13px">{{ $lesson->title }}</span>
                @if($lesson->is_preview)<span style="font-size:11px;color:var(--success);font-weight:600">Preview</span>@endif
                @if($lesson->duration)<span style="font-size:11px;color:var(--gray)">{{ $lesson->duration }}min</span>@endif
              </div>
              @endforeach
            </div>
          </div>
          @endforeach
        </div>
      </div>

      @if($course->requirements)
      <div class="card mb-4">
        <div class="card-header"><h5>Requirements</h5></div>
        <div class="card-body">
          @foreach(explode("\n",trim($course->requirements)) as $r)
          @if(trim($r))<div style="display:flex;gap:8px;margin-bottom:8px"><i class="fas fa-circle" style="color:var(--primary);font-size:6px;margin-top:6px;flex-shrink:0"></i><span style="font-size:13.5px">{{ trim($r) }}</span></div>@endif
          @endforeach
        </div>
      </div>
      @endif

      <div class="card mb-4">
        <div class="card-header"><h5>About This Course</h5></div>
        <div class="card-body"><div style="font-size:14px;line-height:1.8;color:var(--dark-3)">{!! nl2br(e($course->description)) !!}</div></div>
      </div>

      {{-- Existing Reviews --}}
      @if($course->reviews->isNotEmpty())
      <div class="card mb-4">
        <div class="card-header"><h5>Student Reviews ({{ $course->reviews->count() }})</h5></div>
        <div class="card-body">
          @foreach($course->reviews as $r)
          <div style="display:flex;gap:12px;padding:16px 0;border-bottom:1px solid var(--gray-5)">
            <img src="{{ $r->user->avatar_url }}" class="avatar avatar-sm" alt="">
            <div>
              <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                <span class="fw-bold" style="font-size:13px">{{ $r->user->name }}</span>
                <span class="stars">{{ str_repeat('★',$r->rating) }}</span>
                <span style="font-size:11px;color:var(--gray-2)">{{ $r->created_at->diffForHumans() }}</span>
              </div>
              <div style="font-size:13.5px;color:var(--dark-3)">{{ $r->review_text }}</div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
      @endif

      {{-- REVIEW FORM (only for enrolled students who haven't reviewed) --}}
      @auth
        @php
          $user = auth()->user();
          $hasReviewed = \App\Models\Review::where('user_id', $user->id)
                          ->where('course_id', $course->id)
                          ->exists();
        @endphp
        @if($user->isEnrolledIn($course->id) && !$hasReviewed)
        <div class="card mt-4">
          <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="fas fa-star text-warning me-2"></i> Write a Review</h5>
          </div>
          <div class="card-body">
            <form method="POST" action="{{ route('courses.review', $course->id) }}">
              @csrf
              <div class="mb-3">
                <label class="form-label fw-semibold">Your Rating</label>
                <div class="star-rating">
                  @for($i = 1; $i <= 5; $i++)
                    <i class="far fa-star fs-2 me-1" data-rating="{{ $i }}" style="cursor:pointer;"></i>
                  @endfor
                </div>
                <input type="hidden" name="rating" id="rating_value" required>
              </div>
              <div class="mb-3">
                <label class="form-label fw-semibold">Your Review</label>
                <textarea name="review_text" rows="4" class="form-control" placeholder="What did you like about this course? Your feedback helps others..." required></textarea>
              </div>
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane me-1"></i> Submit Review
              </button>
            </form>
          </div>
        </div>
        @endif
      @endauth

    </div>{{-- end col-lg-8 --}}

    {{-- Sidebar --}}
    <div class="col-lg-4">
      <div style="position:sticky;top:80px">
        <div class="card" style="box-shadow:var(--shadow-lg)">
          <img src="{{ $course->thumbnail_url }}" onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'" style="width:100%;height:200px;object-fit:cover">
          <div class="card-body">
            
            {{-- ==================== PRICE SECTION ==================== --}}
            <div style="margin-bottom:16px">
              @if($course->is_free)
                <div style="font-size:2rem;font-weight:900;color:var(--success)">FREE</div>
              @else
                {{-- Individual Price --}}
                <div style="display:flex;align-items:baseline;gap:10px;flex-wrap:wrap">
                  @if($course->discount_price > 0)
                    <div style="font-size:2rem;font-weight:900;color:var(--primary)">₹{{ number_format($course->discount_price,0) }}</div>
                    <div style="font-size:1rem;color:var(--gray-2);text-decoration:line-through">₹{{ number_format($course->price,0) }}</div>
                    <span class="badge badge-danger">{{ round((1-$course->discount_price/$course->price)*100) }}% OFF</span>
                  @else
                    <div style="font-size:2rem;font-weight:900;color:var(--primary)">₹{{ number_format($course->price,0) }}</div>
                  @endif
                </div>
                
                {{-- Subscription Option --}}
                @php
                  $cheapestPlan = \App\Models\SubscriptionPlan::where('is_active', true)
                      ->where('price', '>', 0)
                      ->orderBy('price')
                      ->first();
                @endphp
                @if($cheapestPlan)
                  <div style="margin-top:10px;padding:12px;background:var(--primary-light);border-radius:12px;border:1px solid rgba(108,62,244,0.2)">
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--dark)">
                      <i class="fas fa-crown" style="color:var(--primary)"></i>
                      <span>Or get with <strong>Subscription</strong></span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;margin-top:4px;flex-wrap:wrap">
                      <span style="font-size:1.2rem;font-weight:700;color:var(--primary)">
                        ₹{{ number_format($cheapestPlan->price,0) }}
                      </span>
                      <span style="font-size:12px;color:var(--gray)">/ {{ $cheapestPlan->duration_label }}</span>
                      @if($course->price > $cheapestPlan->price)
                        <span class="badge bg-success" style="font-size:10px">Save up to {{ round((1 - $cheapestPlan->price / $course->price) * 100) }}%</span>
                      @endif
                    </div>
                  </div>
                @endif
              @endif
            </div>

            {{-- ==================== ENROLL BUTTONS ==================== --}}
            @if($isEnrolled)
              @php $firstLesson = $course->lessons()->where('is_published',true)->orderBy('section_id')->orderBy('order_no')->first() @endphp
              @if($firstLesson)
                <a href="{{ route('student.lesson', ['courseId' => $course->id, 'lessonId' => $firstLesson->id]) }}" class="btn btn-success btn-lg btn-block mb-2"><i class="fas fa-play"></i> Continue Learning</a>
              @else
                <a href="{{ route('student.courses.index') }}" class="btn btn-success btn-lg btn-block mb-2"><i class="fas fa-book"></i> Go to My Courses</a>
              @endif

            @elseif(!auth()->check())
              {{-- Guest user --}}
              <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block mb-2"><i class="fas fa-sign-in-alt"></i> Login to Enroll</a>
              <a href="{{ route('register') }}" class="btn btn-outline-primary btn-block mb-2" style="font-size:13px">
                <i class="fas fa-user-plus"></i> Create Free Account
              </a>

            @else
              {{-- Logged in user --}}
              @php
                $user = auth()->user();
                $canEnroll = $user->canEnrollInCourse($course);
                $hasSubscription = $user->activeSubscription();
              @endphp

              @if($course->is_free)
                {{-- Free course --}}
                <form method="POST" action="{{ route('student.enroll.subscription', $course->id) }}">
                  @csrf
                  <button type="submit" class="btn btn-success btn-lg btn-block mb-2">
                    <i class="fas fa-graduation-cap"></i> Enroll Now – Free
                  </button>
                </form>

              @elseif($hasSubscription)
                {{-- User has subscription, can enroll --}}
                <form method="POST" action="{{ route('student.enroll.subscription', $course->id) }}">
                  @csrf
                  <button type="submit" class="btn btn-primary btn-lg btn-block mb-2">
                    <i class="fas fa-graduation-cap"></i> Enroll with Subscription
                  </button>
                </form>
                <small class="text-muted d-block text-center mb-2" style="font-size:12px;">
                  <i class="fas fa-check-circle text-success"></i> Included in your {{ $hasSubscription->plan->name }} plan
                </small>

              @else
                {{-- Paid course, no subscription --}}
                <button class="btn btn-primary btn-lg btn-block mb-2" onclick="openBuyModal()">
                  <i class="fas fa-shopping-cart"></i> Buy Now – ₹{{ number_format($course->effective_price,0) }}
                </button>
                <a href="{{ route('student.subscription.index') }}" class="btn btn-outline-primary btn-block mb-2" style="font-size:13px">
                  <i class="fas fa-crown me-1"></i> Subscribe & Save
                </a>
              @endif
            @endif

            {{-- ==================== FEATURES LIST ==================== --}}
            <div style="margin-top:12px">
              @foreach(['30-day money-back guarantee','Full lifetime access','Certificate of completion','Mobile & desktop access'] as $f)
              <div style="display:flex;align-items:center;gap:8px;padding:6px 0;font-size:13px;border-bottom:1px solid var(--gray-5)">
                <i class="fas fa-check" style="color:var(--success);font-size:11px"></i> {{ $f }}
              </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Buy Modal --}}
@auth
<div id="buyModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:1100;align-items:center;justify-content:center">
  <div style="background:#fff;border-radius:var(--radius-xl);padding:32px;width:100%;max-width:440px;margin:20px">
    <h4 style="margin-bottom:4px">Complete Purchase</h4>
    <p style="color:var(--gray);font-size:13px;margin-bottom:20px">{{ $course->title }}</p>
    <div style="font-size:1.8rem;font-weight:900;color:var(--primary);margin-bottom:20px">₹{{ number_format($course->effective_price,0) }}</div>
    
    {{-- Coupon Input in Modal --}}
    <div class="mb-3">
      <label class="form-label" style="font-size:13px">Have a coupon?</label>
      <div class="input-group">
        <input type="text" id="modalCouponCode" class="form-control" placeholder="Enter coupon code" style="border-radius:8px 0 0 8px;">
        <button type="button" id="modalApplyCoupon" class="btn btn-outline-primary" style="border-radius:0 8px 8px 0;">
          Apply
        </button>
      </div>
      <div id="modalCouponMessage" class="mt-1 small"></div>
    </div>

    <form id="buyCourseForm">
      <input type="hidden" name="course_id" value="{{ $course->id }}">
      <div style="background:var(--gray-6);padding:16px;border-radius:var(--radius-sm);margin-bottom:16px;font-size:13px;color:var(--gray)">
        <i class="fas fa-info-circle me-1"></i> Demo purchase — no real payment processed.
      </div>
      <button type="submit" class="btn btn-primary btn-block btn-lg mb-2">
        <i class="fas fa-lock"></i> Complete Purchase
      </button>
      <button type="button" onclick="closeBuyModal()" class="btn btn-light btn-block">Cancel</button>
    </form>
  </div>
</div>

<script>
function openBuyModal() {
  document.getElementById('buyModal').style.display = 'flex';
}
function closeBuyModal() {
  document.getElementById('buyModal').style.display = 'none';
}

// Modal Coupon Apply
document.getElementById('modalApplyCoupon')?.addEventListener('click', function() {
  const code = document.getElementById('modalCouponCode').value.trim();
  const msgDiv = document.getElementById('modalCouponMessage');
  if (!code) {
    msgDiv.innerHTML = '<span class="text-danger">Please enter a coupon code</span>';
    return;
  }
  
  // AJAX coupon apply logic
  fetch('{{ route("coupon.apply") }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({ code: code, applies_to: 'course', item_id: {{ $course->id }} })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      msgDiv.innerHTML = '<span class="text-success">' + data.message + '</span>';
      // Update price dynamically
      const priceElement = document.querySelector('#buyModal .price-amount');
      if (priceElement && data.discounted_price) {
        priceElement.textContent = '₹' + data.discounted_price;
      }
    } else {
      msgDiv.innerHTML = '<span class="text-danger">' + data.message + '</span>';
    }
  })
  .catch(error => {
    msgDiv.innerHTML = '<span class="text-danger">Failed to apply coupon. Please try again.</span>';
  });
});

// Buy Course Form Submit
document.getElementById('buyCourseForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const form = this;
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
  submitBtn.disabled = true;
  
  const formData = new FormData(form);
  const couponCode = document.getElementById('modalCouponCode')?.value || '';
  if (couponCode) {
    formData.append('coupon_code', couponCode);
  }
  
  fetch('{{ route("student.payment.course") }}', {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      if (data.redirect) {
        window.location.href = data.redirect;
      } else {
        location.reload();
      }
    } else {
      alert(data.message || 'Purchase failed. Please try again.');
      submitBtn.innerHTML = originalText;
      submitBtn.disabled = false;
    }
  })
  .catch(error => {
    alert('Something went wrong. Please try again.');
    submitBtn.innerHTML = originalText;
    submitBtn.disabled = false;
  });
});
</script>
@endauth

{{-- Upgrade Modal --}}
<div id="upgradeModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center;">
  <div style="background:white; border-radius:16px; max-width:400px; width:90%; padding:32px; text-align:center;">
    <i class="fas fa-crown" style="font-size:48px; color:#f39c12;"></i>
    <h3 style="margin:16px 0 8px;">Upgrade Required</h3>
    <p style="color:#666;">
      On the Free plan, you can enroll in only <strong>2 courses</strong>. To access additional courses, please upgrade to the <strong>Basic, Pro, or Enterprise</strong> plan.
    </p>
    <div style="display:flex; gap:12px; margin-top:24px; justify-content:center;">
      <a href="{{ route('student.subscription.index') }}" class="btn btn-primary">Upgrade Now</a>
      <button onclick="closeUpgradeModal()" class="btn btn-light">Cancel</button>
    </div>
  </div>
</div>

<script>
  function showUpgradeModal() {
    document.getElementById('upgradeModal').style.display = 'flex';
  }
  function closeUpgradeModal() {
    document.getElementById('upgradeModal').style.display = 'none';
  }
  @if(session('showUpgradeModal'))
    document.addEventListener('DOMContentLoaded', function() {
      showUpgradeModal();
    });
  @endif

  // Star rating script
  document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.star-rating i');
    if (stars.length === 0) return;
    const ratingInput = document.getElementById('rating_value');
    function highlightStars(rating) {
      stars.forEach((star, idx) => {
        if (idx < rating) {
          star.classList.remove('far');
          star.classList.add('fas');
          star.style.color = '#f5b042';
        } else {
          star.classList.remove('fas');
          star.classList.add('far');
          star.style.color = '#ccc';
        }
      });
    }
    stars.forEach(star => {
      star.addEventListener('mouseover', function() {
        let rating = this.getAttribute('data-rating');
        highlightStars(rating);
      });
      star.addEventListener('mouseleave', function() {
        let current = ratingInput.value;
        highlightStars(current);
      });
      star.addEventListener('click', function() {
        let rating = this.getAttribute('data-rating');
        ratingInput.value = rating;
        highlightStars(rating);
      });
    });
  });

  // Close modal on outside click
  document.getElementById('buyModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
      closeBuyModal();
    }
  });
</script>

@endsection