<?php
namespace App\Http\Controllers\Instructor;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller {
    public function index() { return view('instructor.profile'); }
    public function update(Request $r) {
        $user = auth()->user();
        $data = ['name'=>$r->name,'phone'=>$r->phone,'bio'=>$r->bio];
        if ($r->hasFile('avatar')) {
            $f=$r->file('avatar'); $n=uniqid().'.'.$f->extension();
            $f->move(public_path('uploads/avatars'),$n); $data['avatar']=$n;
        }
        if ($r->filled('new_password')) {
            if (!Hash::check($r->current_password,$user->password)) return back()->with('error','Current password incorrect.');
            $data['password']=Hash::make($r->new_password);
        }
        $user->update($data);
        return back()->with('success','Profile updated.');
    }
}
