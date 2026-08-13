@extends('layouts.public')

@section('title', 'All Categories')
@section('meta_desc', 'Browse all course categories and find the right course for you')

@section('content')

{{-- Page Header with Animated Gradient --}}
<section style="padding:80px 0 60px; background:linear-gradient(135deg, #0d6efd, #6f42c1, #0d6efd); background-size:300% 300%; animation:gradientMove 6s ease infinite; color:#fff; position:relative; overflow:hidden;">
    <div style="position:absolute; top:-50%; right:-20%; width:400px; height:400px; border-radius:50%; background:rgba(255,255,255,0.05);"></div>
    <div style="position:absolute; bottom:-30%; left:-10%; width:300px; height:300px; border-radius:50%; background:rgba(255,255,255,0.03);"></div>
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px; position:relative; z-index:1;">
        <div style="text-align:center;">
            <div style="display:inline-block; background:rgba(255,255,255,0.15); padding:8px 20px; border-radius:50px; font-size:14px; font-weight:600; margin-bottom:16px; backdrop-filter:blur(10px);">
                <i class="fas fa-th-large"></i> Categories
            </div>
            <h1 style="font-size:clamp(32px, 5vw, 52px); font-weight:900; margin-bottom:12px; letter-spacing:-1px;">
                Explore All <span style="color:#A78BFA;">Categories</span>
            </h1>
            <p style="font-size:18px; opacity:0.9; max-width:550px; margin:0 auto;">Find the perfect course in your area of interest and start learning today</p>
            
            {{-- Search Categories --}}
            <div style="max-width:450px; margin:24px auto 0; position:relative;">
                <i class="fas fa-search" style="position:absolute; left:16px; top:50%; transform:translateY(-50%); color:#999;"></i>
                <input type="text" id="categorySearch" placeholder="Search categories..." 
                       style="width:100%; padding:14px 16px 14px 48px; border:none; border-radius:12px; 
                              font-size:15px; outline:none; box-shadow:0 10px 40px rgba(0,0,0,0.15);">
            </div>
        </div>
    </div>
</section>

{{-- Categories Grid --}}
<section style="padding:clamp(40px, 6vw, 70px) 0; background:#f8f9fa;">
    <div class="container-pub" style="max-width:1200px; margin:0 auto; padding:0 20px;">
        
        @if($categories->isEmpty())
            <div style="text-align:center; padding:80px 20px; background:#fff; border-radius:20px;">
                <i class="fas fa-folder-open" style="font-size:72px; color:#e0e0e0; margin-bottom:20px;"></i>
                <h4 style="color:var(--gray);">No categories found</h4>
                <p style="color:var(--gray-2);">Check back later for new categories.</p>
            </div>
        @else
            <div class="row g-4" id="categoryGrid">
                @foreach($categories as $cat)
                <div class="col-md-4 col-lg-3 col-6 category-item" data-name="{{ strtolower($cat->name) }}">
                    <a href="{{ route('category.show', $cat->slug) }}" 
                       style="text-decoration:none; display:block; height:100%;">
                        <div style="background:#fff; padding:30px 16px; border-radius:20px; 
                                    box-shadow:0 5px 20px rgba(0,0,0,0.04); border:1px solid #f0f0f0;
                                    text-align:center; transition:all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
                                    height:100%; cursor:pointer; position:relative; overflow:hidden;">
                            
                            {{-- Hover Background --}}
                            <div style="position:absolute; top:0; left:0; right:0; bottom:0; 
                                        background:linear-gradient(135deg, {{ $cat->color ?? '#0d6efd' }}, {{ $cat->color ?? '#0d6efd' }}dd);
                                        opacity:0; transition:all 0.4s ease; border-radius:20px;"></div>
                            
                            {{-- Icon --}}
                            <div style="width:72px; height:72px; border-radius:20px; 
                                        background:{{ $cat->color ?? '#0d6efd' }}15; 
                                        display:flex; align-items:center; justify-content:center; 
                                        margin:0 auto 16px; font-size:34px; 
                                        color:{{ $cat->color ?? '#0d6efd' }};
                                        transition:all 0.4s ease; position:relative; z-index:1;">
                                <i class="{{ $cat->icon ?? 'fas fa-book' }}"></i>
                            </div>
                            
                            {{-- Name --}}
                            <div style="font-weight:700; font-size:17px; color:#1a1a2e; margin-bottom:4px; transition:all 0.4s ease; position:relative; z-index:1;">
                                {{ $cat->name }}
                            </div>
                            
                            {{-- Count --}}
                            <div style="font-size:13px; color:var(--gray); transition:all 0.4s ease; position:relative; z-index:1;">
                                <i class="fas fa-book-open" style="font-size:11px;"></i> {{ $cat->courses_count }} {{ Str::plural('course', $cat->courses_count) }}
                            </div>

                            {{-- Arrow --}}
                            <div style="position:absolute; bottom:16px; right:16px; width:32px; height:32px; 
                                        border-radius:50%; background:{{ $cat->color ?? '#0d6efd' }}; 
                                        color:#fff; display:flex; align-items:center; justify-content:center; 
                                        font-size:12px; opacity:0; transform:translateX(-10px); 
                                        transition:all 0.4s ease; z-index:1;">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

            {{-- No Results --}}
            <div id="noResults" style="display:none; text-align:center; padding:60px 20px; background:#fff; border-radius:20px; margin-top:20px;">
                <i class="fas fa-search" style="font-size:48px; color:#ddd; margin-bottom:16px;"></i>
                <h5 style="color:var(--gray);">No categories found</h5>
                <p style="color:var(--gray-2);">Try searching with a different keyword</p>
            </div>
        @endif

        {{-- Back to Home --}}
        <div style="text-align:center; margin-top:40px;">
            <a href="{{ route('home') }}" class="btn btn-outline-primary" style="border-radius:12px; padding:12px 32px;">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>
</section>

<style>
@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.category-item .card-hover {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.category-item:hover .card-hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 60px rgba(0,0,0,0.08) !important;
}

.category-item:hover .card-hover > div:first-child {
    opacity: 1 !important;
}

.category-item:hover .card-hover .category-icon {
    background: rgba(255,255,255,0.2) !important;
    color: #fff !important;
}

.category-item:hover .card-hover .category-name {
    color: #fff !important;
}

.category-item:hover .card-hover .category-count {
    color: rgba(255,255,255,0.8) !important;
}

.category-item:hover .card-hover .category-arrow {
    opacity: 1 !important;
    transform: translateX(0) !important;
}

/* Search highlight */
.category-item.hidden {
    display: none !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('categorySearch');
    const categoryItems = document.querySelectorAll('.category-item');
    const noResults = document.getElementById('noResults');

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const query = this.value.toLowerCase().trim();
            let found = false;

            categoryItems.forEach(function(item) {
                const name = item.getAttribute('data-name') || '';
                if (name.includes(query) || query === '') {
                    item.classList.remove('hidden');
                    found = true;
                } else {
                    item.classList.add('hidden');
                }
            });

            // Show/hide no results
            if (noResults) {
                const visibleItems = document.querySelectorAll('.category-item:not(.hidden)');
                if (visibleItems.length === 0 && query !== '') {
                    noResults.style.display = 'block';
                } else {
                    noResults.style.display = 'none';
                }
            }
        });
    }
});
</script>

@endsection