<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use App\Models\{Section,Course};
use Illuminate\Http\Request;

class SectionController extends Controller {
    public function store(Request $r, $courseId) {
        $course = Course::where('user_id',auth()->id())->findOrFail($courseId);
        $r->validate(['title'=>'required']);
        Section::create(['course_id'=>$course->id,'title'=>$r->title,'order_no'=>$r->order_no??0]);
        return back()->with('success','Section added.');
    }
    public function destroy($id) {
        Section::whereHas('course',fn($q)=>$q->where('user_id',auth()->id()))->findOrFail($id)->delete();
        return back()->with('success','Section deleted.');
    }
}
