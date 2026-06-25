<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\{Course, Category, SubscriptionPlan, User, Setting};

class HomeController extends Controller
{
    public function index()
    {
        $featured = Course::published()->featured()->with(['instructor', 'category'])->latest()->limit(6)->get();
        $popular  = Course::published()->with(['instructor', 'category'])->orderByDesc('total_enrolled')->limit(8)->get();
        $categories = Category::where('is_active', true)->withCount(['courses' => fn($q) => $q->where('status', 'published')])->limit(8)->get();
        $plans    = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();
        $stats    = ['students' => User::where('role', 'student')->count(), 'courses' => Course::published()->count(), 'instructors' => User::where('role', 'instructor')->count()];
        return view('public.home', compact('featured', 'popular', 'categories', 'plans', 'stats'));
    }
    public function about()
    {
        return view('public.about');
    }
    public function features()
    {
        return view('public.features');
    }
    public function pricing()
    {
        $plans = SubscriptionPlan::where('is_active', true)->orderBy('price')->get();
        return view('public.pricing', compact('plans'));
    }
    public function contact()
    {
        return view('public.contact');
    }
    public function contactSubmit(\Illuminate\Http\Request $r)
    {
        $r->validate(['name' => 'required', 'email' => 'required|email', 'message' => 'required|min:10']);
        return back()->with('success', 'Thanks! We will get back to you within 24 hours.');
    }
}
