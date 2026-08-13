<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Mail\InstructorApprovedMail;

class UserController extends Controller
{
    // ============================================
    // STUDENT METHODS
    // ============================================
    
    public function students(Request $r)
    {
        $q = User::where('role', 'student')->withCount(['enrollments', 'certificates']);
        if ($r->q) $q->where(fn($x) => $x->where('name', 'like', "%{$r->q}%")->orWhere('email', 'like', "%{$r->q}%"));
        $students = $q->latest()->paginate(10);
        return view('admin.students.index', compact('students'));
    }
    
    public function studentDetail($id)
    {
        $student = User::with(['enrollments.course', 'certificates.course', 'payments', 'quizAttempts.quiz'])->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }

    // ============================================
    // INSTRUCTOR METHODS
    // ============================================
    
    public function instructors(Request $r)
    {
        $q = User::where('role', 'instructor')->withCount('courses');
        if ($r->q) $q->where(fn($x) => $x->where('name', 'like', "%{$r->q}%")->orWhere('email', 'like', "%{$r->q}%"));
        $instructors = $q->latest()->paginate(10);
        return view('admin.instructors.index', compact('instructors'));
    }
    
    public function instructorDetail($id)
    {
        $instructor = User::with(['courses' => function($query) {
            $query->withCount('enrollments');
        }])
        ->where('role', 'instructor')
        ->findOrFail($id);

        // Students count
        $instructor->students_count = DB::table('enrollments')
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->where('courses.user_id', $id)
            ->distinct('enrollments.user_id')
            ->count('enrollments.user_id');

        // Reviews count
        $instructor->reviews_count = DB::table('reviews')
            ->join('courses', 'reviews.course_id', '=', 'courses.id')
            ->where('courses.user_id', $id)
            ->count();

        // Get recent students using raw query (works with all MySQL versions)
        $recent_students = DB::select("
            SELECT u.id, u.name, u.email, u.phone, u.avatar, 
                   c.title as course_title, e.created_at as enrolled_at
            FROM users u
            INNER JOIN enrollments e ON e.user_id = u.id
            INNER JOIN courses c ON c.id = e.course_id
            WHERE c.user_id = ?
            ORDER BY e.created_at DESC
            LIMIT 10
        ", [$id]);

        // Convert to collection
        $recent_students = collect($recent_students);

        return view('admin.instructors.show', compact('instructor', 'recent_students'));
    }
    
    public function approveInstructor($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'is_approved' => true,
            'is_active' => true,
        ]);

        // Send email to instructor
        try {
            Mail::to($user->email)->send(new InstructorApprovedMail($user));
        } catch (\Exception $e) {
            \Log::error('Instructor approval email failed: ' . $e->getMessage());
        }
        
        // Send notification
        AppNotification::create([
            'user_id' => $user->id,
            'title' => 'Account Approved! ✅',
            'message' => 'Your instructor account has been approved. You can now login and start teaching.',
            'type' => 'success',
        ]);

        return back()->with('success', 'Instructor approved successfully.');
    }

    // ============================================
    // COMMON METHODS
    // ============================================
    
    public function toggle($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        $status = $user->is_active ? 'activated' : 'blocked';
        return back()->with('success', "User {$status} successfully.");
    }
    
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User deleted successfully.');
    }
}