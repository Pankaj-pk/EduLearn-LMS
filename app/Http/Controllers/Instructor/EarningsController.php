<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Withdrawal;
use Illuminate\Http\Request;

class EarningsController extends Controller
{
    public function index()
    {
        $uid = auth()->id();

        // 🔥 Payments with pagination
        $payments = Payment::whereHas('course', fn($q) => $q->where('user_id', $uid))
            ->with(['user', 'course'])
            ->where('type', 'course')
            ->latest()
            ->paginate(20);

        // 🔥 Withdrawals with pagination
        $withdrawals = Withdrawal::where('instructor_id', $uid)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Earnings calculation
        $total = Payment::whereHas('course', fn($q) => $q->where('user_id', $uid))
            ->where('status', 'completed')
            ->sum('amount') * 0.7;

        $this_month = Payment::whereHas('course', fn($q) => $q->where('user_id', $uid))
            ->where('status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->sum('amount') * 0.7;

        // Withdrawal stats
        $pendingWithdrawals = Withdrawal::where('instructor_id', $uid)
            ->where('status', 'pending')
            ->sum('amount');

        $approvedWithdrawals = Withdrawal::where('instructor_id', $uid)
            ->where('status', 'approved')
            ->sum('amount');

        $completedWithdrawals = Withdrawal::where('instructor_id', $uid)
            ->where('status', 'completed')
            ->sum('amount');

        $availableBalance = $total - ($pendingWithdrawals + $approvedWithdrawals + $completedWithdrawals);

        return view('instructor.earnings.index', compact(
            'payments',
            'total',
            'this_month',
            'withdrawals',
            'pendingWithdrawals',
            'approvedWithdrawals',
            'completedWithdrawals',
            'availableBalance'
        ));
    }

    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:100',
            'payment_method' => 'required|in:bank,upi',
            'bank_name' => 'required_if:payment_method,bank|nullable|string|max:255',
            'account_number' => 'required_if:payment_method,bank|nullable|string|max:255',
            'account_holder_name' => 'required_if:payment_method,bank|nullable|string|max:255',
            'ifsc_code' => 'required_if:payment_method,bank|nullable|string|max:20',
            'upi_id' => 'required_if:payment_method,upi|nullable|string|max:255',
        ]);

        $uid = auth()->id();

        // Calculate available balance
        $total = Payment::whereHas('course', fn($q) => $q->where('user_id', $uid))
            ->where('status', 'completed')
            ->sum('amount') * 0.7;

        $pendingWithdrawals = Withdrawal::where('instructor_id', $uid)
            ->where('status', 'pending')
            ->sum('amount');

        $approvedWithdrawals = Withdrawal::where('instructor_id', $uid)
            ->where('status', 'approved')
            ->sum('amount');

        $completedWithdrawals = Withdrawal::where('instructor_id', $uid)
            ->where('status', 'completed')
            ->sum('amount');

        $availableBalance = $total - ($pendingWithdrawals + $approvedWithdrawals + $completedWithdrawals);

        if ($request->amount > $availableBalance) {
            return back()->with('error', 'Insufficient balance. Available: ₹' . number_format($availableBalance, 2));
        }

        $withdrawal = Withdrawal::create([
            'instructor_id' => $uid,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'bank_name' => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder_name' => $request->account_holder_name,
            'ifsc_code' => $request->ifsc_code,
            'upi_id' => $request->upi_id,
            'status' => 'pending',
        ]);

        // Notification to Admin
        \App\Models\AppNotification::create([
            'user_id' => 1,
            'title' => 'New Withdrawal Request',
            'message' => 'Instructor ' . auth()->user()->name . ' requested ₹' . number_format($request->amount, 2) . ' withdrawal.',
            'type' => 'info',
        ]);

        return back()->with('success', 'Withdrawal request submitted successfully!');
    }
}