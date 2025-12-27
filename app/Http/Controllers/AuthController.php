<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\OtpMail;

class AuthController extends Controller
{
    // تسجيل مستخدم جديد
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'is_verified' => false,
        ]);

        Auth::login($user);

        $otp = $user->generateOtp();
        Mail::to($user->email)->send(new OtpMail($otp));

        return redirect('/OTP')->with('success', 'Verification code sent to your email.');
    }

    // تسجيل الدخول
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        $user = Auth::user();

        if (!$user->is_verified) {
            $otp = $user->otp && $user->isOtpValid() ? $user->otp : $user->generateOtp();
            Mail::to($user->email)->send(new OtpMail($otp));
            return redirect('/OTP')->with('info', 'Please verify your account.');
        }

        return redirect('profile');
    }

    // التحقق من OTP
    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|size:6']);
        $user = Auth::user();

        if (!$user || $user->is_verified) {
            return redirect('profile');
        }

        if ($user->otp !== $request->otp || !$user->isOtpValid()) {
            return back()->with('error', 'Invalid or expired OTP');
        }

        $user->markAsVerified();
        return redirect('profile')->with('success', 'Account verified successfully');
    }

    // إعادة إرسال OTP
    public function resendOtp()
    {
        $user = Auth::user();
        if (!$user || $user->is_verified) return redirect('profile');

        $otp = $user->generateOtp();
        Mail::to($user->email)->send(new OtpMail($otp));

        return back()->with('success', 'A new OTP has been sent.');
    }

    // تسجيل الخروج
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
