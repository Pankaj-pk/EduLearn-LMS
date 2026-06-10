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

class StripeCheckoutController extends Controller
{
    public function createCheckoutSession(Request $request)
    {
        $request->validate(['plan_id' => 'required|exists:subscription_plans,id']);
        
        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($request->plan_id);
        
        //Stripe::setApiKey(env('STRIPE_SECRET'));
       \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        // Determine interval for Stripe recurring
        if ($plan->duration_days == 0) {
            $interval = 'year'; // lifetime treated as yearly for simplicity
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
                    'unit_amount' => $plan->price * 100,
                    'recurring' => ['interval' => $interval],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => route('student.subscription.success') . '?session_id={CHECKOUT_SESSION_ID}&plan_id=' . $plan->id,
            'cancel_url' => route('student.subscription.index'),
            'metadata' => ['user_id' => $user->id, 'plan_id' => $plan->id],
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
                // Deactivate old subscriptions
                $user->subscriptions()->update(['is_active' => false]);
                
                // Create payment record
                $inv = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 8));
                $payment = Payment::create([
                    'user_id' => $user->id,
                    'type' => 'subscription',
                    'item_id' => $plan->id,
                    'amount' => $plan->price,
                    'status' => 'completed',
                    'invoice_no' => $inv,
                    'gateway' => 'stripe',
                    'gateway_payment_id' => $session->payment_intent ?? $sessionId,
                ]);
                
                // Create subscription
                Subscription::create([
                    'user_id' => $user->id,
                    'plan_id' => $plan->id,
                    'payment_id' => $payment->id,
                    'starts_at' => now(),
                    'expires_at' => $plan->duration_days > 0 ? now()->addDays($plan->duration_days) : null,
                    'is_active' => true,
                ]);
                
                AppNotification::create([
                    'user_id' => $user->id,
                    'title' => 'Subscription Activated! 🎉',
                    'message' => "Your {$plan->name} plan is now active.",
                    'type' => 'success'
                ]);
                
                return redirect()->route('student.subscription.index')->with('success', 'Subscription activated successfully!');
            } else {
                return redirect()->route('student.subscription.index')->with('error', 'Payment not completed. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->route('student.subscription.index')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}