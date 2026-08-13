<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Stripe\Stripe;
use Stripe\Invoice as StripeInvoice;
use Stripe\Charge;
use Stripe\Subscription;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
public function index(Request $request)
{
    $user = auth()->user();
    
    $query = Payment::where('user_id', $user->id)
        ->whereIn('type', ['subscription', 'course'])
        ->orderBy('created_at', 'desc');
    
    // Filter by type
    if ($request->type && $request->type != 'all') {
        $query->where('type', $request->type);
    }
    
    // Filter by date range
    if ($request->date_from) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }
    if ($request->date_to) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }
    
    // Filter by status
    if ($request->status && $request->status != 'all') {
        $query->where('status', $request->status);
    }
    
    $payments = $query->paginate(10);
    
    // Refund Payments (For Refund History Tab)
    $refundPayments = Payment::where('user_id', $user->id)
        ->where('status', 'refunded')
        ->whereNotNull('refund_amount')
        ->orderBy('updated_at', 'desc')
        ->get();
    
    // Stats
    $totalSpent = Payment::where('user_id', $user->id)
        ->where('status', 'completed')
        ->sum('amount');
        
    $totalRefunded = Payment::where('user_id', $user->id)
        ->where('status', 'refunded')
        ->sum('refund_amount');
        
    $totalTransactions = Payment::where('user_id', $user->id)->count();
    $completedPayments = Payment::where('user_id', $user->id)->where('status', 'completed')->count();
    $refundedPayments = Payment::where('user_id', $user->id)->where('status', 'refunded')->count();
    
    return view('student.invoices.index', compact(
        'payments', 
        'refundPayments',  // Add this
        'totalSpent', 
        'totalRefunded',
        'totalTransactions',
        'completedPayments',
        'refundedPayments'
    ));
}
    
    /**
     * Download PDF Invoice - Matches Stripe Format
     */
    public function downloadPDF($id)
    {
        $payment = Payment::where('user_id', auth()->id())->findOrFail($id);
        
        // Get item details
        if ($payment->type == 'subscription') {
            $item = SubscriptionPlan::find($payment->item_id);
            $itemName = $item->name ?? 'Subscription Plan';
            $itemType = 'subscription';
            $itemPeriod = $item->duration_label ?? 'Monthly';
        } else {
            $item = Course::find($payment->item_id);
            $itemName = $item->title ?? 'Course Purchase';
            $itemType = 'course';
            $itemPeriod = 'One-time';
        }
        
        // Get user details
        $user = $payment->user;
        
        // Get Stripe invoice details if available
        $stripeInvoice = null;
        $stripeCharge = null;
        $stripeSubscription = null;
        
        if ($payment->gateway === 'stripe' && $payment->gateway_payment_id) {
            try {
                Stripe::setApiKey(env('STRIPE_SECRET'));
                
                // Try to get subscription details
                $stripeSubscription = Subscription::retrieve($payment->gateway_payment_id);
                if ($stripeSubscription) {
                    $latestInvoice = $stripeSubscription->latest_invoice;
                    if ($latestInvoice) {
                        $stripeInvoice = StripeInvoice::retrieve($latestInvoice);
                        if ($stripeInvoice && $stripeInvoice->charge) {
                            $stripeCharge = Charge::retrieve($stripeInvoice->charge);
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::warning('Could not fetch Stripe invoice: ' . $e->getMessage());
            }
        }
        
        // Build invoice data
        $invoiceData = [
            'payment' => $payment,
            'itemName' => $itemName,
            'itemType' => $itemType,
            'itemPeriod' => $itemPeriod,
            'user' => $user,
            'companyName' => config('app.name', 'EduLearn'),
            'companyEmail' => 'support@edulearn.com',
            'companyPhone' => '+91 98765 43210',
            'companyAddress' => 'New Delhi, India 110001',
            'companyLogo' => public_path('assets/images/logo.png'),
            'stripe_invoice' => $stripeInvoice,
            'stripe_charge' => $stripeCharge,
            'stripe_subscription' => $stripeSubscription,
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
        ];
        
        $pdf = Pdf::loadView('student.invoices.pdf', $invoiceData);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Invoice_' . $payment->invoice_no . '.pdf');
    }
    
    /**
     * View Invoice in Browser
     */
    public function view($id)
    {
        $payment = Payment::where('user_id', auth()->id())->findOrFail($id);
        
        if ($payment->type == 'subscription') {
            $item = SubscriptionPlan::find($payment->item_id);
            $itemName = $item->name ?? 'Subscription Plan';
            $itemType = 'subscription';
        } else {
            $item = Course::find($payment->item_id);
            $itemName = $item->title ?? 'Course Purchase';
            $itemType = 'course';
        }
        
        $user = $payment->user;
        
        return view('student.invoices.view', compact('payment', 'itemName', 'itemType', 'user'));
    }
    
    /**
     * Get Stripe Invoice from API
     */
    public function getStripeInvoice($invoiceId)
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $invoice = StripeInvoice::retrieve($invoiceId);
            return response()->json(['success' => true, 'data' => $invoice]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}