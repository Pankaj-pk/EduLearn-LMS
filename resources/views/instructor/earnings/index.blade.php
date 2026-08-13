@extends('layouts.instructor')
@section('title', 'Earnings')

@section('content')
<div class="page-content" style="padding:20px;">

    {{-- Page Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h4 style="font-weight:800; margin:0; color:#1a1a2e;">💰 Earnings Dashboard</h4>
            <p style="color:#6c757d; margin:4px 0 0; font-size:14px;">Track your revenue and manage withdrawals</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#withdrawModal" 
                style="background:linear-gradient(135deg,#6C3EF4,#4A1FB8); border:none; padding:10px 28px; border-radius:12px; font-weight:600;">
            <i class="fas fa-arrow-up me-2"></i> Request Withdrawal
        </button>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#E8F5E9; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#2E7D32; font-size:20px;">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">Total Earnings</div>
                        <div style="font-size:22px; font-weight:800; color:#1a1a2e;">₹{{ number_format($total, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#E3F2FD; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#0D47A1; font-size:20px;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">This Month</div>
                        <div style="font-size:22px; font-weight:800; color:#1a1a2e;">₹{{ number_format($this_month, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#FCE4EC; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#C62828; font-size:20px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">Pending Withdrawals</div>
                        <div style="font-size:22px; font-weight:800; color:#1a1a2e;">₹{{ number_format($pendingWithdrawals ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-lg-6 col-md-6">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#FFF3E0; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#E65100; font-size:20px;">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">Available Balance</div>
                        <div style="font-size:22px; font-weight:800; color:#2E7D32;">₹{{ number_format($availableBalance ?? 0, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Withdrawal Request Modal --}}
    <div class="modal fade" id="withdrawModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius:20px; border:none; box-shadow:0 20px 60px rgba(0,0,0,0.15);">
                <div class="modal-header" style="border-bottom:1px solid #f0f0f0; padding:20px 28px;">
                    <h5 class="modal-title" style="font-weight:700;">
                        <i class="fas fa-arrow-up text-primary me-2"></i> Request Withdrawal
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('instructor.earnings.withdraw') }}" method="POST">
                    @csrf
                    <div class="modal-body" style="padding:24px 28px;">
                        <div style="background:#F8FAFC; border-radius:12px; padding:16px 20px; margin-bottom:20px; border:1px solid #e9ecef;">
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span style="color:#6c757d;">Available Balance</span>
                                <span style="font-size:20px; font-weight:800; color:#28a745;">₹{{ number_format($availableBalance ?? 0, 2) }}</span>
                            </div>
                            <div style="font-size:12px; color:#999; margin-top:4px;">Minimum withdrawal: ₹100</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount (₹)</label>
                            <div style="position:relative;">
                                <span style="position:absolute; left:16px; top:50%; transform:translateY(-50%); font-weight:700; color:#6c757d;">₹</span>
                                <input type="number" name="amount" class="form-control" 
                                       style="padding:12px 16px 12px 40px; border-radius:12px; border:2px solid #e9ecef; font-size:16px;"
                                       placeholder="Enter amount" min="100" max="{{ $availableBalance ?? 0 }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Payment Method</label>
                            <select name="payment_method" class="form-select" id="paymentMethod" style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px;">
                                <option value="bank">Bank Transfer</option>
                                <option value="upi">UPI</option>
                            </select>
                        </div>

                        <div id="bankFields">
                            <div class="mb-3">
                                <label class="form-label">Bank Name</label>
                                <input type="text" name="bank_name" class="form-control" style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px;" placeholder="Enter bank name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Account Number</label>
                                <input type="text" name="account_number" class="form-control" style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px;" placeholder="Enter account number">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Account Holder Name</label>
                                <input type="text" name="account_holder_name" class="form-control" style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px;" placeholder="Enter account holder name">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">IFSC Code</label>
                                <input type="text" name="ifsc_code" class="form-control" style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px;" placeholder="Enter IFSC code">
                            </div>
                        </div>

                        <div id="upiFields" style="display:none;">
                            <div class="mb-0">
                                <label class="form-label">UPI ID</label>
                                <input type="text" name="upi_id" class="form-control" style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px;" placeholder="Enter UPI ID (e.g., name@upi)">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top:1px solid #f0f0f0; padding:16px 28px;">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px; padding:10px 24px;">Cancel</button>
                        <button type="submit" class="btn btn-primary" style="background:linear-gradient(135deg,#6C3EF4,#4A1FB8); border:none; border-radius:10px; padding:10px 28px; font-weight:600;">
                            <i class="fas fa-paper-plane me-2"></i> Submit Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== TABS: Withdrawal History | Payment History ===== --}}
    <div style="background:#fff; border-radius:16px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; overflow:hidden;">
        <div style="padding:16px 24px; border-bottom:1px solid #f0f0f0; display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <button id="withdrawalTabBtn" class="tab-btn active" 
                    style="padding:8px 20px; border:none; border-radius:8px; font-weight:600; font-size:14px; cursor:pointer; transition:0.3s; background:#6C3EF4; color:#fff;"
                    onclick="switchTab('withdrawal')">
                <i class="fas fa-history me-2"></i> Withdrawal History
            </button>
            <button id="paymentTabBtn" class="tab-btn" 
                    style="padding:8px 20px; border:none; border-radius:8px; font-weight:600; font-size:14px; cursor:pointer; transition:0.3s; background:#f0f0f0; color:#666;"
                    onclick="switchTab('payment')">
                <i class="fas fa-receipt me-2"></i> Payment History
            </button>
            
            {{-- Filter & Total --}}
            <div style="margin-left:auto; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <div id="filterContainer" style="display:flex; align-items:center; gap:8px;">
                    <select id="statusFilter" style="padding:6px 12px; border-radius:8px; border:1px solid #e0e0e0; font-size:13px; background:#fff; outline:none;">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="completed">Completed</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    <button onclick="applyFilter()" style="padding:6px 16px; background:#6C3EF4; color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer;">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <button onclick="resetFilter()" style="padding:6px 16px; background:#f0f0f0; color:#666; border:none; border-radius:8px; font-size:13px; cursor:pointer;">
                        <i class="fas fa-undo-alt me-1"></i> Reset
                    </button>
                </div>
                <span id="historyTotal" style="font-size:13px; color:#6c757d; white-space:nowrap;">
                    Total: ₹{{ number_format($withdrawals->sum('amount'), 2) }}
                </span>
            </div>
        </div>

        {{-- Withdrawal History Tab (Default Visible) --}}
        <div id="withdrawalTab" class="tab-content" style="display:block;">
            <div style="overflow-x:auto;">
                <table class="table" style="margin:0; min-width:600px;" id="withdrawalTable">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">#</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Amount</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Method</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Date</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($withdrawals as $w)
                        <tr style="border-bottom:1px solid #f0f0f0;" data-status="{{ $w->status }}">
                            <td style="padding:12px 20px; font-weight:600;">#{{ $w->id }}</td>
                            <td style="padding:12px 20px; font-weight:700;">₹{{ number_format($w->amount, 2) }}</td>
                            <td style="padding:12px 20px;">{{ ucfirst($w->payment_method) }}</td>
                            <td style="padding:12px 20px;">
                                @if($w->status == 'pending')
                                    <span style="background:#FFF8E1; color:#F57F17; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">Pending</span>
                                @elseif($w->status == 'approved')
                                    <span style="background:#E3F2FD; color:#0D47A1; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">Approved</span>
                                @elseif($w->status == 'completed')
                                    <span style="background:#E8F5E9; color:#2E7D32; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">Completed</span>
                                @elseif($w->status == 'rejected')
                                    <span style="background:#FFEBEE; color:#C62828; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">Rejected</span>
                                @endif
                            </td>
                            <td style="padding:12px 20px; font-size:13px; color:#6c757d;">{{ $w->created_at->format('M d, Y') }}</td>
                            <td style="padding:12px 20px;">
                                @if($w->status == 'pending')
                                    <span style="font-size:12px; color:#999;"><i class="fas fa-clock"></i> Waiting</span>
                                @elseif($w->status == 'rejected' && $w->admin_notes)
                                    <span style="font-size:12px; color:#dc3545; cursor:pointer;" data-bs-toggle="tooltip" title="{{ $w->admin_notes }}">
                                        <i class="fas fa-info-circle"></i> View Reason
                                    </span>
                                @else
                                    <span style="font-size:12px; color:#28a745;"><i class="fas fa-check-circle"></i> Done</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding:40px 20px; text-align:center; color:#999;">
                                <i class="fas fa-history" style="font-size:32px; margin-bottom:10px; display:block; opacity:0.3;"></i>
                                <p style="margin:0;">No withdrawal requests yet</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Withdrawal Pagination --}}
            <div style="padding:16px 24px; border-top:1px solid #f0f0f0;">
                {{ $withdrawals->links() }}
            </div>
        </div>

        {{-- Payment History Tab (Hidden by Default) --}}
        <div id="paymentTab" class="tab-content" style="display:none;">
            <div style="overflow-x:auto;">
                <table class="table" style="margin:0; min-width:650px;" id="paymentTable">
                    <thead style="background:#F8FAFC;">
                        <tr>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Student</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Course</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Amount</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Your Share</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                            <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $p)
                        <tr style="border-bottom:1px solid #f0f0f0;" data-status="{{ $p->status }}">
                            <td style="padding:12px 20px; font-weight:600;">{{ $p->user->name }}</td>
                            <td style="padding:12px 20px; max-width:180px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $p->course?->title ?? 'N/A' }}</td>
                            <td style="padding:12px 20px;">₹{{ number_format($p->amount, 2) }}</td>
                            <td style="padding:12px 20px; font-weight:700; color:#2E7D32;">₹{{ number_format($p->amount * 0.7, 2) }}</td>
                            <td style="padding:12px 20px;">
                                <span style="padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600; background:{{ $p->status === 'completed' ? '#E8F5E9' : '#FFF8E1' }}; color:{{ $p->status === 'completed' ? '#2E7D32' : '#F57F17' }};">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td style="padding:12px 20px; font-size:13px; color:#6c757d;">{{ $p->created_at->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="padding:40px 20px; text-align:center; color:#999;">
                                <i class="fas fa-receipt" style="font-size:32px; margin-bottom:10px; display:block; opacity:0.3;"></i>
                                <p style="margin:0;">No earnings yet</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{-- Payment Pagination --}}
            <div style="padding:16px 24px; border-top:1px solid #f0f0f0;">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle Bank/UPI fields
    document.getElementById('paymentMethod').addEventListener('change', function() {
        if (this.value === 'bank') {
            document.getElementById('bankFields').style.display = 'block';
            document.getElementById('upiFields').style.display = 'none';
        } else {
            document.getElementById('bankFields').style.display = 'none';
            document.getElementById('upiFields').style.display = 'block';
        }
    });

    // ===== Tab Switching Function =====
    function switchTab(tab) {
        // Hide all tabs
        document.getElementById('withdrawalTab').style.display = 'none';
        document.getElementById('paymentTab').style.display = 'none';
        
        // Remove active class from all buttons
        document.querySelectorAll('.tab-btn').forEach(function(btn) {
            btn.style.background = '#f0f0f0';
            btn.style.color = '#666';
        });
        
        // Show selected tab
        if (tab === 'withdrawal') {
            document.getElementById('withdrawalTab').style.display = 'block';
            document.getElementById('withdrawalTabBtn').style.background = '#6C3EF4';
            document.getElementById('withdrawalTabBtn').style.color = '#fff';
            document.getElementById('historyTotal').textContent = 'Total: ₹{{ number_format($withdrawals->sum('amount'), 2) }}';
            document.getElementById('filterContainer').style.display = 'flex';
        } else {
            document.getElementById('paymentTab').style.display = 'block';
            document.getElementById('paymentTabBtn').style.background = '#6C3EF4';
            document.getElementById('paymentTabBtn').style.color = '#fff';
            document.getElementById('historyTotal').textContent = 'Total: {{ $payments->total() }} payments';
            document.getElementById('filterContainer').style.display = 'none';
        }
    }

    // ===== Filter Function =====
    function applyFilter() {
        var status = document.getElementById('statusFilter').value;
        var rows = document.querySelectorAll('#withdrawalTable tbody tr');
        var visibleCount = 0;
        var totalAmount = 0;
        
        rows.forEach(function(row) {
            if (status === '' || row.getAttribute('data-status') === status) {
                row.style.display = '';
                visibleCount++;
                var amount = parseFloat(row.querySelector('td:nth-child(2)').textContent.replace('₹', '').replace(/,/g, ''));
                if (!isNaN(amount)) totalAmount += amount;
            } else {
                row.style.display = 'none';
            }
        });
        
        document.getElementById('historyTotal').textContent = 'Total: ₹' + totalAmount.toFixed(2) + ' (' + visibleCount + ' items)';
    }

    function resetFilter() {
        document.getElementById('statusFilter').value = '';
        var rows = document.querySelectorAll('#withdrawalTable tbody tr');
        rows.forEach(function(row) {
            row.style.display = '';
        });
        document.getElementById('historyTotal').textContent = 'Total: ₹{{ number_format($withdrawals->sum('amount'), 2) }}';
    }

    // Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
</script>

<style>
    .table tbody tr:hover {
        background: #F8FAFC;
    }
    .table th, .table td {
        vertical-align: middle;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(108,62,244,0.3);
    }
    .tab-btn {
        transition: all 0.3s ease;
    }
    .tab-btn:hover {
        transform: translateY(-2px);
    }
    .tab-btn.active {
        background: #6C3EF4;
        color: #fff;
    }
    .tab-content {
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    #statusFilter {
        cursor: pointer;
    }
    #statusFilter:focus {
        border-color: #6C3EF4;
        box-shadow: 0 0 0 3px rgba(108,62,244,0.1);
    }
    .pagination {
        display: flex;
        gap: 6px;
        justify-content: center;
        flex-wrap: wrap;
    }
    .pagination .page-item .page-link {
        border-radius: 8px;
        border: none;
        padding: 8px 16px;
        color: #1a1a2e;
        font-weight: 500;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .pagination .page-item.active .page-link {
        background: #6C3EF4;
        color: #fff;
    }
    .pagination .page-item .page-link:hover {
        background: #f0edff;
        color: #6C3EF4;
    }
</style>

@endsection