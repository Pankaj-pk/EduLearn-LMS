<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
    public function redirectToGoogle()
    {
        // Store selected role in session before redirect
        $role = request()->input('role', 'student');
        session(['social_role' => $role]);
        
        return Socialite::driver('google')->redirect();
    }   

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $selectedRole = session('social_role', 'student');
            
            // Clear session
            session()->forget('social_role');
            
            // Check if user already exists
            $existingUser = User::where('email', $googleUser->getEmail())->first();
            
            if ($existingUser) {
                // Check if user is admin (admin cannot login via social)
                if ($existingUser->isAdmin()) {
                    return redirect()->route('login')
                        ->with('error', 'Admin cannot login with Google. Please use email/password.');
                }
                
                // If user selected instructor but existing account is student
                if ($selectedRole == 'instructor' && $existingUser->isStudent()) {
                    return redirect()->route('login')
                        ->with('error', 'This email is registered as Student. Please login as Student.');
                }
                
                // If user selected student but existing account is instructor
                if ($selectedRole == 'student' && $existingUser->isInstructor()) {
                    return redirect()->route('login')
                        ->with('error', 'This email is registered as Instructor. Please login as Instructor.');
                }
                
                // Check if instructor is approved
                if ($existingUser->isInstructor() && !$existingUser->is_approved) {
                    return redirect()->route('login')
                        ->with('error', 'Your instructor account is pending admin approval. You will be notified once approved.');
                }
                
                // Check if account is active
                if (!$existingUser->is_active) {
                    return redirect()->route('login')
                        ->with('error', 'Your account has been blocked. Contact support.');
                }
                
                Auth::login($existingUser);
                $existingUser->update(['last_login' => now()]);
                
                return redirect()->intended($this->redirectTo($existingUser->role))
                    ->with('success', 'Welcome back!');
            }
            
            // Create new user based on selected role
            // Only Student and Instructor can register via Google (Admin cannot)
            if ($selectedRole == 'admin') {
                return redirect()->route('login')
                    ->with('error', 'Admin accounts cannot be created via Google. Please contact system administrator.');
            }
            
            // For Instructor: is_approved = false (needs admin approval)
            $isApproved = ($selectedRole == 'instructor') ? false : true;
            
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
                'role' => $selectedRole,
                'email_verified' => true,
                'verification_token' => Str::random(40),
                'is_active' => true,
                'is_approved' => $isApproved,
                'avatar' => $this->saveAvatarFromUrl($googleUser->getAvatar()),
            ]);
            
            // For Student: auto-login, For Instructor: show approval message
            if ($selectedRole == 'instructor') {
                return redirect()->route('login')
                    ->with('success', 'Registration successful! Your instructor account will be activated after admin approval.');
            }
            
            Auth::login($user);
            
            return redirect()->route('student.dashboard')
                ->with('success', 'Account created successfully! Welcome to EduLearn.');
            
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Something went wrong! Please try again.');
        }
    }
    
    private function saveAvatarFromUrl($url)
    {
        if (!$url) return 'default.png';
        
        try {
            $contents = file_get_contents($url);
            $name = 'google_' . time() . '.jpg';
            $path = public_path('uploads/avatars/' . $name);
            
            if (!file_exists(public_path('uploads/avatars'))) {
                mkdir(public_path('uploads/avatars'), 0777, true);
            }
            
            file_put_contents($path, $contents);
            return $name;
        } catch (\Exception $e) {
            return 'default.png';
        }
    }
    
    private function redirectTo(string $role): string
    {
        return match($role) {
            'admin'      => route('admin.dashboard'),
            'instructor' => route('instructor.dashboard'),
            default      => route('student.dashboard'),
        };
    }
}