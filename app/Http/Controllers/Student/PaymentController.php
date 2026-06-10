<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\{Course,Payment,Enrollment,AppNotification};
use Illuminate\Http\Request;

class PaymentController extends Controller {
    public function buyCourse(Request $r) {
        $r->validate(['course_id'=>'required|exists:courses,id']);
        $user = auth()->user();
        $course = Course::findOrFail($r->course_id);
        if ($user->isEnrolledIn($course->id)) return response()->json(['success'=>true,'message'=>'Already enrolled']);
        $amount = $course->discount_price > 0 ? $course->discount_price : $course->price;
        $inv = 'INV-'.strtoupper(substr(md5(uniqid()),0,8));
        $payment = Payment::create(['user_id'=>$user->id,'type'=>'course','item_id'=>$course->id,'amount'=>$amount,'status'=>'completed','invoice_no'=>$inv]);
        Enrollment::create(['user_id'=>$user->id,'course_id'=>$course->id,'payment_id'=>$payment->id]);
        $course->increment('total_enrolled');
        AppNotification::create(['user_id'=>$user->id,'title'=>'Course Purchased! 🎉','message'=>"You now have access to '{$course->title}'",'type'=>'success']);
        return response()->json(['success'=>true,'redirect'=>route('student.lesson',$course->id,\App\Models\Lesson::where('course_id',$course->id)->first()?->id)]);
    }
}
