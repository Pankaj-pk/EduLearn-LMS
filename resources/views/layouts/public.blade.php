<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Home') – {{ config('app.name') }}</title>
<meta name="description" content="@yield('meta_desc','EduLearn LMS - Learn Without Limits')">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

<style>
    /* ===== MOBILE MENU STYLES ===== */
    .mobile-menu-toggle {
        display: none;
        background: none;
        border: none;
        color: #fff;
        font-size: 28px;
        cursor: pointer;
        padding: 5px 10px;
        border-radius: 8px;
        transition: 0.3s;
    }
    .mobile-menu-toggle:hover {
        background: rgba(255,255,255,0.1);
    }
    
    @media (max-width: 991px) {
        .mobile-menu-toggle {
            display: block;
        }
        
        .pub-nav-links {
            display: none !important;
            flex-direction: column;
            width: 100%;
            padding: 15px 0;
            gap: 8px;
            border-top: 1px solid rgba(255,255,255,0.1);
            margin-top: 10px;
        }
        .pub-nav-links.open {
            display: flex !important;
        }
        .pub-nav-links a {
            padding: 10px 0;
            font-size: 15px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .pub-nav-links a:last-child {
            border-bottom: none;
        }
        
        .pub-nav-actions {
            display: none !important;
            flex-direction: column;
            width: 100%;
            gap: 8px;
            padding: 10px 0;
        }
        .pub-nav-actions.open {
            display: flex !important;
        }
        .pub-nav-actions .btn {
            width: 100%;
            text-align: center;
        }
        .pub-nav-actions .text-white {
            text-align: center;
        }
        
        /* Hide desktop user name on mobile */
        .pub-nav-actions .text-white {
            display: block;
        }
    }

    @media (max-width: 576px) {
        .pub-nav .nav-inner {
            padding: 0 12px;
        }
        .pub-nav-logo span {
            font-size: 1rem;
        }
        .mobile-menu-toggle {
            font-size: 24px;
        }
    }
</style>

@stack('styles')
</head>
<body style="background:#fff">

{{-- PUBLIC NAVBAR --}}
<nav class="pub-nav">
  <div class="nav-inner">
    <a href="{{ route('home') }}" class="pub-nav-logo">
      <div class="l-icon"><i class="fas fa-graduation-cap"></i></div>
      <span>Edu<em>Learn</em></span>
    </a>

    {{-- Mobile Hamburger Button --}}
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
        <i class="fas fa-bars"></i>
    </button>

    <div class="pub-nav-links" id="navLinks">
      <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
      <a href="{{ route('features') }}" class="{{ request()->routeIs('features') ? 'active' : '' }}">Features</a>
      <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'active' : '' }}">Pricing</a>
      <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
      <a href="{{ route('privacy') }}" class="{{ request()->routeIs('privacy') ? 'active' : '' }}">Privacy</a>
      <a href="{{ route('terms') }}" class="{{ request()->routeIs('terms') ? 'active' : '' }}">Terms</a>
    </div>

    <div class="pub-nav-actions" id="authActions">
      @auth
          <span class="text-white me-2 fw-semibold">
            Hi, {{ auth()->user()->name }}
          </span>
          <a href="{{ route(auth()->user()->role.'.dashboard') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-th-large"></i> Dashboard
          </a>
          <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
          </form>
      @else
        <a href="{{ route('login') }}" class="btn btn-sm" style="color:rgba(255,255,255,.8);text-decoration:none">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get Started Free</a>
      @endauth
    </div>
  </div>
</nav>

{{-- Flash Messages --}}
@if(session('success'))
<div class="container-pub" style="padding-top:16px">
  <div class="alert alert-success alert-auto"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
</div>
@endif
@if(session('error'))
<div class="container-pub" style="padding-top:16px">
  <div class="alert alert-danger alert-auto"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
</div>
@endif

@yield('content')

{{-- PUBLIC FOOTER --}}
<footer class="pub-footer">
  <div class="container-pub">
    <div class="row g-4">
      <div class="col-lg-4 col-md-6">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px">
          <div style="width:36px;height:36px;background:var(--primary);border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff"><i class="fas fa-graduation-cap"></i></div>
          <span style="color:#fff;font-size:1.1rem;font-weight:800">Edu<span style="color:#A78BFA">Learn</span></span>
        </div>
        <p style="font-size:13px;line-height:1.7;max-width:280px">The complete learning management system for modern education. Learn from experts, earn certificates.</p>
        <div style="display:flex;gap:10px;margin-top:16px">
          @foreach(['twitter','facebook','instagram','linkedin'] as $s)
          <a href="#" style="width:34px;height:34px;background:rgba(255,255,255,.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--gray-2);text-decoration:none;transition:var(--transition)" onmouseover="this.style.background='var(--primary)';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,.1)';this.style.color='var(--gray-2)'">
            <i class="fab fa-{{ $s }}" style="font-size:14px"></i>
          </a>
          @endforeach
        </div>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <h6>Platform</h6>
        <a href="{{ route('courses.index') }}">Browse Courses</a>
        <a href="{{ route('pricing') }}">Pricing</a>
        <a href="{{ route('features') }}">Features</a>
        <a href="{{ route('about') }}">About Us</a>
      </div>
      <div class="col-lg-2 col-md-3 col-6">
        <h6>Dashboards</h6>
        <a href="{{ route('student.dashboard') }}">Student Panel</a>
        <a href="{{ route('instructor.dashboard') }}">Instructor Panel</a>
        <a href="{{ route('admin.dashboard') }}">Admin Panel</a>
        <a href="{{ route('register') }}">Register Free</a>
      </div>
      <div class="col-lg-4 col-md-6">
        <h6>Contact</h6>
        <div style="font-size:13px;margin-bottom:8px"><i class="fas fa-envelope me-2" style="color:var(--primary)"></i>info@edulearn.com</div>
        <div style="font-size:13px;margin-bottom:8px"><i class="fas fa-phone me-2" style="color:var(--primary)"></i>+91 98765 43210</div>
        <div style="font-size:13px"><i class="fas fa-map-marker-alt me-2" style="color:var(--primary)"></i>New Delhi, India 110001</div>
      </div>
    </div>
    <div style="border-top:1px solid rgba(255,255,255,.08);margin-top:32px;padding-top:20px;text-align:center;font-size:13px">
      © {{ date('Y') }} EduLearn LMS. All rights reserved.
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
            toggleBtn.addEventListener('click', function() {
                // Toggle navigation links
                if (navLinks) {
                    navLinks.classList.toggle('open');
                }
                // Toggle auth actions
                if (authActions) {
                    authActions.classList.toggle('open');
                }

                // Change icon (bars ↔ times)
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

        // Close menu on window resize (desktop)
        window.addEventListener('resize', function() {
            if (window.innerWidth > 991) {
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