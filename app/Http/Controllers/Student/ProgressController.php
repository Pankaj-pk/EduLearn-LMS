<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\{LessonProgress,Lesson,Certificate,AppNotification};
use Illuminate\Http\Request;

class ProgressController extends Controller {
    public function toggle(Request $r) {
        $user = auth()->user();
        $lessonId = $r->lesson_id; $courseId = $r->course_id;
        $existing = LessonProgress::where('user_id',$user->id)->where('lesson_id',$lessonId)->first();
        if ($existing) {
            $new = !$existing->is_completed;
            $existing->update(['is_completed'=>$new,'completed_at'=>$new?now():null]);
        } else {
            LessonProgress::create(['user_id'=>$user->id,'course_id'=>$courseId,'lesson_id'=>$lessonId,'is_completed'=>true,'completed_at'=>now()]);
            $new = true;
        }
        $progress = $user->getCourseProgress($courseId);
        $course_completed = false;
        if ($progress>=100) {
            $exists = Certificate::where('user_id',$user->id)->where('course_id',$courseId)->exists();
            if (!$exists) {
                Certificate::create(['user_id'=>$user->id,'course_id'=>$courseId,'certificate_uid'=>'CERT-'.strtoupper(substr(md5(uniqid()),0,8)).'-'.date('Y')]);
                AppNotification::create(['user_id'=>$user->id,'title'=>'🎓 Certificate Earned!','message'=>'Congratulations! Your certificate is ready.','type'=>'success','link'=>route('student.certificates.index')]);
                $course_completed = true;
            }
        }
        return response()->json(['completed'=>$new,'progress'=>$progress,'course_completed'=>$course_completed]);
    }
}
