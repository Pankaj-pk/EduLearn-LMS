@extends('layouts.public')

@section('title', $category->name . ' Courses')
@section('meta_desc', 'Browse all ' . $category->name . ' courses')

@section('content')

{{-- Page Header with Category Color --}}
<section style="padding:80px 0 50px; background:linear-gradient(135deg, {{ $category->color ?? '#0d6efd' }}, {{ $category->color ?? '#0d6efd' }}dd); color:#fff; position:relative; overflow:hidden;">
    <div style="position:absolute; top:-40%; right:-10%; width:500px; height:500px; border-radius:50%; background:rgba(255,255,255,0.05);"></div>
    <div style="position:absolute; bottom:-30%; left:-5%; width:350px; height:350px; border-radius:50%; background:rgba(255,255,255,0.03);"></div>
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px; position:relative; z-index:1;">
        <div style="display:flex; align-items:center; gap:20px; flex-wrap:wrap;">
            {{-- Category Icon --}}
            <div style="width:80px; height:80px; border-radius:24px; background:rgba(255,255,255,0.2); 
                        backdrop-filter:blur(10px); display:flex; align-items:center; justify-content:center; font-size:40px;
                        box-shadow:0 10px 30px rgba(0,0,0,0.1);">
                <i class="{{ $category->icon ?? 'fas fa-book' }}"></i>
            </div>
            <div>
                {{-- Breadcrumb --}}
                <div style="font-size:14px; opacity:0.8; margin-bottom:6px;">
                    <a href="{{ route('home') }}" style="color:#fff; text-decoration:none;">Home</a>
                    <span style="margin:0 8px;">›</span>
                    <a href="{{ route('categories.index') }}" style="color:#fff; text-decoration:none;">Categories</a>
                    <span style="margin:0 8px;">›</span>
                    <span style="color:#A78BFA;">{{ $category->name }}</span>
                </div>
                <h1 style="font-size:clamp(30px, 4vw, 44px); font-weight:900; margin-bottom:4px;">
                    {{ $category->name }}
                </h1>
                <p style="font-size:17px; opacity:0.9;">
                    <i class="fas fa-book-open"></i> {{ $category->courses_count }} {{ Str::plural('course', $category->courses_count) }} available
                </p>
            </div>
        </div>
    </div>
</section>

{{-- Courses Grid --}}
<section style="padding:clamp(40px, 6vw, 70px) 0; background:#f8f9fa;">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px;">

        {{-- Filter/Sort Bar --}}
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; margin-bottom:30px; background:#fff; padding:16px 20px; border-radius:16px; box-shadow:0 2px 10px rgba(0,0,0,0.04);">
            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                <span style="font-weight:600; color:#1a1a2e; font-size:14px;">
                    <i class="fas fa-filter"></i> Filter:
                </span>
                
                {{-- Level Filter --}}
                <select id="levelFilter" style="padding:8px 16px; border-radius:10px; border:1px solid #e0e0e0; font-size:14px; outline:none; background:#fff;">
                    <option value="all">All Levels</option>
                    <option value="beginner">Beginner</option>
                    <option value="intermediate">Intermediate</option>
                    <option value="advanced">Advanced</option>
                </select>
                
                {{-- Sort By --}}
                <select id="sortFilter" style="padding:8px 16px; border-radius:10px; border:1px solid #e0e0e0; font-size:14px; outline:none; background:#fff;">
                    <option value="newest">Newest First</option>
                    <option value="popular">Most Popular</option>
                    <option value="price-low">Price: Low to High</option>
                    <option value="price-high">Price: High to Low</option>
                    <option value="rating">Highest Rated</option>
                </select>
            </div>
            <div style="font-size:14px; color:var(--gray);">
                <i class="fas fa-list"></i> <span id="courseCount">{{ $courses->total() }}</span> courses
            </div>
        </div>

        {{-- Courses Grid --}}
        <div class="row g-4" id="coursesGrid">
            @foreach($courses as $course)
            <div class="col-md-6 col-lg-4 course-item" 
                 data-level="{{ $course->level }}"
                 data-price="{{ $course->price }}"
                 data-enrolled="{{ $course->total_enrolled }}"
                 data-rating="{{ $course->average_rating }}"
                 data-created="{{ $course->created_at->timestamp }}">
                <a href="{{ route('courses.show', $course->slug) }}" style="text-decoration:none; display:block; height:100%;">
                    <div class="course-card" style="background:#fff; border-radius:20px; overflow:hidden; height:100%;
                                box-shadow:0 5px 20px rgba(0,0,0,0.04); border:1px solid #f0f0f0;
                                transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                        
                        {{-- Thumbnail --}}
                        <div style="position:relative; overflow:hidden; background:#f8f9fa;">
                            <img src="{{ $course->thumbnail_url }}" 
                                 onerror="this.src='{{ asset('assets/images/course-placeholder.svg') }}'"
                                 class="course-thumb"
                                 style="width:100%; height:220px; object-fit:cover; transition:transform 0.5s ease;">
                            
                            {{-- Level Badge --}}
                            <span style="position:absolute; top:12px; left:12px; padding:4px 16px; border-radius:50px;
                                         font-size:11px; font-weight:600; text-transform:uppercase; color:#fff; letter-spacing:0.5px;
                                         background:{{ $course->level == 'beginner' ? '#28a745' : ($course->level == 'intermediate' ? '#ffc107' : '#dc3545') }};">
                                {{ ucfirst($course->level) }}
                            </span>

                            {{-- Price Badge --}}
                            <span style="position:absolute; bottom:12px; right:12px; padding:6px 16px; border-radius:50px;
                                         font-size:14px; font-weight:700; color:#fff; letter-spacing:0.5px;
                                         background:{{ $course->is_free ? '#28a745' : '#0d6efd' }};">
                                {{ $course->is_free ? 'FREE' : '₹'.number_format($course->price,0) }}
                            </span>
                        </div>

                        {{-- Content --}}
                        <div style="padding:20px;">
                            <h5 style="font-size:16px; font-weight:700; color:#1a1a2e; margin:0 0 6px; 
                                       display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
                                       line-height:1.4;">
                                {{ $course->title }}
                            </h5>
                            <div style="font-size:13px; color:var(--gray); margin-bottom:12px;">
                                <i class="fas fa-user-graduate" style="color:{{ $category->color ?? '#0d6efd' }};"></i> 
                                By {{ $course->instructor->name ?? 'Admin' }}
                            </div>
                            
                            {{-- Meta --}}
                            <div style="display:flex; justify-content:space-between; align-items:center; padding-top:12px; border-top:1px solid #f0f0f0;">
                                <div style="display:flex; gap:14px; font-size:13px; color:var(--gray);">
                                    <span><i class="fas fa-users" style="color:#0d6efd;"></i> {{ number_format($course->total_enrolled) }}</span>
                                    <span><i class="fas fa-star" style="color:#ffc107;"></i> {{ number_format($course->average_rating,1) }}</span>
                                </div>
                                <span style="font-size:13px; color:{{ $category->color ?? '#0d6efd' }}; font-weight:600;">
                                    <i class="fas fa-arrow-right"></i> View
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        {{-- No Results Message --}}
        <div id="noResults" style="display:none; text-align:center; padding:60px 20px; background:#fff; border-radius:20px; margin-top:20px;">
            <i class="fas fa-search" style="font-size:48px; color:#ddd; margin-bottom:16px;"></i>
            <h5 style="color:var(--gray);">No courses found</h5>
            <p style="color:var(--gray-2);">Try changing your filter settings</p>
        </div>

        {{-- Pagination --}}
        <div style="margin-top:40px; display:flex; justify-content:center;" id="paginationContainer">
            {{ $courses->links() }}
        </div>

        {{-- Back to Categories --}}
        <div style="text-align:center; margin-top:40px;">
            <a href="{{ route('categories.index') }}" class="btn btn-outline-primary" style="border-radius:12px; padding:12px 32px;">
                <i class="fas fa-arrow-left"></i> Browse All Categories
            </a>
        </div>
    </div>
