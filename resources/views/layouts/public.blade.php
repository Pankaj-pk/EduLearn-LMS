<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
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

<title>@yield('title','Home') – {{ $siteName }}</title>
<meta name="description" content="@yield('meta_desc', $siteTagline)">

@if($favicon)
    <link rel="icon" href="{{ asset('storage/' . $favicon) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('storage/' . $favicon) }}" type="image/x-icon">
@else
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
@endif

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
    :root {
        --primary: {{ $primaryColor }};
        --secondary: {{ $secondaryColor }};
    }
    
    /* ===== NAVBAR STYLES ===== */
    .pub-nav {
        background: rgb(15, 23, 42);
        padding: 10px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 15px rgba(0,0,0,0.1);
    }
    
    .nav-inner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 16px;
        gap: 10px;
        flex-wrap: wrap;
    }
    
    /* ===== LOGO ===== */
    .pub-nav-logo {
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        flex-shrink: 0;
    }
    
    .pub-nav-logo img {
        height: 38px;
        width: auto;
        max-height: 38px;
        object-fit: contain;
        display: block;
        border-radius: 50%;
    }
    
    .pub-nav-logo .logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }
    
    .pub-nav-logo .logo-name {
        font-size: 1.1rem;
        font-weight: 800;
        color: #fff;
    }
    
    .pub-nav-logo .logo-tagline {
        font-size: 8px;
        color: rgba(255,255,255,0.7);
        letter-spacing: 0.5px;
    }
    
    /* ===== NAV LINKS ===== */
    .pub-nav-links {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    
    .pub-nav-links a {
        color: rgba(255,255,255,0.85);
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .pub-nav-links a:hover {
        background: rgba(255,255,255,0.12);
        color: #fff;
    }
    
    .pub-nav-links a.active {
        background: rgba(255,255,255,0.18);
        color: #fff;
    }
    
    /* ===== AUTH ACTIONS ===== */
    .pub-nav-actions {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
        flex-wrap: wrap;
    }
    
    .pub-nav-actions .btn-login {
        color: rgba(255,255,255,0.85);
        text-decoration: none;
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 13px;
        transition: all 0.3s ease;
    }
    
    .pub-nav-actions .btn-login:hover {
        background: rgba(255,255,255,0.1);
        color: #fff;
    }
    
    .pub-nav-actions .btn-signup {
        background: #fff;
        color: {{ $primaryColor }};
        padding: 6px 16px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .pub-nav-actions .btn-signup:hover {
        background: rgba(255,255,255,0.9);
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    
    .pub-nav-actions .btn-dashboard {
        background: rgba(255,255,255,0.15);
        color: #fff;
        padding: 6px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 500;
        font-size: 13px;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .pub-nav-actions .btn-dashboard:hover {
        background: rgba(255,255,255,0.25);
    }
    
    .pub-nav-actions .btn-logout {
        background: rgba(220,53,69,0.2);
        color: #ff6b6b;
        border: none;
        padding: 6px 14px;
        border-radius: 6px;
        font-weight: 500;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }
    
    .pub-nav-actions .btn-logout:hover {
        background: rgba(220,53,69,0.35);
    }
    
    .pub-nav-actions .user-name {
        color: rgba(255,255,255,0.9);
        font-weight: 600;
        font-size: 13px;
        white-space: nowrap;
    }
    
    /* ===== MOBILE TOGGLE ===== */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        color: #fff;
        font-size: 22px;
        cursor: pointer;
        padding: 4px 10px;
        border-radius: 6px;
        transition: all 0.3s ease;
    }
    
    .mobile-menu-toggle:hover {
        background: rgba(255,255,255,0.1);
    }
    
    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .mobile-menu-toggle {
            display: block;
        }
        
        .pub-nav-links {
            display: none !important;
            flex-direction: column;
            width: 100%;
            padding: 12px 0;
            gap: 2px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 10px;
            order: 3;
        }
        
        .pub-nav-links.open {
            display: flex !important;
        }
        
        .pub-nav-links a {
            width: 100%;
            padding: 10px 14px;
            border-radius: 6px;
            font-size: 14px;
            text-align: left;
        }
        
        .pub-nav-actions {
            display: none !important;
            flex-direction: column;
            width: 100%;
            gap: 6px;
            padding: 10px 0;
            border-top: 1px solid rgba(255,255,255,0.08);
            order: 4;
        }
        
        .pub-nav-actions.open {
            display: flex !important;
        }
        
        .pub-nav-actions .btn-login,
        .pub-nav-actions .btn-signup,
        .pub-nav-actions .btn-dashboard,
        .pub-nav-actions .btn-logout {
            width: 100%;
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }
        
        .pub-nav-actions .user-name {
            text-align: center;
            padding: 5px 0;
            width: 100%;
        }
        
        .nav-inner {
            flex-wrap: wrap;
            padding: 0 12px;
        }
    }
    
    @media (max-width: 576px) {
        .pub-nav {
            padding: 8px 0;
        }
        
        .pub-nav-logo img {
            height: 30px;
            max-height: 30px;
        }
        
        .pub-nav-logo .logo-name {
            font-size: 0.9rem;
        }
        
        .pub-nav-logo .logo-tagline {
            font-size: 7px;
        }
        
        .pub-nav-logo .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .mobile-menu-toggle {
            font-size: 18px;
            padding: 4px 8px;
        }
    }
    
    /* ===== RESPONSIVE FOOTER ===== */
    .pub-footer {
        padding: 40px 0 20px;
        margin-top: 30px;
    }
    
    .pub-footer .container-pub {
        padding: 0 16px;
    }
    
    @media (max-width: 768px) {
        .pub-footer .row > div {
            margin-bottom: 24px;
        }
        .pub-footer .row > div:last-child {
            margin-bottom: 0;
        }
        .pub-footer .row {
            gap: 8px;
        }
    }
    
    @media (max-width: 576px) {
        .pub-footer {
            padding: 30px 0 16px;
        }
        .pub-footer h6 {
            font-size: 14px;
        }
        .pub-footer a,
        .pub-footer p {
            font-size: 12px !important;
        }
        .pub-footer .container-pub {
            padding: 0 12px;
        }
    }
    
    /* ===== FLASH MESSAGES ===== */
    .container-pub .alert {
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 14px;
    }
    
    @media (max-width: 576px) {
        .container-pub .alert {
            font-size: 12px;
            padding: 10px 12px;
        }
    }
</style>

@stack('styles')
</head>
<body style="background:#fff">

{{-- ===== PUBLIC NAVBAR ===== --}}
<nav class="pub-nav">
  <div class="nav-inner">
     
    {{-- Logo --}}
    <a href="{{ route('home') }}" class="pub-nav-logo">
      @if($logo)
        <img src="{{ asset('storage/' . $logo) }}" alt="{{ $siteName }}">
        <div class="logo-text">
            <span class="logo-name">{{ $siteName }}</span>
            <span class="logo-tagline">{{ $siteTagline }}</span>
        </div>
      @else
        <div style="background:{{ $primaryColor }}; width:36px; height:36px; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:18px; flex-shrink:0;">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="logo-text">
            <span class="logo-name">{{ $siteName }}</span>
            <span class="logo-tagline">{{ $siteTagline }}</span>
        </div>
      @endif
    </a>

    {{-- Mobile Hamburger --}}
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
        <i class="fas fa-bars"></i>
    </button>

    {{-- Nav Links --}}
    <div class="pub-nav-links" id="navLinks">
      <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
      <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.index') ? 'active' : '' }}">Category</a>
      <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Pricing</a>
      <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
      <a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'active' : '' }}">Privacy</a>
      <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'active' : '' }}">Terms</a>
    </div>

    {{-- Auth Actions --}}
    <div class="pub-nav-actions" id="authActions">
      @auth
          <span class="user-name"><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</span>
          <a href="{{ route(auth()->user()->role.'.dashboard') }}" class="btn-dashboard">
              <i class="fas fa-th-large"></i> Dashboard
          </a>
          <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
          </form>
      @else
        <a href="{{ route('login') }}" class="btn-login"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="{{ route('register') }}" class="btn-signup"><i class="fas fa-user-plus"></i> Get Started</a>
      @endauth
    </div>
    
  </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
