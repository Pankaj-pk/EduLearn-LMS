<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetMail;
use Illuminate\Support\Facades\DB;


class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function showRegister()
    {
        return view('auth.register');
    }
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function login(Request $r)
    {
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

        // Check if instructor is approved
        if ($user->role === 'instructor' && !$user->is_approved) {
            return back()->withInput()->with('error', 'Your account is pending admin approval. You will be notified once approved.');
        }

        if ($r->role && $user->role !== $r->role) {
            return back()->withInput()->with('error', "Invalid credentials for selected role.");
        }


        Auth::login($user, $r->boolean('remember'));
        $user->update(['last_login' => now()]);

        return redirect($this->redirectTo($user->role));
    }

    public function register(Request $r)
    {
        $r->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:student,instructor',
        ]);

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
            'is_approved'        => $isApproved,  // add this
        ]);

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
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
    public function sendReset(Request $r)
    {
        $r->validate(['email' => 'required|email']);

        $user = User::where('email', $r->email)->first();

        if ($user) {
            $plainToken = Str::random(60);
            $hashedToken = Hash::make($plainToken);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $r->email],
                ['token' => $hashedToken, 'created_at' => now()]
            );

            // Generate the reset URL using the named route
            $resetUrl = route('password.reset', ['token' => $plainToken]);

            // Send email
            try {
                Mail::to($user->email)->send(new PasswordResetMail($resetUrl, $user->name));
            } catch (\Exception $e) {
                \Log::error('Password reset email failed: ' . $e->getMessage());
                return back()->with('error', 'Unable to send reset email. Please try again later.');
            }
        }

        // Always return success (prevents email enumeration)
        return back()->with('success', 'If your email is registered, a reset link has been sent.');
    }

    public function showReset($token)
    {
        return view('auth.reset-password', compact('token'));
    }

    public function resetPassword(Request $r)
    {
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
}
