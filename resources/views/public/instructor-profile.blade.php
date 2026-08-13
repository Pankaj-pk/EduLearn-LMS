@extends('layouts.public')
@section('title', $instructor->name . ' - Instructor Profile')

@section('content')

{{-- Profile Header --}}
<section style="padding:60px 0 40px; background:linear-gradient(135deg, #6C3EF4, #4A1FB8); color:#fff; position:relative; overflow:hidden;">
    <div style="position:absolute; top:-50%; right:-20%; width:400px; height:400px; border-radius:50%; background:rgba(255,255,255,0.05);"></div>
    <div style="position:absolute; bottom:-30%; left:-10%; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,0.03);"></div>
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px; position:relative; z-index:1;">
        <div style="display:flex; align-items:center; gap:30px; flex-wrap:wrap;">
            {{-- Avatar --}}
{{-- Avatar using avatar_url --}}
<div style="position:relative; display:inline-block;">
    <img src="{{ $instructor->avatar_url }}" 
         alt="{{ $instructor->name }}"
         style="width:90px; height:90px; border-radius:50%; margin:0 auto 14px; 
                border:3px solid #6C3EF4; box-shadow:0 8px 30px rgba(108,62,244,0.3);
                object-fit:cover; display:block;">
    
    {{-- Online Status Dot --}}
    <div style="position:absolute; bottom:18px; right:4px; width:14px; height:14px; 
                border-radius:50%; background:#4CAF50; border:3px solid #fff;
                box-shadow:0 2px 8px rgba(76,175,80,0.4);">
    </div>
</div>
            {{-- Info --}}
            <div>
                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <h1 style="font-size:clamp(28px, 4vw, 38px); font-weight:800; margin:0;">
                        {{ $instructor->name }}
                    </h1>
                    <span style="background:rgba(255,255,255,0.2); padding:4px 16px; border-radius:50px; font-size:13px; font-weight:600;">
                        <i class="fas fa-check-circle"></i> Verified
                    </span>
                </div>
                <p style="font-size:16px; opacity:0.9; margin:0 0 12px;">
                    <i class="fas fa-chalkboard-teacher"></i> Instructor
                </p>
                <div style="display:flex; gap:24px; flex-wrap:wrap;">
                    <span style="background:rgba(255,255,255,0.1); padding:4px 16px; border-radius:50px; font-size:14px;">
                        <i class="fas fa-book-open"></i> {{ $instructor->courses_count ?? 0 }} Courses
                    </span>
                    <span style="background:rgba(255,255,255,0.1); padding:4px 16px; border-radius:50px; font-size:14px;">
                        <i class="fas fa-star" style="color:#FFC107;"></i> {{ number_format($instructor->average_rating ?? 4.5, 1) }} Rating
                    </span>
                    <span style="background:rgba(255,255,255,0.1); padding:4px 16px; border-radius:50px; font-size:14px;">
                        <i class="fas fa-users"></i> {{ $instructor->total_students ?? 0 }} Students
                    </span>
                    <span style="background:rgba(255,255,255,0.1); padding:4px 16px; border-radius:50px; font-size:14px;">
                        <i class="fas fa-envelope"></i> {{ $instructor->email }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Courses by Instructor --}}
<section style="padding:clamp(40px, 6vw, 60px) 0; background:#f5f7fa;">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px;">
        
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:30px; flex-wrap:wrap; gap:12px;">
            <div>
                <h2 style="font-weight:800; margin:0;">Courses by {{ $instructor->name }}</h2>
                <p style="color:#666; margin:4px 0 0;">{{ $courses->total() }} courses available</p>
            </div>
            <a href="{{ route('instructors.index') }}" 
               style="padding:10px 24px; background:#6C3EF4; color:#fff; border-radius:12px; text-decoration:none; font-weight:600; transition:all 0.3s ease;"
               onmouseenter="this.style.background='#4A1FB8';"
               onmouseleave="this.style.background='#6C3EF4';">
                <i class="fas fa-arrow-left"></i> Back to Instructors
            </a>
        </div>

        @if($courses->isEmpty())
            <div style="text-align:center; padding:60px 20px; background:#fff; border-radius:20px;">
                <i class="fas fa-book-open" style="font-size:48px; color:#ddd;"></i>
                <h4 style="margin-top:16px; color:#666;">No courses yet</h4>
                <p style="color:#999;">This instructor hasn't published any courses yet.</p>
            </div>
        @else
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap:24px;">
                @foreach($courses as $course)
                <div style="background:#fff; border-radius:16px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.04); border:1px solid #f0f0f0; transition:all 0.4s ease;"
                     onmouseenter="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0,0,0,0.08)';"
                     onmouseleave="this.style.transform='translateY(0)'; this.style.boxShadow='0 5px 20px rgba(0,0,0,0.04)';">
                    
                    <a href="{{ route('courses.show', $course->slug) }}" style="text-decoration:none; color:inherit; display:block;">
                        <img src="{{ $course->thumbnail_url }}" 
                             onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'"
                             style="width:100%; height:180px; object-fit:cover;">
                        
                        <div style="padding:18px 20px;">
                            <span style="display:inline-block; padding:2px 12px; border-radius:50px; font-size:11px; font-weight:600; 
                                        background:{{ $course->level == 'beginner' ? '#E8F5E9' : ($course->level == 'intermediate' ? '#FFF8E1' : '#FFEBEE') }};
                                        color:{{ $course->level == 'beginner' ? '#2E7D32' : ($course->level == 'intermediate' ? '#F57F17' : '#C62828') }};">
                                {{ ucfirst($course->level) }}
                            </span>
                            
                            <h5 style="font-size:16px; font-weight:700; margin:10px 0 6px; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                                {{ $course->title }}
                            </h5>
                            
                            <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px; color:#666; margin-top:10px; padding-top:10px; border-top:1px solid #f0f0f0;">
                                <span><i class="fas fa-users" style="color:#6C3EF4;"></i> {{ number_format($course->total_enrolled) }}</span>
                                <span><i class="fas fa-star" style="color:#FFC107;"></i> {{ number_format($course->average_rating,1) }}</span>
                                <span style="font-weight:700; color:#6C3EF4;">
                                    {{ $course->is_free ? 'FREE' : '₹'.number_format($course->price,0) }}
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            
            <div style="margin-top:30px; display:flex; justify-content:center;">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
</section>

<style>
/* Pagination Styling */
.pagination {
    gap: 6px;
}
.pagination .page-item .page-link {
    border-radius: 10px !important;
    border: none;
    padding: 10px 18px;
    color: #1a1a2e;
    font-weight: 500;
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.pagination .page-item.active .page-link {
    background: #6C3EF4;
    color: #fff;
}
.pagination .page-item .page-link:hover {
    background: #6C3EF415;
    color: #6C3EF4;
}
</style>

@endsection