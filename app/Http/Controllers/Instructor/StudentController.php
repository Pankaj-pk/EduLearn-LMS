<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class StudentController extends Controller {
    public function index(Request $r) {
        $uid = auth()->id();
        $q = Enrollment::whereHas('course',fn($q)=>$q->where('user_id',$uid))->with(['user','course']);
        if ($r->course) $q->where('course_id',$r->course);
        if ($r->q) $q->whereHas('user',fn($x)=>$x->where('name','like',"%{$r->q}%"));
        $enrollments = $q->latest()->paginate(20);
        $courses = \App\Models\Course::where('user_id',$uid)->get();
        return view('instructor.students.index',compact('enrollments','courses'));
    }
}
