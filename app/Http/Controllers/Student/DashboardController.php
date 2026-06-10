<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\{Enrollment,Certificate,QuizAttempt,AppNotification};

class DashboardController extends Controller {
    public function index() {
        $user = auth()->user();
        $stats = [
            'enrolled'  => $user->enrollments()->count(),
            'completed' => 0,
            'certs'     => $user->certificates()->count(),
            'quizzes'   => $user->quizAttempts()->count(),
        ];
        $enrollments = Enrollment::where('user_id',$user->id)->with('course.instructor')->latest()->limit(6)->get();
        // enrich with progress
        foreach($enrollments as $e) {
            $e->progress = $user->getCourseProgress($e->course_id);
        }
        $stats['completed'] = $enrollments->filter(fn($e)=>$e->progress>=100)->count();
        $certificates = $user->certificates()->with('course')->latest()->limit(4)->get();
        $subscription = $user->activeSubscription();
        return view('student.dashboard',compact('stats','enrollments','certificates','subscription'));
    }
}
