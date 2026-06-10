<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\{Enrollment, Course, Lesson};
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $enrollments = Enrollment::where('user_id', $user->id)->with('course.instructor')->latest()->paginate(12);
        foreach ($enrollments as $e) $e->progress = $user->getCourseProgress($e->course_id);
        return view('student.courses.index', compact('enrollments'));
    }

    public function learn($courseId)
    {
        $user = auth()->user();

        if (!$user->isEnrolledIn($courseId)) {
            return redirect()->route('courses.show', Course::findOrFail($courseId)->slug)
                ->with('error', 'Please enroll first.');
        }

        $allLessons = Lesson::where('course_id', $courseId)
            ->where('is_published', true)
            ->orderBy('section_id')
            ->orderBy('order_no')
            ->get();

        if ($allLessons->isEmpty()) {
            return back()->with('error', 'No lessons available yet.');
        }

        $lastProgress = $user->lessonProgress()
            ->where('course_id', $courseId)
            ->where('is_completed', true)
            ->latest('completed_at')
            ->first();

        $lessonId = null;

        if ($lastProgress) {
            $nextLesson = $allLessons->where('id', '>', $lastProgress->lesson_id)->first();
            if ($nextLesson) {
                $lessonId = $nextLesson->id;
            }
        }

        if (!$lessonId) {
            $lessonId = $allLessons->first()->id;
        }

        return redirect()->route('student.lesson', [$courseId, $lessonId]);
    }

    public function lesson($courseId, $lessonId)
    {
        $user = auth()->user();

        if (!$user->isEnrolledIn($courseId)) {
            return redirect()->route('student.courses.index');
        }

        $course = Course::with([
            'sections.lessons' => function ($query) {
                $query->where('is_published', true)
                    ->orderBy('order_no');
            }
        ])->findOrFail($courseId);

        $lesson = Lesson::where('course_id', $courseId)
            ->where('is_published', true)
            ->findOrFail($lessonId);

        $allLessons = $course->sections->flatMap->lessons->sortBy(['section_id', 'order_no']);

        $currentIndex = $allLessons->search(fn($l) => $l->id == $lessonId);

        $prevLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

        $progress = $user->lessonProgress()
            ->where('course_id', $courseId)
            ->pluck('lesson_id')
            ->toArray();

        $courseProgress = $user->getCourseProgress($courseId);
        $isCompleted = in_array($lessonId, $progress);

        return view('student.courses.learn', compact(
            'course',
            'lesson',
            'allLessons',
            'prevLesson',
            'nextLesson',
            'progress',
            'courseProgress',
            'isCompleted'
        ));
    }

    // 🆕 NAYA METHOD: Subscription ki madad se enroll karna (bina payment)
    public function enrollWithSubscription($courseId)
    {
        $user = auth()->user();
        $course = Course::findOrFail($courseId);

        if ($user->isEnrolledIn($course->id)) {
            return redirect()->back()->with('info', 'Already enrolled.');
        }

        if (!$user->canEnrollInCourse($course)) {
            return redirect()->back()->with('showUpgradeModal', true);
        }

        Enrollment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'is_active' => true,
            'expires_at' => null,
        ]);

        $course->increment('total_enrolled');

        $firstLesson = Lesson::where('course_id', $course->id)
            ->where('is_published', true)
            ->orderBy('section_id')
            ->orderBy('order_no')
            ->first();

        if ($firstLesson) {
            return redirect()->route('student.lesson', [$course->id, $firstLesson->id])
                ->with('success', 'Enrolled successfully!');
        }

        return redirect()->route('student.courses.index')->with('success', 'Enrolled!');
    }
}
