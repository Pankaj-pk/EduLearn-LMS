<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') – Admin | {{ config('app.name') }}</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
@stack('styles')
</head>
<body>
<div id="sidebarOverlay" class="overlay"></div>
<div class="layout-wrapper">

  {{-- SIDEBAR --}}
  <aside class="sidebar" id="sidebar">
      <div class="sidebar-logo">
        <a href="{{ url('/') }}" style="text-decoration:none;display:flex;align-items:center;gap:10px;">
          <div class="logo-icon">
            <i class="fas fa-graduation-cap"></i>
          </div>
          <div class="logo-text">
            Edu<span>Learn</span>
          </div>
        </a>
      </div>
    <nav class="sidebar-nav">
      <div class="nav-section-label">Main</div>
      <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fas fa-th-large"></i> Dashboard
      </a>

      <div class="nav-section-label">Content</div>
      <a href="{{ route('admin.courses.index') }}" class="{{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
        <i class="fas fa-book"></i> Courses
        @php $pending = \App\Models\Course::where('status','pending')->count() @endphp
        @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
      </a>
      <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="fas fa-tags"></i> Categories
      </a>
      <a href="{{ route('admin.quizzes.index') }}" class="{{ request()->routeIs('admin.quizzes.*') ? 'active' : '' }}">
        <i class="fas fa-question-circle"></i> Quizzes
      </a>

      <div class="nav-section-label">Users</div>
      <a href="{{ route('admin.students.index') }}" class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
        <i class="fas fa-user-graduate"></i> Students
      </a>
      <a href="{{ route('admin.instructors.index') }}" class="{{ request()->routeIs('admin.instructors.*') ? 'active' : '' }}">
        <i class="fas fa-chalkboard-teacher"></i> Instructors
      </a>

      <div class="nav-section-label">Finance</div>
      <a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
        <i class="fas fa-credit-card"></i> Payments
      </a>
      <a href="{{ route('admin.subscriptions.index') }}" class="{{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
        <i class="fas fa-crown"></i> Subscriptions
      </a>
      <a href="{{ route('admin.plans.index') }}" class="{{ request()->routeIs('admin.plans.*') ? 'active' : '' }}">
        <i class="fas fa-layer-group"></i> Plans
      </a>

      <div class="nav-section-label">Reports</div>
      <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
        <i class="fas fa-chart-bar"></i> Reports
      </a>
      <a href="{{ route('admin.certificates.index') }}" class="{{ request()->routeIs('admin.certificates.*') ? 'active' : '' }}">
        <i class="fas fa-certificate"></i> Certificates
      </a>

      <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
      <i class="fas fa-star"></i> Student Reviews
      </a>

      <div class="nav-section-label">System</div>
      <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
        <i class="fas fa-cog"></i> Settings
      </a>
      <a href="{{ route('admin.profile') }}" class="{{ request()->routeIs('admin.profile') ? 'active' : '' }}">
        <i class="fas fa-user"></i> Profile
      </a>
      <form action="{{ route('logout') }}" method="POST" style="margin:0">
        @csrf
        <button type="submit" style="background:none;border:none;width:100%;text-align:left;cursor:pointer">
          <a href="#" onclick="this.closest('form').submit()" style="color:var(--gray-2);display:flex;align-items:center;gap:10px;padding:10px 20px;font-size:13.5px;font-weight:500;transition:var(--transition);">
            <i class="fas fa-sign-out-alt" style="width:18px;text-align:center"></i> Logout
          </a>
        </button>
      </form>
    </nav>
    <div class="sidebar-footer">
      <a href="{{ route('admin.profile') }}" class="sidebar-user">
        <img src="{{ auth()->user()->avatar_url }}" alt="avatar" class="avatar avatar-sm">
        <div>
          <div class="u-name">{{ auth()->user()->name }}</div>
          <div class="u-role">Administrator</div>
        </div>
      </a>
    </div>
  </aside>

  {{-- MAIN --}}
  <div class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
        <span class="page-title">@yield('title', 'Dashboard')</span>
      </div>
      <div class="topbar-right">
        {{-- Notifications --}}
        <div style="position:relative">
          <button class="topbar-icon-btn" id="notifBtn">
            <i class="fas fa-bell"></i>
            @if($notifCount > 0)<span class="notif-badge">{{ $notifCount }}</span>@endif
          </button>
          <div class="dropdown-menu-custom" id="notifDropdown">
            <div class="notif-head">
              <span>Notifications</span>
              <a href="#" style="font-size:12px;color:var(--primary)">Mark all read</a>
            </div>
            @forelse($authNotifications ?? [] as $n)
              <div class="notif-item unread" onclick="fetch('{{ route('student.notifications.read',$n->id) }}',{method:'POST',headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}})">
                <div class="notif-dot"></div>
                <div>
                  <div style="font-size:13px;font-weight:600">{{ $n->title }}</div>
                  <div style="font-size:12px;color:var(--gray)">{{ $n->message }}</div>
                  <div style="font-size:11px;color:var(--gray-2)">{{ $n->created_at->diffForHumans() }}</div>
                </div>
              </div>
            @empty
              <div style="padding:20px;text-align:center;color:var(--gray);font-size:13px">No new notifications</div>
            @endforelse
          </div>
        </div>
        <div style="display:flex;align-items:center;gap:8px">
          <img src="{{ auth()->user()->avatar_url }}" class="avatar avatar-sm" alt="">
          <span style="font-size:13px;font-weight:600;display:none" class="d-md-block">{{ auth()->user()->name }}</span>
        </div>
      </div>
    </header>

    {{-- Flash Messages --}}
    @if(session('success'))
      <div style="padding:12px 24px 0"><div class="alert alert-success alert-auto"><i class="fas fa-check-circle"></i> {{ session('success') }}</div></div>
    @endif
    @if(session('error'))
      <div style="padding:12px 24px 0"><div class="alert alert-danger alert-auto"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div></div>
    @endif

    @yield('content')
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
