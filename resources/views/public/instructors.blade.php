@extends('layouts.public')
@section('title', 'All Instructors')

@section('content')

    {{-- Page Header with Animation --}}
    <section
        style="padding:80px 0 50px; background:linear-gradient(135deg, #6C3EF4, #4A1FB8, #6C3EF4); background-size:200% 200%; animation:gradientMove 8s ease infinite; color:#fff; position:relative; overflow:hidden;">
        <div
            style="position:absolute; top:-50%; right:-20%; width:400px; height:400px; border-radius:50%; background:rgba(255,255,255,0.05);">
        </div>
        <div
            style="position:absolute; bottom:-40%; left:-10%; width:350px; height:350px; border-radius:50%; background:rgba(255,255,255,0.03);">
        </div>
        <div class="container-pub"
            style="max-width:1200px; margin:0 auto; padding:0 20px; position:relative; z-index:1; text-align:center;">
            <div
                style="display:inline-block; background:rgba(255,255,255,0.15); padding:6px 20px; border-radius:50px; font-size:13px; font-weight:600; backdrop-filter:blur(10px); margin-bottom:16px;">
                <i class="fas fa-users"></i> Meet Our Experts
            </div>
            <h1 style="font-size:clamp(30px, 5vw, 44px); font-weight:900; margin-bottom:8px; letter-spacing:-1px;">
                Our <span style="color:#A78BFA;">Instructors</span>
            </h1>
            <p style="font-size:17px; opacity:0.9; max-width:550px; margin:0 auto;">Learn from industry experts with years of
                experience</p>
        </div>
    </section>

    {{-- Search Bar --}}
    <section style="padding:30px 0 0; background:#f5f7fa;">
        <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px;">
            <div
                style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; background:#fff; padding:16px 24px; border-radius:16px; box-shadow:0 2px 10px rgba(0,0,0,0.04); margin-bottom:30px;">
                <div style="display:flex; align-items:center; gap:12px; flex:1; max-width:500px;">
                    <i class="fas fa-search" style="color:#6C3EF4;"></i>
                    <form method="GET" action="{{ route('instructors.index') }}" style="flex:1; display:flex; gap:10px;">
                        <input type="text" name="search" placeholder="Search instructors..."
                            value="{{ request('search') }}"
                            style="flex:1; padding:10px 16px; border:2px solid #f0f0f0; border-radius:10px; font-size:14px; outline:none; transition:0.3s; background:#f8f9fa;">
                        <button type="submit"
                            style="padding:10px 24px; background:#6C3EF4; color:#fff; border:none; border-radius:10px; font-weight:600; cursor:pointer; transition:0.3s;"
                            onmouseenter="this.style.background='#4A1FB8';" onmouseleave="this.style.background='#6C3EF4';">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </form>
                </div>
                <div style="display:flex; gap:10px; align-items:center; font-size:14px; color:#666;">
                    <i class="fas fa-user-graduate" style="color:#6C3EF4;"></i>
                    <span><strong>{{ $instructors->total() }}</strong> Instructors</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Instructors Grid --}}
    <section style="padding:clamp(30px, 4vw, 50px) 0 60px; background:#f5f7fa;">
        <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px;">

            @if ($instructors->isEmpty())
                <div style="text-align:center; padding:80px 20px; background:#fff; border-radius:20px;">
                    <i class="fas fa-users-slash" style="font-size:64px; color:#ddd;"></i>
                    <h4 style="margin-top:20px; color:#666;">No instructors found</h4>
                    <p style="color:#999;">Check back later for new instructors</p>
                </div>
            @else
                <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap:24px;">
                    @foreach ($instructors as $instructor)
                        <div class="instructor-card"
                            style="background:#fff; padding:28px 20px 20px; text-align:center; border-radius:20px; 
                            box-shadow:0 5px 20px rgba(0,0,0,0.04); border:1px solid #f0f0f0;
                            transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
                            position:relative; overflow:hidden; cursor:pointer;">

                            {{-- Hover Overlay --}}
                            <div style="position:absolute; top:0; left:0; right:0; bottom:0; 
                                background:linear-gradient(180deg, #6C3EF4, #4A1FB8);
                                opacity:0; transition:all 0.5s ease; border-radius:20px;"
                                onmouseenter="this.style.opacity='1';" onmouseleave="this.style.opacity='0';">
                            </div>

                            {{-- Content --}}
                            <div style="position:relative; z-index:1;">
                                {{-- Avatar --}}
                                {{-- Avatar using avatar_url --}}
                                <div style="position:relative; display:inline-block;">
                                    <img src="{{ $instructor->avatar_url }}" alt="{{ $instructor->name }}"
                                        style="width:90px; height:90px; border-radius:50%; margin:0 auto 14px; 
                border:3px solid #6C3EF4; box-shadow:0 8px 30px rgba(108,62,244,0.3);
                object-fit:cover; display:block;">

                                    {{-- Online Status Dot --}}
                                    <div
                                        style="position:absolute; bottom:18px; right:4px; width:14px; height:14px; 
                border-radius:50%; background:#4CAF50; border:3px solid #fff;
                box-shadow:0 2px 8px rgba(76,175,80,0.4);">
                                    </div>
                                </div>

                                {{-- Name --}}
                                <h3 style="font-size:18px; font-weight:700; color:#1a1a2e; margin:0 0 4px; transition:all 0.4s ease;"
                                    onmouseenter="this.style.color='#fff';" onmouseleave="this.style.color='#1a1a2e';">
                                    {{ $instructor->name }}
                                </h3>

                                {{-- Role --}}
                                <p style="color:#6C3EF4; font-size:13px; margin:0 0 14px; font-weight:500; transition:all 0.4s ease;"
                                    onmouseenter="this.style.color='rgba(255,255,255,0.9)';"
                                    onmouseleave="this.style.color='#6C3EF4';">
                                    <i class="fas fa-chalkboard-teacher"></i> Instructor
                                </p>

                                {{-- Stats --}}
                                <div style="display:flex; justify-content:space-around; margin:0 0 18px; padding:12px 0; border-top:1px solid #f0f0f0; border-bottom:1px solid #f0f0f0; transition:all 0.4s ease;"
                                    onmouseenter="this.style.borderColor='rgba(255,255,255,0.2)';"
                                    onmouseleave="this.style.borderColor='#f0f0f0';">

                                    {{-- Courses --}}
                                    <div style="text-align:center; transition:all 0.4s ease;"
                                        onmouseenter="this.style.color='#fff';" onmouseleave="this.style.color=''">
                                        <div style="font-size:18px; font-weight:700; color:#6C3EF4; transition:all 0.4s ease;"
                                            onmouseenter="this.style.color='#fff';"
                                            onmouseleave="this.style.color='#6C3EF4';">
                                            {{ $instructor->courses_count ?? 0 }}
                                        </div>
                                        <div style="font-size:11px; color:#999; transition:all 0.4s ease;"
                                            onmouseenter="this.style.color='rgba(255,255,255,0.7)';"
                                            onmouseleave="this.style.color='#999';">
                                            <i class="fas fa-book-open"></i> Courses
                                        </div>
                                    </div>

                                    {{-- Rating --}}
                                    <div style="text-align:center; transition:all 0.4s ease;"
                                        onmouseenter="this.style.color='#fff';" onmouseleave="this.style.color=''">
                                        <div style="font-size:18px; font-weight:700; color:#FFC107; transition:all 0.4s ease;"
                                            onmouseenter="this.style.color='#fff';"
                                            onmouseleave="this.style.color='#FFC107';">
                                            {{ number_format($instructor->average_rating ?? 4.5, 1) }}
                                        </div>
                                        <div style="font-size:11px; color:#999; transition:all 0.4s ease;"
                                            onmouseenter="this.style.color='rgba(255,255,255,0.7)';"
                                            onmouseleave="this.style.color='#999';">
                                            <i class="fas fa-star"></i> Rating
                                        </div>
                                    </div>

                                    {{-- Students --}}
                                    <div style="text-align:center; transition:all 0.4s ease;"
                                        onmouseenter="this.style.color='#fff';" onmouseleave="this.style.color=''">
                                        <div style="font-size:18px; font-weight:700; color:#4CAF50; transition:all 0.4s ease;"
                                            onmouseenter="this.style.color='#fff';"
                                            onmouseleave="this.style.color='#4CAF50';">
                                            {{ $instructor->total_students ?? 0 }}
                                        </div>
                                        <div style="font-size:11px; color:#999; transition:all 0.4s ease;"
                                            onmouseenter="this.style.color='rgba(255,255,255,0.7)';"
                                            onmouseleave="this.style.color='#999';">
                                            <i class="fas fa-users"></i> Students
                                        </div>
                                    </div>
                                </div>

                                {{-- View Profile Button --}}
                                <a href="{{ route('instructor.public.profile', $instructor->id) }}"
                                    style="display:inline-block; width:100%; padding:12px; border:none; border-radius:12px; 
                                  background:#6C3EF4; color:#fff; font-weight:600; font-size:14px; 
                                  transition:all 0.4s ease; text-decoration:none; cursor:pointer;
                                  box-shadow:0 4px 15px rgba(108,62,244,0.25);"
                                    onmouseenter="this.style.background='#4A1FB8'; this.style.boxShadow='0 8px 25px rgba(108,62,244,0.4)'; this.style.transform='scale(1.02)';"
                                    onmouseleave="this.style.background='#6C3EF4'; this.style.boxShadow='0 4px 15px rgba(108,62,244,0.25)'; this.style.transform='scale(1)';">
                                    <i class="fas fa-user"></i> View Profile
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div style="margin-top:40px; display:flex; justify-content:center;">
                    {{ $instructors->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </section>

    <style>
        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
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
