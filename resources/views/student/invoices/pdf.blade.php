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
        }
        .invoice {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        .invoice-header {
            background: linear-gradient(135deg, #6C3EF4, #5328D4);
            padding: 30px;
            color: #fff;
        }
        .logo-area {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }
        .logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .logo-icon i {
            font-size: 24px;
            color: #fff;
        }
        .logo-text h2 {
            margin: 0;
            font-size: 24px;
        }
        .logo-text p {
            margin: 0;
            font-size: 12px;
            opacity: 0.8;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h1 {
            font-size: 28px;
            margin-bottom: 5px;
        }
        .invoice-title p {
            font-size: 14px;
            opacity: 0.8;
        }
        .invoice-body {
            padding: 30px;
        }
        .info-grid {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding: 15px;
            background: #F8FAFC;
            border-radius: 12px;
        }
        .info-box {
            flex: 1;
        }
        .info-label {
            font-size: 11px;
            color: #999;
            margin-bottom: 5px;
        }
        .info-value {
            font-weight: 600;
            font-size: 14px;
            color: #333;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-completed {
            background: #4CAF50;
            color: #fff;
        }
        .status-pending {
            background: #FFC107;
            color: #333;
        }
        .status-failed {
            background: #F44336;
            color: #fff;
        }
        .status-refunded {
            background: #9E9E9E;
            color: #fff;
        }
        .item-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .item-table th {
            background: #F8FAFC;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border-bottom: 1px solid #eee;
        }
        .item-table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
        }
        .total-row {
            background: #F8FAFC;
            font-weight: bold;
        }
        .total-row td {
            padding: 15px 12px;
        }
        .footer {
            background: #F8FAFC;
            padding: 20px;
            text-align: center;
            font-size: 11px;
            color: #999;
        }
        .type-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }
        .type-subscription {
            background: #E8EAF6;
            color: #5E35B1;
        }
        .type-course {
            background: #E0F7FA;
            color: #00838F;
        }
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="invoice">
        <div class="invoice-header">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div class="logo-area">
                    <div class="logo-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="logo-text">
                        <h2>EduLearn</h2>
                        <p>Online Learning Platform</p>
                    </div>
                </div>
                <div class="invoice-title">
                    <h1>INVOICE</h1>
                    <p>#{{ $payment->invoice_no }}</p>
                </div>
            </div>
        </div>
        
        <div class="invoice-body">
            <!-- Info Grid -->
            <div class="info-grid">
                <div class="info-box">
                    <div class="info-label">Invoice Date</div>
                    <div class="info-value">{{ $payment->created_at->format('F d, Y') }}</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Payment Method</div>
                    <div class="info-value">Stripe (Card)</div>
                </div>
                <div class="info-box">
                    <div class="info-label">Transaction ID</div>
                    <div class="info-value">{{ $payment->gateway_payment_id ?? 'N/A' }}</div>
                </div>
            </div>
            
            <!-- Type & Status -->
            <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px;">
                @if($itemType == 'subscription')
                    <span class="type-badge type-subscription">
                        <i class="fas fa-crown"></i> Subscription
                    </span>
                @else
                    <span class="type-badge type-course">
                        <i class="fas fa-book"></i> Course Purchase
                    </span>
                @endif
                
                @if($payment->status == 'completed')
                    <span class="status-badge status-completed">✓ Paid</span>
                @elseif($payment->status == 'pending')
                    <span class="status-badge status-pending">Pending</span>
                @elseif($payment->status == 'failed')
                    <span class="status-badge status-failed">Failed</span>
                @else
                    <span class="status-badge status-refunded">Refunded</span>
                @endif
            </div>
            
            <!-- Items Table -->
            <table class="item-table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th style="text-align: center">Quantity</th>
                        <th style="text-align: right">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $itemName }}</td>
                        <td style="text-align: center">1</td>
                        <td style="text-align: right">₹{{ number_format($payment->amount, 2) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td colspan="2" style="text-align: right">Total:</td>
                        <td style="text-align: right">₹{{ number_format($payment->amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
            
            <!-- Thank You Note -->
            <div style="text-align: center; padding: 20px 0 10px;">
                <p style="font-size: 13px;">Thank you for choosing <strong>EduLearn</strong>!</p>
                <p style="font-size: 11px; color: #999; margin-top: 5px;">For any queries, contact support@edulearn.com</p>
            </div>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} EduLearn. All rights reserved. | A-123, New Delhi, India</p>
        </div>
    </div>
</body>
</html>