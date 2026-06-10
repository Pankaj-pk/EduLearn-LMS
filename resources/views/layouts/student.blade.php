<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Dashboard') – Student | {{ config('app.name') }}</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
  @stack('styles')
</head>

<body>
  <div id="sidebarOverlay" class="overlay"></div>
  <div class="layout-wrapper">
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
        <div class="nav-section-label">Overview</div>
        <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Dashboard</a>
        <div class="nav-section-label">Learning</div>
        <a href="{{ route('student.courses.index') }}" class="{{ request()->routeIs('student.courses.*') ? 'active' : '' }}"><i class="fas fa-book-open"></i> My Courses</a>
        <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.index') ? 'active' : '' }}"><i class="fas fa-search"></i> Browse Courses</a>
        <a href="{{ route('student.wishlist.index') }}" class="{{ request()->routeIs('student.wishlist.*') ? 'active' : '' }}"><i class="fas fa-heart"></i> Wishlist</a>
        <div class="nav-section-label">Progress</div>
        <a href="{{ route('student.quizzes.index') }}" class="{{ request()->routeIs('student.quizzes.*') ? 'active' : '' }}"><i class="fas fa-question-circle"></i> Quizzes</a>
        <a href="{{ route('student.certificates.index') }}" class="{{ request()->routeIs('student.certificates.*') ? 'active' : '' }}"><i class="fas fa-certificate"></i> Certificates</a>
        <div class="nav-section-label">Account</div>
        <a href="{{ route('student.subscription.index') }}" class="{{ request()->routeIs('student.subscription.*') ? 'active' : '' }}"><i class="fas fa-crown"></i> Subscription</a>
        <a href="{{ route('student.profile') }}" class="{{ request()->routeIs('student.profile') ? 'active' : '' }}"><i class="fas fa-user"></i> Profile</a>
        <form action="{{ route('logout') }}" method="POST" style="margin:0">@csrf
          <a href="#" onclick="this.closest('form').submit()" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--gray-2);text-decoration:none;font-size:13.5px;font-weight:500">
            <i class="fas fa-sign-out-alt" style="width:18px;text-align:center"></i> Logout
          </a>
        </form>
      </nav>
      <div class="sidebar-footer">
        <a href="{{ route('student.profile') }}" class="sidebar-user">
          <img src="{{ auth()->user()->avatar_url }}" alt="" class="avatar avatar-sm">
          <div>
            <div class="u-name">{{ auth()->user()->name }}</div>
            <div class="u-role">Student</div>
          </div>
        </a>
      </div>
    </aside>
    <div class="main-content">
      <header class="topbar">
        <div class="topbar-left">
          <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
          <span class="page-title">@yield('title','Dashboard')</span>
        </div>
        <div class="topbar-right">
          <div style="position:relative">
            <button class="topbar-icon-btn" id="notifBtn"><i class="fas fa-bell"></i>
              @if(($notifCount ?? 0) > 0)<span class="notif-badge">{{ $notifCount }}</span>@endif
            </button>
            <div class="dropdown-menu-custom" id="notifDropdown">
              <div class="notif-head"><span>Notifications</span>
                <form action="{{ route('student.notifications.readAll') }}" method="POST" style="margin:0">@csrf<button type="submit" style="background:none;border:none;font-size:12px;color:var(--primary);cursor:pointer">Mark all read</button></form>
              </div>
              @forelse($authNotifications ?? [] as $n)
              <div class="notif-item {{ $n->is_read ? '' : 'unread' }}">
                @unless($n->is_read)<div class="notif-dot"></div>@endunless
                <div>
                  <div style="font-size:13px;font-weight:600">{{ $n->title }}</div>
                  <div style="font-size:12px;color:var(--gray)">{{ $n->message }}</div>
                  <div style="font-size:11px;color:var(--gray-2)">{{ $n->created_at->diffForHumans() }}</div>
                </div>
              </div>
              @empty
              <div style="padding:20px;text-align:center;color:var(--gray);font-size:13px">No notifications</div>
              @endforelse
            </div>
          </div>
          <img src="{{ auth()->user()->avatar_url }}" class="avatar avatar-sm" alt="">
          <span style="font-size:13px;font-weight:600" class="d-none d-md-block">{{ auth()->user()->name }}</span>
        </div>
      </header>
      @if(session('success'))<div style="padding:12px 24px 0">
        <div class="alert alert-success alert-auto"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
      </div>@endif
      @if(session('error'))<div style="padding:12px 24px 0">
        <div class="alert alert-danger alert-auto"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
      </div>@endif
      @if(session('info'))<div style="padding:12px 24px 0">
        <div class="alert alert-info alert-auto"><i class="fas fa-info-circle"></i> {{ session('info') }}</div>
      </div>@endif
      @yield('content')
    </div>
  </div>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('assets/js/app.js') }}"></script>
  @stack('scripts')
</body>

</html>

