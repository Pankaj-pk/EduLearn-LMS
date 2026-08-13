@extends('layouts.public')
@section('title','About Us')
@section('content')

<style>
    /* ===== HERO SECTION ===== */
    .about-hero {
        background: linear-gradient(135deg, var(--dark) 0%, #2D1B69 100%);
        padding: 70px 0 50px;
        text-align: center;
    }
    .about-hero h1 {
        color: #fff;
        font-size: 2.8rem;
        font-weight: 900;
        margin-bottom: 12px;
    }
    .about-hero h1 span { color: #A78BFA; }
    .about-hero p {
        color: rgba(255,255,255,.75);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
        padding: 0 16px;
    }

    /* ===== MISSION SECTION ===== */
    .about-mission {
        padding: 60px 0;
    }
    .about-mission h2 {
        font-weight: 900;
        margin-bottom: 16px;
        font-size: 2rem;
    }
    .about-mission h2 span { color: var(--primary); }
    .about-mission p {
        color: var(--gray);
        font-size: 15px;
        line-height: 1.8;
        margin-bottom: 20px;
    }

    /* ===== STATS CARDS ===== */
    .stat-card {
        text-align: center;
        padding: 24px 16px;
        border-radius: 16px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        height: 100%;
        background: #fff;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        border-color: var(--primary);
    }
    .stat-card .stat-number {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--primary);
    }
    .stat-card .stat-label {
        font-size: 13px;
        color: var(--gray);
        margin-top: 4px;
    }

    /* ===== CTA SECTION ===== */
    .about-cta {
        text-align: center;
        padding: 40px 30px;
        background: linear-gradient(135deg, var(--primary), #4A1FB8);
        border-radius: 20px;
        margin-top: 20px;
    }
    .about-cta h3 {
        color: #fff;
        margin-bottom: 12px;
        font-size: 1.6rem;
        font-weight: 700;
    }
    .about-cta p {
        color: rgba(255,255,255,.8);
        margin-bottom: 20px;
        font-size: 15px;
    }
    .about-cta .btn-white {
        background: #fff;
        color: var(--primary);
        padding: 10px 30px;
        border-radius: 30px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        font-size: 15px;
    }
    .about-cta .btn-white:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        background: #f8f9fa;
    }

    /* ===== TEAM SECTION (Optional) ===== */
    .team-card {
        text-align: center;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid #e9ecef;
        transition: all 0.3s ease;
        height: 100%;
        background: #fff;
    }
    .team-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }
    .team-card img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 12px;
    }
    .team-card h6 {
        font-weight: 700;
        margin-bottom: 2px;
    }
    .team-card p {
        font-size: 13px;
        color: var(--gray);
        margin-bottom: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .about-hero { padding: 50px 0 35px; }
        .about-hero h1 { font-size: 2.3rem; }
        .about-hero p { font-size: 1rem; }
        
        .about-mission { padding: 40px 0; }
        .about-mission h2 { font-size: 1.8rem; }
        
        .stat-card .stat-number { font-size: 1.8rem; }
        .stat-card { padding: 20px 12px; }
        
        .about-cta { padding: 30px 20px; }
        .about-cta h3 { font-size: 1.4rem; }
    }

    @media (max-width: 768px) {
        .about-hero { padding: 40px 0 30px; }
        .about-hero h1 { font-size: 2rem; }
        .about-hero p { font-size: 0.95rem; max-width: 100%; }
        
        .about-mission { padding: 30px 0; }
        .about-mission h2 { font-size: 1.6rem; }
        .about-mission p { font-size: 14px; }
        
        .stat-card .stat-number { font-size: 1.6rem; }
        .stat-card .stat-label { font-size: 12px; }
        .stat-card { padding: 16px 10px; }
        
        .about-cta { 
            padding: 24px 16px; 
            border-radius: 16px;
            margin-top: 12px;
        }
        .about-cta h3 { font-size: 1.2rem; }
        .about-cta p { font-size: 14px; }
        .about-cta .btn-white { 
            padding: 8px 24px; 
            font-size: 14px;
        }
        
        .team-card img { width: 60px; height: 60px; }
        .team-card h6 { font-size: 14px; }
        .team-card p { font-size: 12px; }
    }

    @media (max-width: 576px) {
        .about-hero { padding: 30px 0 24px; }
        .about-hero h1 { font-size: 1.6rem; }
        .about-hero p { font-size: 0.85rem; }
        
        .about-mission { padding: 24px 0; }
        .about-mission h2 { font-size: 1.3rem; }
        .about-mission p { font-size: 13px; line-height: 1.6; }
        
        .stat-card .stat-number { font-size: 1.4rem; }
        .stat-card .stat-label { font-size: 11px; }
        .stat-card { padding: 14px 8px; border-radius: 12px; }
        
        .about-cta { 
            padding: 20px 14px; 
            border-radius: 14px;
        }
        .about-cta h3 { font-size: 1.1rem; }
        .about-cta p { font-size: 13px; }
        .about-cta .btn-white { 
            padding: 6px 20px; 
            font-size: 13px;
        }
        
        /* Stack stats on mobile */
        .stats-grid .col-6 {
            width: 50%;
            flex: 0 0 auto;
        }
    }

    @media (max-width: 400px) {
        .about-hero h1 { font-size: 1.3rem; }
        .about-hero p { font-size: 0.8rem; }
        .about-mission h2 { font-size: 1.1rem; }
        .stat-card .stat-number { font-size: 1.2rem; }
    }
