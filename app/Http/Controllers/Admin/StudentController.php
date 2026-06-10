<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{

    public function storeStudent(Request $request)
    {
        // 1. Validate (same as registration but role forced)
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // 2. Create the student
        $user = User::create([
            'name'               => $request->name,
            'email'              => $request->email,
            'password'           => Hash::make($request->password),
            'role'               => 'student',              
            'email_verified'     => true,
            'verification_token' => Str::random(40),
            'is_active'          => true,
        ]);

        // 3. Return JSON for AJAX (your modal uses $.post)
        if ($request->ajax()) {
            return response()->json(['success' => true, 'user' => $user]);
        }

        // Fallback for normal POST
        return redirect()->route('admin.students.index')->with('success', 'Student created.');
    }
        public function storeInstructors(Request $request)
    {
        // 1. Validate (same as registration but role forced)
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // 2. Create the student
        $user = User::create([
            'name'               => $request->name,
            'email'              => $request->email,
            'password'           => Hash::make($request->password),
            'role'               => 'instructor',              
            'email_verified'     => true,
            'verification_token' => Str::random(40),
            'is_active'          => true,
        ]);

        // 3. Return JSON for AJAX (your modal uses $.post)
        if ($request->ajax()) {
            return response()->json(['success' => true, 'user' => $user]);
        }

        // Fallback for normal POST
        return redirect()->route('admin.instructors.index')->with('success', 'instructor created.');
    }
}
