@extends('layouts.admin')
@section('title','Subscriptions')
@section('content')
<div class="page-content">
  <div class="row g-3 mb-4">
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon purple"><i class="fas fa-crown"></i></div><div class="stat-number">{{ $active }}</div><div class="stat-label">Active</div></div></div>
    <div class="col-md-4"><div class="stat-card"><div class="stat-icon blue"><i class="fas fa-users"></i></div><div class="stat-number">{{ $subscriptions->total() }}</div><div class="stat-label">Total Subscribers</div></div></div>
  </div>
  <div class="card">
    <div class="card-header"><h5>All Subscriptions</h5><a href="{{ route('admin.plans.index') }}" class="btn btn-primary btn-sm"><i class="fas fa-cog"></i> Manage Plans</a></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>User</th><th>Plan</th><th>Started</th><th>Expires</th><th>Status</th></tr></thead>
        <tbody>
          @forelse($subscriptions as $s)
          <tr>
            <td><div class="fw-bold">{{ $s->user->name }}</div><div style="font-size:11px;color:var(--gray)">{{ $s->user->email }}</div></td>
            <td><span class="badge badge-warning">{{ $s->plan->name }}</span></td>
            <td style="font-size:12px">{{ $s->created_at->format('M d, Y') }}</td>
            <td style="font-size:12px">{{ $s->expires_at ? $s->expires_at->format('M d, Y') : 'Lifetime ♾️' }}</td>
            <td><span class="badge badge-{{ $s->isActive()?'success':'secondary' }}">{{ $s->isActive()?'Active':'Expired' }}</span></td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center text-muted p-4">No subscriptions yet</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">{{ $subscriptions->links() }}</div>
  </div>
</div>
@endsection
