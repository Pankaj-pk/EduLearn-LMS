@php
    use App\Helpers\CouponHelper;
    
    $user = auth()->user();
    $popupCoupons = collect();
    $popupTitle = '';
    $popupSubtitle = '';
    $popupIcon = '';
    $popupFeatures = [];
    $nextPlanName = '';
    
    if ($user) {
        // Logged in user - show upgrade offers
        $popupCoupons = CouponHelper::getUpgradeOffers($user, 3);
        $activeSub = $user->activeSubscription();
        $planSlug = $activeSub ? $activeSub->plan->slug : 'free';
        
        $planNames = [
            'free' => 'Basic',
            'basic' => 'Pro',
            'pro' => 'Enterprise',
            'enterprise' => 'Enterprise'
        ];
        
        $nextPlanName = $planNames[$planSlug] ?? 'Premium';
        $popupTitle = 'Upgrade to ' . $nextPlanName . ' & Save!';
        $popupSubtitle = CouponHelper::getUpgradeMessage($user);
        $popupFeatures = CouponHelper::getUpgradeFeatures($user);
        $popupIcon = '🚀';
    } else {
        // Guest user - show welcome offers
        $popupCoupons = CouponHelper::getWelcomeOffers(3);
        $popupTitle = 'Welcome to EduLearn! 🎓';
        $popupSubtitle = 'Get started with your learning journey and save!';
        $popupFeatures = [
            'Access to 100+ free courses',
            'Progress tracking & analytics',
            'Quiz attempts & results',
            'Certificate generation'
        ];
        $popupIcon = '🎉';
        $nextPlanName = 'Premium';
    }
@endphp



{{-- 
@if($popupCoupons->isNotEmpty() && !session('coupon_popup_closed'))
<div id="couponPopup" style="display:flex; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:24px; max-width:520px; width:90%; padding:32px; text-align:center; position:relative; animation: popIn 0.3s ease; max-height:90vh; overflow-y:auto;">
         --}}
        {{-- Close Button --}}
        {{-- <button onclick="closeCouponPopup()" style="position:absolute; top:12px; right:16px; background:none; border:none; font-size:22px; cursor:pointer; color:#999;">
            <i class="fas fa-times"></i>
        </button> --}}
        
        {{-- Header --}}
        {{-- <div style="font-size:48px; margin-bottom:8px;">{{ $popupIcon }}</div>
        
        <h4 style="margin-bottom:4px; font-weight:800; font-size:20px;">{{ $popupTitle }}</h4>
        
        <p style="color:var(--gray); font-size:13px; margin-bottom:16px;">
            {{ $popupSubtitle }}
        </p> --}}
        
        {{-- Features --}}
        {{-- <div style="display:flex; flex-wrap:wrap; gap:6px; justify-content:center; margin-bottom:16px;">
            @foreach($popupFeatures as $feature)
            <span style="background:#f0f0f0; padding:4px 12px; border-radius:20px; font-size:11px; color:#555;">
                <i class="fas fa-check-circle text-success me-1"></i> {{ $feature }}
            </span>
            @endforeach
        </div> --}}
        
        {{-- Coupons --}}
        {{-- <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:16px;">
            @foreach($popupCoupons as $coupon)
            <div style="display:flex; justify-content:space-between; align-items:center; padding:12px 16px; background:#f8f9fa; border-radius:12px; border:1px solid #eee;">
                <div style="text-align:left;">
                    <div style="font-weight:700; font-size:15px; color:#6C3EF4;">{{ $coupon->code }}</div>
                    <div style="font-size:12px; color:var(--gray);">
                        @if($coupon->discount_type == 'percentage')
                            {{ $coupon->discount_value }}% OFF
                        @else
                            ₹{{ number_format($coupon->discount_value, 0) }} OFF
                        @endif
                        @if($coupon->valid_to)
                            • Valid till {{ $coupon->valid_to->format('d M Y') }}
                        @endif
                    </div>
                </div>
                <button onclick="copyCodePopup('{{ $coupon->code }}', this)" style="padding:6px 14px; background:#6C3EF4; color:#fff; border:none; border-radius:20px; font-size:12px; cursor:pointer;">
                    <i class="fas fa-copy"></i> Copy
                </button>
            </div>
            @endforeach
        </div>
         --}}
        {{-- Button --}}
        {{-- <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
            <a href="{{ route('pricing') }}" class="btn btn-primary" style="border-radius:30px; padding:10px 28px; font-weight:600;">
                <i class="fas fa-arrow-right me-2"></i> View All Plans
            </a>
            @if(!$user)
            <a href="{{ route('register') }}" class="btn btn-outline-primary" style="border-radius:30px; padding:10px 28px; font-weight:600;">
                <i class="fas fa-user-plus me-2"></i> Create Account
            </a>
            @endif
        </div> --}}
        
        {{-- Dismiss --}}
        {{-- <div style="margin-top:12px;">
            <button onclick="closeCouponPopup()" style="background:none; border:none; color:var(--gray); font-size:11px; cursor:pointer; opacity:0.6;">
                Don't show again
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes popIn {
        from { transform: scale(0.8) translateY(-20px); opacity: 0; }
        to { transform: scale(1) translateY(0); opacity: 1; }
    }
</style>

<script>
    function closeCouponPopup() {
        document.getElementById('couponPopup').style.display = 'none';
        fetch('{{ route("coupon.popup.close") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({})
        });
    }
    
    function copyCodePopup(code, btn) {
        navigator.clipboard.writeText(code);
        let originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => {
            btn.innerHTML = originalText;
        }, 2000);
    }
</script>
@endif --}}