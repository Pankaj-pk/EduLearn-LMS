<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use App\Models\Payment;

class EarningsController extends Controller {
    public function index() {
        $uid = auth()->id();
        $payments = Payment::whereHas('course',fn($q)=>$q->where('user_id',$uid))->with(['user','course'])->where('type','course')->latest()->paginate(20);
        $total = Payment::whereHas('course',fn($q)=>$q->where('user_id',$uid))->where('status','completed')->sum('amount') * 0.7;
        $this_month = Payment::whereHas('course',fn($q)=>$q->where('user_id',$uid))->where('status','completed')->whereMonth('created_at',now()->month)->sum('amount') * 0.7;
        return view('instructor.earnings.index',compact('payments','total','this_month'));
    }
}
