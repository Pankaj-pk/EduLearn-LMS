<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Course, Payment, Enrollment, AppNotification, Coupon, CouponUsage};
use Illuminate\Http\Request;
use Stripe\Checkout\Session;
use Stripe\Stripe;

class PaymentController extends Controller
{
    // ========== EXISTING METHOD (Keep as is) ==========
    public function buyCourse(Request $request)
    {
        // ... your existing code (keep it) ...
    }
    
    // ========== NEW: Create Stripe Checkout Session ==========
    public function createCheckout(Request $request)
    {
        $request->validate(['course_id' => 'required|exists:courses,id']);
        
        $user = auth()->user();
        $course = Course::findOrFail($request->course_id);
        
        // Calculate amount
        $amount = $course->discount_price > 0 ? $course->discount_price : $course->price;
        $couponCode = $request->coupon_code;
        $discountAmount = 0;
        
        // Apply coupon if present
        if ($couponCode) {
            $coupon = Coupon::where('code', strtoupper($couponCode))->first();
            if ($coupon && $coupon->isValid($user, $course->id, 'course')) {
                $discountAmount = $coupon->calculateDiscount($amount);
                $amount = $amount - $discountAmount;
            }
        }
        
        // Store in session for success handler
        session([
            'course_purchase' => [
                'course_id' => $course->id,
                'amount' => max(0, $amount),
                'coupon_code' => $couponCode,
                'discount_amount' => $discountAmount,
            ]
        ]);
        
        Stripe::setApiKey(env('STRIPE_SECRET'));
        
        $checkout = Session::create([
            'payment_method_types' => ['card'],
            'customer_email' => $user->email,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => [
                        'name' => $course->title,
                        'description' => $course->short_description ?? 'Course Purchase',
                        'images' => [$course->thumbnail_url],
                    ],
                    'unit_amount' => (int)(max(0, $amount) * 100),
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('student.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('courses.show', $course->slug),
            'metadata' => [
                'user_id' => $user->id,
                'course_id' => $course->id,
                'coupon_code' => $couponCode ?? '',
                'discount_amount' => $discountAmount,
            ],
        ]);
        
        return redirect($checkout->url, 303);
    }
    
    // ========== NEW: Handle Successful Payment ==========
    public function handleSuccess(Request $request)
    {
        $sessionId = $request->get('session_id');
        
        if (!$sessionId) {
            return redirect()->route('courses.index')->with('error', 'Invalid payment session.');
        }
        
        Stripe::setApiKey(env('STRIPE_SECRET'));
        
        try {
            $session = Session::retrieve($sessionId);
            
            if ($session->payment_status === 'paid') {
                $user = auth()->user();
                
                // Get purchase data
                $courseId = $session->metadata->course_id ?? session('course_purchase.course_id');
                $amount = $session->amount_total / 100;
                $couponCode = $session->metadata->coupon_code ?? null;
                $discountAmount = $session->metadata->discount_amount ?? 0;
                
                $course = Course::findOrFail($courseId);
                
                // Check if already enrolled
                if ($user->isEnrolledIn($course->id)) {
                    return redirect()->route('student.learn', $course->id)->with('info', 'Already enrolled.');
                }
                
                // Create payment record
                $inv = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 8));
                $payment = Payment::create([
                    'user_id' => $user->id,
                    'type' => 'course',
                    'item_id' => $course->id,
                    'amount' => $amount,
                    'status' => 'completed',
                    'invoice_no' => $inv,
                    'gateway' => 'stripe',
                    'gateway_payment_id' => $session->payment_intent ?? $sessionId,
                ]);
                
                // Coupon usage
                if ($couponCode) {
                    $coupon = Coupon::where('code', strtoupper($couponCode))->first();
                    if ($coupon) {
                        CouponUsage::create([
                            'coupon_id' => $coupon->id,
                            'user_id' => $user->id,
                            'payment_id' => $payment->id,
                            'discount_amount' => $discountAmount,
                        ]);
                    }
                }
                
                // Create enrollment
                Enrollment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'payment_id' => $payment->id,
                    'is_active' => true,
                ]);
                
                $course->increment('total_enrolled');
                
                // Notification
                AppNotification::create([
                    'user_id' => $user->id,
                    'title' => 'Course Purchased! 🎉',
                    'message' => "You now have access to '{$course->title}'",
                    'type' => 'success',
                    'link' => route('student.learn', $course->id),
                ]);
                
                // Clear session
                session()->forget('course_purchase');
                
                // Redirect to first lesson
                $firstLesson = \App\Models\Lesson::where('course_id', $course->id)
                    ->where('is_published', true)
                    ->orderBy('section_id')
                    ->orderBy('order_no')
                    ->first();
                
                if ($firstLesson) {
                    return redirect()->route('student.lesson', [$course->id, $firstLesson->id])
                        ->with('success', 'Payment successful! Welcome to the course.');
                }
                
                return redirect()->route('student.learn', $course->id)
                    ->with('success', 'Payment successful! You are now enrolled.');
            } else {
                return redirect()->route('courses.index')->with('error', 'Payment not completed. Please try again.');
            }
        } catch (\Exception $e) {
            return redirect()->route('courses.index')->with('error', 'Payment verification failed: ' . $e->getMessage());
        }
    }
}