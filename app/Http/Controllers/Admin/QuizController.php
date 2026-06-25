<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with(['course.instructor'])
            ->withCount(['questions', 'attempts'])
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('admin.quizzes.index', compact('quizzes'));
    }
    public function destroy($id)
    {
        Quiz::findOrFail($id)->delete();
        return back()->with('success', 'Quiz deleted.');
    }
}
