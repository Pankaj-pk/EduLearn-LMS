<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\{Course, Category, SubscriptionPlan, User, Setting};

class HomeController extends Controller
{
    public function index()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }


        $featured = Course::published()->featured()->with(['instructor', 'category'])->latest()->limit(6)->get();
        $popular  = Course::published()->with(['instructor', 'category'])->orderByDesc('total_enrolled')->limit(8)->get();
        $categories = Category::where('is_active', true)->withCount(['courses' => fn($q) => $q->where('status', 'published')])->limit(8)->get();
        $plans    = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();
        //$stats    = ['students' => User::where('role', 'student')->count(), 'courses' => Course::published()->count(), 'instructors' => User::where('role', 'instructor')->count()];
        $settings = Setting::all()->keyBy('key');

        // Get instructors for home page
        $instructors = User::where('role', 'instructor')->where('is_approved', true)->where('is_active', true)->withCount(['courses' => function ($q) {
            $q->where('status', 'published');
        }])->latest()->get();

        $stats = [
            'students' => User::where('role', 'student')->count(),
            'courses' => Course::published()->count(),
            'instructors' => User::where('role', 'instructor')->count(),
        ];

        $stats['students_formatted'] = $stats['students'] >= 1000
            ? number_format($stats['students'] / 1000, 1) . 'K+'
            : $stats['students'] . '+';

        $stats['courses_formatted'] = $stats['courses'] >= 1000
            ? number_format($stats['courses'] / 1000, 1) . 'K+'
            : $stats['courses'] . '+';

        return view('public.home', compact('featured', 'popular', 'categories', 'plans', 'stats', 'instructors', 'settings'));
    }
    public function instructor_profile(\Illuminate\Http\Request $request)
    {
        $query = User::where('role', 'instructor')
            ->where('is_approved', true)
            ->where('is_active', true)
            ->withCount(['courses' => function ($q) {
                $q->where('status', 'published');
            }]);

        // 🔥 Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        $instructors = $query->latest()->paginate(12);

        return view('public.instructors', compact('instructors'));
    }

    public function show($id)
    {
        $instructor = User::where('role', 'instructor')
            ->where('is_approved', true)
            ->where('is_active', true)
            ->withCount(['courses' => function ($q) {
                $q->where('status', 'published');
            }])
            ->findOrFail($id);

        // Calculate total students (unique students enrolled in instructor's courses)
        $totalStudents = Course::where('user_id', $instructor->id)
            ->where('status', 'published')
            ->withCount('enrollments')
            ->get()
            ->sum('enrollments_count');

        $instructor->total_students = $totalStudents;

        // Get instructor's courses
        $courses = Course::where('user_id', $instructor->id)
            ->where('status', 'published')
            ->with(['category'])
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('public.instructor-profile', compact('instructor', 'courses'));
    }


    public function about()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
        return view('public.about');
    }
    public function features()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
        return view('public.features');
    }
    public function pricing()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();
        return view('public.pricing', compact('plans'));
    }
    public function contact()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
        return view('public.contact');
    }
    public function contactSubmit(\Illuminate\Http\Request $r)
    {
        $r->validate(['name' => 'required', 'email' => 'required|email', 'message' => 'required|min:10']);
        return back()->with('success', 'Thanks! We will get back to you within 24 hours.');
    }


    /**
     * Display all categories
     */
    public function categories()
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
        $categories = Category::where('is_active', true)
            ->withCount(['courses' => fn($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->get();

        return view('public.categories', compact('categories'));
    }

    /**
     * Display courses by category
     */
    public function categoryShow($slug)
    {
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->withCount(['courses' => fn($q) => $q->where('status', 'published')])
            ->firstOrFail();

        $courses = Course::where('category_id', $category->id)
            ->where('status', 'published')
            ->with(['instructor', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('public.category-detail', compact('category', 'courses'));
    }
}
