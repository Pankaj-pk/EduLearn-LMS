<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller {
    public function index() {
        $wishlist = Wishlist::where('user_id',auth()->id())->with('course.instructor')->latest()->get();
        return view('student.wishlist.index',compact('wishlist'));
    }
    public function toggle(Request $r) {
        $user = auth()->user();
        $existing = Wishlist::where('user_id',$user->id)->where('course_id',$r->course_id)->first();
        if ($existing) { $existing->delete(); return response()->json(['added'=>false]); }
        Wishlist::create(['user_id'=>$user->id,'course_id'=>$r->course_id]);
        return response()->json(['added'=>true]);
    }
    public function remove($id) {
        Wishlist::where('user_id',auth()->id())->findOrFail($id)->delete();
        return back()->with('success','Removed from wishlist.');
    }
}
