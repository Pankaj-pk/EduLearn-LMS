<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\{Course, Category, Enrollment, Payment, AppNotification, Review ,Setting};
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $r)
    {
    $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }

        $q = Course::published()->with(['instructor', 'category']);
        if ($r->q) $q->where(fn($x) => $x->where('title', 'like', "%{$r->q}%")->orWhere('short_description', 'like', "%{$r->q}%"));
        if ($r->cat) $q->where('category_id', $r->cat);
        if ($r->level) $q->where('level', $r->level);
        if ($r->price === 'free') $q->where('is_free', true);
        if ($r->price === 'paid') $q->where('is_free', false);
        $sort = match ($r->sort) {
            'newest' => 'created_at',
            'rating' => 'average_rating',
            'price_low' => 'price',
            'price_high' => 'price',
            default => 'total_enrolled'
        };
        $dir = $r->sort === 'price_high' ? 'asc' : 'desc';
        $courses = $q->orderBy($sort, $dir)->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        $wishlistIds = auth()->check() ? auth()->user()->wishlists()->pluck('course_id')->toArray() : [];
        return view('public.courses.index', compact('courses', 'categories', 'wishlistIds'));
    }
  public function show($slug)
{

    $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
    $course = Course::with([
        'reviews' => fn($q) => $q->where('is_approved', true)->with('user'),
        'category', 'instructor', 'sections.lessons'
    ])->where('status', 'published')->where('slug', $slug)->firstOrFail();

    $isEnrolled = auth()->check() && auth()->user()->isEnrolledIn($course->id);
    $canEnrollWithSubscription = auth()->check() && auth()->user()->canEnrollInCourse($course);
    
    // Get cheapest plan for subscription option
    $cheapestPlan = \App\Models\SubscriptionPlan::where('is_active', true)
        ->where('price', '>', 0)
        ->orderBy('price')
        ->first();

    return view('public.courses.show', compact('course', 'isEnrolled', 'canEnrollWithSubscription', 'cheapestPlan'));
}
    public function enroll(Request $r, $id)
    {
        $user = auth()->user();
        $course = Course::published()->findOrFail($id);
        if ($user->isEnrolledIn($course->id)) return redirect()->route('student.lesson', $course->id, \App\Models\Lesson::where('course_id', $course->id)->first()?->id);
        if ($course->is_free || $user->hasSubscription()) {
            Enrollment::create(['user_id' => $user->id, 'course_id' => $course->id]);
            $course->increment('total_enrolled');
            AppNotification::create(['user_id' => $user->id, 'title' => 'Enrolled!', 'message' => "Welcome to '{$course->title}'", 'type' => 'success']);
            $firstLesson = \App\Models\Lesson::where('course_id', $course->id)->first();
            return redirect()->route('student.lesson', $course->id, $firstLesson?->id ?? 0)->with('success', 'Enrolled successfully!');
        }
        return redirect()->route('courses.show', $slug ?? $course->slug)->with('info', 'Please purchase this course to enroll.');
    }

    // 🆕 REVIEW ADD METHOD
    public function addReview(Request $request, $courseId)
    { 
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|min:5|max:500',
        ]);

        $user = auth()->user();
        $course = Course::findOrFail($courseId);

        if (!$user->isEnrolledIn($course->id)) {
            return back()->with('error', 'You must be enrolled to review this course.');
        }

        $existing = Review::where('user_id', $user->id)->where('course_id', $course->id)->first();
        if ($existing) {
            return back()->with('error', 'You have already reviewed this course.');
        }

        Review::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'rating' => $request->rating,
            'review_text' => $request->review_text,
            'is_approved' => false, // admin approval required
        ]);

        return back()->with('success', '✅ Review submitted successfully. Thank you!');
    }
}
