<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Course, Payment, Enrollment, AppNotification};
use Illuminate\Http\Request;

class PaymentController extends Controller
{
public function buyCourse(Request $request)
{
    $request->validate(['course_id' => 'required|exists:courses,id']);
    
    $user = auth()->user();
    $course = Course::findOrFail($request->course_id);
    
    // Check if already enrolled
    if ($user->isEnrolledIn($course->id)) {
        return response()->json(['success' => false, 'message' => 'Already enrolled']);
    }
    
    // Check if course is free
    if ($course->is_free) {
        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'is_active' => true,
        ]);
        return response()->json(['success' => true, 'redirect' => route('student.learn', $course->id)]);
    }
    
    // Calculate amount (with coupon if applied)
    $amount = $course->discount_price > 0 ? $course->discount_price : $course->price;
    
    // Apply coupon if present
    if ($request->coupon_code) {
        $coupon = \App\Models\Coupon::where('code', strtoupper($request->coupon_code))->first();
        if ($coupon && $coupon->isValid(auth()->user(), $course->id, 'course')) {
            $discount = $coupon->calculateDiscount($amount);
            $amount = $amount - $discount;
            $coupon->increment('used_count');
        }
    }
    
    // Create payment record (demo - status completed)
    $inv = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 8));
    $payment = Payment::create([
        'user_id' => $user->id,
        'type' => 'course',
        'item_id' => $course->id,
        'amount' => $amount,
        'status' => 'completed',
        'invoice_no' => $inv,
    ]);
    
    // Create enrollment
    Enrollment::create([
        'user_id' => $user->id,
        'course_id' => $course->id,
        'payment_id' => $payment->id,
        'is_active' => true,
    ]);
    
    $course->increment('total_enrolled');
    
    // Notification
    \App\Models\AppNotification::create([
        'user_id' => $user->id,
        'title' => 'Course Purchased! 🎉',
        'message' => "You now have access to '{$course->title}'",
        'type' => 'success',
        'link' => route('student.learn', $course->id),
    ]);
    
    // Get first lesson
    $firstLesson = \App\Models\Lesson::where('course_id', $course->id)
        ->where('is_published', true)
        ->orderBy('section_id')
        ->orderBy('order_no')
        ->first();
    
    return response()->json([
        'success' => true,
        'redirect' => $firstLesson ? route('student.lesson', [$course->id, $firstLesson->id]) : route('student.courses.index')
    ]);
}
}
