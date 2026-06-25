@extends('layouts.admin')
@section('title', 'Payment Details')

@section('content')
<div class="page-content">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Payment Details</h5>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-light">Back to Payments</a>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr><th style="width:40%">Invoice No</th><td>{{ $payment->invoice_no ?? '—' }}</td></tr>
                        <tr><th>Type</th><td>{{ ucfirst($payment->type) }}</td></tr>
                        <tr><th>Amount</th><td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td></tr>
                        <tr><th>Status</th>
                            <td>
                                @if($payment->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($payment->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($payment->status == 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @else
                                    <span class="badge bg-secondary">Refunded</span>
                                @endif
                            </td>
                        </tr>
                        <tr><th>Payment Gateway</th><td>{{ ucfirst($payment->gateway ?? 'Stripe') }}</td></tr>
                        <tr><th>Transaction ID</th><td class="font-monospace small">{{ $payment->gateway_payment_id ?? '—' }}</td></tr>
                        <tr><th>Created At</th><td>{{ $payment->created_at->format('d M Y, h:i A') }}</td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr><th style="width:40%">User Name</th><td>{{ $payment->user->name ?? '—' }}</td></tr>
                        <tr><th>User Email</th><td>{{ $payment->user->email ?? '—' }}</td></tr>
                        <tr><th>User Phone</th><td>{{ $payment->user->phone ?? '—' }}</td></tr>
                    </table>
                </div>
            </div>
            
            <div class="mt-3">
                <strong>Item Details:</strong>
                @if($payment->type == 'course')
                    @php $course = \App\Models\Course::find($payment->item_id); @endphp
                    <p>Course: {{ $course->title ?? 'N/A' }}</p>
                @else
                    @php $plan = \App\Models\SubscriptionPlan::find($payment->item_id); @endphp
                    <p>Plan: {{ $plan->name ?? 'N/A' }} Plan</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection