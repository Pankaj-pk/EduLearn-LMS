@extends('layouts.student')
@section('title','Subscription Plans')
@section('content')
<div class="page-content">
  @if($current)
    <div class="alert alert-success mb-4 d-flex justify-content-between align-items-center">
      <div>
        <i class="fas fa-crown"></i>
        <strong>You have an active {{ $current->plan->name }} subscription!</strong>
        <div style="font-size:13px">
          {{ $current->expires_at ? 'Expires: '.$current->expires_at->format('F d, Y') : 'Lifetime access – never expires!' }}
        </div>
      </div>
      @if($current->plan->slug != 'free')
      <form action="{{ route('student.subscription.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription? You will lose access to paid courses after cancellation.')">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">
          <i class="fas fa-times-circle"></i> Cancel Subscription
        </button>
      </form>
      @endif
    </div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div style="text-align:center; flex:1">
      <h2 style="font-weight:900;margin-bottom:10px">Choose Your Plan</h2>
      <p style="color:var(--gray);max-width:500px;margin:0 auto">Unlock unlimited learning. Cancel anytime.</p>
    </div>
    
    <!-- View Toggle -->
    <div class="btn-group" role="group">
      <button id="gridViewBtn" class="btn btn-outline-primary active" title="Grid View">
        <i class="fas fa-th"></i>
      </button>
      <button id="tableViewBtn" class="btn btn-outline-primary" title="Table View">
        <i class="fas fa-list"></i>
      </button>
    </div>
  </div>

  @if($plans->isEmpty())
    <div class="empty-state">
      <h5>No subscription plans available</h5>
    </div>
  @else
    <!-- Grid View -->
    <div id="gridView" class="row g-4 justify-content-center">
      @foreach($plans as $plan)
      <div class="col-md-6 col-lg-4">
        <div class="card {{ $plan->is_popular ? '' : '' }}" 
             style="{{ $plan->is_popular ? 'border:2px solid var(--primary);transform:scale(1.03);box-shadow:var(--shadow-lg)' : 'border:1px solid var(--gray-4)' }};border-radius:var(--radius-xl);overflow:hidden">
          
          @if($plan->is_popular)
            <div style="background:var(--primary);color:#fff;text-align:center;padding:8px;font-size:12px;font-weight:700;text-transform:uppercase">
              ⭐ Most Popular
            </div>
          @endif
          
          <div class="card-body" style="padding:28px;text-align:center">
            <div style="font-size:2.4rem;margin:0 auto 16px;line-height:1">
              {{ ['monthly'=>'📅','yearly'=>'🗓️','lifetime'=>'♾️'][$plan->slug] ?? '⭐' }}
            </div>
            
            <h4 style="margin-bottom:6px">{{ $plan->name }}</h4>
            
            <div style="font-size:2.4rem;font-weight:900;color:{{ $plan->is_popular ? 'var(--primary)' : 'var(--dark)' }};margin:12px 0;line-height:1">
              ₹{{ number_format($plan->price,0) }}
            </div>
            
            <div style="font-size:13px;color:var(--gray);margin-bottom:20px">{{ $plan->duration_label }}</div>
            
            <div style="text-align:left;margin-bottom:24px">
              @foreach($plan->features ?? [] as $f)
                <div style="display:flex;align-items:center;gap:8px;padding:6px 0;font-size:13.5px;border-bottom:1px solid var(--gray-5)">
                  <i class="fas fa-check-circle" style="color:var(--success);flex-shrink:0"></i> {{ $f }}
                </div>
              @endforeach
            </div>
            
            @if($current && $current->plan_id == $plan->id)
              <button class="btn btn-success btn-block" disabled>
                <i class="fas fa-check"></i> Current Plan
              </button>
            @else
              <form method="POST" action="{{ route('student.subscription.checkout') }}">
                @csrf
                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                <button type="submit" class="btn btn-{{ $plan->is_popular ? 'primary' : 'outline-primary' }} btn-block btn-lg">
                  <i class="fas fa-arrow-right"></i> Get {{ $plan->name }}
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Table View -->
    <div id="tableView" class="table-responsive" style="display: none;">
      <table class="table table-hover align-middle">
        <thead class="table-light">
          <tr>
            <th>Plan</th>
            <th>Price</th>
            <th>Duration</th>
            <th>Features</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($plans as $plan)
          <tr>
            <td>
              <div class="d-flex align-items-center">
                @if($plan->is_popular)
                  <span class="badge bg-primary me-2">Most Popular</span>
                @endif
                <strong>{{ $plan->name }}</strong>
              </div>
            </td>
            <td>
              <span style="font-size:1.4rem;font-weight:700">₹{{ number_format($plan->price,0) }}</span>
            </td>
            <td>{{ $plan->duration_label }}</td>
            <td>
              <small>
                @foreach($plan->features ?? [] as $f)
                  • {{ $f }}<br>
                @endforeach
              </small>
            </td>
            <td class="text-end">
              @if($current && $current->plan_id == $plan->id)
                <button class="btn btn-success" disabled>
                  <i class="fas fa-check"></i> Current Plan
                </button>
              @else
                <form method="POST" action="{{ route('student.subscription.checkout') }}" style="display:inline;">
                  @csrf
                  <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                  <button type="submit" class="btn btn-{{ $plan->is_popular ? 'primary' : 'outline-primary' }}">
                    Get {{ $plan->name }}
                  </button>
                </form>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <div style="text-align:center;margin-top:40px;padding:24px;background:var(--primary-light);border-radius:var(--radius-xl)">
    <h5>🔒 Secure Payment · Instant Access · Cancel Anytime</h5>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const gridBtn = document.getElementById('gridViewBtn');
    const tableBtn = document.getElementById('tableViewBtn');
    const gridView = document.getElementById('gridView');
    const tableView = document.getElementById('tableView');

    gridBtn.addEventListener('click', () => {
        gridBtn.classList.add('active');
        tableBtn.classList.remove('active');
        gridView.style.display = 'flex';
        tableView.style.display = 'none';
    });

    tableBtn.addEventListener('click', () => {
        tableBtn.classList.add('active');
        gridBtn.classList.remove('active');
        gridView.style.display = 'none';
        tableView.style.display = 'block';
    });
});
</script>
@endsection