@extends('layouts.admin')
@section('title','Subscription Plans')
@section('content')
<div class="page-content">
  <div class="row g-4">
    
    <!-- Add/Edit Plan Form -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">{{ isset($plan) ? 'Edit' : 'Add' }} Plan</h5>
        </div>
        <div class="card-body">
          <form method="POST" action="{{ isset($plan) ? route('admin.plans.update', $plan->id) : route('admin.plans.store') }}">
            @csrf 
            @if(isset($plan)) @method('PUT') @endif
            
            <div class="mb-3">
              <label class="form-label">Plan Name <span class="text-danger">*</span></label>
              <input type="text" name="name" class="form-control" value="{{ $plan->name ?? '' }}" required>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="2">{{ $plan->description ?? '' }}</textarea>
            </div>
            
            <div class="row g-2 mb-3">
              <div class="col-6">
                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" step="0.01" value="{{ $plan->price ?? '' }}" required>
              </div>
              <div class="col-6">
                <label class="form-label">Duration (days)</label>
                <input type="number" name="duration_days" class="form-control" value="{{ $plan->duration_days ?? 30 }}" placeholder="0=Lifetime">
                <div class="form-text">0 = Lifetime</div>
              </div>
            </div>
            
            <div class="mb-3">
              <label class="form-label">Features (one per line)</label>
              <textarea name="features" class="form-control" rows="5" placeholder="Unlimited Courses&#10;HD Quality">{{ isset($plan) && $plan->features ? implode("\n", $plan->features) : '' }}</textarea>
            </div>
            
            <div style="display:flex;gap:16px;margin-bottom:16px">
              <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                <input type="checkbox" name="is_popular" value="1" {{ isset($plan) && $plan->is_popular ? 'checked' : '' }}> Popular
              </label>
              <label style="display:flex;align-items:center;gap:6px;cursor:pointer">
                <input type="checkbox" name="is_active" value="1" {{ !isset($plan) || $plan->is_active ? 'checked' : '' }}> Active
              </label>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">
              <i class="fas fa-save me-1"></i> Save Plan
            </button>
            
            @if(isset($plan))
              <a href="{{ route('admin.plans.index') }}" class="btn btn-light w-100 mt-2">Cancel</a>
            @endif
          </form>
        </div>
      </div>
    </div>
    
    <!-- Plans List (Card + Table View Toggle) -->
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Subscription Plans</h5>
          <div class="d-flex gap-2">
            <!-- View Toggle Buttons -->
            <div class="btn-group btn-group-sm" role="group">
              <button type="button" id="cardViewBtn" class="btn btn-outline-primary active" title="Card View">
                <i class="fas fa-th-large"></i>
              </button>
              <button type="button" id="tableViewBtn" class="btn btn-outline-primary" title="Table View">
                <i class="fas fa-list"></i>
              </button>
            </div>
            <span class="badge bg-primary">{{ $plans->total() }} total</span>
          </div>
        </div>
        
        <!-- Filter Section -->
        <div class="card-body border-bottom">
          <form class="row g-2" method="GET" action="{{ route('admin.plans.index') }}" id="filterForm">
            <div class="col-md-5">
              <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control" placeholder="Search by plan name..." value="{{ request('search') }}">
              </div>
            </div>
            <div class="col-md-3">
              <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
              </select>
            </div>
            <div class="col-md-4">
              <div class="d-flex gap-2">
                <button class="btn btn-primary flex-fill" type="submit">
                  <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="{{ route('admin.plans.index') }}" class="btn btn-light" title="Reset">
                  <i class="fas fa-undo-alt"></i>
                </a>
              </div>
            </div>
          </form>
        </div>
        
        <!-- Card View (Grid) -->
        <div id="cardView" class="p-3">
          <div class="row g-3">
            @forelse($plans as $p)
            <div class="col-md-6 col-xl-4">
              <div class="card h-100" style="{{ $p->is_popular ? 'border:2px solid var(--primary);' : 'border:1px solid var(--gray-4)' }}">
                @if($p->is_popular)
                  <div style="background:var(--primary);color:#fff;text-align:center;padding:6px;font-size:11px;font-weight:700">
                    ⭐ POPULAR
                  </div>
                @endif
                <div class="card-body">
                  <h5 class="mb-2">{{ $p->name }}</h5>
                  <div style="font-size:1.8rem;font-weight:900;color:var(--primary);margin:8px 0">
                    ₹{{ number_format($p->price, 0) }}
                  </div>
                  <div style="font-size:12px;color:var(--gray);margin-bottom:10px">
                    {{ $p->duration_label }}
                  </div>
                  @foreach(array_slice($p->features ?? [], 0, 3) as $f)
                    <div style="font-size:12px;display:flex;gap:6px;margin-bottom:4px">
                      <i class="fas fa-check" style="color:var(--success);margin-top:2px"></i>
                      <span>{{ Str::limit($f, 35) }}</span>
                    </div>
                  @endforeach
                  @if(count($p->features ?? []) > 3)
                    <div class="text-muted small mt-1">+{{ count($p->features) - 3 }} more</div>
                  @endif
                  <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                    <span class="badge bg-info">{{ $p->subscriptions_count ?? 0 }} active</span>
                    <span class="badge bg-{{ $p->is_active ? 'success' : 'secondary' }}">
                      {{ $p->is_active ? 'Active' : 'Inactive' }}
                    </span>
                  </div>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                  <a href="{{ route('admin.plans.edit', $p->id) }}" class="btn btn-sm btn-outline-primary flex-fill">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <form action="{{ route('admin.plans.destroy', $p->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger btn-confirm-delete" title="Delete" data-msg="Delete this plan?">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
            @empty
            <div class="col-12">
              <div class="text-center py-5 text-muted">
                <i class="fas fa-crown fa-3x opacity-25 mb-3"></i>
                <h6>No subscription plans found</h6>
                <p class="small mb-0">Create your first plan using the form</p>
              </div>
            </div>
            @endforelse
          </div>
        </div>
        
        <!-- Table View -->
        <div id="tableView" class="table-responsive" style="display: none;">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th style="width:50px">S/N</th>
                <th>Plan Name</th>
                <th>Price</th>
                <th>Duration</th>
                <th>Features</th>
                <th>Subscribers</th>
                <th>Status</th>
                <th class="text-end" style="width:100px">Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($plans as $p)
              <tr>
                <td>{{ ($plans->currentPage() - 1) * $plans->perPage() + $loop->iteration }}</td>
                <td>
                  <div class="fw-bold">
                    @if($p->is_popular)
                      <i class="fas fa-star text-warning me-1"></i>
                    @endif
                    {{ $p->name }}
                  </div>
                </td>
                <td><span class="fw-bold text-success">₹{{ number_format($p->price, 0) }}</span></td>
                <td>{{ $p->duration_label }}</td>
                <td style="max-width:250px">
                  @foreach(array_slice($p->features ?? [], 0, 2) as $f)
                    <div style="font-size:11px;display:flex;gap:4px;margin-bottom:2px">
                      <i class="fas fa-check-circle text-success" style="font-size:10px;margin-top:2px"></i>
                      <span class="text-muted">{{ Str::limit($f, 35) }}</span>
                    </div>
                  @endforeach
                  @if(count($p->features ?? []) > 2)
                    <span class="text-muted" style="font-size:10px">+{{ count($p->features) - 2 }} more</span>
                  @endif
                </td>
                <td><span class="badge bg-info">{{ $p->subscriptions_count ?? 0 }}</span></td>
                <td>
                  @if($p->is_active)
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-secondary">Inactive</span>
                  @endif
                </td>
                <td class="text-end">
                  <div class="d-flex gap-1 justify-content-end">
                    <a href="{{ route('admin.plans.edit', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.plans.destroy', $p->id) }}" method="POST" style="display:inline">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-sm btn-outline-danger btn-confirm-delete" title="Delete" data-msg="Delete this plan?">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center py-4 text-muted">No plans found</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
        
        <!-- Pagination -->
        <div class="card-footer">
          <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="text-muted small">
              Showing {{ $plans->firstItem() ?? 0 }} to {{ $plans->lastItem() ?? 0 }} of {{ $plans->total() }} plans
            </div>
            <div>
              {{ $plans->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
            </div>
          </div>
        </div>
        
      </div>
    </div>
    
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cardViewBtn = document.getElementById('cardViewBtn');
    const tableViewBtn = document.getElementById('tableViewBtn');
    const cardView = document.getElementById('cardView');
    const tableView = document.getElementById('tableView');
    
    // Check localStorage for saved preference
    const savedView = localStorage.getItem('plansViewPreference');
    if (savedView === 'table') {
        cardView.style.display = 'none';
        tableView.style.display = 'block';
        cardViewBtn.classList.remove('active');
        tableViewBtn.classList.add('active');
    } else {
        cardView.style.display = 'block';
        tableView.style.display = 'none';
        cardViewBtn.classList.add('active');
        tableViewBtn.classList.remove('active');
    }
    
    cardViewBtn.addEventListener('click', function() {
        cardView.style.display = 'block';
        tableView.style.display = 'none';
        cardViewBtn.classList.add('active');
        tableViewBtn.classList.remove('active');
        localStorage.setItem('plansViewPreference', 'card');
    });
    
    tableViewBtn.addEventListener('click', function() {
        cardView.style.display = 'none';
        tableView.style.display = 'block';
        tableViewBtn.classList.add('active');
        cardViewBtn.classList.remove('active');
        localStorage.setItem('plansViewPreference', 'table');
    });
});
</script>

@endsection