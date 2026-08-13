@extends('layouts.public')
@section('title', 'Home')
@section('content')

    <style>
        /* ===== HERO ===== */
        .hero-section {
            background: linear-gradient(135deg, #0F0C29, #302B63, #24243E);
            padding: 60px 0 40px;
            position: relative;
            overflow: hidden;
            min-height: 500px;
            display: flex;
            align-items: center;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(167, 139, 250, 0.08), transparent 70%);
            border-radius: 50%;
        }

        .hero-section h1 {
            font-size: clamp(2rem, 4.5vw, 3.2rem);
            font-weight: 900;
            line-height: 1.15;
            color: #fff;
            margin-bottom: 20px;
        }

        .hero-section h1 span {
            color: #A78BFA;
        }

        .hero-section p {
            color: rgba(255, 255, 255, 0.7);
            font-size: clamp(1rem, 1.3vw, 1.1rem);
            line-height: 1.7;
            max-width: 540px;
            margin-bottom: 28px;
        }

        .hero-stats {
            display: flex;
            gap: 32px;
            flex-wrap: wrap;
            margin-top: 32px;
        }

        .hero-stats-item {
            text-align: center;
        }

        .hero-stats-item .number {
            font-size: clamp(1.5rem, 2.5vw, 2rem);
            font-weight: 900;
            color: var(--primary);
            line-height: 1.2;
        }

        .hero-stats-item .label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 2px;
        }

        .hero-right-cards {
            display: grid;
            gap: 14px;
            max-width: 380px;
            width: 100%;
            margin: 0 auto;
        }

        .hero-card {
            background: #fff;
            border-radius: 16px;
            padding: 16px 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            transition: var(--transition);
        }

        .hero-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 24px 48px rgba(108, 62, 244, 0.15);
        }

        .hero-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .hero-card-title {
            font-weight: 700;
            font-size: 14px;
            color: #1a1a2e;
        }

        .hero-card-desc {
            font-size: 12px;
            color: var(--gray);
        }

        /* ===== SECTION TITLES ===== */
        .section-title {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-size: clamp(1.6rem, 2.8vw, 2.2rem);
            font-weight: 900;
            margin-bottom: 8px;
            color: #1a1a2e;
        }

        .section-title h2 span {
            color: var(--primary);
        }

        .section-title p {
            color: var(--gray);
            max-width: 500px;
            margin: 0 auto;
        }

        /* ===== CATEGORY CARDS ===== */
        .category-card {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            background: var(--gray-6);
            border-radius: var(--radius);
            text-decoration: none;
            transition: var(--transition);
            border: 1.5px solid transparent;
            height: 100%;
        }

        .category-card:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .category-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 18px;
            flex-shrink: 0;
        }

        .category-name {
            font-weight: 600;
            font-size: 14px;
            color: var(--dark);
        }

        .category-count {
            font-size: 12px;
            color: var(--gray);
        }

        /* ===== FEATURE CARDS ===== */
        .feature-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px;
            border: 1px solid var(--gray-4);
            transition: var(--transition);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(108, 62, 244, 0.12);
            border-color: var(--primary);
        }

        .feature-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
            margin-bottom: 16px;
        }

        .feature-card .stat-icon.purple {
            background: linear-gradient(135deg, #6C3EF4, #5328D4);
        }

        .feature-card .stat-icon.blue {
            background: linear-gradient(135deg, #2196F3, #1976D2);
        }

        .feature-card .stat-icon.green {
            background: linear-gradient(135deg, #4CAF50, #388E3C);
        }

        .feature-card .stat-icon.orange {
            background: linear-gradient(135deg, #FF9800, #F57C00);
        }

        .feature-card .stat-icon.yellow {
            background: linear-gradient(135deg, #FFC107, #F57C00);
        }

        .feature-card h5 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #1a1a2e;
        }

        .feature-card p {
            color: var(--gray);
            font-size: 13.5px;
            margin: 0;
        }

        /* ===== COURSE CARD ===== */
        .course-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            transition: var(--transition);
            height: 100%;
            text-decoration: none;
            display: flex;
            flex-direction: column;
        }

        .course-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .course-thumb {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .course-body {
            padding: 16px;
            flex: 1;
        }

        .course-body h5 {
            font-size: 15px;
            font-weight: 700;
            margin-top: 8px;
            color: #1a1a2e;
        }

        .course-meta {
            display: flex;
            gap: 12px;
            font-size: 12px;
            color: var(--gray);
            margin-top: 8px;
        }

        .course-footer {
            padding: 12px 16px;
            border-top: 1px solid var(--gray-4);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .course-price {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary);
        }

        .course-badge {
            font-size: 10px;
            padding: 2px 10px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-beginner {
            background: #E8F5E9;
            color: #2E7D32;
        }

        .badge-intermediate {
            background: #FFF3E0;
            color: #E65100;
        }

        .badge-advanced {
            background: #FBE9E7;
            color: #BF360C;
        }

        .badge-all {
            background: #E3F2FD;
            color: #0D47A1;
        }

        /* ===== PRICING CARD ===== */
        .pricing-card {
            border-radius: 20px;
            overflow: hidden;
            background: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            border: 1px solid var(--gray-4);
        }

        .pricing-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        }

        .pricing-card.popular {
            border: 2px solid var(--primary);
            transform: scale(1.03);
            box-shadow: var(--shadow-lg);
        }

        .pricing-card.popular:hover {
            transform: scale(1.04);
        }

        .pricing-card .popular-badge {
            background: var(--primary);
            color: #fff;
            text-align: center;
            padding: 8px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .pricing-card .pricing-body {
            padding: 28px;
            flex: 1;
        }

        .pricing-card .pricing-body h4 {
            margin-bottom: 6px;
            font-weight: 700;
        }

        .pricing-card .pricing-body .price {
            font-size: 2.4rem;
            font-weight: 900;
            color: var(--primary);
            margin: 12px 0;
            line-height: 1;
        }

        .pricing-card .pricing-body .duration {
            font-size: 13px;
            color: var(--gray);
            margin-bottom: 20px;
        }

        .pricing-card .pricing-body .feature {
            display: flex;
            gap: 8px;
            font-size: 13.5px;
            margin-bottom: 10px;
        }

        .pricing-card .pricing-body .feature i {
            color: var(--success);
            flex-shrink: 0;
            margin-top: 2px;
        }

        .pricing-card .pricing-footer {
            padding: 20px 28px;
            border-top: 1px solid var(--gray-5);
        }

        /* ===== CTA ===== */
        .cta-section {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            padding: 60px 0;
            text-align: center;
            color: #fff;
        }

        .cta-section h2 {
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            font-weight: 900;
            margin-bottom: 16px;
        }

        .cta-section p {
            opacity: 0.85;
            font-size: 1.05rem;
            max-width: 500px;
            margin: 0 auto 32px;
        }

        .btn-white {
            background: #fff;
            color: var(--primary);
            border: none;
            padding: 14px 36px;
            border-radius: 30px;
            font-weight: 700;
            transition: var(--transition);
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            color: var(--primary-dark);
        }

        .btn-outline-white {
            background: transparent;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 14px 36px;
            border-radius: 30px;
            font-weight: 700;
            transition: var(--transition);
        }

        .btn-outline-white:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: #fff;
            transform: translateY(-2px);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 992px) {
            .hero-section {
                min-height: auto;
                padding: 40px 0;
            }

            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-right-cards {
                max-width: 100%;
                margin-top: 24px;
            }

            .pricing-card.popular {
                transform: scale(1);
            }

            .pricing-card.popular:hover {
                transform: translateY(-6px);
            }

            .section-title {
                margin-bottom: 28px;
            }

            .section-title h2 {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 30px 0;
                text-align: center;
            }

            .hero-section p {
                max-width: 100%;
            }

            .hero-stats {
                justify-content: center;
                gap: 20px;
            }

            .hero-stats-item .number {
                font-size: 1.4rem;
            }

            .hero-right-cards {
                margin-top: 20px;
            }

            .hero-card {
                padding: 12px 16px;
            }

            .section-title h2 {
                font-size: 1.3rem;
            }

            .course-thumb {
                height: 130px;
            }

            .pricing-card .pricing-body {
                padding: 20px;
            }

            .pricing-card .pricing-body .price {
                font-size: 1.8rem;
            }

            .cta-section {
                padding: 40px 0;
            }

            .cta-section h2 {
                font-size: 1.4rem;
            }

            .btn-white,
            .btn-outline-white {
                padding: 10px 24px;
                font-size: 14px;
            }
        }

        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 1.6rem;
            }

            .hero-section p {
                font-size: 0.9rem;
            }

            .hero-stats {
                gap: 14px;
            }

            .hero-stats-item .number {
                font-size: 1.2rem;
            }

            .hero-stats-item .label {
                font-size: 10px;
            }

            .hero-card-icon {
                width: 36px;
                height: 36px;
                font-size: 16px;
            }

            .hero-card-title {
                font-size: 12px;
            }

            .hero-card-desc {
                font-size: 10px;
            }

            .feature-card {
                padding: 20px;
            }

            .feature-card .stat-icon {
                width: 40px;
                height: 40px;
                font-size: 16px;
            }

            .course-thumb {
                height: 110px;
            }

            .pricing-card .pricing-body {
                padding: 16px;
            }

            .pricing-card .pricing-body .price {
                font-size: 1.5rem;
            }

            .pricing-card .pricing-footer {
                padding: 14px 16px;
            }

            .category-card {
                padding: 10px 12px;
            }

            .category-icon {
                width: 34px;
                height: 34px;
                font-size: 14px;
            }

            .category-name {
                font-size: 12px;
            }

            .category-count {
                font-size: 10px;
            }
        }
    </style>

    {{-- Coupon Popup --}}
    @include('components.coupon-popup')

    {{-- ==================== HERO ==================== --}}
    <section class="hero-section">
        <div class="container-pub">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <div
                        style="display:inline-flex;align-items:center;gap:8px;background:rgba(108,62,244,.2);border:1px solid rgba(108,62,244,.4);border-radius:20px;padding:6px 14px;font-size:12px;color:#A78BFA;font-weight:600;margin-bottom:20px">
                        <i class="fas fa-bolt"></i> #1 Learning Management System
                    </div>
                    <h1>
                        Learn Without<br><span>Limits</span> with<br>Expert Courses
                    </h1>
                    <p>
                        Access 200+ expert-led courses in tech, business, design & more. Learn at your own pace and earn
                        verified certificates.
                    </p>
                    <div style="display:flex;gap:12px;flex-wrap:wrap">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg"
                            style="padding:14px 32px; font-size:clamp(14px, 1.1vw, 16px);">
                            <i class="fas fa-rocket me-2"></i>Start Learning Free
                        </a>
                        <a href="{{ route('courses.index') }}" class="btn btn-outline-light btn-lg"
                            style="padding:14px 32px; font-size:clamp(14px, 1.1vw, 16px); border-color:rgba(255,255,255,0.3); color:#fff;">
                            <i class="fas fa-search me-2"></i>Browse Courses
                        </a>
                    </div>
                <div class="hero-stats">
    <div class="hero-stats-item">
        <div class="number">
            {{ $stats['students'] >= 1000 ? number_format($stats['students'] / 1000, 1) . 'K+' : $stats['students'] . '+' }}
        </div>
        <div class="label">Students</div>
    </div>

    <div class="hero-stats-item">
        <div class="number">
            {{ $stats['courses'] >= 1000 ? number_format($stats['courses'] / 1000, 1) . 'K+' : $stats['courses'] . '+' }}
        </div>
        <div class="label">Courses</div>
    </div>

    <div class="hero-stats-item">
        <div class="number">98%</div>
        <div class="label">Satisfaction</div>
    </div>
</div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-right-cards">
                        @foreach ([['🎯', 'Interactive Learning', 'Videos, PDFs & quizzes'], ['🏆', 'Verified Certificates', 'Industry recognized'], ['📈', 'Track Progress', 'Smart dashboards']] as [$e, $t, $s])
                            <div class="hero-card">
                                <div class="hero-card-icon">{{ $e }}</div>
                                <div>
                                    <div class="hero-card-title">{{ $t }}</div>
                                    <div class="hero-card-desc">{{ $s }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== CATEGORIES ==================== --}}
    <section style="padding:clamp(40px, 6vw, 60px) 0; background:#fff;">
        <div class="container-pub">
            <div class="section-title"
                style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                <div>
                    <h2>Browse by <span>Category</span></h2>
                    <p>Find courses in your area of interest</p>
                </div>
                <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm"
                    style="border-radius:8px; padding:8px 20px;">
                    View All Categories <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="row g-3">
                @php
                    // Only take first 4 categories
                    $homeCategories = $categories->take(4);
                @endphp
                @foreach ($homeCategories as $cat)
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="{{ route('category.show', $cat->slug) }}" class="category-card">
                            <div class="category-icon"><i class="{{ $cat->icon }}"></i></div>
                            <div>
                                <div class="category-name">{{ $cat->name }}</div>
                                <div class="category-count">{{ $cat->courses_count }} courses</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== FEATURES ==================== --}}
    <section style="padding:clamp(40px, 6vw, 80px) 0; background:var(--gray-6);" id="features">
        <div class="container-pub">
            <div class="section-title">
                <h2>Everything You Need to <span>Succeed</span></h2>
                <p>A complete learning ecosystem for students, instructors, and administrators.</p>
            </div>
            <div class="row g-4">
                @foreach ([['purple', 'fas fa-play-circle', 'Video Lessons', 'HD quality with progress tracking and bookmarks.', route('courses.index')], ['blue', 'fas fa-question-circle', 'Smart Quizzes', 'MCQ quizzes with timer, auto-grading and reviews.', route('student.quizzes.index')], ['green', 'fas fa-certificate', 'Certificates', 'Auto-generated PDF certificates with unique IDs.', route('student.certificates.index')], ['orange', 'fas fa-chart-line', 'Analytics', 'Real-time progress tracking and performance insights.', '#'], ['yellow', 'fas fa-crown', 'Subscriptions', 'Flexible monthly, yearly or lifetime plans.', '#'], ['purple', 'fas fa-chalkboard-teacher', 'Instructor Tools', 'Create courses, manage students and earnings.', '#']] as [$c, $i, $t, $d, $link])
                    <div class="col-md-6 col-lg-4">
                        <a href="{{ $link }}" style="text-decoration:none; display:block; height:100%;">
                            <div class="feature-card">
                                <div class="stat-icon {{ $c }}"><i class="{{ $i }}"></i></div>
                                <h5>{{ $t }}</h5>
                                <p>{{ $d }}</p>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ==================== POPULAR COURSES ==================== --}}
    @if ($popular->isNotEmpty())
        <section style="padding:clamp(40px, 6vw, 80px) 0; background:#fff;">
            <div class="container-pub">
                <div
                    style="display:flex;align-items:center;justify-content:space-between;margin-bottom:32px;flex-wrap:wrap;gap:12px">
                    <h2 style="font-size:clamp(1.4rem, 2.5vw, 2rem); font-weight:900; margin:0;">Popular Courses</h2>
                    <a href="{{ route('courses.index') }}" class="btn btn-outline-primary">View All <i
                            class="fas fa-arrow-right ms-1"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($popular->where('is_free', false)->take(4) as $c)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <a href="{{ route('courses.show', $c->slug) }}" class="course-card">
                                <img src="{{ $c->thumbnail_url }}" class="course-thumb"
                                    onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'">
                                <div class="course-body">
                                    <span class="course-badge badge-{{ $c->level }}">{{ ucfirst($c->level) }}</span>
                                    <h5>{{ $c->title }}</h5>
                                    <div style="font-size:12px;color:var(--gray);margin-bottom:8px">By
                                        {{ $c->instructor->name }}</div>
                                    <div class="course-meta">
                                        <span><i class="fas fa-users"></i> {{ number_format($c->total_enrolled) }}</span>
                                        <span><i class="fas fa-star" style="color:var(--warning)"></i>
                                            {{ number_format($c->average_rating, 1) }}</span>
                                    </div>
                                </div>
                                <div class="course-footer">
                                    <span
                                        class="course-price">{{ $c->is_free ? 'FREE' : '₹' . number_format($c->price, 0) }}</span>
                                    <span class="btn btn-primary btn-sm">Enroll</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ==================== PRICING ==================== --}}
    @if ($plans->isNotEmpty())
        <section style="padding:clamp(40px, 6vw, 80px) 0; background:var(--gray-6);" id="pricing">
            <div class="container-pub">
                <div class="section-title"
                    style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
                    <div>
                        <h2>Simple, Transparent <span>Pricing</span></h2>
                        <p>Choose a plan that works for you. Cancel anytime.</p>
                    </div>
                    <a href="{{ route('pricing') }}" class="btn btn-primary"
                        style="border-radius:12px; padding:10px 28px; font-weight:600;">
                        View All Plans <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="row g-4 justify-content-center">
                    @php
                        // Only show first 4 plans on home page
                        $homePlans = $plans->take(4);
                    @endphp
                    @foreach ($homePlans as $p)
                        <div class="col-md-6 col-lg-3">
                            <div class="pricing-card {{ $p->is_popular ? 'popular' : '' }}">
                                @if ($p->is_popular)
                                    <div class="popular-badge">⭐ MOST POPULAR</div>
                                @endif
                                <div class="pricing-body">
                                    <h4>{{ $p->name }}</h4>
                                    <div class="price">₹{{ number_format($p->price, 0) }}</div>
                                    <div class="duration">{{ $p->duration_label }}</div>
                                    @php
                                        $features = is_string($p->features)
                                            ? json_decode($p->features, true)
                                            : $p->features ?? [];
                                    @endphp
                                    @foreach ($features as $f)
                                        <div class="feature"><i class="fas fa-check-circle"></i> {{ $f }}</div>
                                    @endforeach
                                </div>
                                <div class="pricing-footer">
                                    <a href="{{ route('register') }}"
                                        class="btn btn-{{ $p->is_popular ? 'primary' : 'outline-primary' }} btn-block btn-lg">
                                        <i class="fas fa-arrow-right"></i> Get Started
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>








    @endif
    {{-- ==================== FOR STUDENTS ==================== --}}
    <section style="padding:clamp(40px, 6vw, 80px) 0; background:#fff; overflow:hidden;">
        <div class="container-pub">
            <div class="section-title text-center" data-aos="fade-up">
                <h2 style="font-size:clamp(28px, 4vw, 42px); font-weight:800; margin-bottom:8px;">
                    Built for <span
                        style="background:linear-gradient(135deg, #0d6efd, #6f42c1); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">Student
                        Success</span>
                </h2>
                <p style="color:var(--gray); font-size:18px; max-width:600px; margin:0 auto 40px;">
                    Everything you need to learn, grow, and succeed in your career
                </p>
            </div>

            <div class="row g-4">
                @php
                    $features = [
                        [
                            'icon' => 'fa-graduation-cap',
                            'title' => 'Career-Ready Skills',
                            'desc' => 'Courses designed with industry experts & updated regularly',
                            'link' => route('student.courses.index'),
                            'color' => '#0d6efd',
                        ],
                        [
                            'icon' => 'fa-mobile-alt',
                            'title' => 'Mobile Learning App',
                            'desc' => 'Learn on-the-go with offline access & push notifications',
                            'link' => route('courses.index'),
                            'color' => '#6f42c1',
                        ],
                        [
                            'icon' => 'fa-users',
                            'title' => 'Student Community',
                            'desc' => 'Discuss, collaborate and grow with 1,20,000+ learners',
                            'link' => route('student.courses.index'),
                            'color' => '#20c997',
                        ],
                        [
                            'icon' => 'fa-certificate',
                            'title' => 'Certificates & Badges',
                            'desc' => 'Shareable LinkedIn certificates + digital badges',
                            'link' => route('student.certificates.index'),
                            'color' => '#ffc107',
                        ],
                        [
                            'icon' => 'fa-briefcase',
                            'title' => 'Job Placement Support',
                            'desc' => 'Resume building, interview prep & job alerts',
                            'link' => route('student.courses.index'),
                            'color' => '#fd7e14',
                        ],
                        [
                            'icon' => 'fa-infinity',
                            'title' => 'Lifetime Access',
                            'desc' => 'One-time payment = lifetime access to course updates',
                            'link' => route('pricing'),
                            'color' => '#dc3545',
                        ],
                    ];
                @endphp

                @foreach ($features as $feature)
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                        <a href="{{ $feature['link'] }}" style="text-decoration:none; display:block; height:100%;">
                            <div class="feature-card"
                                style="background:#fff; padding:30px 24px; border-radius:20px; height:100%; 
                      box-shadow:0 10px 40px rgba(0,0,0,0.04); border:1px solid #f0f0f0; 
                      transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                      cursor:pointer; position:relative; overflow:hidden;">

                                <!-- Animated Background -->
                                <div class="feature-bg"
                                    style="position:absolute; top:-50%; right:-50%; width:200%; height:200%; 
                  background:radial-gradient(circle, {{ $feature['color'] }}08 0%, transparent 70%);
                  transition:all 0.6s ease; opacity:0; pointer-events:none;">
                                </div>

                                <!-- Icon with Animation -->
                                <div class="feature-icon"
                                    style="width:70px; height:70px; border-radius:16px; 
                  background:{{ $feature['color'] }}15; display:flex; align-items:center; justify-content:center; 
                  margin-bottom:18px; transition:all 0.4s ease; position:relative; z-index:1;">
                                    <i class="fas {{ $feature['icon'] }}"
                                        style="font-size:30px; color:{{ $feature['color'] }}; transition:all 0.4s ease;"></i>

                                    <!-- Icon Glow -->
                                    <div
                                        style="position:absolute; width:100%; height:100%; border-radius:16px; 
                    background:{{ $feature['color'] }}; opacity:0; transition:all 0.4s ease; 
                    filter:blur(20px); z-index:-1;">
                                    </div>
                                </div>

                                <!-- Content -->
                                <h5
                                    style="font-weight:700; font-size:18px; margin-bottom:8px; color:#1a1a2e; position:relative; z-index:1;">
                                    {{ $feature['title'] }}
                                </h5>
                                <p
                                    style="color:var(--gray); font-size:14px; margin:0; line-height:1.6; position:relative; z-index:1;">
                                    {{ $feature['desc'] }}
                                </p>

                                <!-- Arrow Indicator -->
                                <div
                                    style="position:absolute; bottom:20px; right:20px; width:36px; height:36px; 
                  border-radius:50%; background:{{ $feature['color'] }}; color:#fff; 
                  display:flex; align-items:center; justify-content:center; font-size:14px;
                  transition:all 0.4s ease; opacity:0; transform:translateX(-10px); z-index:1;">
                                    <i class="fas fa-arrow-right"></i>
                                </div>

                                <!-- Hover Border Animation -->
                                <div
                                    style="position:absolute; bottom:0; left:0; width:0%; height:3px; 
                  background:linear-gradient(90deg, {{ $feature['color'] }}, {{ $feature['color'] }}88);
                  transition:width 0.4s ease; z-index:1;">
                                </div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    {{-- ==================== INSTRUCTORS ==================== --}}
    @if ($instructors->isNotEmpty())
        <section style="padding:clamp(40px, 6vw, 70px) 0; background:#f5f7fa;">
            <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px;">
                <div style="text-align:center; margin-bottom:40px;">
                    <h2 style="font-size:clamp(28px, 4vw, 38px); font-weight:800; margin-bottom:8px;">
                        Our <span
                            style="background:linear-gradient(135deg, #6C3EF4, #4A1FB8); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">Instructors</span>
                    </h2>
                    <p style="color:#666; font-size:16px; max-width:500px; margin:0 auto;">Learn from industry experts with
                        years of experience</p>
                </div>

                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap:24px;">
                    @foreach ($instructors as $instructor)
                        <div class="instructor-card"
                            style="background:#fff; padding:24px 16px; text-align:center; border-radius:16px; 
                        box-shadow:0 5px 20px rgba(0,0,0,0.04); border:1px solid #f0f0f0;
                        transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                        cursor:pointer;"
                            onmouseenter="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(108,62,244,0.1)'; this.style.borderColor='#6C3EF4';"
                            onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.04)'; this.style.borderColor='#f0f0f0';">

                            {{-- Avatar using avatar_url --}}
                            <img src="{{ $instructor->avatar_url }}" alt="{{ $instructor->name }}"
                                style="width:70px; height:70px; border-radius:50%; margin:0 auto 12px; 
                            border:3px solid #6C3EF4; box-shadow:0 8px 25px rgba(108,62,244,0.2);
                            object-fit:cover; display:block;">

                            <h4 style="font-size:16px; font-weight:700; margin:0 0 2px; color:#1a1a2e;">
                                {{ $instructor->name }}</h4>
                            <p style="color:#6C3EF4; font-size:12px; margin:0 0 12px;">
                                <i class="fas fa-chalkboard-teacher"></i> Instructor
                            </p>

                            <div
                                style="display:flex; justify-content:center; gap:20px; font-size:13px; color:#666; margin-bottom:14px;">
                                <span><i class="fas fa-book-open" style="color:#6C3EF4;"></i>
                                    {{ $instructor->courses_count ?? 0 }}</span>
                                <span><i class="fas fa-star" style="color:#FFC107;"></i>
                                    {{ number_format($instructor->average_rating ?? 4.5, 1) }}</span>
                            </div>

                            <a href="{{ route('instructor.public.profile', $instructor->id) }}"
                                style="display:inline-block; width:100%; padding:8px; border:none; border-radius:8px; 
                          background:#6C3EF4; color:#fff; font-weight:600; font-size:13px; 
                          transition:all 0.3s ease; text-decoration:none;"
                                onmouseenter="this.style.background='#4A1FB8';"
                                onmouseleave="this.style.background='#6C3EF4';">
                                <i class="fas fa-user"></i> View Profile
                            </a>
                        </div>
                    @endforeach
                </div>

                <div style="text-align:center; margin-top:35px;">
                    <a href="{{ route('instructors.index') }}"
                        style="display:inline-block; padding:12px 35px; background:#6C3EF4; color:#fff; border-radius:12px; font-weight:600; text-decoration:none; transition:all 0.3s ease;"
                        onmouseenter="this.style.background='#4A1FB8'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.35)';"
                        onmouseleave="this.style.background='#6C3EF4'; this.style.boxShadow='none';">
                        <i class="fas fa-users me-2"></i> View All Instructors
                    </a>
                </div>
            </div>
        </section>
    @endif
    <style>
        /* Feature Card Hover Effects */
        .feature-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08) !important;
            border-color: transparent !important;
        }

        .feature-card:hover .feature-bg {
            opacity: 1;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(-5deg);
            background: {{ $feature['color'] }}25 !important;
        }

        .feature-card:hover .feature-icon i {
            transform: scale(1.1);
        }

        .feature-card:hover .feature-icon div {
            opacity: 0.3 !important;
        }

        .feature-card:hover .feature-card>div:last-child {
            width: 100% !important;
        }

        .feature-card:hover .feature-card>div:last-child {
            width: 100% !important;
        }

        /* Arrow animation */
        .feature-card:hover .feature-card>div:last-child {
            opacity: 1 !important;
            transform: translateX(0) !important;
        }

        .feature-card:hover .feature-card>div:last-child {
            opacity: 1 !important;
            transform: translateX(0) !important;
        }

        /* Since we can't use inline styles for hover, add this separate */
        .feature-card:hover .feature-card>div:last-child {
            opacity: 1 !important;
            transform: translateX(0) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .feature-card {
                padding: 24px 20px !important;
            }

            .feature-icon {
                width: 60px !important;
                height: 60px !important;
            }

            .feature-icon i {
                font-size: 24px !important;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            .feature-card {
                background: #1a1a2e !important;
                border-color: #2d2d4a !important;
            }

            .feature-card h5 {
                color: #fff !important;
            }
        }
    </style>

    <script>
        // Add AOS animation library if not already added
        document.addEventListener('DOMContentLoaded', function() {
            // Check if AOS is loaded
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    once: true,
                    easing: 'ease-out-cubic'
                });
            }
        });
    </script>
    {{-- ==================== CTA ==================== --}}
    <section class="cta-section">
        <div class="container-pub">
            <h2>Ready to Start Learning?</h2>
            <p>Join 50,000+ students already learning on EduLearn</p>
            <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap">
                <a href="{{ route('register') }}" class="btn-white btn-lg"><i class="fas fa-rocket me-2"></i> Create
                    Free Account</a>
                <a href="{{ route('courses.index') }}" class="btn-outline-white btn-lg"><i class="fas fa-book me-2"></i>
                    Browse Courses</a>
            </div>
        </div>
    </section>

@endsection
