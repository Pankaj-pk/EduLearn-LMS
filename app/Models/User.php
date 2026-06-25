<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, Billable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'bio',
        'email_verified',
        'verification_token',
        'is_active',
        'is_approved',
        'last_login'
    ];

    protected $hidden = ['password', 'remember_token', 'verification_token'];

    protected $casts = [
        'email_verified' => 'boolean',
        'is_active'      => 'boolean',
        'is_approved'    => 'boolean',
        'last_login'     => 'datetime',
        'is_online' => 'boolean',
        'last_seen' => 'datetime',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    public function isInstructor(): bool
    {
        return $this->role === 'instructor';
    }
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')->withTimestamps();
    }
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
    public function lessonProgress()
    {
        return $this->hasMany(LessonProgress::class);
    }
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
    public function notifications()
    {
        return $this->hasMany(AppNotification::class);
    }
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function activeSubscription()
    {
        return $this->subscriptions()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->with('plan')->latest()->first();
    }

    public function hasSubscription(): bool
    {
        return $this->activeSubscription() !== null;
    }

    public function isEnrolledIn($courseId): bool
    {
        return $this->enrollments()->where('course_id', $courseId)->where('is_active', true)->exists();
    }

    public function getCourseProgress($courseId): int
    {
        $total = Lesson::where('course_id', $courseId)->where('is_published', true)->count();
        if ($total === 0) return 0;
        $done = $this->lessonProgress()->where('course_id', $courseId)->where('is_completed', true)->count();
        return (int) round(($done / $total) * 100);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar === 'default.png' || empty($this->avatar)) {
            return asset('assets/images/default-avatar.svg');
        }
        return asset('uploads/avatars/' . $this->avatar);
    }

    public function getTotalEarnings(): float
    {
        return Payment::whereHas('course', fn($q) => $q->where('user_id', $this->id))
            ->where('type', 'course')->where('status', 'completed')
            ->sum('amount') * (config('app.instructor_commission', 70) / 100);
    }

    // ==================== PLAN & ACCESS METHODS ====================

    public function getPlanFeaturesAttribute(): array
    {
        $sub = $this->activeSubscription();
        if (!$sub || !$sub->plan) {
            $freePlan = SubscriptionPlan::where('slug', 'free')->first();
            return $freePlan ? $freePlan->features : [];
        }
        return $sub->plan->features;
    }

    public function hasUnlimitedAccess(): bool
    {
        $sub = $this->activeSubscription();
        if (!$sub) return false;
        return !in_array($sub->plan->slug, ['free']);
    }

    public function getRemainingEnrollmentSlots(): int
    {
        $sub = $this->activeSubscription();
        $isFree = !$sub || $sub->plan->slug === 'free';

        if (!$isFree) {
            return PHP_INT_MAX;
        }

        $maxFreeEnrollments = 2;
        $enrolledFreeCourses = $this->enrollments()
            ->where('is_active', true)
            ->whereHas('course', fn($q) => $q->where('is_free', true))
            ->count();

        return max(0, $maxFreeEnrollments - $enrolledFreeCourses);
    }

    public function canEnrollInCourse($course): bool
    {
        if ($this->isEnrolledIn($course->id)) return false;

        if ($course->is_free) {
            return $this->getRemainingEnrollmentSlots() > 0;
        }

        return $this->hasUnlimitedAccess();
    }

    public function canGetCertificate(): bool
    {
        $sub = $this->activeSubscription();
        if (!$sub) return false;
        return in_array($sub->plan->slug, ['basic', 'pro', 'enterprise']);
    }

    public function canDownloadCertificate(): bool
    {
        $sub = $this->activeSubscription();
        if (!$sub) return false;

        // Pro ka slug 'yearly' hai, Enterprise ka 'enterprise'
        return in_array($sub->plan->slug, ['yearly', 'enterprise']);
    }

    public function getAvatarHtml($size = 38)
    {
        if ($this->avatar && $this->avatar != 'default.png') {
            $path = public_path('uploads/avatars/' . $this->avatar);
            if (file_exists($path)) {
                return '<img src="' . asset('uploads/avatars/' . $this->avatar) . '" 
                     class="rounded-circle me-3" 
                     style="width:' . $size . 'px;height:' . $size . 'px;object-fit:cover;border:1px solid #eee">';
            }
        }
        return '<div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3" 
                 style="width:' . $size . 'px;height:' . $size . 'px;font-size:' . round($size * 0.4) . 'px">
              👤
            </div>';
    }

    public function isApproved(): bool
    {
        if ($this->role !== 'instructor') return true;
        return $this->is_approved;
    }

    public function updateLastSeen()
{
    $this->update(['last_seen' => now(), 'is_online' => true]);
}

public function markOffline()
{
    $this->update(['is_online' => false]);
}

public function getLastSeenAttribute($value)
{
    if ($this->is_online) {
        return 'Online';
    }
    
    if (!$value) {
        return 'Offline';
    }
    
    $diff = now()->diffInMinutes($value);
    
    if ($diff < 1) return 'Just now';
    if ($diff < 60) return $diff . ' minutes ago';
    if ($diff < 1440) return round($diff / 60) . ' hours ago';
    return $value->format('d M Y');
}
}
