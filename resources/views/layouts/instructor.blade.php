<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') – Instructor | {{ config('app.name') }}</title>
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
      <a href="{{ route('instructor.dashboard') }}" class="{{ request()->routeIs('instructor.dashboard') ? 'active' : '' }}"><i class="fas fa-th-large"></i> Dashboard</a>

      <div class="nav-section-label">Content</div>
      <a href="{{ route('instructor.courses.index') }}" class="{{ request()->routeIs('instructor.courses.*') ? 'active' : '' }}"><i class="fas fa-book"></i> My Courses</a>
      <a href="{{ route('instructor.courses.create') }}" class="{{ request()->routeIs('instructor.courses.create') ? 'active' : '' }}"><i class="fas fa-plus-circle"></i> Add Course</a>
      <a href="{{ route('instructor.quizzes.index') }}" class="{{ request()->routeIs('instructor.quizzes.*') ? 'active' : '' }}"><i class="fas fa-question-circle"></i> Quizzes</a>

      <div class="nav-section-label">Students</div>
      <a href="{{ route('instructor.students.index') }}" class="{{ request()->routeIs('instructor.students.*') ? 'active' : '' }}"><i class="fas fa-users"></i> My Students</a>

      <div class="nav-section-label">Finance</div>
      <a href="{{ route('instructor.earnings.index') }}" class="{{ request()->routeIs('instructor.earnings.*') ? 'active' : '' }}"><i class="fas fa-rupee-sign"></i> Earnings</a>

      <div class="nav-section-label">Account</div>
      <a href="{{ route('instructor.profile') }}" class="{{ request()->routeIs('instructor.profile') ? 'active' : '' }}"><i class="fas fa-user"></i> Profile</a>
      <form action="{{ route('logout') }}" method="POST" style="margin:0">@csrf
        <a href="#" onclick="this.closest('form').submit()" style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--gray-2);text-decoration:none;font-size:13.5px;font-weight:500;transition:var(--transition)">
          <i class="fas fa-sign-out-alt" style="width:18px;text-align:center"></i> Logout
        </a>
      </form>
    </nav>
    <div class="sidebar-footer">
      <a href="{{ route('instructor.profile') }}" class="sidebar-user">
        <img src="{{ auth()->user()->avatar_url }}" alt="" class="avatar avatar-sm">
        <div><div class="u-name">{{ auth()->user()->name }}</div><div class="u-role">Instructor</div></div>
      </a>
    </div>
  </aside>
  <div class="main-content">
    <header class="topbar">
      <div class="topbar-left">
        <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
        <span class="page-title">@yield('title', 'Dashboard')</span>
      </div>
      <div class="topbar-right">
<div style="position:relative">
  <button class="topbar-icon-btn" id="notifBtn"><i class="fas fa-bell"></i>
    @if(($notifCount ?? 0) > 0)<span class="notif-badge">{{ $notifCount }}</span>@endif
  </button>
  <div class="dropdown-menu-custom" id="notifDropdown">
    <div class="notif-head d-flex justify-content-between align-items-center">
      <span>Notifications</span>
      @if(($notifCount ?? 0) > 0)
      <form action="{{ route('instructor.notifications.readAll') }}" method="POST" style="margin:0">
        @csrf
        <button type="submit" class="btn btn-sm btn-link text-primary p-0" style="font-size:12px; text-decoration:none;">Mark all read</button>
      </form>
      @endif
    </div>
    @forelse($authNotifications ?? [] as $n)
      <div class="notif-item {{ $n->is_read ? '' : 'unread' }}" data-id="{{ $n->id }}">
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
      </div>
    </header>
    @if(session('success'))<div style="padding:12px 24px 0"><div class="alert alert-success alert-auto"><i class="fas fa-check-circle"></i> {{ session('success') }}</div></div>@endif
    @if(session('error'))<div style="padding:12px 24px 0"><div class="alert alert-danger alert-auto"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div></div>@endif
    @yield('content')
  </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
@stack('scripts')


<script>
$(document).ready(function() {
    // Mark single notification as read when clicked (AJAX)
    $('.notif-item').click(function(e) {
        var $item = $(this);
        var id = $item.data('id');
        if (id && $item.hasClass('unread')) {
            $.ajax({
                url: '{{ url("/instructor/notifications/read") }}/' + id,
                type: 'POST',
                data: {_token: '{{ csrf_token() }}', _method: 'POST'},
                success: function() {
                    $item.removeClass('unread');
                    $item.find('.notif-dot').remove();
                    // Decrease badge count
                    var badge = $('.notif-badge');
                    if (badge.length) {
                        var count = parseInt(badge.text()) - 1;
                        if (count > 0) badge.text(count);
                        else badge.remove();
                    }
                }
            });
        }
    });
});
</script>
</body>
</html>
