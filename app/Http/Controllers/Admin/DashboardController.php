<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Course, Payment, Enrollment, Certificate, Category};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'students'    => User::where('role', 'student')->count(),
            'instructors' => User::where('role', 'instructor')->count(),
            'courses'     => Course::where('status', 'published')->count(),
            'revenue'     => Payment::where('status', 'completed')->sum('amount'),
            'enrollments' => Enrollment::count(),
            'certificates'=> Certificate::count(),
        ];

        $pending_courses = Course::where('status', 'pending')->count();

        $recent_enrollments = Enrollment::with(['user', 'course'])
            ->latest()->limit(8)->get();

        $recent_payments = Payment::with('user')
            ->latest()->limit(5)->get();

        $top_courses = Course::withCount('enrollments')
            ->with(['instructor','category'])
            ->where('status','published')
            ->orderByDesc('enrollments_count')
            ->limit(5)->get();

        // Monthly revenue for chart (last 6 months)
$monthly_revenue = Payment::where('status', 'completed')
    ->where('created_at', '>=', now()->subMonths(6))
    ->selectRaw("
        DATE_FORMAT(created_at, '%Y-%m') as month_key,
        DATE_FORMAT(MIN(created_at), '%b') as month,
        SUM(amount) as total
    ")
    ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
    ->orderBy('month_key')
    ->get();

        return view('admin.dashboard', compact(
            'stats', 'pending_courses', 'recent_enrollments',
            'recent_payments', 'top_courses', 'monthly_revenue'
        ));
    }
}
