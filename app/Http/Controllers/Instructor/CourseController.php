<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use App\Models\{Course,Category,Section,Lesson};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller {
public function index(Request $request)
{
    $query = Course::where('user_id', auth()->id())
        ->withCount('enrollments')
        ->with('category')
        ->latest();
    
    // Search filter
    if ($request->filled('search')) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }
    
    // Category filter
    if ($request->filled('category') && $request->category != '') {
        $query->where('category_id', $request->category);
    }
    
    // Level filter
    if ($request->filled('level') && $request->level != '') {
        $query->where('level', $request->level);
    }
    
    // Status filter
    if ($request->filled('status') && $request->status != '') {
        $query->where('status', $request->status);
    }
    
    $courses = $query->paginate(6);
    
    // Get categories for filter dropdown
    $categories = Category::where('is_active', true)->get();
    
    return view('instructor.courses.index', compact('courses', 'categories'));
}
    public function create() {
        $categories = Category::where('is_active',true)->get();
        return view('instructor.courses.create',compact('categories'));
    }
    public function store(Request $r) {
        $r->validate(['title'=>'required','category_id'=>'required','description'=>'required']);
        $data = $r->only(['title','category_id','description','short_description','level','language','requirements','what_you_learn','price','discount_price']);
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($r->title).'-'.Str::random(4);
        $data['is_free'] = $r->boolean('is_free');
        $data['status'] = 'pending';
        if ($r->hasFile('thumbnail')) {
            $f = $r->file('thumbnail');
            $n = uniqid().'.'.$f->extension();
            $f->move(public_path('uploads/thumbnails'),$n);
            $data['thumbnail'] = $n;
        }
        $course = Course::create($data);
        return redirect()->route('instructor.courses.edit',$course->id)->with('success','Course submitted for review. Now add sections & lessons.');
    }
    public function edit($id) {
        $course = Course::where('user_id',auth()->id())->with(['sections.lessons','quizzes'])->findOrFail($id);
        $categories = Category::where('is_active',true)->get();
        return view('instructor.courses.edit',compact('course','categories'));
    }
    public function update(Request $r,$id) {
        $course = Course::where('user_id',auth()->id())->findOrFail($id);
        $data = $r->only(['title','category_id','description','short_description','level','language','requirements','what_you_learn','price','discount_price']);
        $data['is_free'] = $r->boolean('is_free');
        if ($r->hasFile('thumbnail')) {
            $f = $r->file('thumbnail'); $n = uniqid().'.'.$f->extension();
            $f->move(public_path('uploads/thumbnails'),$n);
            $data['thumbnail'] = $n;
        }
        $course->update($data);
        return back()->with('success','Course updated.');
    }
    public function destroy($id) {
        Course::where('user_id',auth()->id())->findOrFail($id)->delete();
        return redirect()->route('instructor.courses.index')->with('success','Course deleted.');
    }
}