<div class="container-pub" style="padding-top:16px; max-width:1200px; margin:0 auto; padding:0 16px;">
  <div class="alert alert-success alert-auto"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
</div>
@endif
@if(session('error'))
<div class="container-pub" style="padding-top:16px; max-width:1200px; margin:0 auto; padding:0 16px;">
  <div class="alert alert-danger alert-auto"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
</div>
@endif

@yield('content')

{{-- ===== PUBLIC FOOTER ===== --}}
<footer class="pub-footer" style="background:#1a1a2e; color:rgba(255,255,255,0.8); padding:40px 0 20px; margin-top:30px;">
  <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 16px;">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
          @if($logo)
            <img src="{{ asset('storage/' . $logo) }}" alt="{{ $siteName }}" style="height:30px; width:auto; border-radius: 50%;">
          @else
            <div style="width:32px;height:32px;background:{{ $primaryColor }};border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;flex-shrink:0;">
              <i class="fas fa-graduation-cap" style="font-size:14px;"></i>
            </div>
          @endif
          <span style="color:#fff;font-size:1rem;font-weight:800">{{ $siteName }}</span>
        </div>
        <p style="font-size:13px;line-height:1.7;max-width:280px">{{ $siteTagline }}</p>
        <div style="display:flex;gap:8px;margin-top:14px;flex-wrap:wrap;">
          @if($facebook)
            <a href="{{ $facebook }}" target="_blank" style="width:32px;height:32px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s ease;" onmouseover="this.style.background='{{ $primaryColor }}';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='rgba(255,255,255,0.6)'">
              <i class="fab fa-facebook-f" style="font-size:13px"></i>
            </a>
          @endif
          @if($twitter)
            <a href="{{ $twitter }}" target="_blank" style="width:32px;height:32px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s ease;" onmouseover="this.style.background='{{ $primaryColor }}';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='rgba(255,255,255,0.6)'">
              <i class="fab fa-twitter" style="font-size:13px"></i>
            </a>
          @endif
          @if($instagram)
            <a href="{{ $instagram }}" target="_blank" style="width:32px;height:32px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s ease;" onmouseover="this.style.background='{{ $primaryColor }}';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='rgba(255,255,255,0.6)'">
              <i class="fab fa-instagram" style="font-size:13px"></i>
            </a>
          @endif
          @if($linkedin)
            <a href="{{ $linkedin }}" target="_blank" style="width:32px;height:32px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s ease;" onmouseover="this.style.background='{{ $primaryColor }}';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='rgba(255,255,255,0.6)'">
              <i class="fab fa-linkedin-in" style="font-size:13px"></i>
            </a>
          @endif
          @if($youtube)
            <a href="{{ $youtube }}" target="_blank" style="width:32px;height:32px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s ease;" onmouseover="this.style.background='{{ $primaryColor }}';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='rgba(255,255,255,0.6)'">
              <i class="fab fa-youtube" style="font-size:13px"></i>
            </a>
          @endif
          @if($github)
            <a href="{{ $github }}" target="_blank" style="width:32px;height:32px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.6);text-decoration:none;transition:all 0.3s ease;" onmouseover="this.style.background='{{ $primaryColor }}';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='rgba(255,255,255,0.6)'">
              <i class="fab fa-github" style="font-size:13px"></i>
            </a>
          @endif
        </div>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <h6 style="color:#fff; font-weight:700; margin-bottom:12px; font-size:14px;">Platform</h6>
        <a href="{{ route('courses.index') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Browse Courses</a>
        <a href="{{ route('pricing') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Pricing</a>
        <a href="{{ route('about') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">About Us</a>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <h6 style="color:#fff; font-weight:700; margin-bottom:12px; font-size:14px;">Dashboards</h6>
        <a href="{{ route('student.dashboard') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Student Panel</a>
        <a href="{{ route('instructor.dashboard') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Instructor Panel</a>
        <a href="{{ route('admin.dashboard') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Admin Panel</a>
        <a href="{{ route('register') }}" style="color:rgba(255,255,255,0.6);text-decoration:none;display:block;padding:4px 0;font-size:13px;transition:0.3s;" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,0.6)'">Register Free</a>
      </div>
      <div class="col-lg-4 col-md-6">
        <h6 style="color:#fff; font-weight:700; margin-bottom:12px; font-size:14px;">Contact</h6>
        <div style="font-size:13px;margin-bottom:8px">
          <i class="fas fa-envelope me-2" style="color:{{ $primaryColor }}"></i>{{ $siteEmail }}
        </div>
        <div style="font-size:13px;margin-bottom:8px">
          <i class="fas fa-phone me-2" style="color:{{ $primaryColor }}"></i>{{ $sitePhone }}
        </div>
        <div style="font-size:13px">
          <i class="fas fa-map-marker-alt me-2" style="color:{{ $primaryColor }}"></i>{{ $siteAddress }}
        </div>
      </div>
    </div>
    <div style="border-top:1px solid rgba(255,255,255,.08);margin-top:28px;padding-top:16px;text-align:center;font-size:12px;color:rgba(255,255,255,0.4);">
      {{ $footerText }}
    </div>
  </div>
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>

{{-- MOBILE MENU TOGGLE SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('mobileMenuToggle');
        const navLinks = document.getElementById('navLinks');
        const authActions = document.getElementById('authActions');

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                
                if (navLinks) {
                    navLinks.classList.toggle('open');
                }
                if (authActions) {
                    authActions.classList.toggle('open');
                }

                const icon = this.querySelector('i');
                if (icon) {
                    if (navLinks && navLinks.classList.contains('open')) {
                        icon.className = 'fas fa-times';
                    } else {
                        icon.className = 'fas fa-bars';
                    }
                }
            });
        }

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            const nav = document.querySelector('.pub-nav');
            if (nav && !nav.contains(e.target)) {
                if (navLinks) navLinks.classList.remove('open');
                if (authActions) authActions.classList.remove('open');
                const icon = document.querySelector('.mobile-menu-toggle i');
                if (icon) icon.className = 'fas fa-bars';
            }
        });

        // Close menu on resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 992) {
                if (navLinks) navLinks.classList.remove('open');
                if (authActions) authActions.classList.remove('open');
                const icon = document.querySelector('.mobile-menu-toggle i');
                if (icon) icon.className = 'fas fa-bars';
            }
        });
    });
</script>

@stack('scripts')
</body>
</html>