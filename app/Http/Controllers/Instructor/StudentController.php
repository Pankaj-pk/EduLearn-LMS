<?php
namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StudentController extends Controller 
{
    public function index(Request $request) 
    {
        $userId = auth()->id();
        
        $query = Enrollment::whereHas('course', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with(['user', 'course']);
        
        // Filter by course
        if ($request->filled('course') && $request->course != '') {
            $query->where('course_id', $request->course);
        }
        
        // Search by student name or email
        if ($request->filled('q')) {
            $search = $request->q;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by progress
        if ($request->filled('progress') && $request->progress != '') {
            $progressRange = $request->progress;
            $query->whereHas('user', function($q) use ($progressRange, $query) {
                // This requires a more complex subquery, we'll filter after getting results
                // Or handle it in PHP after pagination
            });
        }
        
        $enrollments = $query->latest()->paginate(5);
        
        // Apply progress filter in PHP (since progress is calculated dynamically)
        if ($request->filled('progress') && $request->progress != '') {
            $range = $request->progress;
            $enrollments = $enrollments->filter(function($enrollment) use ($range) {
                $progress = $enrollment->user->getCourseProgress($enrollment->course_id);
                
                if ($range == '0-25') return $progress >= 0 && $progress <= 25;
                if ($range == '26-50') return $progress >= 26 && $progress <= 50;
                if ($range == '51-75') return $progress >= 51 && $progress <= 75;
                if ($range == '76-99') return $progress >= 76 && $progress <= 99;
                if ($range == '100') return $progress == 100;
                return true;
            });
        }
        
        $courses = \App\Models\Course::where('user_id', $userId)->get();
        
        return view('instructor.students.index', compact('enrollments', 'courses'));
    }
}