<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\{Course, Enrollment, Payment, Review, Setting};

class DashboardController extends Controller
{
    public function index()
    {
     


        $user = auth()->user();
        $stats = [
            'courses' => Course::where('user_id', $user->id)->where('status', 'published')->count(),
            'students' => Enrollment::whereHas('course', fn($q) => $q->where('user_id', $user->id))->distinct('user_id')->count(),
            'earnings' => Payment::whereHas('course', fn($q) => $q->where('user_id', $user->id))->where('status', 'completed')->sum('amount') * 0.7,
            'reviews' => Review::whereHas('course', fn($q) => $q->where('user_id', $user->id))->count(),
        ];
        $courses = Course::where('user_id', $user->id)->withCount('enrollments')->latest()->limit(5)->get();
        $recent_students = Enrollment::whereHas('course', fn($q) => $q->where('user_id', $user->id))->with(['user', 'course'])->latest()->limit(8)->get();
        return view('instructor.dashboard', compact('stats', 'courses', 'recent_students'));
    }
}
