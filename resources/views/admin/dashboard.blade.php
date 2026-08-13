@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="page-content">



@php
    $maintenanceMode = \App\Models\Setting::get('maintenance_mode', '0');
    $userRegistration = \App\Models\Setting::get('user_registration', '1');
    $instructorSignup = \App\Models\Setting::get('instructor_signup', '1');
@endphp

{{-- Maintenance Warning --}}
@if($maintenanceMode == '1')
<div class="alert alert-warning alert-dismissible fade show" role="alert" style="border-left:4px solid #ffc107; background:#fff8e1;">
    <div class="d-flex align-items-center">
        <i class="fas fa-tools me-2" style="font-size:20px; color:#ffc107;"></i>
        <div>
            <strong>⚠️ Maintenance Mode is Enabled!</strong>
            <span style="font-size:14px; color:#666;">Your website is currently in maintenance mode. Only admins can access the site.</span>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

{{-- Registration Disabled Warning --}}
@if($userRegistration == '0')
<div class="alert alert-warning alert-dismissible fade show" role="alert" style="border-left:4px solid #ffc107; background:#fff8e1;">
    <div class="d-flex align-items-center">
        <i class="fas fa-user-plus me-2" style="font-size:20px; color:#ffc107;"></i>
        <div>
            <strong>📌 User Registration is Disabled!</strong>
            <span style="font-size:14px; color:#666;">New users cannot register on the website. Enable it from <a href="{{ route('admin.settings.index') }}" style="color:#6C3EF4; text-decoration:underline;">Settings</a>.</span>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif

{{-- Instructor Signup Disabled Warning --}}
@if($instructorSignup == '0')
<div class="alert alert-warning alert-dismissible fade show" role="alert" style="border-left:4px solid #ffc107; background:#fff8e1;">
    <div class="d-flex align-items-center">
        <i class="fas fa-chalkboard-teacher me-2" style="font-size:20px; color:#ffc107;"></i>
        <div>
            <strong>📌 Instructor Signup is Disabled!</strong>
            <span style="font-size:14px; color:#666;">New instructors cannot register on the website. Enable it from <a href="{{ route('admin.settings.index') }}" style="color:#6C3EF4; text-decoration:underline;">Settings</a>.</span>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
