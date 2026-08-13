<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    public function index()
    {
        return view('instructor.profile');
    }
    public function update(Request $r)
    {
        $user = auth()->user();
        $data = ['name' => $r->name, 'phone' => $r->phone, 'bio' => $r->bio];
        if ($r->hasFile('avatar')) {
            $f = $r->file('avatar');
            $n = uniqid() . '.' . $f->extension();
            $f->move(public_path('uploads/avatars'), $n);
            $data['avatar'] = $n;
        }
        if ($r->filled('new_password')) {
            if (!Hash::check($r->current_password, $user->password)) return back()->with('error', 'Current password incorrect.');
            $data['password'] = Hash::make($r->new_password);
        }
        $user->update($data);
        return back()->with('success', 'Profile updated.');
    }
public function show($id, $slug = null)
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

        // Calculate average rating from all courses
        $avgRating = Course::where('user_id', $instructor->id)
            ->where('status', 'published')
            ->avg('average_rating');

        $instructor->average_rating = $avgRating ?? 4.5;

        // Get instructor's courses
        $courses = Course::where('user_id', $instructor->id)
            ->where('status', 'published')
            ->with(['category'])
            ->orderBy('created_at', 'desc')
            ->paginate(9);

        return view('public.instructor-profile', compact('instructor', 'courses'));
    }   

}
