<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Course;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with('user')->latest();

        // Search filter (using 'search' parameter)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Type filter
        if ($request->filled('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        // Store filter values in session for export
        session([
            'export_search' => $request->search,
            'export_status' => $request->status,
            'export_type' => $request->type,
        ]);

        $payments = $query->paginate(6);

        $totals = [
            'completed' => Payment::where('status', 'completed')->sum('amount'),
            'count' => Payment::where('status', 'completed')->count(),
            'pending' => Payment::where('status', 'pending')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'totals'));
    }

    public function show($id)
    {
        $payment = Payment::with('user')->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }
    public function subscriptions(Request $request)
    {
        $query = Subscription::with(['user', 'plan'])->latest();

        // Search by user name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by plan
        if ($request->filled('plan_id') && $request->plan_id != '') {
            $query->where('plan_id', $request->plan_id);
        }

        // Filter by status (active/expired)
        if ($request->filled('status_filter')) {
            if ($request->status_filter == 'active') {
                $query->where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    });
            } elseif ($request->status_filter == 'expired') {
                $query->where(function ($q) {
                    $q->where('is_active', false)->orWhere('expires_at', '<', now());
                });
            }
        }

        $subscriptions = $query->paginate(5);

        $active = Subscription::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->count();

        // Get all plans for filter dropdown
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)->get();

        return view('admin.subscriptions.index', compact('subscriptions', 'active', 'plans'));
    }

    // Export to CSV without any package
    public function exportCSV(Request $request)
    {
        $query = Payment::with('user')->latest();

        // Apply filters from request (use request parameters directly)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        if ($request->filled('type') && $request->type != '') {
            $query->where('type', $request->type);
        }

        $payments = $query->get();

        $filename = 'payments_' . date('Y-m-d_H-i-s') . '.csv';

        $callback = function () use ($payments) {
            $file = fopen('php://output', 'w');

            // Headers
            fputcsv($file, [
                'S.No',
                'Invoice No',
                'User Name',
                'User Email',
                'User Phone',
                'Type',
                'Item Name',
                'Amount (₹)',
                'Status',
                'Gateway',
                'Transaction ID',
                'Date'
            ]);

            $sno = 1;
            foreach ($payments as $payment) {
                $itemName = '';
                if ($payment->type == 'subscription') {
                    $plan = SubscriptionPlan::find($payment->item_id);
                    $itemName = $plan->name ?? 'Subscription';
                } else {
                    $course = Course::find($payment->item_id);
                    $itemName = $course->title ?? 'Course Purchase';
                }

                fputcsv($file, [
                    $sno++,
                    $payment->invoice_no ?? '—',
                    $payment->user->name ?? 'Deleted User',
                    $payment->user->email ?? 'N/A',
                    $payment->user->phone ?? '—',
                    ucfirst($payment->type),
                    $itemName,
                    number_format($payment->amount, 2),
                    ucfirst($payment->status),
                    ucfirst($payment->gateway ?? 'Stripe'),
                    $payment->gateway_payment_id ?? '—',
                    $payment->created_at->format('d M Y, h:i A'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
