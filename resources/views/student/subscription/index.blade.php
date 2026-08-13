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
      <form action="{{ route('student.subscription.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel your subscription?')">
        @csrf
        <button type="submit" class="btn btn-danger btn-sm">
          <i class="fas fa-times-circle"></i> Cancel Subscription
        </button>
      </form>
      @endif
    </div>
  @endif

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div style="flex:1; text-align:center">
      <h2 style="font-weight:900;margin-bottom:10px">Choose Your Plan</h2>
      <p style="color:var(--gray);max-width:500px;margin:0 auto">Unlock unlimited learning. Cancel anytime.</p>
    </div>
    
    <div class="d-flex gap-2 flex-wrap">
      <!-- View Toggle -->
      <div class="btn-group" role="group">
        <button id="gridViewBtn" class="btn btn-outline-primary active"><i class="fas fa-th"></i></button>
        <button id="tableViewBtn" class="btn btn-outline-primary"><i class="fas fa-list"></i></button>
      </div>
      
      <!-- Browse Courses -->
      <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Browse Courses
      </a>

      <!-- See All Plans Button (Public Pricing Page) -->
      <a href="{{ route('pricing') }}" class="btn btn-outline-info">
        <i class="fas fa-eye"></i> See All Plans
      </a>
    </div>
  </div>

  @php
    $hasPaidPlan = $current && $current->plan->slug !== 'free';
  @endphp

  @if($plans->isEmpty())
    <div class="empty-state">
      <h5>No subscription plans available</h5>
    </div>
  @else

    @php
      $visiblePlans = $plans->filter(function($plan) use ($hasPaidPlan) {
        if ($hasPaidPlan && $plan->slug === 'free') {
          return false;
        }
        return true;
      });
    @endphp

    @if($visiblePlans->isEmpty())
      <div class="alert alert-info text-center py-5">
        <h5>You already have the highest plan! 🎉</h5>
        <p>No further upgrades available.</p>
        <a href="{{ route('pricing') }}" class="btn btn-info mt-3">
          <i class="fas fa-eye"></i> See All Plans
        </a>
      </div>
    @else

      <!-- ==================== GRID VIEW ==================== -->
      <div id="gridView" class="row g-4 justify-content-center">
        @foreach($visiblePlans as $plan)
        <div class="col-md-6 col-lg-4">
          <div class="card @if($plan->is_popular) border-primary shadow-lg @endif" 
               style="border-radius:var(--radius-xl); overflow:hidden; {{ $plan->is_popular ? 'transform:scale(1.03);' : '' }}">
            
            @if($plan->is_popular)
              <div class="bg-primary text-white text-center py-2 fw-bold">⭐ MOST POPULAR</div>
            @endif

            <div class="card-body text-center p-4">
              <div style="font-size:2.8rem; margin-bottom:16px">
                {{ ['monthly'=>'📅','yearly'=>'🗓️','lifetime'=>'♾️'][$plan->slug] ?? '⭐' }}
              </div>
              
              <h4>{{ $plan->name }}</h4>
              
              <div style="font-size:2.5rem; font-weight:900; color:{{ $plan->is_popular ? 'var(--primary)' : 'inherit' }}; margin:12px 0">
                ₹{{ number_format($plan->price, 0) }}
              </div>
              
              <div class="text-muted mb-4">{{ $plan->duration_label }}</div>

              <div class="text-start mb-4">
                @php
                  $features = is_string($plan->features) ? json_decode($plan->features, true) : ($plan->features ?? []);
                  if (empty($features)) {
                      $defaultFeatures = [
                          'free' => ['2 Free courses access', 'Basic quizzes', 'Community forum'],
                          'basic' => ['All courses access', 'Advanced quizzes', 'Certificates included', 'Community forum'],
                          'pro' => ['All courses + new releases', 'All quizzes & assessments', 'Certificates included', 'Course downloads', 'Priority email support'],
                          'enterprise' => ['Everything in Pro', '1-on-1 live mentoring', 'Team management', 'Custom integrations']
                      ];
                      $features = $defaultFeatures[$plan->slug] ?? [];
                  }
                @endphp
                @foreach($features as $f)
                  <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                    <i class="fas fa-check-circle text-success"></i>
                    <span>{{ $f }}</span>
                  </div>
                @endforeach
              </div>

              @if($current && $current->plan_id == $plan->id)
                <button class="btn btn-success btn-lg w-100" disabled>
                  <i class="fas fa-check"></i> Current Plan
                </button>
              @else
                <form method="POST" action="{{ route('student.subscription.checkout') }}">
                  @csrf
                  <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                  <button type="submit" class="btn btn-{{ $plan->is_popular ? 'primary' : 'outline-primary' }} btn-lg w-100">
                    Get {{ $plan->name }}
                  </button>
                </form>
              @endif
            </div>
          </div>
        </div>
        @endforeach
      </div>

      <!-- ==================== TABLE VIEW ==================== -->
      <div id="tableView" class="table-responsive" style="display: none;">
        <table class="table table-hover align-middle table-bordered">
          <thead class="table-light">
            <tr>
              <th style="width:15%">Plan</th>
              <th style="width:12%">Price</th>
              <th style="width:12%">Duration</th>
              <th style="width:38%">Features</th>
              <th style="width:23%" class="text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($visiblePlans as $plan)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <strong>{{ $plan->name }}</strong>
                  @if($current && $current->plan_id == $plan->id)
                    <span class="badge bg-success ms-2">Current</span>
                  @endif
                  @if($plan->is_popular)
                    <span class="badge bg-primary ms-2">Popular</span>
                  @endif
                </div>
              </td>
              <td>
                <span style="font-size:1.2rem; font-weight:700; color:{{ $plan->is_popular ? 'var(--primary)' : 'inherit' }}">
                  ₹{{ number_format($plan->price, 0) }}
                </span>
              </td>
              <td>{{ $plan->duration_label }}</td>
              <td>
                @php
                  $features = is_string($plan->features) ? json_decode($plan->features, true) : ($plan->features ?? []);
                  if (empty($features)) {
                      $defaultFeatures = [
                          'free' => ['2 Free courses access', 'Basic quizzes', 'Community forum'],
                          'basic' => ['All courses access', 'Advanced quizzes', 'Certificates included', 'Community forum'],
                          'pro' => ['All courses + new releases', 'All quizzes & assessments', 'Certificates included', 'Course downloads', 'Priority email support'],
                          'enterprise' => ['Everything in Pro', '1-on-1 live mentoring', 'Team management', 'Custom integrations']
                      ];
                      $features = $defaultFeatures[$plan->slug] ?? [];
                  }
                @endphp
                <div style="display:flex; flex-wrap:wrap; gap:4px 8px;">
                  @foreach($features as $f)
                    <span style="font-size:12px; background:#f8f9fa; padding:2px 10px; border-radius:12px; border:1px solid #e9ecef;">
                      <i class="fas fa-check-circle text-success" style="font-size:10px;"></i> {{ $f }}
                    </span>
                  @endforeach
                </div>
              </td>
              <td class="text-center">
                @if($current && $current->plan_id == $plan->id)
                  <button class="btn btn-success btn-sm" disabled>
                    <i class="fas fa-check"></i> Current Plan
                  </button>
                @else
                  <form method="POST" action="{{ route('student.subscription.checkout') }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                    <button type="submit" class="btn btn-{{ $plan->is_popular ? 'primary' : 'outline-primary' }} btn-sm">
                      <i class="fas fa-arrow-right"></i> Get {{ $plan->name }}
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
  @endif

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

<style>
.table th {
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #6c757d;
    border-bottom: 2px solid #dee2e6;
}
.table td {
    vertical-align: middle;
    padding: 12px 15px;
}
.table tbody tr:hover {
    background-color: #f8f9fa;
}
</style>

@endsection