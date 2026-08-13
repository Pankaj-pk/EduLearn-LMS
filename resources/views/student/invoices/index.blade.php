@extends('layouts.student')
@section('title', 'Payment History')

@section('content')
<div class="page-content">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 style="margin:0; font-weight:800;">Payment History</h4>
            <p style="color:var(--gray);margin:0;">Manage your invoices and payment records</p>
        </div>
        <a href="{{ route('student.subscription.index') }}" class="btn btn-outline-primary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Back to Subscription
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:16px">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span style="color:var(--gray);font-size:13px">Total Spent</span>
                            <h3 class="mb-0" style="color:var(--primary)">₹{{ number_format($totalSpent, 0) }}</h3>
                        </div>
                        <div style="width:48px;height:48px;background:var(--primary-light);border-radius:12px;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-rupee-sign" style="color:var(--primary);font-size:20px"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:16px">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span style="color:var(--gray);font-size:13px">Total Transactions</span>
                            <h3 class="mb-0">{{ $totalTransactions }}</h3>
                        </div>
                        <div style="width:48px;height:48px;background:#E8F5E9;border-radius:12px;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-receipt" style="color:#4CAF50;font-size:20px"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:16px">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span style="color:var(--gray);font-size:13px">Successful</span>
                            <h3 class="mb-0 text-success">{{ $completedPayments }}</h3>
                        </div>
                        <div style="width:48px;height:48px;background:#E3F2FD;border-radius:12px;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-check-circle" style="color:#2196F3;font-size:20px"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm" style="border-radius:16px">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span style="color:var(--gray);font-size:13px">Refunded</span>
                            <h3 class="mb-0 text-warning">{{ $refundedPayments ?? 0 }}</h3>
                        </div>
                        <div style="width:48px;height:48px;background:#FFF3E0;border-radius:12px;display:flex;align-items:center;justify-content:center">
                            <i class="fas fa-undo-alt" style="color:#FF9800;font-size:20px"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px">
        <div class="card-body">
            <form method="GET" action="{{ route('student.invoices.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Transaction Type</label>
                    <select name="type" class="form-select">
                        <option value="all" {{ request('type') == 'all' || !request('type') ? 'selected' : '' }}>All Transactions</option>
                        <option value="subscription" {{ request('type') == 'subscription' ? 'selected' : '' }}>Subscription</option>
                        <option value="course" {{ request('type') == 'course' ? 'selected' : '' }}>Course Purchase</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>All Status</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-1"></i> Apply
                    </button>
                    <a href="{{ route('student.invoices.index') }}" class="btn btn-light w-100">
                        <i class="fas fa-undo-alt me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background:#F8FAFC">
                        <tr>
                            <th class="px-4 py-3">Invoice #</th>
                            <th class="py-3">Type</th>
                            <th class="py-3">Item</th>
                            <th class="py-3">Amount</th>
                            <th class="py-3">Date</th>
                            <th class="py-3">Status</th>
                            <th class="py-3 text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td class="px-4">
                                <strong class="text-primary">{{ $payment->invoice_no }}</strong>
                            </td>
                            <td>
                                @if($payment->type == 'subscription')
                                    <span class="badge" style="background:#E8EAF6;color:#5E35B1">
                                        <i class="fas fa-crown me-1"></i> Subscription
                                    </span>
                                @else
                                    <span class="badge" style="background:#E0F7FA;color:#00838F">
                                        <i class="fas fa-book me-1"></i> Course
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($payment->type == 'subscription')
                                    @php
                                        $plan = \App\Models\SubscriptionPlan::find($payment->item_id);
                                    @endphp
                                    {{ $plan->name ?? 'Subscription' }} Plan
                                @else
                                    @php
                                        $course = \App\Models\Course::find($payment->item_id);
                                    @endphp
                                    {{ $course->title ?? 'Course' }}
                                @endif
                            </td>
                            <td>
                                <strong>₹{{ number_format($payment->amount, 2) }}</strong>
                                @if($payment->refund_amount)
                                    <br><small class="text-danger">Refund: ₹{{ number_format($payment->refund_amount, 2) }}</small>
                                @endif
                            </td>
                            <td>
                                <span style="font-size:13px">{{ $payment->created_at->format('d M Y, h:i A') }}</span>
                            </td>
                            <td>
                                @if($payment->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($payment->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($payment->status == 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @elseif($payment->status == 'refunded')
                                    <span class="badge bg-secondary">Refunded</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('student.invoices.pdf', $payment->id) }}" class="btn btn-sm btn-primary" title="Download PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-primary view-invoice" 
                                    data-id="{{ $payment->id }}"
                                    data-invoice="{{ $payment->invoice_no }}" 
                                    data-amount="{{ $payment->amount }}" 
                                    data-status="{{ $payment->status }}" 
                                    data-type="{{ $payment->type }}" 
                                    data-date="{{ $payment->created_at }}" 
                                    data-transaction="{{ $payment->gateway_payment_id }}" 
                                    data-item="{{ $payment->type == 'subscription' ? (\App\Models\SubscriptionPlan::find($payment->item_id)->name ?? 'Subscription') : (\App\Models\Course::find($payment->item_id)->title ?? 'Course') }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                    <h6>No transactions found</h6>
                                    <p class="text-muted mb-0">Your payment history will appear here</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3">
            {{ $payments->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<!-- Invoice Modal -->
<div class="modal fade" id="invoiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px; overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg, #6C3EF4, #5328D4); color:#fff; border:none; padding:20px 30px;">
                <div class="d-flex align-items-center">
                    <div class="logo-icon" style="width:40px;height:40px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;margin-right:15px;">
                        <i class="fas fa-graduation-cap" style="font-size:20px; color:#fff;"></i>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold" style="font-size:18px;">EduLearn</h5>
                        <p style="font-size:12px; margin:0; opacity:0.8;">Certificate of Payment</p>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding:30px;" id="invoiceContent">
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="mt-2">Loading invoice...</p>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid #eee; padding:15px 30px;">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveAsPDFBtn">
                    <i class="fas fa-download me-1"></i> Download PDF
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Print Styles for PDF -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .modal-dialog, .modal-dialog * {
            visibility: visible;
        }
        .modal-dialog {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        .modal-header, .modal-footer {
            display: none !important;
        }
        .modal-content {
            border: none !important;
            box-shadow: none !important;
        }
        .btn, .btn-close {
            display: none !important;
        }
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    let currentInvoiceHTML = '';
    let currentInvoiceNo = '';
    
    $('.view-invoice').click(function() {
        var $btn = $(this);
        var invoiceNo = $btn.data('invoice');
        var amount = parseFloat($btn.data('amount')).toLocaleString('en-IN', { minimumFractionDigits: 2 });
        var status = $btn.data('status');
        var type = $btn.data('type');
        var date = new Date($btn.data('date'));
        var transactionId = $btn.data('transaction');
        var itemName = $btn.data('item');
        
        var dateFormatted = date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });
        var timeFormatted = date.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        
        var statusBadge = '';
        if (status == 'completed') {
            statusBadge = '<span class="badge bg-success">Paid ✓</span>';
        } else if (status == 'pending') {
            statusBadge = '<span class="badge bg-warning">Pending</span>';
        } else if (status == 'failed') {
            statusBadge = '<span class="badge bg-danger">Failed</span>';
        } else if (status == 'refunded') {
            statusBadge = '<span class="badge bg-secondary">Refunded</span>';
        }
        
        var typeIcon = type == 'subscription' ? 'fa-crown' : 'fa-book';
        var typeColor = type == 'subscription' ? '#5E35B1' : '#00838F';
        var typeBg = type == 'subscription' ? '#E8EAF6' : '#E0F7FA';
        var typeText = type == 'subscription' ? 'Subscription' : 'Course Purchase';
        
        currentInvoiceNo = invoiceNo;
        
        currentInvoiceHTML = `
            <div class="invoice-paper" id="invoiceToPrint" style="font-family:'Segoe UI', Arial, sans-serif;">
                <!-- Header -->
                <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:25px; padding-bottom:20px; border-bottom:2px solid #f0f0f0;">
                    <div>
                        <h2 style="margin:0; font-weight:900; color:#1a1a2e;">EduLearn</h2>
                        <p style="margin:0; color:#666; font-size:13px;">Online Learning Platform</p>
                        <p style="margin:0; color:#999; font-size:12px;">New Delhi, India</p>
                    </div>
                    <div style="text-align:right;">
                        <h3 style="margin:0; font-weight:800; color:#6C3EF4;">INVOICE</h3>
                        <p style="margin:0; font-weight:600; font-size:16px;">#${invoiceNo}</p>
                    </div>
                </div>
                
                <!-- Bill To -->
                <div style="margin-bottom:25px;">
                    <p style="font-size:12px; color:#999; margin:0;">Bill To:</p>
                    <p style="font-weight:600; margin:0;">{{ auth()->user()->name }}</p>
                    <p style="margin:0; color:#666; font-size:13px;">{{ auth()->user()->email }}</p>
                </div>
                
                <!-- Invoice Details -->
                <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:15px; margin-bottom:25px; padding:15px; background:#F8FAFC; border-radius:12px;">
                    <div>
                        <p style="font-size:11px; color:#999; margin:0;">Invoice Date</p>
                        <p style="font-weight:600; margin:0; font-size:13px;">${dateFormatted}</p>
                    </div>
                    <div>
                        <p style="font-size:11px; color:#999; margin:0;">Payment Method</p>
                        <p style="font-weight:600; margin:0; font-size:13px;">Stripe (Card)</p>
                    </div>
                    <div>
                        <p style="font-size:11px; color:#999; margin:0;">Transaction ID</p>
                        <p style="font-weight:600; margin:0; font-size:11px; word-break:break-all;">${transactionId || 'N/A'}</p>
                    </div>
                    <div>
                        <p style="font-size:11px; color:#999; margin:0;">Status</p>
                        <div style="margin-top:4px;">${statusBadge}</div>
                    </div>
                </div>
                
                <!-- Type Badge -->
                <div style="margin-bottom:20px;">
                    <span class="badge" style="background:${typeBg}; color:${typeColor}; padding:6px 14px; font-size:12px;">
                        <i class="fas ${typeIcon} me-1"></i> ${typeText}
                    </span>
                </div>
                
                <!-- Items Table -->
                <table style="width:100%; border-collapse:collapse; margin-bottom:20px;">
                    <thead>
                        <tr style="background:#F8FAFC;">
                            <th style="padding:12px; text-align:left; border-bottom:1px solid #eee; font-size:12px; text-transform:uppercase; color:#666;">Description</th>
                            <th style="padding:12px; text-align:center; border-bottom:1px solid #eee; font-size:12px; text-transform:uppercase; color:#666;">Period</th>
                            <th style="padding:12px; text-align:center; border-bottom:1px solid #eee; font-size:12px; text-transform:uppercase; color:#666;">Qty</th>
                            <th style="padding:12px; text-align:right; border-bottom:1px solid #eee; font-size:12px; text-transform:uppercase; color:#666;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr style="border-bottom:1px solid #eee;">
                            <td style="padding:12px; font-weight:500;">${itemName}</td>
                            <td style="padding:12px; text-align:center; color:#666;">${type == 'subscription' ? 'Monthly' : 'One-time'}</td>
                            <td style="padding:12px; text-align:center;">1</td>
                            <td style="padding:12px; text-align:right; font-weight:600;">₹${amount}</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr style="background:#F8FAFC; font-weight:bold;">
                            <td colspan="3" style="padding:12px; text-align:right; border-top:2px solid #6C3EF4;">Total:</td>
                            <td style="padding:12px; text-align:right; border-top:2px solid #6C3EF4; font-size:18px; color:#6C3EF4;">₹${amount}</td>
                        </tr>
                    </tfoot>
                </table>
                
                <!-- Footer -->
                <div style="text-align:center; padding-top:20px; border-top:1px solid #eee; font-size:12px; color:#999;">
                    <p style="margin:0;">Thank you for choosing <strong>EduLearn</strong>!</p>
                    <p style="margin:0; font-size:11px;">For any queries, contact support@edulearn.com</p>
                    <p style="margin:0; font-size:10px; margin-top:5px;">© {{ date('Y') }} EduLearn. All rights reserved.</p>
                </div>
            </div>
        `;
        
        $('#invoiceContent').html(currentInvoiceHTML);
        $('#invoiceModal').modal('show');
    });
    
    // Save as PDF using browser print
    $('#saveAsPDFBtn').click(function() {
        var printContents = document.getElementById('invoiceToPrint').innerHTML;
        
        var printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
                <head>
                    <title>Invoice_${currentInvoiceNo}</title>
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
                    <style>
                        * {
                            margin: 0;
                            padding: 0;
                            box-sizing: border-box;
                        }
                        body {
                            font-family: 'Segoe UI', Arial, sans-serif;
                            background: #fff;
                            padding: 40px;
                        }
                        .invoice-paper {
                            max-width: 700px;
                            margin: 0 auto;
                            background: #fff;
                        }
                        @media print {
                            body {
                                padding: 0;
                            }
                        }
                        .badge {
                            display: inline-block;
                            padding: 4px 8px;
                            border-radius: 4px;
                            font-size: 12px;
                        }
                        .bg-success { background: #4CAF50; color: #fff; }
                        .bg-warning { background: #FFC107; color: #333; }
                        .bg-danger { background: #F44336; color: #fff; }
                        .bg-secondary { background: #9E9E9E; color: #fff; }
                        .badge i { margin-right: 4px; }
                        table {
                            width: 100%;
                            border-collapse: collapse;
                        }
                        th, td {
                            padding: 12px;
                            text-align: left;
                        }
                        th {
                            background: #F8FAFC;
                            border-bottom: 1px solid #eee;
                        }
                        td {
                            border-bottom: 1px solid #eee;
                        }
                    </style>
                </head>
                <body>
                    <div class="invoice-paper">
                        ${printContents}
                    </div>
                    <script>
                        window.onload = function() {
                            setTimeout(function() {
                                window.print();
                            }, 500);
                        };
                    <\/script>
                </body>
            </html>
        `);
        printWindow.document.close();
        $('#invoiceModal').modal('hide');
    });
});
</script>

@endsection