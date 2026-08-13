<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewInstructorRegisteredMail;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        // 🔥 Check maintenance mode
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        
        // // 🔥 If maintenance is ON, redirect to maintenance page
        // if ($maintenanceMode == '1') {
        //     return redirect()->route('maintenance');
        // }
        
        return view('auth.login');
    }

    public function showRegister()
    {
        // 🔥 Check maintenance mode
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return redirect()->route('maintenance');
        }
        
        // 🔥 Check if user registration is enabled
        $userRegistration = Setting::get('user_registration', '1');
        
        if ($userRegistration != '1') {
            return back()->with('error', '🚫 User registration is currently disabled by admin.');
        }
        
        // 🔥 Check if instructor signup is enabled
        $instructorSignup = Setting::get('instructor_signup', '1');
        
        return view('auth.register', compact('instructorSignup'));
    }

    public function showForgot()
    {
        // 🔥 Check if maintenance mode is enabled
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return redirect()->route('maintenance');
        }
        
        return view('auth.forgot-password');
    }

    public function login(Request $r)
    {
        // 🔥 Check maintenance mode
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        
        $r->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
            'role'     => 'nullable|in:admin,instructor,student',
        ]);

        $user = User::where('email', $r->email)->first();

        if (!$user || !Hash::check($r->password, $user->password)) {
            return back()->withInput()->with('error', 'Invalid email or password.');
        }

        if (!$user->is_active) {
            return back()->withInput()->with('error', 'Your account has been blocked. Contact support.');
        }

        // 🔥 If maintenance is ON - ONLY ADMIN CAN LOGIN
        if ($maintenanceMode == '1') {
            if ($user->role !== 'admin') {
                return back()->withInput()->with('error', '🚫 Website is under maintenance. Only administrators can login.');
            }
        }

        // Check if instructor is approved
        if ($user->role === 'instructor' && !$user->is_approved) {
            return back()->withInput()->with('error', 'Your account is pending admin approval. You will be notified once approved.');
        }

        if ($r->role && $user->role !== $r->role) {
            return back()->withInput()->with('error', "Invalid credentials for selected role.");
        }

        Auth::login($user, $r->boolean('remember'));
        $user->update(['last_login' => now()]);

        // 🔥 If admin and maintenance mode is on, show warning
        if ($user->role === 'admin' && $maintenanceMode == '1') {
            session()->flash('maintenance_warning', '⚠️ Maintenance mode is enabled. Your website is in maintenance mode.');
        }

        return redirect($this->redirectTo($user->role));
    }

    public function register(Request $r)
    {
        // 🔥 Check if maintenance mode is enabled
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return redirect()->route('maintenance')->with('error', 'Registration is disabled during maintenance.');
        }
        
        // 🔥 Check if user registration is enabled
        $userRegistration = Setting::get('user_registration', '1');
        if ($userRegistration != '1') {
            return back()->with('error', '🚫 User registration is currently disabled by admin.');
        }

        $r->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:student,instructor',
        ]);

        // 🔥 Check if instructor signup is enabled
        if ($r->role === 'instructor') {
            $instructorSignup = Setting::get('instructor_signup', '1');
            if ($instructorSignup != '1') {
                return back()->with('error', '🚫 Instructor signup is currently disabled by admin.');
            }
        }

        // For instructor, is_approved = false, for student, is_approved = true
        $isApproved = $r->role === 'instructor' ? false : true;

        $user = User::create([
            'name'               => $r->name,
            'email'              => $r->email,
            'password'           => Hash::make($r->password),
            'role'               => $r->role,
            'email_verified'     => true,
            'verification_token' => Str::random(40),
            'is_active'          => true,
            'is_approved'        => $isApproved,
        ]);

        // 🔥 Send email to all admins when instructor registers
        if ($r->role === 'instructor') {
            try {
                $admins = User::where('role', 'admin')
                    ->where('is_active', true)
                    ->get();

                foreach ($admins as $admin) {
                    Mail::to($admin->email)->send(new NewInstructorRegisteredMail($user));
                }
            } catch (\Exception $e) {
                \Log::error('Instructor registration email failed: ' . $e->getMessage());
            }
        }

        // Only auto-login students, instructors need admin approval
        if ($r->role === 'student') {
            Auth::login($user);
            return redirect($this->redirectTo($user->role))->with('success', 'Welcome to EduLearn!');
        }

        // For instructors, show pending approval message
        return redirect()->route('login')->with('success', 'Registration successful! Your account will be activated after admin approval.');
    }

    public function logout(Request $r)
    {
        session()->forget('coupon_popup_closed');
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }

    public function sendReset(Request $r)
    {
        // 🔥 Check if maintenance mode is enabled
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return redirect()->route('maintenance')->with('error', 'Password reset is disabled during maintenance.');
        }

        $r->validate(['email' => 'required|email']);

        $user = User::where('email', $r->email)->first();

        if ($user) {
            $plainToken = Str::random(60);
            $hashedToken = Hash::make($plainToken);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $r->email],
                ['token' => $hashedToken, 'created_at' => now()]
            );

            $resetUrl = route('password.reset', ['token' => $plainToken]);

            try {
                Mail::to($user->email)->send(new PasswordResetMail($resetUrl, $user->name));
            } catch (\Exception $e) {
                \Log::error('Password reset email failed: ' . $e->getMessage());
                return back()->with('error', 'Unable to send reset email. Please try again later.');
            }
        }

        return back()->with('success', 'If your email is registered, a reset link has been sent.');
    }

    public function showReset($token)
    {
        // 🔥 Check if maintenance mode is enabled
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return redirect()->route('maintenance');
        }
        
        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $r)
    {
        // 🔥 Check if maintenance mode is enabled
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        if ($maintenanceMode == '1') {
            return redirect()->route('maintenance')->with('error', 'Password reset is disabled during maintenance.');
        }

        $r->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = \DB::table('password_reset_tokens')->where('email', $r->email)->first();
        if (!$record || !Hash::check($r->token, $record->token)) {
            return back()->with('error', 'Invalid or expired reset token.');
        }
        if (Carbon::parse($record->created_at)->addHour()->isPast()) {
            return back()->with('error', 'Reset token has expired. Request a new one.');
        }

        User::where('email', $r->email)->update(['password' => Hash::make($r->password)]);
        \DB::table('password_reset_tokens')->where('email', $r->email)->delete();

        return redirect()->route('login')->with('success', 'Password reset successfully. Please login.');
    }

    private function redirectTo(string $role): string
    {
        return match ($role) {
            'admin'      => route('admin.dashboard'),
            'instructor' => route('instructor.dashboard'),
            default      => route('student.dashboard'),
        };
    }

    // AuthController.php  methods add 

    public function showAdminLogin()
    {
        // Check maintenance mode
        $maintenanceMode = Setting::get('maintenance_mode', '0');
        
        return view('auth.admin-login');
    }

public function adminLogin(Request $request)
{
    // Check maintenance mode
    $maintenanceMode = Setting::get('maintenance_mode', '0');
    
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required|min:6',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withInput()->with('error', 'Invalid email or password.');
    }

    if (!$user->is_active) {
        return back()->withInput()->with('error', 'Your account has been blocked. Contact support.');
    }

    // ✅ Only admin can login here
    if ($user->role !== 'admin') {
        return back()->withInput()->with('error', 'Only administrators can login from this page.');
    }

    // If maintenance is ON - ONLY ADMIN CAN LOGIN
    if ($maintenanceMode == '1') {
        if ($user->role !== 'admin') {
            return back()->withInput()->with('error', '🚫 Website is under maintenance. Only administrators can login.');
        }
    }

    Auth::login($user, $request->boolean('remember'));
    $user->update(['last_login' => now()]);

    // If admin and maintenance mode is on, show warning
    if ($maintenanceMode == '1') {
        session()->flash('maintenance_warning', '⚠️ Maintenance mode is enabled. Your website is in maintenance mode.');
    }

    return redirect()->route('admin.dashboard')->with('success', 'Welcome back Admin!');
}
}