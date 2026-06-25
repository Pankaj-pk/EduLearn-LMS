@extends('layouts.student')
@section('title', 'Dashboard')
@section('content')

<div class="page-content">
    {{-- Stats Cards --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-book-open"></i></div>
                <div class="stat-number">{{ $stats['enrolled'] }}</div>
                <div class="stat-label">Enrolled Courses</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-number">{{ $stats['completed'] }}</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-certificate"></i></div>
                <div class="stat-number">{{ $stats['certs'] }}</div>
                <div class="stat-label">Certificates</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon orange"><i class="fas fa-question-circle"></i></div>
                <div class="stat-number">{{ $stats['quizzes'] }}</div>
                <div class="stat-label">Quiz Attempts</div>
            </div>
        </div>
    </div>

    {{-- ==================== SMART COUPONS ==================== --}}
    @php
        use App\Helpers\CouponHelper;
        $dashboardCoupons = CouponHelper::getDashboardCoupons(3);
        $userPlan = auth()->user()->activeSubscription();
        $userPlanSlug = $userPlan ? $userPlan->plan->slug : null;
    @endphp

    @if($dashboardCoupons->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                @if(!$userPlan)
                    🎁 Welcome Offers Just for You!
                @elseif($userPlanSlug == 'free')
                    🚀 Upgrade & Save Money!
                @elseif($userPlanSlug == 'basic' || $userPlanSlug == 'monthly')
                    ⭐ Upgrade to Pro & Get More Features!
                @elseif($userPlanSlug == 'pro' || $userPlanSlug == 'yearly')
                    👑 Go Enterprise & Unlock Everything!
                @else
                    💎 Exclusive Offers
                @endif
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($dashboardCoupons as $coupon)
                <div class="col-md-4">
                    <div class="p-3 border rounded-3 text-center" style="background: #f8f9fa; transition: all 0.3s;" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform=''">
                        <div style="font-size: 20px; font-weight: 900; color: var(--primary);">
                            {{ $coupon->code }}
                        </div>
                        <div class="text-success fw-bold">
                            @if($coupon->discount_type == 'percentage')
                                {{ $coupon->discount_value }}% OFF
                            @else
                                ₹{{ number_format($coupon->discount_value, 0) }} OFF
                            @endif
                        </div>
                        <div class="small text-muted">
                            @if($coupon->valid_to)
                                Valid till {{ $coupon->valid_to->format('d M Y') }}
                            @else
                                Lifetime
                            @endif
                            @if($coupon->min_purchase > 0)
                                • Min ₹{{ number_format($coupon->min_purchase, 0) }}
                            @endif
                        </div>
                        <a href="{{ route('pricing') }}" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fas fa-arrow-right"></i> View Offer
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    {{-- Recent Enrollments --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Courses</h5>
            <a href="{{ route('student.courses.index') }}" class="btn btn-sm btn-primary">View All</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Course</th>
                        <th>Instructor</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($enrollments as $e)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $e->course->thumbnail_url }}" width="40" height="30" class="rounded" style="object-fit:cover">
                                <span class="fw-bold">{{ $e->course->title }}</span>
                            </div>
                        </td>
                        <td>{{ $e->course->instructor->name }}</td>
                        <td style="min-width:120px">
                            <div class="d-flex align-items-center gap-2">
                                <div class="flex-grow-1">
                                    <div class="progress" style="height:6px;border-radius:10px;">
                                        <div class="progress-bar bg-{{ $e->progress >= 100 ? 'success' : ($e->progress >= 50 ? 'primary' : 'warning') }}" 
                                             style="width:{{ $e->progress }}%; border-radius:10px;"></div>
                                    </div>
                                </div>
                                <span class="fw-bold small">{{ $e->progress }}%</span>
                            </div>
                        </td>
                        <td>
                            @if($e->progress >= 100)
                                <span class="badge bg-success">Completed</span>
                            @elseif($e->progress > 0)
                                <span class="badge bg-primary">In Progress</span>
                            @else
                                <span class="badge bg-secondary">Not Started</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('student.learn', $e->course_id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-play"></i> Continue
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fas fa-book-open fa-2x mb-2"></i>
                            <p>No courses enrolled yet</p>
                            <a href="{{ route('courses.index') }}" class="btn btn-primary btn-sm">Browse Courses</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(108,62,244,0.1);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
    }
    .stat-icon i { font-size: 22px; color: white; }
    .stat-icon.purple { background: linear-gradient(135deg, #6C3EF4, #5328D4); }
    .stat-icon.green { background: linear-gradient(135deg, #4CAF50, #388E3C); }
    .stat-icon.blue { background: linear-gradient(135deg, #2196F3, #1976D2); }
    .stat-icon.orange { background: linear-gradient(135deg, #FF9800, #F57C00); }
    .stat-number { font-size: 28px; font-weight: 800; color: var(--dark); line-height: 1.2; }
    .stat-label { font-size: 13px; color: var(--gray); margin-top: 5px; }
</style>

@endsection