</style>

{{-- ===== HERO SECTION ===== --}}
<div class="about-hero">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 16px;">
        <h1>About <span>EduLearn</span></h1>
        <p>We're on a mission to make quality education accessible to everyone, everywhere.</p>
    </div>
</div>

{{-- ===== MISSION SECTION ===== --}}
<div class="about-mission">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 16px;">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2>Our <span>Mission</span></h2>
                <p>EduLearn was founded with a simple belief: everyone deserves access to world-class education. We connect passionate instructors with eager learners around the globe.</p>
                <p>Our platform provides everything needed for effective online learning — from high-quality video courses and interactive quizzes to verified certificates and real-time progress tracking.</p>
                
                {{-- Small CTA inside mission --}}
                <a href="{{ route('courses.index') }}" class="btn btn-primary" style="border-radius:30px; padding:10px 28px; font-weight:600; margin-top:8px; display:inline-block;">
                    <i class="fas fa-rocket me-2"></i> Explore Courses
                </a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3 stats-grid">
                    @foreach([['50K+','Students worldwide'],['1200+','Courses available'],['200+','Expert instructors'],['98%','Satisfaction rate']] as [$v, $l])
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-number">{{ $v }}</div>
                            <div class="stat-label">{{ $l }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== TEAM SECTION (Optional - Uncomment if needed) ===== --}}
{{-- 
<div style="padding:40px 0 60px; background:#f8f9fa;">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 16px;">
        <div style="text-align:center; margin-bottom:40px;">
            <h2 style="font-weight:900; font-size:2rem;">Meet Our <span style="color:var(--primary);">Team</span></h2>
            <p style="color:var(--gray); font-size:15px;">Passionate educators and technologists building the future of learning.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['https://ui-avatars.com/api/?name=John+Doe&background=6C3EF4&color=fff&size=80', 'John Doe', 'CEO & Founder'],
                ['https://ui-avatars.com/api/?name=Jane+Smith&background=6C3EF4&color=fff&size=80', 'Jane Smith', 'Head of Education'],
                ['https://ui-avatars.com/api/?name=Mike+Johnson&background=6C3EF4&color=fff&size=80', 'Mike Johnson', 'CTO'],
                ['https://ui-avatars.com/api/?name=Sarah+Lee&background=6C3EF4&color=fff&size=80', 'Sarah Lee', 'Head of Marketing'],
            ] as [$avatar, $name, $role])
            <div class="col-md-3 col-6">
                <div class="team-card">
                    <img src="{{ $avatar }}" alt="{{ $name }}">
                    <h6>{{ $name }}</h6>
                    <p>{{ $role }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
--}}

{{-- ===== CTA SECTION ===== --}}
<div style="padding:0 16px 60px;">
    <div class="container-pub" style="max-width:1200px; margin:0 auto;">
        <div class="about-cta">
            <h3>Ready to Join Our Community?</h3>
            <p>Start your learning journey today with thousands of courses.</p>
            <a href="{{ route('register') }}" class="btn-white">
                🚀 Get Started Free
            </a>
        </div>
    </div>
</div>

@endsection