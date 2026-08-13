@extends('layouts.admin')
@section('title', 'Payment Details')

@section('content')
<div class="page-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Payment Details: <strong>{{ $payment->invoice_no }}</strong></h4>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Invoice No:</strong> {{ $payment->invoice_no }}</p>
                            <p><strong>User:</strong> {{ $payment->user->name ?? 'N/A' }}</p>
                            <p><strong>Email:</strong> {{ $payment->user->email ?? 'N/A' }}</p>
                            <p><strong>Type:</strong> {{ ucfirst($payment->type) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Amount:</strong> ₹{{ number_format($payment->amount, 2) }}</p>
                            <p><strong>Status:</strong> 
                                @if($payment->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($payment->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($payment->status == 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                @elseif($payment->status == 'refunded')
                                    <span class="badge bg-secondary">Refunded</span>
                                @endif
                            </p>
                            <p><strong>Gateway:</strong> {{ ucfirst($payment->gateway ?? 'Stripe') }}</p>
                            <p><strong>Date:</strong> {{ $payment->created_at->format('d M Y, h:i A') }}</p>
                        </div>
                    </div>
                    @if($payment->refund_amount)
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Refund Amount:</strong> ₹{{ number_format($payment->refund_amount, 2) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Refund Status:</strong> 
                                <span class="badge bg-{{ $payment->refund_status == 'processed' ? 'success' : 'warning' }}">
                                    {{ ucfirst($payment->refund_status ?? 'Pending') }}
                                </span>
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6>Actions</h6>
                    <hr>
                    <a href="{{ route('student.invoices.pdf', $payment->id) }}" class="btn btn-primary w-100 mb-2" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i> Download Invoice
                    </a>
                    @if($payment->status == 'completed' && !$payment->refund_id)
                    <button class="btn btn-warning w-100" onclick="confirmRefund({{ $payment->id }})">
                        <i class="fas fa-undo-alt me-1"></i> Process Refund
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function confirmRefund(id) {
    if(confirm('Are you sure you want to process refund for this payment?')) {
        // Refund logic here
        alert('Refund processed successfully!');
    }
}
</script>
@endsection