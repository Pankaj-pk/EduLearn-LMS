<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use App\Models\{Lesson,Section,Course};
use Illuminate\Http\Request;

class LessonController extends Controller {
    public function store(Request $r, $sectionId) {
        $section = Section::whereHas('course',fn($q)=>$q->where('user_id',auth()->id()))->findOrFail($sectionId);
        $r->validate(['title'=>'required','type'=>'required|in:video,pdf,text']);
        $data = ['section_id'=>$section->id,'course_id'=>$section->course_id,'title'=>$r->title,'description'=>$r->description,'type'=>$r->type,'duration'=>$r->duration??0,'order_no'=>$r->order_no??0,'is_preview'=>$r->boolean('is_preview'),'is_published'=>true];
        if ($r->type==='video') $data['content']=$r->video_url;
        elseif ($r->type==='text') $data['content']=$r->text_content;
        elseif ($r->type==='pdf' && $r->hasFile('pdf_file')) {
            $f=$r->file('pdf_file'); $n=uniqid().'.'.$f->extension();
            $f->move(public_path('uploads/pdfs'),$n); $data['pdf_file']=$n;
        }
        Lesson::create($data);
        // Update lesson count
        $count = Lesson::where('course_id',$section->course_id)->where('is_published',true)->count();
        Course::where('id',$section->course_id)->update(['total_lessons'=>$count]);
        return back()->with('success','Lesson added.');
    }
    public function destroy($id) {
        $lesson = Lesson::whereHas('section.course',fn($q)=>$q->where('user_id',auth()->id()))->findOrFail($id);
        $cid = $lesson->course_id;
        $lesson->delete();
        $count = Lesson::where('course_id',$cid)->where('is_published',true)->count();
        Course::where('id',$cid)->update(['total_lessons'=>$count]);
        return back()->with('success','Lesson deleted.');
    }
}
