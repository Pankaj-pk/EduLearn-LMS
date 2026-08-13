@extends('layouts.public')
@section('title', 'Features')
@section('content')

<style>
    .features-hero {
        background: linear-gradient(135deg, var(--dark), #2D1B69);
        padding: 80px 0 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .features-hero::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(167, 139, 250, 0.08), transparent 70%);
        border-radius: 50%;
    }
    .features-hero h1 {
        color: #fff;
        font-size: 2.8rem;
        font-weight: 900;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }
    .features-hero h1 span {
        color: #A78BFA;
    }
    .features-hero p {
        color: rgba(255, 255, 255, .75);
        font-size: 1.1rem;
        position: relative;
        z-index: 1;
    }

    /* Feature Card */
    .feature-card {
        background: #fff;
        border-radius: 20px;
        padding: 32px 24px;
        height: 100%;
        transition: all 0.3s ease;
        border: 1px solid #e9ecef;
        position: relative;
        overflow: hidden;
        cursor: default;
    }
    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(108, 62, 244, 0.12);
        border-color: #6C3EF4;
    }
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #6C3EF4, #A78BFA);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .feature-card:hover::before {
        opacity: 1;
    }

    .feature-icon {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 16px;
        color: #fff;
        flex-shrink: 0;
    }
    .feature-icon.purple { background: linear-gradient(135deg, #6C3EF4, #5328D4); }
    .feature-icon.blue { background: linear-gradient(135deg, #2196F3, #1976D2); }
    .feature-icon.green { background: linear-gradient(135deg, #4CAF50, #388E3C); }
    .feature-icon.orange { background: linear-gradient(135deg, #FF9800, #F57C00); }
    .feature-icon.red { background: linear-gradient(135deg, #EF5350, #C62828); }
    .feature-icon.teal { background: linear-gradient(135deg, #26A69A, #00695C); }
    .feature-icon.indigo { background: linear-gradient(135deg, #5C6BC0, #283593); }
    .feature-icon.pink { background: linear-gradient(135deg, #EC407A, #880E4F); }

    .feature-card h5 {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    .feature-card p {
        color: #6c757d;
        font-size: 13.5px;
        line-height: 1.7;
        margin: 0;
    }

    .feature-tag {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 3px 10px;
        border-radius: 20px;
        margin-top: 12px;
        background: #f0ecff;
        color: #6C3EF4;
    }

    /* Stats Section */
    .stats-section {
        background: #f8f7ff;
        padding: 60px 0;
        border-top: 1px solid #e9ecef;
    }
    .stat-item {
        text-align: center;
    }
    .stat-number {
        font-size: 2.5rem;
        font-weight: 900;
        color: #6C3EF4;
        line-height: 1.2;
    }
    .stat-label {
        font-size: 14px;
        color: #6c757d;
        margin-top: 4px;
    }

    /* CTA Section */
    .features-cta {
        background: linear-gradient(135deg, #6C3EF4, #5328D4);
        padding: 60px 0;
        text-align: center;
        color: #fff;
    }
    .features-cta h2 {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 16px;
    }
    .features-cta p {
        opacity: 0.85;
        font-size: 1.05rem;
        margin-bottom: 28px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }
    .features-cta .btn-white {
        background: #fff;
        color: #6C3EF4;
        border: none;
        padding: 12px 36px;
        border-radius: 30px;
        font-weight: 700;
        transition: all 0.3s ease;
    }
    .features-cta .btn-white:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
</style>

{{-- Hero Section --}}
<div class="features-hero">
    <div class="container-pub">
        <h1>Platform <span>Features</span></h1>
        <p>Everything you need for a complete learning experience</p>
        <div style="margin-top: 24px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; position: relative; z-index: 1;">
            <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-book me-2"></i> Browse Courses
            </a>
            <a href="{{ route('pricing') }}" class="btn btn-outline-light btn-sm">
                <i class="fas fa-crown me-2"></i> View Pricing
            </a>
        </div>
    </div>
</div>

{{-- Features Grid --}}
<div class="container-pub" style="padding:60px 0">
    <div style="text-align:center; margin-bottom:48px;">
        <span style="display:inline-block; background:#f0ecff; color:#6C3EF4; font-size:12px; font-weight:700; padding:4px 16px; border-radius:20px; text-transform:uppercase; letter-spacing:1px;">
            Why Choose EduLearn
        </span>
        <h2 style="font-size:2rem; font-weight:900; margin-top:12px; color:#1a1a2e;">
            Built for <span style="color:#6C3EF4;">Modern Learning</span>
        </h2>
        <p style="color:#6c757d; max-width:560px; margin:8px auto 0;">
            All the tools you need to create, manage, and deliver exceptional online courses.
        </p>
    </div>

    <div class="row g-4">
        @foreach([
            ['fas fa-play-circle', 'purple', 'Video Learning', 'HD video lessons with support for YouTube, Vimeo, and direct uploads. Built-in progress tracking.', '#'],
            ['fas fa-file-pdf', 'red', 'PDF Lessons', 'Upload and display PDF course materials directly in the browser with a built-in viewer.', '#'],
            ['fas fa-question-circle', 'blue', 'Smart Quizzes', 'MCQ quizzes with timers, multiple attempts, auto-grading, and detailed result reviews.', '#'],
            ['fas fa-certificate', 'orange', 'Certificates', 'Auto-generated verifiable certificates with unique IDs upon course completion.', '#'],
            ['fas fa-chart-line', 'green', 'Progress Tracking', 'Real-time lesson-by-lesson progress bars and course completion percentage.', '#'],
            ['fas fa-crown', 'teal', 'Subscriptions', 'Monthly, yearly, and lifetime subscription plans for unlimited course access.', route('pricing')],
            ['fas fa-credit-card', 'indigo', 'Payments', 'Integrated Stripe for secure course and subscription payments.', '#'],
            ['fas fa-users', 'blue', 'Role-Based Access', 'Separate dashboards for Admins, Instructors, and Students with role-specific features.', '#'],
            ['fas fa-heart', 'pink', 'Wishlist', 'Students can save courses to wishlist and access them later easily.', '#'],
            ['fas fa-comment-dots', 'teal', 'Live Chat', 'Real-time messaging between students, instructors, and support team.', route('chat.index')],
            ['fas fa-download', 'purple', 'Course Downloads', 'Download course materials and study offline at your convenience.', '#'],
            ['fas fa-shield-alt', 'green', 'Secure Platform', 'SSL encrypted, secure payments with Stripe, and data protection.', '#'],
        ] as [$icon, $color, $title, $desc, $link])
        <div class="col-md-6 col-lg-4">
            <div class="feature-card">
                <div class="feature-icon {{ $color }}">
                    <i class="{{ $icon }}"></i>
                </div>
                <h5>{{ $title }}</h5>
                <p>{{ $desc }}</p>
                @if($link && $link != '#')
                    <a href="{{ $link }}" class="feature-tag">
                        <i class="fas fa-arrow-right me-1"></i> Learn More
                    </a>
                @else
                    <span class="feature-tag">Available Now</span>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- Stats Section --}}
<div class="stats-section">
    <div class="container-pub">
        <div class="row g-4">
            <div class="col-md-3 col-6 stat-item">
                <div class="stat-number">1,200+</div>
                <div class="stat-label">Expert-Led Courses</div>
            </div>
            <div class="col-md-3 col-6 stat-item">
                <div class="stat-number">50,000+</div>
                <div class="stat-label">Active Students</div>
            </div>
            <div class="col-md-3 col-6 stat-item">
                <div class="stat-number">98%</div>
                <div class="stat-label">Satisfaction Rate</div>
            </div>
            <div class="col-md-3 col-6 stat-item">
                <div class="stat-number">100+</div>
                <div class="stat-label">Expert Instructors</div>
            </div>
        </div>
    </div>
</div>

{{-- CTA Section --}}
<div class="features-cta">
    <div class="container-pub">
        <h2>Ready to Start Learning?</h2>
        <p>Join thousands of students and start your learning journey today.</p>
        <div style="display: flex; gap: 12px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('register') }}" class="btn-white btn">
                <i class="fas fa-rocket me-2"></i> Get Started Free
            </a>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-light">
                <i class="fas fa-book me-2"></i> Browse Courses
            </a>
        </div>
    </div>
</div>

@endsection