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
        'last_login'
    ];

    protected $hidden = ['password', 'remember_token', 'verification_token'];

    protected $casts = [
        'email_verified' => 'boolean',
        'is_active'      => 'boolean',
        'last_login'     => 'datetime',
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

    /**
     * Get features of the current active plan (or Free plan if none).
     */
    public function getPlanFeaturesAttribute(): array
    {
        $sub = $this->activeSubscription();
        if (!$sub || !$sub->plan) {
            $freePlan = SubscriptionPlan::where('slug', 'free')->first();
            return $freePlan ? $freePlan->features : [];
        }
        return $sub->plan->features;
    }

    /**
     * Check if user has unlimited access (Basic/Pro/Enterprise).
     */
    public function hasUnlimitedAccess(): bool
    {
        $sub = $this->activeSubscription();
        if (!$sub) return false;
        return !in_array($sub->plan->slug, ['free']);
    }

    /**
     * Remaining enrollment slots for Free plan (max 2 free courses).
     * Returns a large number for paid plans.
     */
    public function getRemainingEnrollmentSlots(): int
    {
        $sub = $this->activeSubscription();
        $isFree = !$sub || $sub->plan->slug === 'free';

        if (!$isFree) {
            return PHP_INT_MAX;
        }

        $maxFreeEnrollments = 2;
        // Count only free courses that the user has enrolled in
        $enrolledFreeCourses = $this->enrollments()
            ->where('is_active', true)
            ->whereHas('course', fn($q) => $q->where('is_free', true))
            ->count();

        return max(0, $maxFreeEnrollments - $enrolledFreeCourses);
    }

    /**
     * Determine if the user can enroll in a specific course.
     */
    public function canEnrollInCourse($course): bool
    {
        if ($this->isEnrolledIn($course->id)) return false;

        // Free courses: check remaining slots
        if ($course->is_free) {
            return $this->getRemainingEnrollmentSlots() > 0;
        }

        // Paid courses: only Basic/Pro/Enterprise can enroll
        return $this->hasUnlimitedAccess();
    }

    /**
     * Check if user can download certificates (only Basic/Pro/Enterprise).
     */
    public function canGetCertificate(): bool
    {
        $sub = $this->activeSubscription();
        if (!$sub) return false;
        return in_array($sub->plan->slug, ['basic', 'pro', 'enterprise']);
    }

    /**
     * Check if user can download certificate PDF (Pro/Enterprise only)
     */
    public function canDownloadCertificate(): bool
    {
        $sub = $this->activeSubscription();
        if (!$sub) return false;
        // Only Pro and Enterprise can download (Basic cannot)
        return in_array($sub->plan->slug, ['pro', 'enterprise']);
    }

    public function download($id)
{
    $cert = Certificate::where('user_id', auth()->id())->with(['user', 'course'])->findOrFail($id);
    
    // Check if user is allowed to download PDF
    if (!auth()->user()->canDownloadCertificate()) {
        return redirect()->route('student.certificates.index')
            ->with('error', 'Downloading certificates is available only for Pro and Enterprise plans. Please upgrade to download.');
    }
    
    return view('student.certificates.download', compact('cert'));
}
}
