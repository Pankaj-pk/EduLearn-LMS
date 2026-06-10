@extends('layouts.admin')
@section('title','Payments')
@section('content')
<div class="page-content">
  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div><div class="stat-number">₹{{ number_format($totals['completed']) }}</div><div class="stat-label">Total Revenue</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon blue"><i class="fas fa-receipt"></i></div><div class="stat-number">{{ $totals['count'] }}</div><div class="stat-label">Completed</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-clock"></i></div><div class="stat-number">{{ $totals['pending'] }}</div><div class="stat-label">Pending</div></div></div>
  </div>
  <div class="card">
    <div class="card-header"><h5>Payment History</h5></div>
    <div class="card-body" style="padding-bottom:0;border-bottom:1px solid var(--gray-4)">
      <form class="row g-2" method="GET">
        <div class="col-md-4"><div class="input-wrap"><i class="fas fa-search inp-icon"></i><input type="text" name="q" class="form-control" placeholder="Search user..." value="{{ request('q') }}"></div></div>
        <div class="col-md-2"><select name="status" class="form-select"><option value="">All Status</option>@foreach(['completed','pending','failed','refunded'] as $s)<option value="{{ $s }}" {{ request('status')===$s?'selected':'' }}>{{ ucfirst($s) }}</option>@endforeach</select></div>
        <div class="col-md-2"><select name="type" class="form-select"><option value="">All Types</option><option value="course" {{ request('type')==='course'?'selected':'' }}>Course</option><option value="subscription" {{ request('type')==='subscription'?'selected':'' }}>Subscription</option></select></div>
        <div class="col-md-2"><button class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button></div>
      </form>
    </div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>Invoice</th><th>User</th><th>Type</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          @forelse($payments as $p)
          <tr>
            <td style="font-family:monospace;font-size:12px">{{ $p->invoice_no ?? '—' }}</td>
            <td><div class="fw-bold">{{ $p->user->name }}</div><div style="font-size:11px;color:var(--gray)">{{ $p->user->email }}</div></td>
            <td><span class="badge badge-{{ $p->type==='course'?'info':'warning' }}">{{ ucfirst($p->type) }}</span></td>
            <td class="fw-bold text-success">₹{{ number_format($p->amount,2) }}</td>
            <td><span class="badge badge-{{ ['completed'=>'success','pending'=>'warning','failed'=>'danger','refunded'=>'secondary'][$p->status] ?? 'secondary' }}">{{ ucfirst($p->status) }}</span></td>
            <td style="font-size:12px">{{ $p->created_at->format('M d, Y H:i') }}</td>
          </tr>
          @empty
          <tr><td colspan="6" class="text-center text-muted p-4">No payments found</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $payments->links() }}</div>
  </div>
</div>
@endsection
