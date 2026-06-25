<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AppNotification; 
use Illuminate\Http\Request;

class UserController extends Controller { 
    public function students(Request $r) {
        $q = User::where('role','student')->withCount(['enrollments','certificates']);
        if ($r->q) $q->where(fn($x)=>$x->where('name','like',"%{$r->q}%")->orWhere('email','like',"%{$r->q}%"));
        $students = $q->latest()->paginate(6);
        return view('admin.students.index', compact('students'));
    }
    public function studentDetail($id) {
        $student = User::with(['enrollments.course','certificates.course','payments','quizAttempts.quiz'])->findOrFail($id);
        return view('admin.students.show', compact('student'));
    }
public function instructors(Request $r)
{
    $q = User::where('role', 'instructor')->withCount('courses');
    if ($r->q) $q->where(fn($x)=>$x->where('name','like',"%{$r->q}%")->orWhere('email','like',"%{$r->q}%"));
    $instructors = $q->latest()->paginate(6);
    return view('admin.instructors.index', compact('instructors'));
}
    public function toggle($id) {
        $user = User::findOrFail($id);
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success','User status updated.');
    }
    public function destroy($id) {
        User::findOrFail($id)->delete();
        return back()->with('success','User deleted.');
    }

    public function approveInstructor($id)
{
    $user = User::findOrFail($id);
    $user->update(['is_approved' => true]);
    
    // Send notification (optional)
    AppNotification::create([
        'user_id' => $user->id,
        'title' => 'Account Approved! ✅',
        'message' => 'Your instructor account has been approved. You can now login and start teaching.',
        'type' => 'success',
    ]);
    
    return back()->with('success', 'Instructor approved successfully.');
}
}
