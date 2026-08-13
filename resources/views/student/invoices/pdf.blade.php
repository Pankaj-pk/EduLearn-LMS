<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $payment->invoice_no }}</title>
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
            color: #333;
        }
        .invoice-wrapper {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            padding: 40px;
            border: 1px solid #f0f0f0;
        }
        /* Header */
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 25px;
            border-bottom: 2px solid #6C3EF4;
            margin-bottom: 25px;
        }
        .company-info h1 {
            font-size: 28px;
            font-weight: 900;
            color: #1a1a2e;
            margin: 0;
        }
        .company-info p {
            color: #666;
            font-size: 13px;
            margin: 2px 0;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            font-size: 26px;
            font-weight: 800;
            color: #6C3EF4;
            margin: 0;
        }
        .invoice-title p {
            font-weight: 600;
            font-size: 16px;
            color: #333;
            margin: 5px 0 0;
        }
        /* Bill To */
        .bill-to {
            margin-bottom: 25px;
        }
        .bill-to .label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        .bill-to .name {
            font-weight: 600;
            font-size: 16px;
            margin: 0;
        }
        .bill-to .email {
            color: #666;
            font-size: 13px;
            margin: 0;
        }
        /* Details Grid */
        .details-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            padding: 15px;
            background: #F8FAFC;
            border-radius: 12px;
            margin-bottom: 25px;
        }
        .details-grid .item .label {
            font-size: 11px;
            color: #999;
            margin: 0;
        }
        .details-grid .item .value {
            font-weight: 600;
            font-size: 13px;
            margin: 2px 0 0;
        }
        /* Type Badge */
        .type-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .type-subscription {
            background: #E8EAF6;
            color: #5E35B1;
        }
        .type-course {
            background: #E0F7FA;
            color: #00838F;
        }
        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-completed { background: #4CAF50; color: #fff; }
        .status-pending { background: #FFC107; color: #333; }
        .status-failed { background: #F44336; color: #fff; }
        .status-refunded { background: #9E9E9E; color: #fff; }
        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .items-table th {
            background: #F8FAFC;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            color: #666;
            border-bottom: 1px solid #eee;
        }
        .items-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .items-table .total-row {
            background: #F8FAFC;
            font-weight: bold;
        }
        .items-table .total-row td {
            padding: 15px 12px;
            border-top: 2px solid #6C3EF4;
        }
        .items-table .total-amount {
            font-size: 20px;
            color: #6C3EF4;
        }
        /* Footer */
        .invoice-footer {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            font-size: 12px;
            color: #999;
            margin-top: 20px;
        }
        .invoice-footer strong {
            color: #6C3EF4;
        }
        .payment-note {
            background: #F0F7FF;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            color: #0d6efd;
            margin-top: 15px;
            text-align: center;
        }
        .payment-note i {
            margin-right: 8px;
        }
    </style>
</head>
<body>
    <div class="invoice-wrapper">
        <!-- Header -->
        <div class="invoice-header">
            <div class="company-info">
                <h1>EduLearn</h1>
                <p>Online Learning Platform</p>
                <p style="color:#999; font-size:12px;">New Delhi, India</p>
            </div>
            <div class="invoice-title">
                <h2>INVOICE</h2>
                <p>#{{ $payment->invoice_no }}</p>
            </div>
        </div>

        <!-- Bill To -->
        <div class="bill-to">
            <div class="label">Bill To:</div>
            <p class="name">{{ $user->name ?? 'N/A' }}</p>
            <p class="email">{{ $user->email ?? 'N/A' }}</p>
        </div>

        <!-- Details Grid -->
        <div class="details-grid">
            <div class="item">
                <p class="label">Invoice Date</p>
                <p class="value">{{ $payment->created_at->format('F d, Y') }}</p>
            </div>
            <div class="item">
                <p class="label">Payment Method</p>
                <p class="value">Stripe (Card)</p>
            </div>
            <div class="item">
                <p class="label">Transaction ID</p>
                <p class="value" style="font-size:11px; word-break:break-all;">{{ $payment->gateway_payment_id ?? 'N/A' }}</p>
            </div>
            <div class="item">
                <p class="label">Status</p>
                <p class="value">
                    @if($payment->status == 'completed')
                        <span class="status-badge status-completed">✓ Paid</span>
                    @elseif($payment->status == 'pending')
                        <span class="status-badge status-pending">Pending</span>
                    @elseif($payment->status == 'failed')
                        <span class="status-badge status-failed">Failed</span>
                    @elseif($payment->status == 'refunded')
                        <span class="status-badge status-refunded">Refunded</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Type Badge -->
        @if($itemType == 'subscription')
            <span class="type-badge type-subscription"><i class="fas fa-crown"></i> Subscription</span>
        @else
            <span class="type-badge type-course"><i class="fas fa-book"></i> Course Purchase</span>
        @endif

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align:center">Period</th>
                    <th style="text-align:center">Qty</th>
                    <th style="text-align:right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>{{ $itemName }}</strong></td>
                    <td style="text-align:center; color:#666;">{{ $itemPeriod ?? 'One-time' }}</td>
                    <td style="text-align:center;">1</td>
                    <td style="text-align:right; font-weight:600;">₹{{ number_format($payment->amount, 2) }}</td>
                </tr>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="3" style="text-align:right;">Total:</td>
                    <td style="text-align:right;" class="total-amount">₹{{ number_format($payment->amount, 2) }}</td>
                </tr>
                @if($payment->refund_amount)
                <tr class="total-row" style="background:#FFF3E0;">
                    <td colspan="3" style="text-align:right; color:#F44336;">Refund:</td>
                    <td style="text-align:right; color:#F44336;">-₹{{ number_format($payment->refund_amount, 2) }}</td>
                </tr>
                <tr class="total-row" style="background:#E8F5E9;">
                    <td colspan="3" style="text-align:right; color:#4CAF50;">Net Total:</td>
                    <td style="text-align:right; color:#4CAF50;">₹{{ number_format($payment->amount - ($payment->refund_amount ?? 0), 2) }}</td>
                </tr>
                @endif
            </tfoot>
        </table>

        <!-- Payment Note -->
        @if($payment->status == 'completed')
        <div class="payment-note">
            <i class="fas fa-check-circle"></i> Payment of ₹{{ number_format($payment->amount, 2) }} has been successfully completed.
        </div>
        @endif

        <!-- Footer -->
        <div class="invoice-footer">
            <p>Thank you for choosing <strong>EduLearn</strong>!</p>
            <p style="font-size:11px; margin-top:2px;">For any queries, contact support@edulearn.com</p>
            <p style="font-size:10px; margin-top:8px; color:#ccc;">&copy; {{ date('Y') }} EduLearn. All rights reserved.</p>
        </div>
    </div>
</body>
</html>