@endif













  @if($pending_courses > 0)
  <div class="alert alert-warning alert-auto" style="margin-bottom:20px">
    <i class="fas fa-clock"></i>
    <div><strong>{{ $pending_courses }} course(s) pending approval.</strong>
      <a href="{{ route('admin.courses.index', ['status'=>'pending']) }}" style="color:inherit;text-decoration:underline;margin-left:6px">Review now →</a>
    </div>
  </div>
  @endif

  {{-- Stats --}}
  <div class="row g-3 mb-4">
    @foreach([
      ['purple','fas fa-user-graduate',$stats['students'],'Total Students'],
      ['orange','fas fa-chalkboard-teacher',$stats['instructors'],'Instructors'],
      ['blue','fas fa-book',$stats['courses'],'Live Courses'],
      ['green','fas fa-rupee-sign','₹'.number_format($stats['revenue']),'Total Revenue'],
      ['yellow','fas fa-users',number_format($stats['enrollments']),'Enrollments'],
      ['purple','fas fa-certificate',$stats['certificates'],'Certificates'],
    ] as [$color,$icon,$val,$label])
    <div class="col-6 col-md-4 col-xl-2">
      <div class="stat-card">
        <div class="stat-icon {{ $color }}"><i class="{{ $icon }}"></i></div>
        <div class="stat-number">{{ $val }}</div>
        <div class="stat-label">{{ $label }}</div>
        <i class="{{ $icon }} stat-bg-icon"></i>
      </div>
    </div>
    @endforeach
  </div>

  <div class="row g-4 mb-4">
    {{-- Revenue Chart --}}
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header">
          <h5><i class="fas fa-chart-area text-primary me-2"></i>Revenue Overview</h5>
          <span class="badge badge-primary">Last 6 Months</span>
        </div>
        <div class="card-body"><canvas id="revenueChart" height="90"></canvas></div>
      </div>
    </div>
    {{-- Quick Actions --}}
    <div class="col-lg-4">
      <div class="card h-100">
        <div class="card-header"><h5>Quick Actions</h5></div>
        <div class="card-body">
          <div class="d-grid gap-2">
            <a href="{{ route('admin.courses.index',['status'=>'pending']) }}" class="btn btn-primary"><i class="fas fa-check-double"></i> Approve Courses</a>
            <a href="{{ route('admin.students.index') }}" class="btn btn-outline-primary"><i class="fas fa-users"></i> Manage Students</a>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-light"><i class="fas fa-tags"></i> Categories</a>
            <a href="{{ route('admin.plans.index') }}" class="btn btn-light"><i class="fas fa-crown"></i> Subscription Plans</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-light"><i class="fas fa-chart-bar"></i> View Reports</a>
            <a href="{{ route('admin.settings.index') }}" class="btn btn-light"><i class="fas fa-cog"></i> Settings</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row g-4 mb-4">
    {{-- Recent Enrollments --}}
    <div class="col-lg-7">
      <div class="card">
        <div class="card-header">
          <h5>Recent Enrollments</h5>
          <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light">View All</a>
        </div>
        <div class="table-wrap">
          <table class="table">
            <thead><tr><th>Student</th><th>Course</th><th>Date</th><th>Status</th></tr></thead>
            <tbody>
              @forelse($recent_enrollments as $e)
              <tr>
                <td>
                  <div style="display:flex;align-items:center;gap:8px">
                    <img src="{{ $e->user->avatar_url }}" class="avatar avatar-sm" alt="">
                    <span class="fw-bold">{{ $e->user->name }}</span>
                  </div>
                </td>
                <td class="truncate" style="max-width:200px">{{ $e->course->title }}</td>
                <td style="white-space:nowrap;font-size:12px">{{ $e->created_at->format('M d, Y') }}</td>
                <td><span class="badge badge-success">Active</span></td>
              </tr>
              @empty
              <tr><td colspan="4" class="text-center text-muted" style="padding:30px">No enrollments yet</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    {{-- Top Courses --}}
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><h5>Top Courses</h5><a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-light">View All</a></div>
        <div class="card-body" style="padding:0">
          @forelse($top_courses as $i => $c)
          <div style="display:flex;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid var(--gray-5)">
            <div style="width:28px;height:28px;border-radius:8px;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;color:var(--primary);flex-shrink:0">{{ $i+1 }}</div>
            <div style="flex:1;min-width:0">
              <div class="fw-bold truncate" style="font-size:13px">{{ $c->title }}</div>
              <div style="font-size:11px;color:var(--gray)">{{ $c->instructor->name }}</div>
            </div>
            <div style="text-align:right">
              <div style="font-size:13px;font-weight:700;color:var(--primary)">{{ $c->enrollments_count }}</div>
              <div style="font-size:10px;color:var(--gray)">enrolled</div>
            </div>
          </div>
          @empty
          <div style="padding:20px;text-align:center;color:var(--gray)">No courses yet</div>
          @endforelse
        </div>
      </div>
    </div>
  </div>

  {{-- Recent Payments --}}
  <div class="card">
    <div class="card-header"><h5>Recent Payments</h5><a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-light">View All</a></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>User</th><th>Type</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          @forelse($recent_payments as $p)
          <tr>
            <td class="fw-bold">{{ $p->user->name }}</td>
            <td><span class="badge badge-info">{{ ucfirst($p->type) }}</span></td>
            <td class="fw-bold text-success">₹{{ number_format($p->amount, 2) }}</td>
            <td><span class="badge badge-{{ $p->status === 'completed' ? 'success' : ($p->status === 'failed' ? 'danger' : 'warning') }}">{{ ucfirst($p->status) }}</span></td>
            <td style="font-size:12px">{{ $p->created_at->format('M d, Y') }}</td>
          </tr>
          @empty
          <tr><td colspan="5" class="text-center text-muted" style="padding:30px">No payments yet</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels: {!! json_encode($monthly_revenue->pluck('month')) !!},
    datasets: [{
      label: 'Revenue (₹)',
      data: {!! json_encode($monthly_revenue->pluck('total')->map(fn($v) => (float)$v)) !!},
      backgroundColor: 'rgba(108,62,244,0.15)',
      borderColor: 'rgb(108,62,244)',
      borderWidth: 2, borderRadius: 8, fill: true
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: true,
    plugins: { legend: { display: false } },
    scales: {
      y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.04)' }, ticks: { callback: v => '₹' + v } },
      x: { grid: { display: false } }
    }
  }
});
</script>
@endpush
