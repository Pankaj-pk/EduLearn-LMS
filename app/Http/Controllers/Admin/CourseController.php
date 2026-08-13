<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Course,Category,AppNotification, Setting };
use Illuminate\Http\Request;

class CourseController extends Controller {
    public function index(Request $r) {

        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return view('maintenance');
        }

        $q = Course::with(['instructor','category'])->latest();
        if ($r->status) $q->where('status',$r->status);
        if ($r->q) $q->where(function($query) use($r){ $query->where('title','like',"%{$r->q}%")->orWhereHas('instructor',fn($x)=>$x->where('name','like',"%{$r->q}%")); });
        $courses = $q->paginate(6);
        $categories = Category::all();
        return view('admin.courses.index', compact('courses','categories'));
    }
    public function approve($id) {
        $course = Course::findOrFail($id);
        $course->update(['status'=>'published']);
        AppNotification::create(['user_id'=>$course->user_id,'title'=>'Course Approved!','message'=>"Your course '{$course->title}' is now live.",'type'=>'success','link'=>route('courses.show',$course->slug)]);
        return back()->with('success','Course approved and published.');
    }
    public function reject(Request $r, $id) {
        $course = Course::findOrFail($id);
        $course->update(['status'=>'rejected','rejection_reason'=>$r->reason]);
        AppNotification::create(['user_id'=>$course->user_id,'title'=>'Course Rejected','message'=>"Your course '{$course->title}' was rejected.",'type'=>'danger']);
        return back()->with('success','Course rejected.');
    }
    public function destroy($id) {
        Course::findOrFail($id)->delete();
        return back()->with('success','Course deleted.');
    }
}
