@extends('layouts.public')
@section('title', 'Pricing')
@section('content')

<style>
    .pricing-hero {
        background: linear-gradient(135deg, var(--dark), #2D1B69);
        padding: 50px 0 30px;
        text-align: center;
    }
    .pricing-hero h1 { 
        color: #fff; 
        font-size: 2.5rem; 
        font-weight: 900; 
        margin-bottom: 12px; 
    }
    .pricing-hero h1 span { color: #A78BFA; }
    .pricing-hero p { color: rgba(255,255,255,0.75); font-size: 15px; }

    .pricing-card {
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
    }
    .pricing-card:hover { transform: translateY(-8px); }
    .pricing-card .card-body { padding: 24px; flex: 1; }

    .popular-badge {
        background: var(--primary);
        color: #fff;
        text-align: center;
        padding: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .price-display { margin: 10px 0; line-height: 1; }
    .price-display .price-amount { font-size: 2.2rem; font-weight: 900; color: var(--primary); }
    .original-price { text-decoration: line-through; color: #999; font-size: 1.1rem; margin-right: 6px; }
    .saved-badge { background: #28a745; color: white; font-size: 10px; padding: 2px 8px; border-radius: 20px; margin-left: 6px; white-space: nowrap; }
    .duration-label { font-size: 12px; color: var(--gray); margin-bottom: 16px; }

    .feature-item { display: flex; gap: 8px; font-size: 13px; margin-bottom: 8px; }
    .feature-item i { color: var(--success); flex-shrink: 0; margin-top: 2px; }

    .coupon-card { border-radius: 20px; border: 0; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .coupon-card .card-body { padding: 20px; }

    .offer-banner {
        background: linear-gradient(135deg, #6C3EF4, #5328D4);
        border-radius: 16px;
        padding: 20px 24px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .offer-banner::after {
        content: '🎉';
        position: absolute;
        right: -10px;
        top: -20px;
        font-size: 80px;
        opacity: 0.08;
    }
    .offer-banner .btn-light { 
        border-radius: 30px; 
        padding: 6px 20px; 
        font-weight: 600; 
        font-size: 13px;
    }

    .offers-section {
        background: #f8f9fa;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
        border: 1px solid #e9ecef;
    }
    .offer-card {
        background: #fff;
        border-radius: 14px;
        padding: 14px 16px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        position: relative;
        height: 100%;
    }
    .offer-card:hover { border-color: #6C3EF4; box-shadow: 0 4px 15px rgba(108,62,244,0.1); transform: translateY(-3px); }
    .offer-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: #6C3EF4; border-radius: 0 4px 4px 0; }

    .offer-badge { background: linear-gradient(135deg, #FF6B6B, #EE5A24); color: #fff; font-size: 9px; padding: 2px 10px; border-radius: 20px; font-weight: 600; text-transform: uppercase; }
    .offer-code { background: #f0f0f0; padding: 3px 10px; border-radius: 6px; font-family: monospace; font-weight: 700; font-size: 13px; color: #6C3EF4; border: 1px dashed #6C3EF4; }

    .copy-btn { background: none; border: none; color: #6C3EF4; cursor: pointer; font-size: 12px; padding: 3px 8px; border-radius: 6px; transition: all 0.2s; }
    .copy-btn:hover { background: #EEF2FF; }

    .countdown-timer { font-size: 11px; color: #dc3545; font-weight: 600; }
    .plan-coupon-badge { background: linear-gradient(135deg, #FF6B6B, #EE5A24); color: #fff; text-align: center; padding: 3px 10px; font-size: 10px; font-weight: 600; }
    .pricing-footer { text-align: center; margin-top: 30px; padding: 20px; background: var(--gray-6); border-radius: var(--radius-xl); }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .pricing-hero h1 { font-size: 2.2rem; }
        .pricing-hero { padding: 40px 0 24px; }
        .offer-banner { padding: 16px 20px; }
        .offer-banner::after { font-size: 60px; right: -5px; top: -10px; }
        .offers-section { padding: 16px; }
        .offer-card { padding: 12px 14px; }
        .pricing-card .card-body { padding: 20px; }
        .price-display .price-amount { font-size: 2rem; }
    }

    @media (max-width: 768px) {
        .pricing-hero h1 { font-size: 1.8rem; }
        .pricing-hero p { font-size: 14px; }
        .pricing-hero { padding: 30px 0 20px; }
        
        .offer-banner { 
            padding: 14px 16px; 
            border-radius: 12px;
        }
        .offer-banner::after { font-size: 50px; }
        .offer-banner h5 { font-size: 14px; }
        .offer-banner p { font-size: 12px; }
        
        .offers-section { 
            padding: 12px; 
            border-radius: 12px;
        }
        .offer-card { 
            padding: 10px 12px; 
            border-radius: 10px;
        }
        .offer-card .offer-code { font-size: 12px; padding: 2px 8px; }
        
        .pricing-card .card-body { padding: 16px; }
        .pricing-card .btn { font-size: 13px; padding: 8px 16px; }
        .price-display .price-amount { font-size: 1.6rem; }
        .duration-label { font-size: 11px; }
        .feature-item { font-size: 12px; }
        
        .coupon-card .card-body { padding: 16px; }
        .coupon-card .input-group .form-control { font-size: 13px; }
        .coupon-card .input-group .btn { font-size: 13px; }
        
        .pricing-footer h5 { font-size: 15px; }
        .pricing-footer p { font-size: 13px; }
    }

    @media (max-width: 576px) {
        .pricing-hero h1 { font-size: 1.5rem; }
        .pricing-hero p { font-size: 13px; }
        .pricing-hero { padding: 24px 0 16px; }
        
        .offer-banner { padding: 12px 14px; }
        .offer-banner h5 { font-size: 13px; }
        .offer-banner p { font-size: 11px; }
        .offer-banner .btn-light { font-size: 11px; padding: 4px 14px; }
        
        .offers-section { padding: 10px; }
        .offer-card { padding: 10px; }
        .offer-card .offer-badge { font-size: 8px; padding: 1px 8px; }
        .offer-card .offer-code { font-size: 11px; padding: 2px 6px; }
        .offer-card .countdown-timer { font-size: 10px; }
        
        .pricing-card { border-radius: 14px; }
        .pricing-card .card-body { padding: 14px; }
        .pricing-card .btn { font-size: 12px; padding: 6px 12px; }
        .price-display .price-amount { font-size: 1.4rem; }
        .original-price { font-size: 0.9rem; }
        .saved-badge { font-size: 9px; padding: 1px 6px; }
        .duration-label { font-size: 10px; margin-bottom: 12px; }
        .feature-item { font-size: 11px; gap: 6px; margin-bottom: 6px; }
        .popular-badge { font-size: 10px; padding: 4px; }
        .plan-coupon-badge { font-size: 9px; padding: 2px 8px; }
        
        .coupon-card .card-body { padding: 12px; }
        .coupon-card .input-group .form-control { font-size: 12px; padding: 6px 10px; }
        .coupon-card .input-group .btn { font-size: 12px; padding: 6px 12px; }
        .coupon-card .flex-shrink-0 { display: none; }
        
        .pricing-footer { padding: 16px; margin-top: 20px; }
        .pricing-footer h5 { font-size: 13px; }
        .pricing-footer p { font-size: 12px; }
        
        /* Stack plans on mobile */
        .pricing-card .btn-block {
            width: 100%;
        }
    }

    @media (max-width: 400px) {
        .pricing-hero h1 { font-size: 1.3rem; }
        .pricing-hero p { font-size: 12px; }
        .pricing-card .card-body { padding: 12px; }
        .price-display .price-amount { font-size: 1.2rem; }
        .offer-banner h5 { font-size: 12px; }
        .offer-card .offer-code { font-size: 10px; }
    }
</style>

{{-- Hero Section --}}
<div class="pricing-hero">
    <div class="container-pub" style="padding:0 16px;">
        <h1>Simple <span>Pricing</span></h1>
        <p>Choose a plan. Cancel anytime.</p>
    </div>
</div>

<div class="container-pub" style="padding:30px 16px 50px;">

    {{-- ==================== SMART COUPONS ==================== --}}
    @php
        use App\Helpers\CouponHelper;
        $user = auth()->user();
        $userPlan = $user ? $user->activeSubscription() : null;
        $userPlanName = $userPlan ? $userPlan->plan->name : 'No Plan';
        $userPlanSlug = $userPlan ? $userPlan->plan->slug : null;
        
        // Show personalized offers based on user plan
        if ($user) {
            $smartCoupons = CouponHelper::getUpgradeOffers($user, 6);
        } else {
            $smartCoupons = CouponHelper::getWelcomeOffers(6);
        }
        
        // If no personalized coupons, show all active coupons
        if ($smartCoupons->isEmpty()) {
            $smartCoupons = CouponHelper::getActiveCoupons(6);
        }
    @endphp

    @if($smartCoupons->isNotEmpty())
    <div style="margin-bottom:24px;">
        {{-- Personalized Banner --}}
        <div class="offer-banner">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 style="margin-bottom:2px; font-size:16px;">
                        <i class="fas fa-gift me-2"></i> 
                        @if(!$user)
                            🎉 Welcome! Special Offers for You!
                        @elseif(!$userPlan || $userPlanSlug == 'free')
                            🚀 Upgrade Your Plan & Save!
                        @elseif($userPlanSlug == 'basic' || $userPlanSlug == 'monthly')
                            ⭐ Upgrade to Pro & Get More!
                        @elseif($userPlanSlug == 'pro' || $userPlanSlug == 'yearly')
                            👑 Go Enterprise & Unlock Everything!
                        @else
                            💎 Exclusive Offers
                        @endif
                    </h5>
                    <p style="margin-bottom:0; opacity:0.85; font-size:13px;">
                        @if(!$user)
                            Get started with these exclusive offers!
                        @elseif(!$userPlan || $userPlanSlug == 'free')
                            Upgrade your Free plan to unlock more features!
                        @elseif($userPlanSlug == 'basic' || $userPlanSlug == 'monthly')
                            Take your learning to the next level!
                        @elseif($userPlanSlug == 'pro' || $userPlanSlug == 'yearly')
                            Get the ultimate learning experience!
                        @else
                            Special offers just for you!
                        @endif
                    </p>
                </div>
                @if($userPlan)
                    <span class="badge bg-light text-dark" style="font-size:11px; padding:4px 12px;">Current Plan: <strong>{{ $userPlanName }}</strong></span>
                @endif
            </div>
        </div>

        {{-- Coupon Cards --}}
        <div class="offers-section">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 style="margin-bottom:0; font-size:15px;">
                    <i class="fas fa-fire text-danger me-2"></i> 
                    @if(!$user)
                        🎉 Welcome Offers
                    @elseif(!$userPlan || $userPlanSlug == 'free')
                        🚀 Upgrade Offers
                    @elseif($userPlanSlug == 'basic' || $userPlanSlug == 'monthly')
                        ⭐ Pro Upgrade Offers
                    @elseif($userPlanSlug == 'pro' || $userPlanSlug == 'yearly')
                        👑 Enterprise Upgrade Offers
                    @else
                        💎 Exclusive Offers
                    @endif
                </h5>
                <span class="badge bg-primary" style="font-size:11px; padding:3px 10px;">{{ $smartCoupons->count() }} offers</span>
            </div>
            <div class="row g-3">
                @foreach($smartCoupons as $coupon)
                <div class="col-sm-6 col-lg-4">
                    <div class="offer-card">
                        <div class="d-flex justify-content-between align-items-start mb-2 flex-wrap gap-1">
                            <div>
                                <span class="offer-badge">
                                    @if($coupon->discount_type == 'percentage')
                                        {{ $coupon->discount_value }}% OFF
                                    @else
                                        ₹{{ number_format($coupon->discount_value, 0) }} OFF
                                    @endif
                                </span>
                                @if($coupon->applies_to == 'subscription')
                                    <span class="badge bg-warning text-dark ms-1" style="font-size:8px; padding:1px 6px;">Subscription</span>
                                @elseif($coupon->applies_to == 'course')
                                    <span class="badge bg-info ms-1" style="font-size:8px; padding:1px 6px;">Course</span>
                                @else
                                    <span class="badge bg-secondary ms-1" style="font-size:8px; padding:1px 6px;">All</span>
                                @endif
                            </div>
                            <button class="copy-btn" onclick="copyCode('{{ $coupon->code }}', this)">
                                <i class="fas fa-copy"></i> Copy
                            </button>
                        </div>
                        <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                            <span class="offer-code" style="word-break: break-all;">{{ $coupon->code }}</span>
                        </div>
                        @if($coupon->name)
                            <div class="small text-muted mb-1" style="font-size:11px;">{{ $coupon->name }}</div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-1">
                            @if($coupon->valid_to)
                                <div class="countdown-timer">
                                    <i class="fas fa-clock"></i>
                                    <span>{{ $coupon->valid_to->diffForHumans(now(), true) }} left</span>
                                </div>
                            @else
                                <span class="text-muted small" style="font-size:10px;"><i class="fas fa-infinity"></i> Lifetime</span>
                            @endif
                            @if($coupon->min_purchase > 0)
                                <span class="text-muted small" style="font-size:10px;">Min ₹{{ number_format($coupon->min_purchase, 0) }}</span>
                            @endif
                            @if($coupon->usage_limit)
                                <span class="text-muted small" style="font-size:10px;">{{ $coupon->used_count }}/{{ $coupon->usage_limit }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- ==================== COUPON INPUT ==================== --}}
    <div class="row justify-content-center mb-4">
        <div class="col-md-6 col-lg-5">
            <div class="card coupon-card">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="flex-shrink-0" style="display:flex; align-items:center;">
                            <i class="fas fa-ticket-alt" style="font-size:1.5rem; color:var(--primary);"></i>
                        </div>
                        <div class="flex-grow-1" style="min-width:150px;">
                            <div class="input-group" style="flex-wrap:wrap;">
                                <input type="text" id="couponCode" class="form-control" placeholder="Enter coupon code" style="border-radius:10px 0 0 10px; font-size:14px;">
                                <button id="applyCouponBtn" class="btn btn-primary" style="border-radius:0 10px 10px 0; font-size:14px; white-space:nowrap;">
                                    <i class="fas fa-check"></i> Apply
                                </button>
                            </div>
                            <div id="couponMessage" class="mt-2 small" style="font-size:12px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PRICING PLANS ==================== --}}
    <div class="row g-4 justify-content-center">
        @foreach($plans as $plan)
        @php
            $planCoupon = \App\Helpers\CouponHelper::getCouponForPlan($plan->id);
        @endphp
        <div class="col-sm-6 col-lg-3">
            <div class="card pricing-card {{ $plan->is_popular ? 'border-primary shadow-lg' : '' }}" style="{{ $plan->is_popular ? 'border-width:2px;' : 'border:1px solid var(--gray-4)' }}">
                @if($plan->is_popular)
                    <div class="popular-badge">⭐ MOST POPULAR</div>
                @endif
                @if($planCoupon)
                    <div class="plan-coupon-badge">
                        <i class="fas fa-ticket-alt me-1"></i>
                        Use <strong>{{ $planCoupon->code }}</strong> for
                        @if($planCoupon->discount_type == 'percentage')
                            {{ $planCoupon->discount_value }}% off
                        @else
                            ₹{{ number_format($planCoupon->discount_value, 0) }} off
                        @endif
                    </div>
                @endif
                <div class="card-body">
                    <h4 style="font-size:1.1rem; font-weight:700; margin-bottom:4px;">{{ $plan->name }}</h4>
                    <div class="price-display" data-plan-id="{{ $plan->id }}" data-plan-price="{{ $plan->price }}">
                        <div>
                            <span class="original-price" style="display:none;">₹<span class="old-price">{{ number_format($plan->price,0) }}</span></span>
                            <span class="price-amount">₹<span class="final-price">{{ number_format($plan->price,0) }}</span></span>
                        </div>
                        <div class="duration-label">{{ $plan->duration_label }}</div>
                    </div>
                    @foreach($plan->features ?? [] as $feature)
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        {{ $feature }}
                    </div>
                    @endforeach
                </div>
                <div style="padding:16px 20px 20px;">
                    @auth
                        @if(auth()->user()->activeSubscription() && auth()->user()->activeSubscription()->plan_id == $plan->id)
                            <button class="btn btn-success btn-block btn-lg" disabled style="width:100%; font-size:13px; padding:8px;">
                                <i class="fas fa-check"></i> Current Plan
                            </button>
                        @else
                            <button class="btn btn-{{ $plan->is_popular ? 'primary' : 'outline-primary' }} btn-block btn-lg btn-subscribe"
                                    data-plan-id="{{ $plan->id }}"
                                    data-plan-name="{{ $plan->name }}"
                                    data-plan-price="{{ $plan->price }}"
                                    data-coupon-code=""
                                    style="width:100%; font-size:13px; padding:8px;">
                                <i class="fas fa-arrow-right"></i> Get Started
                            </button>
                        @endif
                    @else
                        <a href="{{ route('register') }}" class="btn btn-{{ $plan->is_popular ? 'primary' : 'outline-primary' }} btn-block btn-lg" style="width:100%; font-size:13px; padding:8px;">
                            <i class="fas fa-arrow-right"></i> Get Started
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Footer --}}
    <div class="pricing-footer">
        <h5 style="margin-bottom:6px; font-size:16px;">🔒 Secure Payment · Instant Access · Cancel Anytime</h5>
        <p style="color:var(--gray);margin:0; font-size:13px;">All plans include a 30-day money-back guarantee.</p>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function() {
    let appliedCoupon = null;
    let currentDiscount = 0;
    let discountType = null;

    // Apply Coupon
    $('#applyCouponBtn').click(function() {
        let couponCode = $('#couponCode').val().trim();
        if (!couponCode) {
            showMessage('Please enter a coupon code', 'error');
            return;
        }
        showMessage('Checking coupon...', 'info');
        $.ajax({
            url: '{{ route("coupon.apply") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                code: couponCode,
                applies_to: 'subscription'
            },
            success: function(response) {
                if (response.success) {
                    appliedCoupon = response.coupon;
                    currentDiscount = response.discount_value;
                    discountType = response.discount_type;
                    showMessage(response.message, 'success');
                    updatePrices();
                } else {
                    showMessage(response.message, 'error');
                    appliedCoupon = null;
                    resetPrices();
                }
            },
            error: function() {
                showMessage('Something went wrong.', 'error');
                appliedCoupon = null;
            }
        });
    });

    function updatePrices() {
        if (!appliedCoupon) return;
        $('.price-display').each(function() {
            let originalPrice = parseFloat($(this).data('plan-price'));
            let discountedPrice = originalPrice;
            let discountAmount = 0;
            if (discountType === 'percentage') {
                discountAmount = (originalPrice * currentDiscount) / 100;
                discountedPrice = originalPrice - discountAmount;
            } else {
                discountAmount = currentDiscount;
                discountedPrice = originalPrice - discountAmount;
            }
            if (discountedPrice < 0) discountedPrice = 0;
            if (discountAmount < 0) discountAmount = 0;
            $(this).find('.original-price').show();
            $(this).find('.old-price').text(Math.round(originalPrice).toLocaleString('en-IN'));
            $(this).find('.final-price').text(Math.round(discountedPrice).toLocaleString('en-IN'));
            let savingsHtml = '<span class="saved-badge">Save ₹' + Math.round(discountAmount).toLocaleString('en-IN') + '</span>';
            if ($(this).find('.saved-badge').length === 0 && discountAmount > 0) {
                $(this).find('.price-amount').after(savingsHtml);
            } else if (discountAmount > 0) {
                $(this).find('.saved-badge').html('Save ₹' + Math.round(discountAmount).toLocaleString('en-IN'));
            } else if (discountAmount <= 0) {
                $(this).find('.saved-badge').remove();
            }
            let subscribeBtn = $(this).closest('.card').find('.btn-subscribe');
            if (subscribeBtn.length) {
                subscribeBtn.data('discounted-price', discountedPrice);
                subscribeBtn.data('coupon-code', appliedCoupon.code);
            }
        });
    }

    function resetPrices() {
        $('.price-display').each(function() {
            let originalPrice = parseFloat($(this).data('plan-price'));
            $(this).find('.original-price').hide();
            $(this).find('.final-price').text(Math.round(originalPrice).toLocaleString('en-IN'));
            $(this).find('.saved-badge').remove();
            let subscribeBtn = $(this).closest('.card').find('.btn-subscribe');
            if (subscribeBtn.length) {
                subscribeBtn.data('discounted-price', null);
                subscribeBtn.data('coupon-code', '');
            }
        });
    }

    function showMessage(msg, type) {
        let $msgDiv = $('#couponMessage');
        $msgDiv.removeClass('text-success text-danger text-info');
        if (type === 'success') {
            $msgDiv.addClass('text-success').html('<i class="fas fa-check-circle"></i> ' + msg);
        } else if (type === 'error') {
            $msgDiv.addClass('text-danger').html('<i class="fas fa-exclamation-circle"></i> ' + msg);
        } else {
            $msgDiv.addClass('text-info').html('<i class="fas fa-spinner fa-spin"></i> ' + msg);
        }
        if (type !== 'info') setTimeout(() => $msgDiv.html(''), 5000);
    }

    // Subscribe Button
    $(document).on('click', '.btn-subscribe', function() {
        let planId = $(this).data('plan-id');
        let discountedPrice = $(this).data('discounted-price');
        let couponCode = $(this).data('coupon-code');
        let form = $('<form>', { method: 'POST', action: '{{ route("student.subscription.checkout") }}' });
        form.append($('<input>', {type: 'hidden', name: '_token', value: '{{ csrf_token() }}'}));
        form.append($('<input>', {type: 'hidden', name: 'plan_id', value: planId}));
        if (couponCode && discountedPrice) {
            form.append($('<input>', {type: 'hidden', name: 'coupon_code', value: couponCode}));
        }
        $('body').append(form);
        form.submit();
    });

    // Copy Coupon
    window.copyCode = function(code, btn) {
        navigator.clipboard.writeText(code);
        let original = $(btn).html();
        $(btn).html('<i class="fas fa-check"></i> Copied!');
        setTimeout(() => $(btn).html(original), 2000);
    };
});
</script>

@endsection