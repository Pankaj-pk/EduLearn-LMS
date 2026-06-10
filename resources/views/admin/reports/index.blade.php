@extends('layouts.admin')
@section('title','Reports')
@section('content')
<div class="page-content">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 style="margin:0">Reports & Analytics</h4>
    <form method="GET">
      <select name="period" class="form-select" onchange="this.form.submit()" style="width:160px">
        @foreach(['7'=>'Last 7 days','30'=>'Last 30 days','90'=>'Last 90 days','365'=>'Last year'] as $v=>$l)
        <option value="{{ $v }}" {{ $days==$v?'selected':'' }}>{{ $l }}</option>
        @endforeach
      </select>
    </form>
  </div>
  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div><div class="stat-number">₹{{ number_format($data['revenue']) }}</div><div class="stat-label">Revenue ({{ $days }}d)</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon purple"><i class="fas fa-user-plus"></i></div><div class="stat-number">{{ $data['new_students'] }}</div><div class="stat-label">New Students</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon blue"><i class="fas fa-graduation-cap"></i></div><div class="stat-number">{{ $data['enrollments'] }}</div><div class="stat-label">Enrollments</div></div></div>
    <div class="col-md-3"><div class="stat-card"><div class="stat-icon yellow"><i class="fas fa-certificate"></i></div><div class="stat-number">{{ $data['certs'] }}</div><div class="stat-label">Certificates</div></div></div>
  </div>
  <div class="card mb-4">
    <div class="card-header"><h5>Top Revenue Courses</h5></div>
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th>#</th><th>Course</th><th>Sales</th><th>Revenue</th></tr></thead>
        <tbody>
          @forelse($top_revenue as $i=>$r)
          <tr>
            <td style="font-weight:800;color:var(--primary)">{{ $i+1 }}</td>
            <td class="fw-bold">{{ $r->course?->title ?? 'Unknown' }}</td>
            <td><span class="badge badge-info">{{ $r->sales }}</span></td>
            <td class="fw-bold text-success">₹{{ number_format($r->total,2) }}</td>
          </tr>
          @empty
          <tr><td colspan="4" class="text-center text-muted p-4">No data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  <div class="card">
    <div class="card-header"><h5>Export Reports</h5></div>
    <div class="card-body">
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a href="{{ route('admin.reports.export','students') }}" class="btn btn-light"><i class="fas fa-users me-1"></i>Students CSV</a>
        <a href="{{ route('admin.reports.export','payments') }}" class="btn btn-light"><i class="fas fa-credit-card me-1"></i>Payments CSV</a>
      </div>
    </div>
  </div>
</div>
@endsection
