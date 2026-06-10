<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Payment,Subscription};
use Illuminate\Http\Request;

class PaymentController extends Controller {
    public function index(Request $r) {
        $q = Payment::with('user')->latest();
        if ($r->status) $q->where('status',$r->status);
        if ($r->type) $q->where('type',$r->type);
        if ($r->q) $q->whereHas('user',fn($x)=>$x->where('name','like',"%{$r->q}%"));
        $payments = $q->paginate(20);
        $totals = ['completed'=>Payment::where('status','completed')->sum('amount'),'count'=>Payment::where('status','completed')->count(),'pending'=>Payment::where('status','pending')->count()];
        return view('admin.payments.index',compact('payments','totals'));
    }
    public function subscriptions() {
        $subscriptions = Subscription::with(['user','plan'])->latest()->paginate(20);
        $active = Subscription::where('is_active',true)->whereNull('expires_at')->orWhere('expires_at','>',now())->count();
        return view('admin.subscriptions.index',compact('subscriptions','active'));
    }
}
