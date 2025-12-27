<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Show the form where user enters their email to reset password
    public function forgotPasswordForm()
    {
        return view('user.forgot-password');
    }

    // Send OTP to the user's email
    public function sendOtp(Request $request)
    {
        // Validate email
        $request->validate(['email' => 'required|email']);

        // Find user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email not found']);
        }

        // Generate OTP and send via email
        $otp = $user->generateOtp();
        Mail::to($user->email)->send(new OtpMail($otp));

        // Store user ID in session for OTP verification
        session(['forgot_user_id' => $user->id]);

        return redirect()->route('forgot.password.otp')
                         ->with('success', 'OTP sent to your email.');
    }

    // Show the OTP input form
    public function showOtpForm()
    {
        return view('user.forgot-otp');
    }

    // Verify OTP entered by the user
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|size:6']);

        $user = User::find(session('forgot_user_id'));

        if (!$user || $user->otp !== $request->otp || !$user->isOtpValid()) {
            return back()->with('error', 'Invalid or expired OTP');
        }

        // Clear OTP after successful verification
        $user->clearOtp();

        // Store user ID in session to allow password reset
        session(['reset_user_id' => $user->id]);

        return redirect()->route('reset.password');
    }

    // Show the form to reset the password
    public function showResetForm()
    {
        if (!session('reset_user_id')) {
            return redirect()->route('forgot.password');
        }

        return view('user.reset-password');
    }

    // Update the password in the database
    public function resetPassword(Request $request)
    {
        $request->validate(['password' => 'required|confirmed|min:6']);

        $user = User::find(session('reset_user_id'));

        if (!$user) return redirect()->route('forgot.password');

        // Update password and save
        $user->password = Hash::make($request->password);
        $user->save();

        // Clear sessions for security
        session()->forget(['reset_user_id', 'forgot_user_id']);

        return redirect()->route('signin.page')
                         ->with('success', 'Password updated successfully.');
    }





    // Update user profile
   public function editProfile()
    {
        $user = Auth::user();
        return view('user.edit', compact('user'));
    }

    // Update profile
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required','email', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|confirmed|min:6',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('profile')
                         ->with('success', 'Profile updated successfully.');
    }
}

