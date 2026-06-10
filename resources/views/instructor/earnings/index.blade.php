@extends('layouts.instructor')
@section('title','Earnings')
@section('content')
<div class="page-content">
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div><div class="stat-number">₹{{ number_format($total,2) }}</div><div class="stat-label">Total Earnings (70%)</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon blue"><i class="fas fa-calendar"></i></div><div class="stat-number">₹{{ number_format($this_month,2) }}</div><div class="stat-label">This Month</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon purple"><i class="fas fa-receipt"></i></div><div class="stat-number">{{ $payments->total() }}</div><div class="stat-label">Total Sales</div></div></div>
  </div>
  <div class="card">
    <div class="card-header"><h5>Payment History</h5></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Student</th><th>Course</th><th>Amount</th><th>Your Share</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          @forelse($payments as $p)
          <tr>
            <td class="fw-bold">{{ $p->user->name }}</td>
            <td class="truncate" style="max-width:180px">{{ $p->course?->title }}</td>
            <td>₹{{ number_format($p->amount,2) }}</td>
            <td class="fw-bold text-success">₹{{ number_format($p->amount*0.7,2) }}</td>
            <td><span class="badge badge-{{ $p->status==='completed'?'success':'warning' }}">{{ ucfirst($p->status) }}</span></td>
            <td style="font-size:12px">{{ $p->created_at->format('M d, Y') }}</td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted p-4">No earnings yet</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $payments->links() }}</div>
  </div>
</div>
@endsection
