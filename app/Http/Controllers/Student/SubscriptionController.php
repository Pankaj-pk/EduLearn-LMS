<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{SubscriptionPlan, Subscription, Payment, AppNotification, Coupon, CouponUsage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionActivatedMail;
use App\Mail\SubscriptionCancelledMail;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Subscription as StripeSubscription;
use Stripe\Refund;
use Stripe\Charge;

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

        $user->subscriptions()->update(['is_active' => false]);

        $inv = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 8));
        $payment = Payment::create([
            'user_id' => $user->id,
            'type' => 'subscription',
            'item_id' => $plan->id,
            'amount' => $finalAmount,
            'currency' => 'INR',
            'status' => 'completed',
            'invoice_no' => $inv
        ]);

        Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'payment_id' => $payment->id,
            'starts_at' => now(),
            'expires_at' => $plan->duration_days > 0 ? now()->addDays($plan->duration_days) : null,
            'is_active' => true
        ]);
        
        if ($couponId) {
            CouponUsage::create([
                'coupon_id' => $couponId,
                'user_id' => $user->id,
                'payment_id' => $payment->id,
                'discount_amount' => $discountAmount,
            ]);
        }

        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Subscription Activated! 🎉',
            'message' => "Your {$plan->name} plan is now active." . ($discountAmount > 0 ? " You saved ₹" . number_format($discountAmount, 0) : ""),
            'type' => 'success'
        ]);

        return back()->with('success', 'Subscription activated successfully!');
    }

    /**
     * Cancel Subscription Immediately with Refund
     */
    public function cancel(Request $request)
    {
        $user = auth()->user();
        $activeSub = $user->activeSubscription();

        if (!$activeSub) {
            return back()->with('error', 'No active subscription found.');
        }

        $plan = $activeSub->plan;
        $payment = $activeSub->payment;
        
        if (!$payment) {
            return back()->with('error', 'Payment record not found.');
        }
        
        // Check if payment is from Stripe
        $isStripePayment = $payment->gateway === 'stripe' && $payment->gateway_payment_id;
        
        // Calculate days used
        $daysUsed = $activeSub->starts_at ? $activeSub->starts_at->diffInDays(now()) : 0;
        $totalDays = $plan->duration_days > 0 ? $plan->duration_days : 365;
        $daysRemaining = max(0, $totalDays - $daysUsed);
        $refundPercentage = $totalDays > 0 ? ($daysRemaining / $totalDays) : 0;
        
        $stripeCancelled = false;
        $refundProcessed = false;
        $refundAmount = 0;
        $refundId = null;
        
        // Cancel Stripe subscription if exists
        if ($isStripePayment && $payment->gateway_payment_id) {
            try {
                Stripe::setApiKey(env('STRIPE_SECRET'));
                
                // Retrieve the Stripe subscription
                $stripeSubscription = StripeSubscription::retrieve($payment->gateway_payment_id);
                
                if ($stripeSubscription && $stripeSubscription->status !== 'canceled') {
                    // Cancel immediately
                    $stripeSubscription->cancel(['at_period_end' => false]);
                    $stripeCancelled = true;
                    
                    // Process refund if eligible (only for non-lifetime plans with days remaining)
                    if ($refundPercentage > 0 && $plan->duration_days > 0 && $payment->amount > 0) {
                        $refundAmount = round($payment->amount * $refundPercentage, 2);
                        
                        // Get the latest charge from the subscription
                        if ($stripeSubscription->latest_invoice) {
                            $invoice = $stripeSubscription->latest_invoice;
                            if ($invoice && $invoice->charge) {
                                // Create refund
                                $refund = Refund::create([
                                    'charge' => $invoice->charge,
                                    'amount' => (int)($refundAmount * 100), // Amount in paise
                                    'reason' => 'requested_by_customer',
                                    'metadata' => [
                                        'user_id' => $user->id,
                                        'subscription_id' => $activeSub->id,
                                        'plan_name' => $plan->name,
                                    ]
                                ]);
                                
                                $refundProcessed = true;
                                $refundId = $refund->id;
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error('Stripe cancellation failed: ' . $e->getMessage());
                // Continue with local cancellation even if Stripe fails
            }
        }

        // Update local subscription
        $activeSub->update([
            'is_active' => false,
            'expires_at' => now(),
        ]);

        // Update payment record if refund processed
        if ($refundProcessed && $refundAmount > 0) {
            $payment->update([
                'refund_amount' => $refundAmount,
                'refund_id' => $refundId,
                'refund_date' => now(),
                'refund_status' => 'processed',
                'meta' => array_merge($payment->meta ?? [], [
                    'refund_percentage' => $refundPercentage,
                    'days_used' => $daysUsed,
                    'days_remaining' => $daysRemaining,
                ])
            ]);
        }

        // Create notification
        $notificationMessage = "Your {$plan->name} subscription has been cancelled.";
        if ($refundProcessed && $refundAmount > 0) {
            $notificationMessage .= " Refund of ₹" . number_format($refundAmount, 2) . " has been processed.";
        } elseif ($refundPercentage > 0 && !$refundProcessed) {
            $notificationMessage .= " Refund could not be processed automatically. Please contact support.";
        }
        
        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Subscription Cancelled ❌',
            'message' => $notificationMessage,
            'type' => 'warning',
        ]);

        // Send email
        try {
            Mail::to($user->email)->send(new SubscriptionCancelledMail($user, $plan, $refundAmount, $refundProcessed));
        } catch (\Exception $e) {
            Log::error('Subscription cancellation email failed: ' . $e->getMessage());
        }

        $successMessage = "Your {$plan->name} subscription has been cancelled successfully.";
        if ($refundProcessed && $refundAmount > 0) {
            $successMessage .= " A refund of ₹" . number_format($refundAmount, 2) . " will be credited to your account.";
        }

        return back()->with('success', $successMessage);
    }

    /**
     * Cancel at Period End (No Refund)
     */
    public function cancelAtPeriodEnd(Request $request)
    {
        $user = auth()->user();
        $activeSub = $user->activeSubscription();

        if (!$activeSub) {
            return back()->with('error', 'No active subscription found.');
        }

        $plan = $activeSub->plan;
        $payment = $activeSub->payment;
        
        $isStripePayment = $payment && $payment->gateway === 'stripe' && $payment->gateway_payment_id;
        
        if ($isStripePayment && $payment->gateway_payment_id) {
            try {
                Stripe::setApiKey(env('STRIPE_SECRET'));
                
                $stripeSubscription = StripeSubscription::retrieve($payment->gateway_payment_id);
                
                if ($stripeSubscription && $stripeSubscription->status !== 'canceled') {
                    // Cancel at period end - user keeps access until billing period ends
                    $stripeSubscription->cancel(['at_period_end' => true]);
                }
            } catch (\Exception $e) {
                Log::error('Stripe cancellation at period end failed: ' . $e->getMessage());
                return back()->with('error', 'Failed to cancel subscription: ' . $e->getMessage());
            }
        }

        // Update local subscription - set to expire at the end of period
        $expiresAt = $activeSub->expires_at ?: now()->addDays(30);
        $activeSub->update([
            'is_active' => false,
            'expires_at' => $expiresAt,
        ]);

        // Update payment meta
        if ($payment) {
            $payment->update([
                'meta' => array_merge($payment->meta ?? [], [
                    'cancelled_at_period_end' => true,
                    'scheduled_expiry' => $expiresAt,
                ])
            ]);
        }

        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Subscription Will Expire 📅',
            'message' => "Your {$plan->name} subscription will expire on " . $expiresAt->format('F d, Y') . ". You can resubscribe anytime.",
            'type' => 'info',
        ]);

        return back()->with('info', "Your {$plan->name} subscription will expire on " . $expiresAt->format('F d, Y') . ". You can resubscribe anytime.");
    }

    /**
     * Handle Stripe Webhook
     */
    public function handleWebhook(Request $request)
    {
        $payload = $request->all();
        $eventType = $payload['type'] ?? null;
        
        Stripe::setApiKey(env('STRIPE_SECRET'));
        
        if ($eventType === 'customer.subscription.deleted') {
            $subscriptionId = $payload['data']['object']['id'] ?? null;
            
            if ($subscriptionId) {
                // Find local payment by gateway_payment_id
                $payment = Payment::where('gateway_payment_id', $subscriptionId)->first();
                if ($payment) {
                    $subscription = Subscription::where('payment_id', $payment->id)->first();
                    if ($subscription) {
                        $subscription->update([
                            'is_active' => false,
                            'expires_at' => now(),
                        ]);
                    }
                }
            }
        }
        
        return response()->json(['status' => 'success']);
    }
}