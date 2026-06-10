<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\{Quiz,QuizAttempt,AppNotification};
use Illuminate\Http\Request;

class QuizController extends Controller {
    public function index() {
        $user = auth()->user();
        $quizzes = Quiz::whereHas('course',fn($q)=>$q->whereHas('enrollments',fn($e)=>$e->where('user_id',$user->id)))->with('course')->where('is_published',true)->get();
        foreach($quizzes as $q) {
            $q->attempt_count = QuizAttempt::where('user_id',$user->id)->where('quiz_id',$q->id)->count();
            $q->best_score = QuizAttempt::where('user_id',$user->id)->where('quiz_id',$q->id)->max('score');
            $q->last_passed = QuizAttempt::where('user_id',$user->id)->where('quiz_id',$q->id)->where('passed',true)->exists();
        }
        return view('student.quizzes.index',compact('quizzes'));
    }
    public function show($id) {
        $user = auth()->user();
        $quiz = Quiz::with(['questions.options','course'])->where('is_published',true)->findOrFail($id);
        if (!$user->isEnrolledIn($quiz->course_id)) return redirect()->route('student.courses.index');
        $attempt_count = QuizAttempt::where('user_id',$user->id)->where('quiz_id',$id)->count();
        $last_attempt = QuizAttempt::where('user_id',$user->id)->where('quiz_id',$id)->latest()->first();
        if ($quiz->shuffle_questions) $quiz->setRelation('questions',$quiz->questions->shuffle());
        return view('student.quizzes.show',compact('quiz','attempt_count','last_attempt'));
    }
    public function submit(Request $r, $id) {
        $user = auth()->user();
        $quiz = Quiz::with(['questions.options'])->findOrFail($id);
        $attempt_count = QuizAttempt::where('user_id',$user->id)->where('quiz_id',$id)->count();
        if ($attempt_count >= $quiz->max_attempts) return redirect()->route('student.quizzes.show',$id)->with('error','Max attempts reached.');
        $total=0; $obtained=0; $answers=[];
        foreach($quiz->questions as $q) {
            $total += $q->marks;
            $selected = (array)($r->input("answer_{$q->id}",[]) );
            $correct = $q->correctOptions->pluck('id')->toArray();
            $is_correct = !array_diff($correct,$selected) && !array_diff($selected,$correct) && !empty($selected);
            if ($is_correct) $obtained += $q->marks;
            $answers[$q->id] = ['selected'=>$selected,'correct'=>$correct,'is_correct'=>$is_correct];
        }
        $score = $total>0 ? round(($obtained/$total)*100,2) : 0;
        $passed = $score >= $quiz->passing_marks;
        QuizAttempt::create(['user_id'=>$user->id,'quiz_id'=>$id,'score'=>$score,'total_marks'=>$total,'obtained_marks'=>$obtained,'passed'=>$passed,'answers'=>$answers,'started_at'=>now(),'completed_at'=>now()]);
        if ($passed) AppNotification::create(['user_id'=>$user->id,'title'=>'Quiz Passed! 🎉','message'=>"You passed '{$quiz->title}' with {$score}%",'type'=>'success']);
        return redirect()->route('student.quizzes.show',$id)->with(['result'=>compact('score','total','obtained','passed','answers')]);
    }
}
