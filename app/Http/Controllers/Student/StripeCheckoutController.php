<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\Stripe;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\AppNotification;
use App\Models\Coupon;
use App\Models\CouponUsage;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionActivatedMail;
use Illuminate\Support\Facades\Log;

class StripeCheckoutController extends Controller
{
    public function createCheckoutSession(Request $request)
    {
        $request->validate(['plan_id' => 'required|exists:subscription_plans,id']);
        
        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        
        // Calculate discount if coupon applied
        $discountAmount = 0;
        $finalAmount = $plan->price;
        
        if ($request->coupon_code) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
            if ($coupon && $coupon->isValid($user, $plan->id, 'subscription')) {
                $discountAmount = $coupon->calculateDiscount($plan->price);
                $finalAmount = $plan->price - $discountAmount;
                session(['applied_coupon_id' => $coupon->id, 'applied_coupon_discount' => $discountAmount]);
            }
        }
        
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        if ($plan->duration_days == 0) {
            $interval = 'year';
        } elseif ($plan->duration_days <= 31) {
            $interval = 'month';
        } else {
            $interval = 'year';
        }
        
        $checkout = Session::create([
            'payment_method_types' => ['card'],
            'customer_email' => $user->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => ['name' => $plan->name . ' Plan'],
                    'unit_amount' => (int)($finalAmount * 100),
                    'recurring' => ['interval' => $interval],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => route('student.subscription.success') . '?session_id={CHECKOUT_SESSION_ID}&plan_id=' . $plan->id,
            'cancel_url' => route('student.subscription.index'),
            'metadata' => [
                'user_id' => $user->id, 
                'plan_id' => $plan->id, 
                'discount_amount' => $discountAmount
            ],
        ]);
        
        return redirect($checkout->url, 303);
    }
    
    public function handleSuccess(Request $request)
    {
        $sessionId = $request->get('session_id');
        $planId = $request->get('plan_id');
        
        if (!$sessionId || !$planId) {
            return redirect()->route('student.subscription.index')->with('error', 'Invalid payment session.');
        }
        
        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($planId);
        
        Stripe::setApiKey(env('STRIPE_SECRET'));
        
        try {
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status === 'paid') {
                // Get the subscription ID from the session
                $stripeSubscriptionId = null;
                if ($session->subscription) {
                    $stripeSubscriptionId = $session->subscription;
                }
                
                $discountAmount = $session->metadata->discount_amount ?? 0;
                $finalAmount = $plan->price - $discountAmount;
                
                // Deactivate old subscriptions
                $user->subscriptions()->update(['is_active' => false]);
                
                // Create payment record with gateway details
                $inv = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 8));
                $payment = Payment::create([
                    'user_id' => $user->id,
                    'type' => 'subscription',
                    'item_id' => $plan->id,
                    'amount' => $finalAmount,
                    'currency' => 'INR',
                    'status' => 'completed',
                    'invoice_no' => $inv,
                    'gateway' => 'stripe',
                    'gateway_payment_id' => $stripeSubscriptionId, // Save Stripe Subscription ID
                    'gateway_order_id' => $sessionId, // Save Session ID
                ]);
                
                // Create subscription
                $subscription = Subscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'payment_id' => $payment->id,
                    'starts_at' => now(),
                    'expires_at' => $plan->duration_days > 0 ? now()->addDays($plan->duration_days) : null,
                    'is_active' => true,
                ]);
                
                // Record coupon usage if applicable
                if (session('applied_coupon_id') && $discountAmount > 0) {
                    CouponUsage::create([
                        'coupon_id' => session('applied_coupon_id'),
                        'user_id' => $user->id,
                        'payment_id' => $payment->id,
                        'discount_amount' => $discountAmount,
                    ]);
                    session()->forget(['applied_coupon_id', 'applied_coupon_discount']);
                }
                
                AppNotification::create([
                    'user_id' => $user->id,
                    'title' => 'Subscription Activated! 🎉',
                    'message' => "Your {$plan->name} plan is now active." . ($discountAmount > 0 ? " You saved ₹" . number_format($discountAmount, 0) : ""),
                    'type' => 'success'
                ]);
                
                try {
                    Mail::to($user->email)->send(new SubscriptionActivatedMail($user, $plan));
                } catch (\Exception $e) {
                    Log::error('Activation email failed: ' . $e->getMessage());
                }
                
                return redirect()->route('student.subscription.index')->with('success', 'Subscription activated successfully!');
            } else {
                return redirect()->route('student.subscription.index')->with('error', 'Payment not completed. Please try again.');
            }
        } catch (\Exception $e) {
            Log::error('Payment verification failed: ' . $e->getMessage());
            return redirect()->route('student.subscription.index')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}