@extends('layouts.admin')
@section('title', 'Payout Requests')

@section('content')
<div class="page-content" style="padding:20px;">

    {{-- Page Header --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <div>
            <h4 style="font-weight:800; margin:0; color:#1a1a2e;">
                <i class="fas fa-hand-holding-usd text-primary me-2"></i> Payout Requests
            </h4>
            <p style="color:#6c757d; margin:4px 0 0; font-size:14px;">Manage instructor commission payout requests</p>
        </div>
        <span style="background:#FFF8E1; color:#F57F17; padding:6px 16px; border-radius:50px; font-size:13px; font-weight:600;">
            <i class="fas fa-clock me-1"></i> {{ $pendingCount }} Pending
        </span>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#FFF8E1; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#F57F17; font-size:20px;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">Pending Requests</div>
                        <div style="font-size:24px; font-weight:800; color:#F57F17;">{{ $pendingCount }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#E3F2FD; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#0D47A1; font-size:20px;">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">Pending Amount</div>
                        <div style="font-size:24px; font-weight:800; color:#0D47A1;">₹{{ number_format($pendingTotal, 2) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div style="background:#fff; border-radius:16px; padding:20px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:0.3s;"
                 onmouseenter="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.08)';"
                 onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 12px rgba(0,0,0,0.04)';">
                <div style="display:flex; align-items:center; gap:14px;">
                    <div style="width:48px; height:48px; background:#E8F5E9; border-radius:14px; display:flex; align-items:center; justify-content:center; color:#2E7D32; font-size:20px;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <div style="font-size:13px; color:#6c757d;">Completed Payouts</div>
                        <div style="font-size:24px; font-weight:800; color:#2E7D32;">{{ $withdrawals->where('status', 'completed')->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div style="background:#fff; border-radius:16px; padding:16px 24px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; margin-bottom:20px; display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
        <span style="font-weight:600; font-size:14px; color:#1a1a2e;"><i class="fas fa-filter me-1"></i> Filter:</span>
        <select id="statusFilter" style="padding:8px 14px; border-radius:8px; border:1px solid #e0e0e0; font-size:13px; background:#fff; outline:none; cursor:pointer;">
            <option value="">All Status</option>
            <option value="pending">⏳ Pending</option>
            <option value="approved">✅ Approved</option>
            <option value="completed">✅ Completed</option>
            <option value="rejected">❌ Rejected</option>
        </select>
        <button onclick="applyFilter()" style="padding:8px 20px; background:#6C3EF4; color:#fff; border:none; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; transition:0.3s;"
                onmouseenter="this.style.background='#4A1FB8';"
                onmouseleave="this.style.background='#6C3EF4';">
            <i class="fas fa-search me-1"></i> Apply
        </button>
        <button onclick="resetFilter()" style="padding:8px 20px; background:#f0f0f0; color:#666; border:none; border-radius:8px; font-size:13px; cursor:pointer; transition:0.3s;"
                onmouseenter="this.style.background='#e0e0e0';"
                onmouseleave="this.style.background='#f0f0f0';">
            <i class="fas fa-undo-alt me-1"></i> Reset
        </button>
        <span id="filterCount" style="margin-left:auto; font-size:13px; color:#6c757d;">Total: {{ $withdrawals->total() }} requests</span>
    </div>

    {{-- Withdrawals Table --}}
    <div style="background:#fff; border-radius:16px; box-shadow:0 2px 12px rgba(0,0,0,0.04); border:1px solid #f0f0f0; overflow:hidden;">
        <div style="padding:18px 24px; border-bottom:1px solid #f0f0f0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <h5 style="font-weight:700; margin:0;"><i class="fas fa-list text-primary me-2"></i> All Payout Requests</h5>
            <span style="font-size:13px; color:#6c757d;">Total: {{ $withdrawals->total() }} requests</span>
        </div>
        <div style="overflow-x:auto;">
            <table class="table" style="margin:0; min-width:800px;" id="withdrawalTable">
                <thead style="background:#F8FAFC;">
                    <tr>
                        <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">#</th>
                        <th style="padding:12px 20px; font-weight:600; font-size:12px; color:#6c757d; text-transform:uppercase; letter-spacing:0.5px;">Instructor</th>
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
                        <td style="padding:12px 20px;">
                            <div style="display:flex; align-items:center; gap:10px;">
                                <div style="width:32px; height:32px; border-radius:50%; background:linear-gradient(135deg,#6C3EF4,#4A1FB8); color:#fff; display:flex; align-items:center; justify-content:center; font-size:14px; font-weight:600; flex-shrink:0;">
                                    {{ strtoupper(substr($w->instructor->name ?? 'U', 0, 1)) }}
                                </div>
                                <span>{{ $w->instructor->name ?? 'Deleted User' }}</span>
                            </div>
                        </td>
                        <td style="padding:12px 20px; font-weight:700; color:#1a1a2e;">₹{{ number_format($w->amount, 2) }}</td>
                        <td style="padding:12px 20px;">
                            @if($w->payment_method == 'bank')
                                <span style="background:#E3F2FD; color:#0D47A1; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">Bank Transfer</span>
                            @else
                                <span style="background:#E8F5E9; color:#2E7D32; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">UPI</span>
                            @endif
                        </td>
                        <td style="padding:12px 20px;">
                            @if($w->status == 'pending')
                                <span style="background:#FFF8E1; color:#F57F17; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">⏳ Pending</span>
                            @elseif($w->status == 'approved')
                                <span style="background:#E3F2FD; color:#0D47A1; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">✅ Approved</span>
                            @elseif($w->status == 'completed')
                                <span style="background:#E8F5E9; color:#2E7D32; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">✅ Completed</span>
                            @elseif($w->status == 'rejected')
                                <span style="background:#FFEBEE; color:#C62828; padding:4px 14px; border-radius:50px; font-size:11px; font-weight:600;">❌ Rejected</span>
                            @endif
                        </td>
                        <td style="padding:12px 20px; font-size:13px; color:#6c757d;">{{ $w->created_at->format('M d, Y') }}</td>
                        <td style="padding:12px 20px;">
                            @if($w->status == 'pending')
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    <form action="{{ route('admin.withdrawals.approve', $w->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background:#28a745; color:#fff; border:none; padding:5px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; transition:0.3s;"
                                                onmouseenter="this.style.background='#1e7e34';"
                                                onmouseleave="this.style.background='#28a745';">
                                            <i class="fas fa-check me-1"></i> Approve Payout
                                        </button>
                                    </form>
                                    <button type="button" style="background:#dc3545; color:#fff; border:none; padding:5px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; transition:0.3s;"
                                            onmouseenter="this.style.background='#c82333';"
                                            onmouseleave="this.style.background='#dc3545';"
                                            data-bs-toggle="modal" data-bs-target="#rejectModal{{ $w->id }}">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </button>
                                </div>
                            @elseif($w->status == 'approved')
                                <form action="{{ route('admin.withdrawals.complete', $w->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" style="background:#6C3EF4; color:#fff; border:none; padding:5px 14px; border-radius:8px; font-size:12px; font-weight:600; cursor:pointer; transition:0.3s;"
                                            onmouseenter="this.style.background='#4A1FB8';"
                                            onmouseleave="this.style.background='#6C3EF4';">
                                        <i class="fas fa-check-double me-1"></i> Mark Complete
                                    </button>
                                </form>
                            @elseif($w->status == 'completed')
                                <span style="font-size:12px; color:#28a745;"><i class="fas fa-check-circle me-1"></i> Completed</span>
                            @elseif($w->status == 'rejected')
                                <span style="font-size:12px; color:#dc3545; cursor:pointer;" data-bs-toggle="tooltip" title="{{ $w->admin_notes ?? 'No reason provided' }}">
                                    <i class="fas fa-info-circle me-1"></i> View Reason
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="padding:40px 20px; text-align:center; color:#999;">
                            <i class="fas fa-inbox" style="font-size:32px; margin-bottom:10px; display:block; opacity:0.3;"></i>
                            <p style="margin:0;">No payout requests found</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:16px 24px; border-top:1px solid #f0f0f0;">
            {{ $withdrawals->links() }}
        </div>
    </div>
</div>

{{-- Reject Modals --}}
@foreach($withdrawals as $w)
<div class="modal fade" id="rejectModal{{ $w->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:20px; border:none; box-shadow:0 20px 60px rgba(0,0,0,0.15);">
            <div class="modal-header" style="border-bottom:1px solid #f0f0f0; padding:20px 28px;">
                <h5 class="modal-title" style="font-weight:700;">
                    <i class="fas fa-times-circle text-danger me-2"></i> Reject Payout Request
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.withdrawals.reject', $w->id) }}" method="POST" id="rejectForm{{ $w->id }}">
                @csrf
                <div class="modal-body" style="padding:24px 28px;">
                    <div style="background:#FFF3E0; border-radius:12px; padding:16px 20px; margin-bottom:20px; border-left:4px solid #FF9800;">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                            <span style="color:#E65100; font-weight:600;">Request #{{ $w->id }}</span>
                            <span style="font-weight:700; color:#1a1a2e;">₹{{ number_format($w->amount, 2) }}</span>
                        </div>
                        <div style="font-size:13px; color:#6c757d; margin-top:4px;">
                            <i class="fas fa-user me-1"></i> Instructor: {{ $w->instructor->name ?? 'Deleted User' }}
                        </div>
                        <div style="font-size:13px; color:#6c757d;">
                            <i class="fas fa-calendar me-1"></i> Requested: {{ $w->created_at->format('M d, Y h:i A') }}
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Reason for Rejection <span style="color:#dc3545;">*</span></label>
                        <textarea name="admin_notes" class="form-control" rows="3" required 
                                  style="border-radius:12px; border:2px solid #e9ecef; padding:12px 16px; font-size:14px; transition:0.3s;"
                                  placeholder="Enter detailed reason for rejection..." 
                                  onfocus="this.style.borderColor='#6C3EF4'; this.style.boxShadow='0 0 0 3px rgba(108,62,244,0.1)';"
                                  onblur="this.style.borderColor='#e9ecef'; this.style.boxShadow='none';">{{ old('admin_notes') }}</textarea>
                        @error('admin_notes')
                            <span style="color:#dc3545; font-size:12px; margin-top:4px; display:block;">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f0f0f0; padding:16px 28px;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:10px; padding:10px 24px; font-weight:600;">Cancel</button>
                    <button type="submit" class="btn btn-danger" style="border-radius:10px; padding:10px 28px; font-weight:600; transition:0.3s;"
                            onmouseenter="this.style.background='#c82333';"
                            onmouseleave="this.style.background='#dc3545';">
                        <i class="fas fa-times me-2"></i> Reject Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
    // ===== Filter Function =====
    function applyFilter() {
        var status = document.getElementById('statusFilter').value;
        var rows = document.querySelectorAll('#withdrawalTable tbody tr');
        var visibleCount = 0;
        
        rows.forEach(function(row) {
            if (status === '' || row.getAttribute('data-status') === status) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        document.getElementById('filterCount').textContent = 'Total: ' + visibleCount + ' requests';
    }

    function resetFilter() {
        document.getElementById('statusFilter').value = '';
        var rows = document.querySelectorAll('#withdrawalTable tbody tr');
        rows.forEach(function(row) {
            row.style.display = '';
        });
        document.getElementById('filterCount').textContent = 'Total: {{ $withdrawals->total() }} requests';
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
    .btn-success, .btn-danger, .btn-primary {
        transition: all 0.3s ease;
    }
    .btn-success:hover, .btn-danger:hover, .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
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
    #statusFilter {
        cursor: pointer;
    }
    #statusFilter:focus {
        border-color: #6C3EF4;
        box-shadow: 0 0 0 3px rgba(108,62,244,0.1);
    }
    .modal-content {
        animation: slideIn 0.3s ease;
    }
    @keyframes slideIn {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

@endsection