<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Course;
use Illuminate\Http\Request;

class ReviewController extends Controller
{

    public function index(Request $request)
    {
        $query = Review::with(['user', 'course'])
            ->latest(); // latest reviews on top

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas(
                    'user',
                    fn($u) =>
                    $u->where('name', 'like', "%{$search}%")
                )
                    ->orWhereHas(
                        'course',
                        fn($c) =>
                        $c->where('title', 'like', "%{$search}%")
                    )
                    ->orWhere('review_text', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->status == 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->status == 'approved') {
            $query->where('is_approved', true);
        } elseif ($request->status == 'rejected') {
            $query->where('is_approved', false); // adjust if you have is_rejected column
        }

        $reviews = $query->paginate(5);

        return view('admin.reviews.index', compact('reviews'));
    }
    public function approve($id)
    {
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => true]);

        // Update course average rating and total reviews count
        $course = Course::find($review->course_id);
        $avg = Review::where('course_id', $course->id)->where('is_approved', true)->avg('rating');
        $total = Review::where('course_id', $course->id)->where('is_approved', true)->count();
        $course->update([
            'average_rating' => round($avg, 2),
            'total_reviews' => $total,
        ]);

        return back()->with('success', 'Review approved and course ratings updated.');
    }

    public function reject($id)
    {
        $review = Review::findOrFail($id);
        $review->delete(); // or set status = rejected if you add column
        return back()->with('success', 'Review rejected and removed.');
    }
}
