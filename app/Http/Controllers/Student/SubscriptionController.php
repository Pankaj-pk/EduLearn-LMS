<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{SubscriptionPlan, Subscription, Payment, AppNotification, Coupon, CouponUsage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionActivatedMail;
use App\Mail\SubscriptionCancelledMail;
use Illuminate\Support\Facades\Log;

class SubscriptionController extends Controller
{
    public function index()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();
        $current = auth()->user()->activeSubscription();
        return view('student.subscription.index', compact('plans', 'current'));
    }

    public function buy(Request $r)
    {
        $r->validate(['plan_id' => 'required|exists:subscription_plans,id']);

        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($r->plan_id);
        
        // Calculate discount if coupon applied
        $discountAmount = 0;
        $couponId = null;
        $finalAmount = $plan->price;
        
        if ($r->coupon_code) {
            $coupon = Coupon::where('code', strtoupper($r->coupon_code))->first();
            if ($coupon && $coupon->isValid($user, $plan->id, 'subscription')) {
                $discountAmount = $coupon->calculateDiscount($plan->price);
                $finalAmount = $plan->price - $discountAmount;
                $couponId = $coupon->id;
                $coupon->increment('used_count');
            }
        }

        // Deactivate old subscriptions
        $user->subscriptions()->update(['is_active' => false]);

        // Create payment record
        $inv = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 8));
        $payment = Payment::create([
            'user_id' => $user->id,
            'type' => 'subscription',
            'item_id' => $plan->id,
            'amount' => $finalAmount,
            'status' => 'completed',
            'invoice_no' => $inv
        ]);

        // Create subscription
        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'payment_id' => $payment->id,
            'starts_at' => now(),
            'expires_at' => $plan->duration_days > 0 ? now()->addDays($plan->duration_days) : null,
            'is_active' => true
        ]);
        
        // Record coupon usage
        if ($couponId) {
            CouponUsage::create([
                'coupon_id' => $couponId,
                'user_id' => $user->id,
                'payment_id' => $payment->id,
                'discount_amount' => $discountAmount,
            ]);
        }

        // Create notification
        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Subscription Activated! 🎉',
            'message' => "Your {$plan->name} plan is now active." . ($discountAmount > 0 ? " You saved ₹" . number_format($discountAmount, 0) : ""),
            'type' => 'success'
        ]);

        return back()->with('success', 'Subscription activated successfully!');
    }

    public function cancel(Request $request)
    {
        $user = auth()->user();
        $activeSub = $user->activeSubscription();

        if (!$activeSub) {
            return back()->with('error', 'No active subscription found.');
        }

        $plan = $activeSub->plan;

        $activeSub->update([
            'is_active' => false,
            'expires_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Subscription Cancelled ❌',
            'message' => 'Your subscription has been cancelled. You can resubscribe anytime.',
            'type' => 'warning',
        ]);

        try {
            Mail::to($user->email)->send(new SubscriptionCancelledMail($user, $plan));
        } catch (\Exception $e) {
            Log::error('Subscription cancellation email failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Your subscription has been cancelled successfully.');
    }
}