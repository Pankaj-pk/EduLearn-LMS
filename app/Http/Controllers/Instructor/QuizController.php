<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use App\Models\{Quiz,Question,QuestionOption,Course};
use Illuminate\Http\Request;

class QuizController extends Controller {
    public function index() {
        $quizzes = Quiz::whereHas('course',fn($q)=>$q->where('user_id',auth()->id()))->with('course')->withCount(['questions','attempts'])->latest()->paginate(12);
        return view('instructor.quizzes.index',compact('quizzes'));
    }
    public function create() {
        $courses = Course::where('user_id',auth()->id())->where('status','published')->get();
        return view('instructor.quizzes.create',compact('courses'));
    }
    public function store(Request $r) {
        $r->validate(['course_id'=>'required','title'=>'required']);
        Course::where('user_id',auth()->id())->findOrFail($r->course_id);
        $quiz = Quiz::create($r->only(['course_id','title','description','time_limit','passing_marks','max_attempts'])+['shuffle_questions'=>$r->boolean('shuffle_questions'),'is_published'=>true]);
        return redirect()->route('instructor.quizzes.edit',$quiz->id)->with('success','Quiz created. Now add questions.');
    }
    public function edit($id) {
        $quiz = Quiz::whereHas('course',fn($q)=>$q->where('user_id',auth()->id()))->with(['questions.options','course'])->findOrFail($id);
        $courses = Course::where('user_id',auth()->id())->get();
        return view('instructor.quizzes.edit',compact('quiz','courses'));
    }
    public function destroy($id) {
        Quiz::whereHas('course',fn($q)=>$q->where('user_id',auth()->id()))->findOrFail($id)->delete();
        return redirect()->route('instructor.quizzes.index')->with('success','Quiz deleted.');
    }
    public function addQuestion(Request $r,$id) {
        $quiz = Quiz::whereHas('course',fn($q)=>$q->where('user_id',auth()->id()))->findOrFail($id);
        $r->validate(['question_text'=>'required']);
        $q = Question::create(['quiz_id'=>$quiz->id,'question_text'=>$r->question_text,'question_type'=>$r->question_type??'single','marks'=>$r->marks??1,'explanation'=>$r->explanation,'order_no'=>$r->order_no??0]);
        $options=$r->options??[]; $correct=$r->correct??[];
        foreach($options as $i=>$opt) {
            if(!trim($opt)) continue;
            QuestionOption::create(['question_id'=>$q->id,'option_text'=>$opt,'is_correct'=>in_array($i,(array)$correct)]);
        }
        return back()->with('success','Question added.');
    }
    public function destroyQuestion($id) {
        Question::whereHas('quiz.course',fn($q)=>$q->where('user_id',auth()->id()))->findOrFail($id)->delete();
        return back()->with('success','Question deleted.');
    }
}
