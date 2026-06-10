<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\{SubscriptionPlan,Subscription,Payment,AppNotification};
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Exception\ApiErrorException;

class SubscriptionController extends Controller {
    public function index() {
        $plans = SubscriptionPlan::where('is_active',true)->orderBy('price')->get();
        $current = auth()->user()->activeSubscription();
        return view('student.subscription.index',compact('plans','current'));
    }
    public function buy(Request $r) {
        $r->validate(['plan_id'=>'required|exists:subscription_plans,id']);
        $user = auth()->user();
        $plan = SubscriptionPlan::findOrFail($r->plan_id);
        $user->subscriptions()->update(['is_active'=>false]);
        $inv = 'INV-'.strtoupper(substr(md5(uniqid()),0,8));
        $payment = Payment::create(['user_id'=>$user->id,'type'=>'subscription','item_id'=>$plan->id,'amount'=>$plan->price,'status'=>'completed','invoice_no'=>$inv]);
        Subscription::create(['user_id'=>$user->id,'plan_id'=>$plan->id,'payment_id'=>$payment->id,'starts_at'=>now(),'expires_at'=>$plan->duration_days>0?now()->addDays($plan->duration_days):null,'is_active'=>true]);
        AppNotification::create(['user_id'=>$user->id,'title'=>'Subscription Activated! 🎉','message'=>"Your {$plan->name} plan is now active.",'type'=>'success']);
        return back()->with('success','Subscription activated successfully!');
    }

    
}
