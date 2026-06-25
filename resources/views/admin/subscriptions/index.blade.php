@extends('layouts.admin')
@section('title','Subscriptions')
@section('content')
<div class="page-content">
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card">
        <div class="stat-icon purple"><i class="fas fa-crown"></i></div>
        <div class="stat-number">{{ $active }}</div>
        <div class="stat-label">Active</div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-users"></i></div>
        <div class="stat-number">{{ $subscriptions->total() }}</div>
        <div class="stat-label">Total Subscribers</div>
      </div>
    </div>
  </div>
  
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">All Subscriptions</h5>
      <a href="{{ route('admin.plans.index') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-cog"></i> Manage Plans
      </a>
    </div>
    
    <!-- Filter Section -->
    <div class="card-body border-bottom">
      <form class="row g-3" method="GET" action="{{ route('admin.subscriptions.index') }}">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input type="text" name="search" class="form-control" 
                   placeholder="Search by user name or email..." 
                   value="{{ request('search') }}">
          </div>
        </div>
        
        <div class="col-md-3">
          <select name="plan_id" class="form-select">
            <option value="">All Plans</option>
            @foreach($plans ?? [] as $plan)
              <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                {{ $plan->name }}
              </option>
            @endforeach
          </select>
        </div>
        
        <div class="col-md-2">
          <select name="status_filter" class="form-select">
            <option value="">All Status</option>
            <option value="active" {{ request('status_filter') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="expired" {{ request('status_filter') == 'expired' ? 'selected' : '' }}>Expired</option>
          </select>
        </div>
        
        <div class="col-md-2">
          <button class="btn btn-primary w-100" type="submit">
            <i class="fas fa-filter me-1"></i> Filter
          </button>
        </div>
        <div class="col-md-1">
          <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-light w-100" title="Reset">
            <i class="fas fa-undo-alt"></i>
          </a>
        </div>
      </form>
    </div>
    
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th style="width:50px">S/N</th>
            <th>User</th>
            <th>Plan</th>
            <th>Started</th>
            <th>Expires</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($subscriptions as $s)
          <tr>
            <td>{{ ($subscriptions->currentPage() - 1) * $subscriptions->perPage() + $loop->iteration }}</td>
            <td>
              <div class="fw-bold">{{ $s->user->name }}</div>
              <div style="font-size:11px;color:var(--gray)">{{ $s->user->email }}</div>
            </td>
            <td><span class="badge bg-warning">{{ $s->plan->name }}</span></td>
            <td style="font-size:12px">{{ $s->created_at->format('M d, Y') }}</td>
            <td style="font-size:12px">{{ $s->expires_at ? $s->expires_at->format('M d, Y') : 'Lifetime ♾️' }}</td>
            <td>
              <span class="badge bg-{{ $s->isActive() ? 'success' : 'secondary' }}">
                {{ $s->isActive() ? 'Active' : 'Expired' }}
              </span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="text-center text-muted py-4">No subscriptions found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    
    <!-- Pagination -->
    <div class="card-footer">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="text-muted small">
          Showing {{ $subscriptions->firstItem() ?? 0 }} to {{ $subscriptions->lastItem() ?? 0 }} of {{ $subscriptions->total() }} subscriptions
        </div>
        <div>
          {{ $subscriptions->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
        </div>
      </div>
    </div>
    
  </div>
</div>
@endsection