</section>

<style>
.course-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.08) !important;
    border-color: transparent !important;
}

.course-card:hover .course-thumb {
    transform: scale(1.05);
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
    box-shadow: 0 2px 10px rgba(0,0,0,0.04);
}
.pagination .page-item.active .page-link {
    background: {{ $category->color ?? '#6C3EF4' }};
    color: #fff;
}
.pagination .page-item .page-link:hover {
    background: {{ $category->color ?? '#6C3EF4' }}15;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const levelFilter = document.getElementById('levelFilter');
    const sortFilter = document.getElementById('sortFilter');
    const courseItems = document.querySelectorAll('.course-item');
    const courseGrid = document.getElementById('coursesGrid');
    const noResults = document.getElementById('noResults');
    const courseCount = document.getElementById('courseCount');

    // Function to filter and sort courses
    function filterAndSortCourses() {
        const selectedLevel = levelFilter.value;
        const sortBy = sortFilter.value;

        // Get visible items after filtering
        let visibleItems = [];

        courseItems.forEach(function(item) {
            const level = item.getAttribute('data-level');
            
            // Check if item matches level filter
            let show = true;
            if (selectedLevel !== 'all' && level !== selectedLevel) {
                show = false;
            }

            if (show) {
                item.style.display = 'block';
                visibleItems.push(item);
            } else {
                item.style.display = 'none';
            }
        });

        // Sort visible items
        if (sortBy !== 'newest') {
            const itemsArray = Array.from(visibleItems);
            
            itemsArray.sort(function(a, b) {
                let valA, valB;
                
                switch(sortBy) {
                    case 'popular':
                        valA = parseInt(a.getAttribute('data-enrolled')) || 0;
                        valB = parseInt(b.getAttribute('data-enrolled')) || 0;
                        return valB - valA;
                        
                    case 'price-low':
                        valA = parseFloat(a.getAttribute('data-price')) || 0;
                        valB = parseFloat(b.getAttribute('data-price')) || 0;
                        return valA - valB;
                        
                    case 'price-high':
                        valA = parseFloat(a.getAttribute('data-price')) || 0;
                        valB = parseFloat(b.getAttribute('data-price')) || 0;
                        return valB - valA;
                        
                    case 'rating':
                        valA = parseFloat(a.getAttribute('data-rating')) || 0;
                        valB = parseFloat(b.getAttribute('data-rating')) || 0;
                        return valB - valA;
                        
                    default:
                        return 0;
                }
            });

            // Re-append sorted items
            itemsArray.forEach(function(item) {
                courseGrid.appendChild(item);
            });
        }

        // Update course count
        const visibleCount = document.querySelectorAll('.course-item[style*="display: block"]').length;
        courseCount.textContent = visibleCount;

        // Show/hide no results
        if (visibleCount === 0) {
            noResults.style.display = 'block';
        } else {
            noResults.style.display = 'none';
        }
    }

    // Event listeners
    levelFilter.addEventListener('change', filterAndSortCourses);
    sortFilter.addEventListener('change', filterAndSortCourses);

    // Trigger initial sort if "newest" is not default
    if (sortFilter.value !== 'newest') {
        filterAndSortCourses();
    }
});
</script>

@endsection