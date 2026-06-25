@extends('layouts.admin')
@section('title', 'Payments')

@section('content')
<div class="page-content">
  <div class="card">

    <!-- Header with Export -->
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
      <h5 class="mb-0">Payment History</h5>
      <div class="d-flex gap-2">
        <a href="{{ route('admin.payments.export', request()->query()) }}" class="btn btn-success btn-sm">
          <i class="fas fa-download me-1"></i> Export CSV
        </a>
        <span class="badge bg-primary">{{ $payments->total() }} total</span>
      </div>
    </div>
    

    <!-- Stats Cards -->
    <div class="row g-3 p-3 border-bottom">
      <div class="col-md-3">
        <div class="stat-card p-3 bg-light rounded-3 text-center">
          <div class="stat-number h3 fw-bold mb-0 text-success">₹{{ number_format($totals['completed'] ?? 0) }}</div>
          <div class="stat-label text-muted small">Total Revenue</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card p-3 bg-light rounded-3 text-center">
          <div class="stat-number h3 fw-bold mb-0 text-primary">{{ $totals['count'] ?? 0 }}</div>
          <div class="stat-label text-muted small">Completed Payments</div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="stat-card p-3 bg-light rounded-3 text-center">
          <div class="stat-number h3 fw-bold mb-0 text-warning">{{ $totals['pending'] ?? 0 }}</div>
          <div class="stat-label text-muted small">Pending Payments</div>
        </div>
      </div>
    </div>

    <!-- Filter -->
    <div class="card-body border-bottom">
      <form class="row g-3" method="GET" action="{{ route('admin.payments.index') }}" id="filterForm">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by user name or email..." 
                   value="{{ request('search') }}">
          </div>
        </div>
        <div class="col-md-2">
          <select name="status" class="form-select" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
            <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
          </select>
        </div>
        <div class="col-md-2">
          <select name="type" class="form-select" onchange="this.form.submit()">
            <option value="">All Types</option>
            <option value="course" {{ request('type') == 'course' ? 'selected' : '' }}>Course</option>
            <option value="subscription" {{ request('type') == 'subscription' ? 'selected' : '' }}>Subscription</option>
          </select>
        </div>
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit"><i class="fas fa-filter"></i> Filter</button>
        </div>
        <div class="col-md-2">
          <a href="{{ route('admin.payments.index') }}" class="btn btn-light w-100">Reset</a>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th style="width:50px">S/N</th>
            <th>Invoice #</th>
            <th>User</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($payments as $payment)
          <tr>
            <td>{{ ($payments->currentPage() - 1) * $payments->perPage() + $loop->iteration }}</td>
            <td><span class="font-monospace small">{{ $payment->invoice_no ?? '—' }}</span></td>
            <td>
              <div class="d-flex align-items-center">
                @php
                  $hasImage = false;
                  if ($payment->user && $payment->user->avatar && $payment->user->avatar != 'default.png') {
                      if (file_exists(public_path('uploads/avatars/' . $payment->user->avatar))) {
                          $hasImage = true;
                      }
                  }
                @endphp
                @if($hasImage)
                  <img src="{{ asset('uploads/avatars/' . $payment->user->avatar) }}" class="rounded-circle me-2" style="width:32px;height:32px;object-fit:cover">
                @else
                  <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width:32px;height:32px;font-size:14px">👤</div>
                @endif
                <div>
                  <div class="fw-bold small">{{ $payment->user->name ?? 'Deleted' }}</div>
                  <div class="text-muted" style="font-size:10px">{{ $payment->user->email ?? '' }}</div>
                </div>
              </div>
            </td>
            <td>
              @if($payment->type == 'subscription')
                <span class="badge bg-warning">Subscription</span>
              @else
                <span class="badge bg-info">Course</span>
              @endif
            </td>
            <td class="fw-bold text-success">₹{{ number_format($payment->amount, 2) }}</td>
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
            <td class="small">{{ $payment->created_at->format('d M Y, h:i A') }}</td>
            <td class="text-end">
              <a href="{{ route('admin.payments.show', $payment->id) }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-eye"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="8" class="text-center py-4 text-muted">No payments found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="card-footer">
      <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div class="text-muted small">Showing {{ $payments->firstItem() ?? 0 }} to {{ $payments->lastItem() ?? 0 }} of {{ $payments->total() }} payments</div>
        {{ $payments->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
      </div>
    </div>

  </div>
</div>
@endsection