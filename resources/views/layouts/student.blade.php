<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
@php
    $siteName = \App\Models\Setting::get('site_name', 'EduLearn');
    $siteTagline = \App\Models\Setting::get('site_tagline', 'Learn Without Limits');
    $primaryColor = \App\Models\Setting::get('primary_color', '#6C3EF4');
    $secondaryColor = \App\Models\Setting::get('secondary_color', '#4A1FB8');
    $favicon = \App\Models\Setting::get('favicon');
    $logo = \App\Models\Setting::get('logo');
    $footerText = \App\Models\Setting::get('footer_text', '© 2026 EduLearn. All rights reserved.');
    $siteEmail = \App\Models\Setting::get('site_email', 'info@edulearn.com');
    $sitePhone = \App\Models\Setting::get('site_phone', '+91 98765 43210');
    $siteAddress = \App\Models\Setting::get('site_address', 'New Delhi, India 110001');
    
    $facebook = \App\Models\Setting::get('facebook');
    $twitter = \App\Models\Setting::get('twitter');
    $instagram = \App\Models\Setting::get('instagram');
    $linkedin = \App\Models\Setting::get('linkedin');
    $youtube = \App\Models\Setting::get('youtube');
    $github = \App\Models\Setting::get('github');
@endphp
    
    <title>@yield('title', 'Dashboard') – Student | {{ $siteName }}</title>
    
    {{-- 🔥 Favicon --}}
    @if($favicon)
        <link rel="icon" href="{{ asset('storage/' . $favicon) }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('storage/' . $favicon) }}" type="image/x-icon">
        <link rel="apple-touch-icon" href="{{ asset('storage/' . $favicon) }}">
    @else
        <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    @endif
    
    <meta name="theme-color" content="{{ $primaryColor }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <script>window.APP_URL = "{{ url('/') }}";</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Profile Dropdown Styles */
        .profile-dropdown {
            position: relative;
            cursor: pointer;
        }
        
        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 30px;
            transition: all 0.2s;
        }
        
        .profile-trigger:hover {
            background: rgba(108, 62, 244, 0.1);
        }
        
        .profile-trigger img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .profile-trigger span {
            font-size: 13px;
            font-weight: 600;
        }
        
        .profile-trigger i {
            font-size: 10px;
            color: #6c757d;
            transition: transform 0.2s;
        }
        
        .profile-trigger.active i {
            transform: rotate(180deg);
        }
        
        .profile-dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            min-width: 240px;
            z-index: 1060;
            display: none;
            margin-top: 10px;
            overflow: hidden;
        }
        
        .profile-dropdown-menu.show {
            display: block;
        }
        
        .profile-dropdown-header {
            padding: 16px;
            background: linear-gradient(135deg, #6C3EF4, #5328D4);
            color: #fff;
            text-align: center;
        }
        
        .profile-dropdown-header img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #fff;
            margin-bottom: 10px;
        }
        
        .profile-dropdown-header h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
        }
        
        .profile-dropdown-header p {
            margin: 5px 0 0;
            font-size: 11px;
            opacity: 0.8;
        }
        
        .profile-dropdown-items {
            padding: 8px 0;
        }
        
        .profile-dropdown-items a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #333;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 13px;
        }
        
        .profile-dropdown-items a:hover {
            background: #f8f9fa;
        }
        
        .profile-dropdown-items i {
            width: 20px;
            color: #6C3EF4;
        }
        
        .dropdown-divider {
            height: 1px;
            background: #e9ecef;
            margin: 8px 0;
        }
        
        /* Mobile responsive dropdown */
        @media (max-width: 768px) {
            .profile-dropdown-menu {
                position: fixed;
                top: auto;
                bottom: 0;
                left: 0;
                right: 0;
                width: 100%;
                border-radius: 20px 20px 0 0;
                margin-top: 0;
            }
            
            .profile-dropdown-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1055;
                display: none;
            }
        }
    </style>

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
                <a href="{{ route('student.dashboard') }}"
                    class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}"><i
                        class="fas fa-th-large"></i> Dashboard</a>
                <div class="nav-section-label">Learning</div>
                <a href="{{ route('student.courses.index') }}"
                    class="{{ request()->routeIs('student.courses.*') ? 'active' : '' }}"><i
                        class="fas fa-book-open"></i> My Courses</a>
                <a href="{{ route('courses.index') }}"
                    class="{{ request()->routeIs('courses.index') ? 'active' : '' }}"><i class="fas fa-search"></i>
                    Browse Courses</a>
                <a href="{{ route('student.wishlist.index') }}"
                    class="{{ request()->routeIs('student.wishlist.*') ? 'active' : '' }}"><i class="fas fa-heart"></i>
                    Wishlist</a>
                <div class="nav-section-label">Progress</div>
                <a href="{{ route('student.quizzes.index') }}"
                    class="{{ request()->routeIs('student.quizzes.*') ? 'active' : '' }}"><i
                        class="fas fa-question-circle"></i> Quizzes</a>
                <a href="{{ route('student.certificates.index') }}"
                    class="{{ request()->routeIs('student.certificates.*') ? 'active' : '' }}"><i
                        class="fas fa-certificate"></i> Certificates</a>
                <div class="nav-section-label">Account</div>
                <a href="{{ route('student.subscription.index') }}"
                    class="{{ request()->routeIs('student.subscription.*') ? 'active' : '' }}"><i
                        class="fas fa-crown"></i> Subscription</a>

                <a href="{{ route('student.invoices.index') }}"
                    class="{{ request()->routeIs('student.invoices.*') ? 'active' : '' }}">
                    <i class="fas fa-receipt"></i> Payments
                </a>

                <a href="{{ route('student.profile') }}"
                    class="{{ request()->routeIs('student.profile') ? 'active' : '' }}"><i class="fas fa-user"></i>
                    Profile</a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0" id="logoutForm">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit()"
                        style="display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--gray-2);text-decoration:none;font-size:13.5px;font-weight:500">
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
                    <span class="page-title">@yield('title', 'Dashboard')</span>
                </div>
                <div class="topbar-right">
                    <div style="position:relative">
                        <button class="topbar-icon-btn" id="notifBtn"><i class="fas fa-bell"></i>
                            @if (($notifCount ?? 0) > 0)
                                <span class="notif-badge">{{ $notifCount }}</span>
                            @endif
                        </button>
                        <div class="dropdown-menu-custom" id="notifDropdown">
                            <div class="notif-head d-flex justify-content-between align-items-center">
                                <span>Notifications</span>
                                @if (($notifCount ?? 0) > 0)
                                    <form action="{{ route('student.notifications.readAll') }}" method="POST"
                                        style="margin:0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-link text-primary p-0"
                                            style="font-size:12px; text-decoration:none;">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            @forelse($authNotifications ?? [] as $n)
                                <div class="notif-item {{ $n->is_read ? '' : 'unread' }}"
                                    data-id="{{ $n->id }}">
                                    @unless ($n->is_read)
                                        <div class="notif-dot"></div>
                                    @endunless
                                    <div>
                                        <div style="font-size:13px;font-weight:600">{{ $n->title }}</div>
                                        <div style="font-size:12px;color:var(--gray)">{{ $n->message }}</div>
                                        <div style="font-size:11px;color:var(--gray-2)">
                                            {{ $n->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            @empty
                                <div style="padding:20px;text-align:center;color:var(--gray);font-size:13px">No
                                    notifications</div>
                            @endforelse
                        </div>
                    </div>

                    <a href="{{ route('chat.index') }}" class="topbar-icon-btn" style="position:relative">
                        <i class="fas fa-comment-dots"></i>
                        <span id="chatUnreadBadge" class="notif-badge" style="display: none;"></span>
                    </a>

                    <script>
                        function checkUnreadMessages() {
                            fetch('{{ route('chat.unread') }}')
                                .then(response => response.json())
                                .then(data => {
                                    const badge = document.getElementById('chatUnreadBadge');
                                    if (data.unread_count > 0) {
                                        badge.textContent = data.unread_count > 9 ? '9+' : data.unread_count;
                                        badge.style.display = 'block';
                                    } else {
                                        badge.style.display = 'none';
                                    }
                                });
                        }
                        setInterval(checkUnreadMessages, 10000);
                        checkUnreadMessages();
                    </script>

                    <!-- Profile Dropdown -->
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="profile-trigger" id="profileTrigger">
                            <img src="{{ auth()->user()->avatar_url }}" alt="">
                            <span class="d-none d-md-block">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down"></i>
                        </div>
                        
                        <div class="profile-dropdown-menu" id="profileDropdownMenu">
                            <div class="profile-dropdown-header">
                                <img src="{{ auth()->user()->avatar_url }}" alt="">
                                <h6>{{ auth()->user()->name }}</h6>
                                <p>{{ auth()->user()->email }}</p>
                            </div>
                            <div class="profile-dropdown-items">
                                <a href="{{ route('student.profile') }}">
                                    <i class="fas fa-user-circle"></i> My Profile
                                </a>
                                <a href="{{ route('student.subscription.index') }}">
                                    <i class="fas fa-crown"></i> Subscription
                                </a>
                                <a href="{{ route('student.invoices.index') }}">
                                    <i class="fas fa-receipt"></i> Payments
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="{{ route('chat.index') }}">
                                    <i class="fas fa-comments"></i> Messages
                                    <span id="chatUnreadBadgeSmall" style="margin-left: auto; font-size: 10px;"></span>
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST" id="logoutFormDropdown">
                                    @csrf
                                    <a href="#" onclick="event.preventDefault(); document.getElementById('logoutFormDropdown').submit();" style="color: #dc3545;">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>

                    <script>
                        // Profile Dropdown Toggle
                        const profileTrigger = document.getElementById('profileTrigger');
                        const profileDropdownMenu = document.getElementById('profileDropdownMenu');

                        if (profileTrigger && profileDropdownMenu) {
                            profileTrigger.addEventListener('click', function(e) {
                                e.stopPropagation();
                                profileDropdownMenu.classList.toggle('show');
                                profileTrigger.classList.toggle('active');
                            });

                            // Close dropdown when clicking outside
                            document.addEventListener('click', function(e) {
                                if (!profileTrigger.contains(e.target) && !profileDropdownMenu.contains(e.target)) {
                                    profileDropdownMenu.classList.remove('show');
                                    profileTrigger.classList.remove('active');
                                }
                            });
                        }

                        // Update chat badge in dropdown
                        function updateChatBadgeInDropdown() {
                            fetch('{{ route('chat.unread') }}')
                                .then(response => response.json())
                                .then(data => {
                                    const badgeSmall = document.getElementById('chatUnreadBadgeSmall');
                                    if (badgeSmall && data.unread_count > 0) {
                                        badgeSmall.textContent = '🔴 ' + (data.unread_count > 9 ? '9+' : data.unread_count);
                                        badgeSmall.style.color = '#dc3545';
                                    } else if (badgeSmall) {
                                        badgeSmall.textContent = '';
                                    }
                                });
                        }
                        setInterval(updateChatBadgeInDropdown, 10000);
                        updateChatBadgeInDropdown();
                    </script>

                </div>
            </header>
            @if (session('success'))
                <div style="padding:12px 24px 0">
                    <div class="alert alert-success alert-auto"><i class="fas fa-check-circle"></i>
                        {{ session('success') }}</div>
                </div>
            @endif
            @if (session('error'))
                <div style="padding:12px 24px 0">
                    <div class="alert alert-danger alert-auto"><i class="fas fa-exclamation-circle"></i>
                        {{ session('error') }}</div>
                </div>
            @endif
            @if (session('info'))
                <div style="padding:12px 24px 0">
                    <div class="alert alert-info alert-auto"><i class="fas fa-info-circle"></i> {{ session('info') }}
                    </div>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    
    <script>
        $(document).ready(function() {
            // Mark single notification as read when clicked (AJAX)
            $('.notif-item').click(function(e) {
                var $item = $(this);
                var id = $item.data('id');
                if (id && $item.hasClass('unread')) {
                    $.ajax({
                        url: '{{ url('/student/notifications/read') }}/' + id,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            _method: 'POST'
                        },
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
    
    @stack('scripts')
    @include('partials.call-listener')

</body>

</html>