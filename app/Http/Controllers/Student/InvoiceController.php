<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Course;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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
        
        // Stats
        $totalSpent = Payment::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('amount');
            
        $totalTransactions = Payment::where('user_id', $user->id)->count();
        $completedPayments = Payment::where('user_id', $user->id)->where('status', 'completed')->count();
        
        return view('student.invoices.index', compact('payments', 'totalSpent', 'totalTransactions', 'completedPayments'));
    }
    
    // Download PDF directly
    public function downloadPDF($id)
    {
        $payment = Payment::where('user_id', auth()->id())->findOrFail($id);
        
        // Get item details
        if ($payment->type == 'subscription') {
            $item = SubscriptionPlan::find($payment->item_id);
            $itemName = $item->name ?? 'Subscription';
            $itemType = 'subscription';
        } else {
            $item = Course::find($payment->item_id);
            $itemName = $item->title ?? 'Course Purchase';
            $itemType = 'course';
        }
        
        $data = [
            'payment' => $payment,
            'itemName' => $itemName,
            'itemType' => $itemType,
            'companyName' => 'EduLearn',
            'companyEmail' => 'support@edulearn.com',
            'companyLogo' => public_path('assets/images/logo.png'),
        ];
        
        $pdf = Pdf::loadView('student.invoices.pdf', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Invoice_' . $payment->invoice_no . '.pdf');
    }
}